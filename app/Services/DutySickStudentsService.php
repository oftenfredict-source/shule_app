<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Auto-populate Duty Book "sick students" from:
 * - attendances.status = Sick (system / fingerprint health marks)
 * - approved student_permissions with medical/sick reason
 * - approved permission_requests (student) with medical/sick reason
 */
class DutySickStudentsService
{
    /** @var array<int, string> */
    private const SICK_REASONS = ['sick', 'medical'];

    public function __construct(
        private StudentEnrollmentService $enrollmentService
    ) {
    }

    /**
     * @return array{
     *   students: array<int, array<string, mixed>>,
     *   suggested_list: string,
     *   sources: array<string, int>,
     *   date: string
     * }
     */
    public function forSchoolDate(int $schoolID, string $date): array
    {
        $day = Carbon::parse($date)->startOfDay();
        $dateKey = $day->toDateString();

        $byStudent = [];

        foreach ($this->fromAttendance($schoolID, $dateKey) as $row) {
            $this->mergeRow($byStudent, $row);
        }
        foreach ($this->fromStudentPermissions($schoolID, $dateKey) as $row) {
            $this->mergeRow($byStudent, $row);
        }
        foreach ($this->fromPermissionRequests($schoolID, $dateKey) as $row) {
            $this->mergeRow($byStudent, $row);
        }

        $students = collect(array_values($byStudent))
            ->sortBy(fn ($r) => mb_strtolower((string) ($r['student_name'] ?? '')))
            ->values()
            ->all();

        $sources = [
            'attendance' => collect($students)->filter(fn ($r) => in_array('attendance', $r['sources'] ?? [], true))->count(),
            'medical_permission' => collect($students)->filter(fn ($r) => in_array('medical_permission', $r['sources'] ?? [], true))->count(),
            'permission_request' => collect($students)->filter(fn ($r) => in_array('permission_request', $r['sources'] ?? [], true))->count(),
        ];

        return [
            'date' => $dateKey,
            'students' => $students,
            'suggested_list' => $this->formatSuggestedList($students),
            'sources' => $sources,
            'count' => count($students),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $students
     */
    public function formatSuggestedList(array $students): string
    {
        if ($students === []) {
            return '';
        }

        $lines = [];
        foreach ($students as $row) {
            $parts = array_filter([
                $row['student_name'] ?? null,
                $row['class_name'] ?? null,
                $row['time'] ?? null,
                $row['condition'] ?? null,
            ], fn ($v) => $v !== null && trim((string) $v) !== '' && strcasecmp((string) $v, 'N/A') !== 0);

            $lines[] = implode(' | ', $parts);
        }

        return implode("\n", $lines);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function fromAttendance(int $schoolID, string $date): Collection
    {
        if (!Schema::hasTable('attendances')) {
            return collect();
        }

        $rows = DB::table('attendances as a')
            ->join('students as s', 's.studentID', '=', 'a.studentID')
            ->where('a.schoolID', $schoolID)
            ->whereDate('a.attendance_date', $date)
            ->where('a.status', 'Sick')
            ->select(
                'a.studentID',
                'a.checkin_time',
                'a.checkout_time',
                'a.remark',
                'a.created_at',
                's.first_name',
                's.middle_name',
                's.last_name',
                's.admission_number'
            )
            ->get();

        return $rows->map(function ($row) use ($schoolID) {
            $time = $this->formatTime($row->checkin_time)
                ?: ($row->created_at ? Carbon::parse($row->created_at)->format('H:i') : null);
            $condition = trim((string) ($row->remark ?? ''));
            if ($condition === '' || strcasecmp($condition, 'N/A') === 0) {
                $condition = 'Marked Sick (attendance)';
            }

            return [
                'studentID' => (int) $row->studentID,
                'admission_number' => $row->admission_number,
                'student_name' => $this->studentName($row),
                'class_name' => $this->classLabel($schoolID, (int) $row->studentID),
                'time' => $time,
                'condition' => $condition,
                'status' => 'Sick',
                'source' => 'attendance',
                'sources' => ['attendance'],
            ];
        });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function fromStudentPermissions(int $schoolID, string $date): Collection
    {
        if (!Schema::hasTable('student_permissions')) {
            return collect();
        }

        $query = DB::table('student_permissions as sp')
            ->join('students as s', 's.studentID', '=', 'sp.student_id')
            ->where('sp.schoolID', $schoolID)
            ->where('sp.status', 'approved')
            ->where(function ($q) {
                foreach (self::SICK_REASONS as $reason) {
                    $q->orWhereRaw('LOWER(sp.reason_type) = ?', [$reason]);
                }
            })
            ->where(function ($q) use ($date) {
                $q->where(function ($days) use ($date) {
                    $days->whereNotNull('sp.start_date')
                        ->whereDate('sp.start_date', '<=', $date)
                        ->where(function ($end) use ($date) {
                            $end->whereNull('sp.end_date')
                                ->orWhereDate('sp.end_date', '>=', $date);
                        });
                })->orWhere(function ($hours) use ($date) {
                    $hours->whereDate('sp.start_date_hours', $date);
                });
            })
            ->select(
                'sp.id',
                'sp.student_id',
                'sp.reason_type',
                'sp.reason_description',
                'sp.time_mode',
                'sp.start_time',
                'sp.end_time',
                'sp.start_date',
                'sp.end_date',
                'sp.start_date_hours',
                's.first_name',
                's.middle_name',
                's.last_name',
                's.admission_number'
            );

        return $query->get()->map(function ($row) use ($schoolID) {
            $time = null;
            if (($row->time_mode ?? '') === 'hours') {
                $start = $this->formatTime($row->start_time);
                $end = $this->formatTime($row->end_time);
                $time = trim(($start ?: '').(($start && $end) ? '-'.$end : ($end ?: '')));
                $time = $time !== '' ? $time : null;
            }

            $condition = trim((string) ($row->reason_description ?? ''));
            if ($condition === '') {
                $condition = 'Approved '.ucfirst((string) $row->reason_type).' permission';
            }

            return [
                'studentID' => (int) $row->student_id,
                'admission_number' => $row->admission_number,
                'student_name' => $this->studentName($row),
                'class_name' => $this->classLabel($schoolID, (int) $row->student_id),
                'time' => $time,
                'condition' => $condition,
                'status' => 'Sick',
                'reason_type' => $row->reason_type,
                'source' => 'medical_permission',
                'sources' => ['medical_permission'],
                'permission_id' => (int) $row->id,
            ];
        });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function fromPermissionRequests(int $schoolID, string $date): Collection
    {
        if (!Schema::hasTable('permission_requests')) {
            return collect();
        }

        $rows = DB::table('permission_requests as pr')
            ->join('students as s', 's.studentID', '=', 'pr.studentID')
            ->where('pr.schoolID', $schoolID)
            ->whereNotNull('pr.studentID')
            ->where(function ($q) {
                $q->whereIn('pr.status', ['approved', 'Approved'])
                    ->orWhere(function ($qq) {
                        $qq->where('pr.is_chain_completed', 1)
                            ->whereRaw('LOWER(pr.status) = ?', ['approved']);
                    });
            })
            ->where(function ($q) {
                foreach (self::SICK_REASONS as $reason) {
                    $q->orWhereRaw('LOWER(pr.reason_type) = ?', [$reason]);
                }
            })
            ->where(function ($q) use ($date) {
                $q->where(function ($days) use ($date) {
                    $days->whereNotNull('pr.start_date')
                        ->whereDate('pr.start_date', '<=', $date)
                        ->where(function ($end) use ($date) {
                            $end->whereNull('pr.end_date')
                                ->orWhereDate('pr.end_date', '>=', $date);
                        });
                })->orWhere(function ($hours) use ($date) {
                    // Hourly requests often store the day on start_date with times
                    $hours->whereDate('pr.start_date', $date)
                        ->whereNotNull('pr.start_time');
                });
            })
            ->select(
                'pr.permissionID',
                'pr.studentID',
                'pr.reason_type',
                'pr.reason_description',
                'pr.time_mode',
                'pr.start_time',
                'pr.end_time',
                's.first_name',
                's.middle_name',
                's.last_name',
                's.admission_number'
            )
            ->get();

        return $rows->map(function ($row) use ($schoolID) {
            $time = null;
            if (($row->time_mode ?? '') === 'hours' || $row->start_time) {
                $start = $this->formatTime($row->start_time);
                $end = $this->formatTime($row->end_time);
                $time = trim(($start ?: '').(($start && $end) ? '-'.$end : ($end ?: '')));
                $time = $time !== '' ? $time : null;
            }

            $condition = trim((string) ($row->reason_description ?? ''));
            if ($condition === '') {
                $condition = 'Approved '.ucfirst((string) $row->reason_type).' request';
            }

            return [
                'studentID' => (int) $row->studentID,
                'admission_number' => $row->admission_number,
                'student_name' => $this->studentName($row),
                'class_name' => $this->classLabel($schoolID, (int) $row->studentID),
                'time' => $time,
                'condition' => $condition,
                'status' => 'Sick',
                'reason_type' => $row->reason_type,
                'source' => 'permission_request',
                'sources' => ['permission_request'],
                'permission_id' => (int) $row->permissionID,
            ];
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $byStudent
     * @param  array<string, mixed>  $row
     */
    private function mergeRow(array &$byStudent, array $row): void
    {
        $id = (int) ($row['studentID'] ?? 0);
        if ($id <= 0) {
            return;
        }

        if (!isset($byStudent[$id])) {
            $byStudent[$id] = $row;
            $byStudent[$id]['sources'] = array_values(array_unique($row['sources'] ?? [$row['source'] ?? 'unknown']));

            return;
        }

        $existing = $byStudent[$id];
        $sources = array_values(array_unique(array_merge(
            $existing['sources'] ?? [],
            $row['sources'] ?? [$row['source'] ?? 'unknown']
        )));

        // Prefer non-empty time / richer condition
        if (empty($existing['time']) && !empty($row['time'])) {
            $existing['time'] = $row['time'];
        }
        if (
            (empty($existing['condition']) || str_starts_with((string) $existing['condition'], 'Marked Sick'))
            && !empty($row['condition'])
        ) {
            $existing['condition'] = $row['condition'];
        }
        if (empty($existing['class_name']) || $existing['class_name'] === 'N/A') {
            $existing['class_name'] = $row['class_name'] ?? $existing['class_name'];
        }

        $existing['sources'] = $sources;
        $existing['source'] = implode('+', $sources);
        $byStudent[$id] = $existing;
    }

    private function studentName(object $row): string
    {
        return trim(implode(' ', array_filter([
            $row->first_name ?? null,
            $row->middle_name ?? null,
            $row->last_name ?? null,
        ])));
    }

    private function classLabel(int $schoolID, int $studentID): string
    {
        try {
            $enrollment = $this->enrollmentService->currentEnrollment($studentID, $schoolID);
            $subclassID = $enrollment->subclassID ?? null;
        } catch (\Throwable $e) {
            $subclassID = null;
        }

        if (!$subclassID) {
            $subclassID = DB::table('students')->where('studentID', $studentID)->value('subclassID');
        }
        if (!$subclassID) {
            return 'N/A';
        }

        $row = DB::table('subclasses as sc')
            ->leftJoin('classes as c', 'c.classID', '=', 'sc.classID')
            ->where('sc.subclassID', $subclassID)
            ->select('c.class_name', 'sc.subclass_name')
            ->first();

        if (!$row) {
            return 'N/A';
        }

        return trim(($row->class_name ?? '').' '.($row->subclass_name ?? '')) ?: 'N/A';
    }

    private function formatTime($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->format('H:i');
        } catch (\Throwable $e) {
            $raw = trim((string) $value);
            if (preg_match('/^\d{1,2}:\d{2}/', $raw, $m)) {
                return substr($m[0], 0, 5);
            }

            return null;
        }
    }
}
