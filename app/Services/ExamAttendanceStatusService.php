<?php

namespace App\Services;

use App\Models\ExamAttendanceRecord;
use Illuminate\Support\Facades\DB;

/**
 * Resolves Present/Absent/Excused for exam × subject × students.
 * Prefers exam_attendance_records (collect UI); falls back to exam_attendance.
 */
class ExamAttendanceStatusService
{
    /**
     * @param  list<int>  $studentIDs
     * @return array{has_records: bool, by_student: array<int, string>}
     */
    public function mapForExamSubject(
        int $examID,
        int $subjectID,
        array $studentIDs = [],
        ?int $schoolID = null,
    ): array {
        $studentIDs = array_values(
            array_unique(array_map("intval", $studentIDs)),
        );

        $byStudent = [];

        try {
            $recordsQuery = ExamAttendanceRecord::query()
                ->where("examID", $examID)
                ->where("subjectID", $subjectID);
            if ($schoolID) {
                $recordsQuery->where("schoolID", $schoolID);
            }
            if (!empty($studentIDs)) {
                $recordsQuery->whereIn("studentID", $studentIDs);
            }

            $records = $recordsQuery
                ->get(["studentID", "status"])
                ->keyBy(fn($r) => (int) $r->studentID);

            if ($records->isNotEmpty()) {
                foreach ($records as $sid => $row) {
                    $byStudent[(int) $sid] = $this->normalizeStatus(
                        $row->status ?? null,
                    );
                }

                return [
                    "has_records" => true,
                    "by_student" => $byStudent,
                ];
            }
        } catch (\Throwable $e) {
            // Missing table / schema drift must not break result boards
        }

        try {
            $legacyQuery = DB::table("exam_attendance")
                ->where("examID", $examID)
                ->where("subjectID", $subjectID);
            if (!empty($studentIDs)) {
                $legacyQuery->whereIn("studentID", $studentIDs);
            }

            $legacy = $legacyQuery
                ->get(["studentID", "status"])
                ->keyBy(fn($r) => (int) $r->studentID);

            if ($legacy->isEmpty()) {
                return [
                    "has_records" => false,
                    "by_student" => [],
                ];
            }

            foreach ($legacy as $sid => $row) {
                $byStudent[(int) $sid] = $this->normalizeStatus(
                    $row->status ?? null,
                );
            }

            return [
                "has_records" => true,
                "by_student" => $byStudent,
            ];
        } catch (\Throwable $e) {
            return [
                "has_records" => false,
                "by_student" => [],
            ];
        }
    }

    /**
     * Bulk map for one exam across many subjects.
     * @param  list<int>  $subjectIDs
     * @param  list<int>  $studentIDs
     * @return array<int, array<int, string>>  subjectID => [studentID => status]
     */
    public function mapForExamSubjects(
        int $examID,
        array $subjectIDs,
        array $studentIDs = [],
        ?int $schoolID = null,
    ): array {
        $subjectIDs = array_values(
            array_unique(array_map("intval", $subjectIDs)),
        );
        $studentIDs = array_values(
            array_unique(array_map("intval", $studentIDs)),
        );
        $out = [];
        foreach ($subjectIDs as $sid) {
            $out[$sid] = [];
        }
        if (empty($subjectIDs)) {
            return $out;
        }

        try {
            $recordsQuery = ExamAttendanceRecord::query()
                ->where("examID", $examID)
                ->whereIn("subjectID", $subjectIDs);
            if ($schoolID) {
                $recordsQuery->where("schoolID", $schoolID);
            }
            if (!empty($studentIDs)) {
                $recordsQuery->whereIn("studentID", $studentIDs);
            }
            $records = $recordsQuery->get(["subjectID", "studentID", "status"]);

            if ($records->isNotEmpty()) {
                foreach ($records as $row) {
                    $out[(int) $row->subjectID][(int) $row->studentID] =
                        $this->normalizeStatus($row->status ?? null);
                }
                return $out;
            }
        } catch (\Throwable $e) {
            // Fall through to legacy / empty
        }

        try {
            $legacyQuery = DB::table("exam_attendance")
                ->where("examID", $examID)
                ->whereIn("subjectID", $subjectIDs);
            if (!empty($studentIDs)) {
                $legacyQuery->whereIn("studentID", $studentIDs);
            }
            $legacy = $legacyQuery->get(["subjectID", "studentID", "status"]);
            foreach ($legacy as $row) {
                $out[(int) $row->subjectID][(int) $row->studentID] =
                    $this->normalizeStatus($row->status ?? null);
            }
        } catch (\Throwable $e) {
            // Leave empty map
        }

        return $out;
    }

    public function isAbsent(?string $status): bool
    {
        return strcasecmp(trim((string) $status), "Absent") === 0;
    }

    public function normalizeStatus(?string $status): string
    {
        $s = trim((string) $status);
        if ($s === "") {
            return "Present";
        }
        $lower = strtolower($s);
        if ($lower === "absent") {
            return "Absent";
        }
        if ($lower === "excused") {
            return "Excused";
        }
        return "Present";
    }
}
