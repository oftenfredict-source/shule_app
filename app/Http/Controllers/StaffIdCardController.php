<?php

namespace App\Http\Controllers;

use App\Models\OtherStaff;
use App\Models\School;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class StaffIdCardController extends Controller
{
    private const PAGE_SIZE = 9;
    private const PDF_CHUNK = 20;

    public function index(Request $request, string $kind = 'teachers')
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return redirect()->route('login');
        }

        $kind = $this->normalizeKind($kind);
        $school = School::find($schoolID);
        $ids = $this->personIds((int) $schoolID, $kind);
        $total = count($ids);
        $people = $this->peopleSlice((int) $schoolID, $kind, $ids, 0, self::PAGE_SIZE);

        return view('Admin.staff_identity_card', [
            'kind' => $kind,
            'people' => $people,
            'school' => $school,
            'idCardTotal' => $total,
            'idCardPageSize' => self::PAGE_SIZE,
            'pageTitle' => $kind === 'staff' ? 'Staff Identity Cards' : 'Teacher Identity Cards',
        ]);
    }

    public function page(Request $request, string $kind = 'teachers')
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return response()->json(['success' => false, 'error' => 'Session expired'], 401);
        }

        $kind = $this->normalizeKind($kind);
        $offset = max(0, (int) $request->input('offset', 0));
        $ids = $this->personIds((int) $schoolID, $kind);
        $total = count($ids);
        $people = $this->peopleSlice((int) $schoolID, $kind, $ids, $offset, self::PAGE_SIZE);
        $html = view('Admin.partials.staff_id_card_batch', [
            'people' => $people,
            'kind' => $kind,
        ])->render();
        $next = $offset + $people->count();

        return response()->json([
            'success' => true,
            'html' => $html,
            'next' => $next,
            'total' => $total,
            'hasMore' => $next < $total,
        ]);
    }

    public function download(Request $request, string $kind = 'teachers', $id = null)
    {
        $schoolID = Session::get('schoolID');
        if (!$schoolID) {
            return redirect()->route('login');
        }

        $kind = $this->normalizeKind($kind);

        try {
            @set_time_limit(0);
            @ini_set('max_execution_time', '0');
            @ini_set('memory_limit', '1024M');
        } catch (\Throwable $e) {
            // ignore
        }

        try {
            $school = School::find($schoolID);
            $people = collect();
            $label = $kind === 'staff' ? 'Staff' : 'Teacher';

            if ($id === 'all') {
                $ids = $this->personIds((int) $schoolID, $kind);
                $total = count($ids);

                if ($request->boolean('count')) {
                    return response()->json(['success' => true, 'total' => $total]);
                }

                $offset = max(0, (int) $request->input('offset', 0));
                $limit = (int) $request->input('limit', self::PDF_CHUNK);
                if ($limit < 1) {
                    $limit = self::PDF_CHUNK;
                }
                if ($limit > self::PDF_CHUNK) {
                    $limit = self::PDF_CHUNK;
                }

                $people = $this->peopleSlice((int) $schoolID, $kind, $ids, $offset, $limit);
                $part = (int) floor($offset / max(1, $limit)) + 1;
                $parts = max(1, (int) ceil($total / max(1, $limit)));
                $filename = $label . '_ID_Cards_part_' . $part . '_of_' . $parts . '_' . date('Y-m-d') . '.pdf';
            } else {
                $personId = $this->decryptRouteParam($id);
                $person = $this->findPerson((int) $schoolID, $kind, $personId);
                if (!$person) {
                    abort(404);
                }
                $people->push($this->enrichPerson($person, $kind, $school));
                $filename = 'ID_Card_' . preg_replace('/[^A-Za-z0-9_\-]+/', '_', $person->id_card_full_name) . '.pdf';
            }

            $primaryColor = $request->input('primaryColor', $request->input('card_color', '#940000'));
            $secondaryColor = $request->input('secondaryColor', '#ffffff');

            $pdf = Pdf::loadView('Admin.staff_id_card_pdf', [
                'people' => $people,
                'kind' => $kind,
                'school' => $school,
                'primaryColor' => $primaryColor,
                'secondaryColor' => $secondaryColor,
            ])
                ->setOptions([
                    'isRemoteEnabled' => false,
                    'isHtml5ParserEnabled' => true,
                    'chroot' => $this->idCardPdfChroot(),
                    'defaultFont' => 'Helvetica',
                    'dpi' => 96,
                ])
                ->setPaper([0, 0, 242.65, 153.07], 'landscape');

            return $pdf->download($filename);
        } catch (\Throwable $e) {
            Log::error('Staff/Teacher ID card PDF failed: ' . $e->getMessage(), [
                'kind' => $kind,
                'id' => $id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Could not generate this ID card file. Try again.',
            ], 500);
        }
    }

    public function export(Request $request, string $kind, $id)
    {
        $request->merge([
            'primaryColor' => $request->input('card_color', $request->input('primaryColor', '#940000')),
        ]);

        return $this->download($request, $kind, $id);
    }

    private function normalizeKind(string $kind): string
    {
        $kind = strtolower(trim($kind));
        if (in_array($kind, ['staff', 'other_staff', 'other-staff'], true)) {
            return 'staff';
        }

        return 'teachers';
    }

    private function personIds(int $schoolID, string $kind): array
    {
        if ($kind === 'staff') {
            return OtherStaff::where('schoolID', $schoolID)
                ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', 'Active');
                })
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        return Teacher::where('schoolID', $schoolID)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'Active');
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    private function peopleSlice(int $schoolID, string $kind, array $ids, int $offset, int $limit)
    {
        if ($ids === [] || $limit < 1) {
            return collect();
        }

        $pageIds = array_slice($ids, $offset, $limit);
        if ($pageIds === []) {
            return collect();
        }

        $order = array_flip($pageIds);
        $school = School::find($schoolID);

        if ($kind === 'staff') {
            return OtherStaff::where('schoolID', $schoolID)
                ->whereIn('id', $pageIds)
                ->with(['school', 'profession'])
                ->get()
                ->sortBy(fn ($p) => $order[(int) $p->id] ?? 0)
                ->values()
                ->map(fn ($p) => $this->enrichPerson($p, $kind, $school));
        }

        return Teacher::where('schoolID', $schoolID)
            ->whereIn('id', $pageIds)
            ->with(['school'])
            ->get()
            ->sortBy(fn ($p) => $order[(int) $p->id] ?? 0)
            ->values()
            ->map(fn ($p) => $this->enrichPerson($p, $kind, $school));
    }

    private function findPerson(int $schoolID, string $kind, $id)
    {
        if ($kind === 'staff') {
            return OtherStaff::where('schoolID', $schoolID)
                ->where('id', $id)
                ->with(['school', 'profession'])
                ->first();
        }

        return Teacher::where('schoolID', $schoolID)
            ->where('id', $id)
            ->with(['school'])
            ->first();
    }

    private function enrichPerson($person, string $kind, ?School $school = null)
    {
        $school = $school ?: ($person->school ?? null);

        $person->id_card_full_name = trim(
            ($person->first_name ?? '') . ' ' .
            (!empty($person->middle_name) ? $person->middle_name . ' ' : '') .
            ($person->last_name ?? '')
        );
        $person->id_card_employee_no = $person->employee_number ?: (string) $person->id;
        $person->id_card_sex = ucfirst($person->gender ?? 'N/A');
        $person->id_card_role = $kind === 'staff'
            ? ($person->position ?: ($person->profession->profession_name ?? $person->profession->name ?? 'Staff'))
            : ($person->position ?: 'Teacher');
        $person->id_card_phone = $person->phone_number ?: 'N/A';
        $person->id_card_title = $kind === 'staff' ? 'Staff Identity Card' : 'Teacher Identity Card';
        $person->id_card_expire_date = 'December ' . ((int) date('Y') + 1);
        $person->id_card_kind = $kind;
        $person->id_card_encrypted_id = $this->encryptRouteParam($person->id);
        $person->id_card_logo_path = $this->resolveSchoolLogoPath($school);
        $person->id_card_photo = $person->image ?: null;

        return $person;
    }

    private function resolveSchoolLogoPath(?School $school): ?string
    {
        if (!$school) {
            return null;
        }

        $candidates = array_values(array_filter([
            !empty($school->school_logo) ? ltrim($school->school_logo, '/') : null,
            !empty($school->logo) ? 'schoolLogos/' . ltrim($school->logo, '/') : null,
        ]));

        return $candidates[0] ?? null;
    }

    private function encryptRouteParam($value): string
    {
        return strtr(
            Crypt::encryptString((string) $value),
            ['+' => '-', '/' => '_']
        );
    }

    private function decryptRouteParam($value)
    {
        if ($value === null || $value === '' || $value === 'all') {
            return $value;
        }

        try {
            $normalized = strtr($value, ['-' => '+', '_' => '/']);

            return Crypt::decryptString($normalized);
        } catch (\Exception $e) {
            return $value;
        }
    }

    private function idCardPdfChroot(): string
    {
        $candidates = [
            realpath(dirname(base_path())),
            realpath(base_path()),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate && is_dir($candidate)) {
                return str_replace('\\', '/', $candidate);
            }
        }

        return str_replace('\\', '/', base_path());
    }
}
