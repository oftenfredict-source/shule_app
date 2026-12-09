<?php

/**
 * Seed sample School Calendar (holidays + events) for TRANSPORT DEMO school.
 * Run: php storage/framework/probe_seed_calendar_sample.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\Event;
use App\Models\Holiday;
use App\Models\School;
use Illuminate\Support\Facades\DB;

$schoolID = 18;
$summaryFile = __DIR__ . '/transport_demo_school.json';
if (is_file($summaryFile)) {
    $summary = json_decode(file_get_contents($summaryFile), true);
    if (!empty($summary['schoolID'])) {
        $schoolID = (int) $summary['schoolID'];
    }
}

$school = School::find($schoolID);
if (!$school) {
    fwrite(STDERR, "School {$schoolID} not found.\n");
    exit(1);
}

$year = AcademicYear::where('schoolID', $schoolID)
    ->orderByDesc('is_current')
    ->orderByDesc('year')
    ->first();

if (!$year) {
    fwrite(STDERR, "No academic year for school {$schoolID}.\n");
    exit(1);
}

$academicYearID = (int) $year->academic_yearID;
$calendarYear = (int) ($year->year ?: date('Y'));

echo "School: {$school->school_name} (ID {$schoolID})\n";
echo "Academic year: {$year->year_name} / {$calendarYear} (ID {$academicYearID})\n\n";

$holidays = [
    [
        'holiday_name' => 'New Year Holiday',
        'start_date' => "{$calendarYear}-01-01",
        'end_date' => "{$calendarYear}-01-02",
        'type' => 'Public Holiday',
        'description' => 'New Year public holiday',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Karume Day',
        'start_date' => "{$calendarYear}-04-07",
        'end_date' => "{$calendarYear}-04-07",
        'type' => 'Public Holiday',
        'description' => 'Karume Day',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Union Day',
        'start_date' => "{$calendarYear}-04-26",
        'end_date' => "{$calendarYear}-04-26",
        'type' => 'Public Holiday',
        'description' => 'Union Day',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Labour Day',
        'start_date' => "{$calendarYear}-05-01",
        'end_date' => "{$calendarYear}-05-01",
        'type' => 'Public Holiday',
        'description' => 'International Workers Day',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Midterm Break (Term 1)',
        'start_date' => "{$calendarYear}-03-16",
        'end_date' => "{$calendarYear}-03-22",
        'type' => 'School Holiday',
        'description' => 'First term midterm holiday — home packages apply',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'End of Term 1 Holiday',
        'start_date' => "{$calendarYear}-06-05",
        'end_date' => "{$calendarYear}-07-05",
        'type' => 'School Holiday',
        'description' => 'Long holiday after Term 1',
        'has_working_days' => true,
        'working_days_count' => 3,
    ],
    [
        'holiday_name' => 'Midterm Break (Term 2)',
        'start_date' => "{$calendarYear}-09-14",
        'end_date' => "{$calendarYear}-09-20",
        'type' => 'School Holiday',
        'description' => 'Second term midterm holiday',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Saba Saba',
        'start_date' => "{$calendarYear}-07-07",
        'end_date' => "{$calendarYear}-07-07",
        'type' => 'Public Holiday',
        'description' => 'International Trade Fair Day',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Nane Nane',
        'start_date' => "{$calendarYear}-08-08",
        'end_date' => "{$calendarYear}-08-08",
        'type' => 'Public Holiday',
        'description' => 'Farmers Day',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Independence Day',
        'start_date' => "{$calendarYear}-12-09",
        'end_date' => "{$calendarYear}-12-09",
        'type' => 'Public Holiday',
        'description' => 'Tanzania Independence Day',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Christmas & New Year Break',
        'start_date' => "{$calendarYear}-12-20",
        'end_date' => "{$calendarYear}-12-31",
        'type' => 'School Holiday',
        'description' => 'End of year school holiday',
        'has_working_days' => false,
        'working_days_count' => null,
    ],
    [
        'holiday_name' => 'Staff Development Day',
        'start_date' => "{$calendarYear}-02-13",
        'end_date' => "{$calendarYear}-02-13",
        'type' => 'Other',
        'description' => 'Teachers only — students off',
        'has_working_days' => true,
        'working_days_count' => 1,
    ],
];

$events = [
    [
        'event_name' => 'School Opening / Orientation',
        'event_date' => "{$calendarYear}-01-13",
        'start_time' => '08:00:00',
        'end_time' => '12:00:00',
        'type' => 'School Event',
        'description' => 'Opening assembly and Form 1 orientation',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Parents Meeting — Term 1',
        'event_date' => "{$calendarYear}-02-21",
        'start_time' => '09:00:00',
        'end_time' => '13:00:00',
        'type' => 'School Event',
        'description' => 'Progress discussion with parents',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Inter-class Football Final',
        'event_date' => "{$calendarYear}-03-28",
        'start_time' => '14:00:00',
        'end_time' => '17:00:00',
        'type' => 'Sports',
        'description' => 'Sports day final match',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Science Fair',
        'event_date' => "{$calendarYear}-04-17",
        'start_time' => '08:30:00',
        'end_time' => '15:00:00',
        'type' => 'Academic',
        'description' => 'Student science projects exhibition',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Cultural Day',
        'event_date' => "{$calendarYear}-05-23",
        'start_time' => '09:00:00',
        'end_time' => '16:00:00',
        'type' => 'Cultural',
        'description' => 'Traditional dances, drama and food stalls',
        'is_non_working_day' => true,
    ],
    [
        'event_name' => 'Mid-Year Exams Briefing',
        'event_date' => "{$calendarYear}-05-30",
        'start_time' => '10:00:00',
        'end_time' => '11:30:00',
        'type' => 'Academic',
        'description' => 'Exam rules briefing for all streams',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Career Guidance Day',
        'event_date' => "{$calendarYear}-08-22",
        'start_time' => '08:00:00',
        'end_time' => '14:00:00',
        'type' => 'Academic',
        'description' => 'Guest speakers and university fair',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Inter-school Athletics',
        'event_date' => "{$calendarYear}-10-10",
        'start_time' => '07:30:00',
        'end_time' => '17:00:00',
        'type' => 'Sports',
        'description' => 'Regional athletics competition (host school)',
        'is_non_working_day' => true,
    ],
    [
        'event_name' => 'Prize Giving Day',
        'event_date' => "{$calendarYear}-11-28",
        'start_time' => '09:00:00',
        'end_time' => '13:00:00',
        'type' => 'School Event',
        'description' => 'Academic and sports awards ceremony',
        'is_non_working_day' => false,
    ],
    [
        'event_name' => 'Graduation / Closing Assembly',
        'event_date' => "{$calendarYear}-12-18",
        'start_time' => '08:00:00',
        'end_time' => '12:00:00',
        'type' => 'School Event',
        'description' => 'End of year closing ceremony',
        'is_non_working_day' => false,
    ],
];

$createdHolidays = 0;
$skippedHolidays = 0;
$createdEvents = 0;
$skippedEvents = 0;

DB::beginTransaction();
try {
    foreach ($holidays as $row) {
        $exists = Holiday::where('schoolID', $schoolID)
            ->where('holiday_name', $row['holiday_name'])
            ->whereDate('start_date', $row['start_date'])
            ->exists();

        if ($exists) {
            $skippedHolidays++;
            echo "  skip holiday: {$row['holiday_name']}\n";
            continue;
        }

        Holiday::create(array_merge($row, [
            'schoolID' => $schoolID,
            'academic_yearID' => $academicYearID,
        ]));
        $createdHolidays++;
        echo "  + holiday: {$row['holiday_name']} ({$row['start_date']} → {$row['end_date']})\n";
    }

    echo "\n";

    foreach ($events as $row) {
        $exists = Event::where('schoolID', $schoolID)
            ->where('event_name', $row['event_name'])
            ->whereDate('event_date', $row['event_date'])
            ->exists();

        if ($exists) {
            $skippedEvents++;
            echo "  skip event: {$row['event_name']}\n";
            continue;
        }

        Event::create(array_merge($row, [
            'schoolID' => $schoolID,
            'academic_yearID' => $academicYearID,
        ]));
        $createdEvents++;
        echo "  + event: {$row['event_name']} ({$row['event_date']})\n";
    }

    DB::commit();
} catch (Throwable $e) {
    DB::rollBack();
    fwrite(STDERR, 'Seed failed: '.$e->getMessage()."\n");
    exit(1);
}

$totalH = Holiday::where('schoolID', $schoolID)->where('academic_yearID', $academicYearID)->count();
$totalE = Event::where('schoolID', $schoolID)->where('academic_yearID', $academicYearID)->count();

$out = [
    'schoolID' => $schoolID,
    'school_name' => $school->school_name,
    'academic_yearID' => $academicYearID,
    'calendar_year' => $calendarYear,
    'created_holidays' => $createdHolidays,
    'skipped_holidays' => $skippedHolidays,
    'created_events' => $createdEvents,
    'skipped_events' => $skippedEvents,
    'total_holidays' => $totalH,
    'total_events' => $totalE,
];

file_put_contents(__DIR__ . '/calendar_demo_sample.json', json_encode($out, JSON_PRETTY_PRINT));

echo "\nDone.\n";
echo "Holidays created: {$createdHolidays} (skipped {$skippedHolidays}) · total now {$totalH}\n";
echo "Events created:   {$createdEvents} (skipped {$skippedEvents}) · total now {$totalE}\n";
echo "Summary: storage/framework/calendar_demo_sample.json\n";
echo "Open Admin/Teacher calendar for school {$schoolID} and pick year {$calendarYear}.\n";
