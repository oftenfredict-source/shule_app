<?php

/**
 * Create a fresh Demo school with sample data for Transport module work.
 * Run: php storage/framework/probe_create_transport_demo_school.php
 */

require __DIR__ . '/../../vendor/autoload.php';
$app = require __DIR__ . '/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AcademicYear;
use App\Models\ClassModel;
use App\Models\ParentModel;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subclass;
use App\Models\Teacher;
use App\Models\Term;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

function out(string $msg): void
{
    echo $msg . PHP_EOL;
}

$suffix = date('ymdHis');
$reg = 'TRN' . $suffix; // login username for Admin
$email = strtolower($reg) . '@transport.demo';
$phone = '2557' . substr($suffix, -8);

DB::beginTransaction();
try {
    // Avoid unique collisions on phone/email if re-run same second (unlikely)
    if (School::where('registration_number', $reg)->exists()) {
        throw new RuntimeException("School {$reg} already exists");
    }
    if (User::where('name', $reg)->exists()) {
        throw new RuntimeException("User {$reg} already exists");
    }

    $school = School::create([
        'school_name' => 'TRANSPORT DEMO SECONDARY SCHOOL',
        'registration_number' => $reg,
        'exam_center_number' => 'XC' . $suffix,
        'school_type' => 'Secondary',
        'ownership' => 'Private',
        'region' => 'Dar es Salaam',
        'district' => 'Kinondoni',
        'ward' => 'Mikocheni',
        'village' => 'Regent Estate',
        'address' => 'Plot 12, Transport Road, Dar es Salaam',
        'email' => $email,
        'phone' => $phone,
        'established_year' => 2018,
        'status' => 'Active',
        'environment' => 'Demo',
        'two_factor_enabled' => 0,
        'must_change_default_password' => 0,
        'student_portal_enabled' => 0,
        'sms_enabled' => 0,
        'login_status' => 1,
        'is_under_organization' => 0,
        'enable_social_media' => 0,
    ]);

    $adminPassword = 'Admin@3345';
    User::create([
        'name' => $reg,
        'email' => $email,
        'password' => Hash::make($adminPassword),
        'user_type' => 'Admin',
    ]);

    $year = AcademicYear::create([
        'schoolID' => $school->schoolID,
        'year' => 2026,
        'year_name' => '2026',
        'start_date' => '2026-01-01',
        'end_date' => '2026-12-31',
        'status' => 'Active',
        'is_current' => 1,
        'notes' => 'Transport demo academic year',
    ]);

    $term = Term::create([
        'academic_yearID' => $year->academic_yearID,
        'schoolID' => $school->schoolID,
        'term_name' => 'Term 1',
        'term_number' => 1,
        'year' => 2026,
        'start_date' => '2026-01-01',
        'end_date' => '2026-04-30',
        'status' => 'Active',
        'notes' => 'Transport demo term',
    ]);

    // Teachers + login users (teachers.id is NOT auto-increment in this DB)
    $nextTeacherId = max(((int) DB::table('teachers')->max('id')) + 1, 10001);
    $teachersSpec = [
        ['first' => 'Asha', 'last' => 'Mwangi', 'emp' => 'TTRN' . $suffix . '01', 'gender' => 'Female', 'phone' => '255711000001'],
        ['first' => 'Juma', 'last' => 'Kimaro', 'emp' => 'TTRN' . $suffix . '02', 'gender' => 'Male', 'phone' => '255711000002'],
        ['first' => 'Neema', 'last' => 'Said', 'emp' => 'TTRN' . $suffix . '03', 'gender' => 'Female', 'phone' => '255711000003'],
    ];
    $teachers = [];
    foreach ($teachersSpec as $i => $t) {
        $teacherId = $nextTeacherId++;
        $teacher = Teacher::create([
            'id' => $teacherId,
            'fingerprint_id' => $teacherId,
            'schoolID' => $school->schoolID,
            'first_name' => $t['first'],
            'last_name' => $t['last'],
            'gender' => $t['gender'],
            'employee_number' => $t['emp'],
            'phone_number' => $t['phone'],
            'email' => strtolower($t['emp']) . '@transport.demo',
            'position' => $i === 0 ? 'Academic Master' : 'Teacher',
            'status' => 'Active',
            'date_hired' => '2024-01-15',
        ]);
        User::create([
            'name' => $t['emp'],
            'email' => strtolower($t['emp']) . '@transport.demo',
            'password' => Hash::make('teacher123'),
            'user_type' => 'Teacher',
        ]);
        $teachers[] = $teacher;
    }

    // Classes + subclasses (secondary forms useful for bus routes later)
    $classDefs = [
        ['name' => 'FORM ONE', 'streams' => ['A', 'B']],
        ['name' => 'FORM TWO', 'streams' => ['A']],
        ['name' => 'FORM THREE', 'streams' => ['A']],
    ];
    $subclasses = [];
    $classIndex = 0;
    foreach ($classDefs as $cdef) {
        $class = ClassModel::create([
            'schoolID' => $school->schoolID,
            'teacherID' => $teachers[$classIndex % count($teachers)]->id,
            'class_name' => $cdef['name'],
            'description' => $cdef['name'] . ' for Transport demo',
            'status' => 'Active',
            'has_subclasses' => 1,
        ]);
        foreach ($cdef['streams'] as $si => $stream) {
            $sub = Subclass::create([
                'classID' => $class->classID,
                'teacherID' => $teachers[($classIndex + $si) % count($teachers)]->id,
                'subclass_name' => $cdef['name'] . ' ' . $stream,
                'stream_code' => $stream,
                'status' => 'Active',
            ]);
            $subclasses[] = ['class' => $class, 'subclass' => $sub];
        }
        $classIndex++;
    }

    // Parents + students + enrollments
    $firstNamesBoys = ['Baraka', 'Daniel', 'Eric', 'Frank', 'Hassan', 'Ibrahim', 'Joseph', 'Kelvin'];
    $firstNamesGirls = ['Amina', 'Blessing', 'Christina', 'Diana', 'Fatuma', 'Grace', 'Hawa', 'Irene'];
    $lastNames = ['Mushi', 'Ngugi', 'Okello', 'Pemba', 'Qassim', 'Rashidi', 'Sanga', 'Tembo'];

    // studentID is not auto-increment; pick a high free range
    $maxStudentId = (int) (DB::table('students')->max('studentID') ?? 900000);
    $nextStudentId = max($maxStudentId + 1, 910000);

    $studentCount = 0;
    $parentCount = 0;
    foreach ($subclasses as $idx => $pair) {
        $class = $pair['class'];
        $subclass = $pair['subclass'];
        for ($n = 1; $n <= 6; $n++) {
            $isGirl = ($n % 2 === 0);
            $first = $isGirl
                ? $firstNamesGirls[($idx + $n) % count($firstNamesGirls)]
                : $firstNamesBoys[($idx + $n) % count($firstNamesBoys)];
            $last = $lastNames[($idx * 3 + $n) % count($lastNames)];

            $parent = ParentModel::create([
                'schoolID' => $school->schoolID,
                'first_name' => 'Parent' . ($parentCount + 1),
                'last_name' => $last,
                'gender' => $isGirl ? 'Female' : 'Male',
                'occupation' => 'Business',
                'phone' => '25572' . str_pad((string) ($suffix % 100000 + $parentCount), 7, '0', STR_PAD_LEFT),
                'email' => 'parent' . $reg . ($parentCount + 1) . '@transport.demo',
                'address' => 'Stop ' . (($idx % 4) + 1) . ', Route Demo Area',
            ]);
            $parentCount++;

            $admission = 'ADM' . $suffix . str_pad((string) ($studentCount + 1), 3, '0', STR_PAD_LEFT);
            $student = Student::create([
                'studentID' => $nextStudentId++,
                'schoolID' => $school->schoolID,
                'subclassID' => $subclass->subclassID,
                'parentID' => $parent->parentID,
                'first_name' => $first,
                'last_name' => $last,
                'gender' => $isGirl ? 'Female' : 'Male',
                'date_of_birth' => sprintf('2011-%02d-%02d', (($n % 12) + 1), (($n % 27) + 1)),
                'nationality' => 'Tanzanian',
                'admission_number' => $admission,
                'fingerprint_id' => $nextStudentId - 1,
                'admission_date' => '2026-01-15',
                'address' => $parent->address,
                'status' => 'Active',
                'registration_status' => 'Completed',
            ]);

            StudentEnrollment::create([
                'studentID' => $student->studentID,
                'schoolID' => $school->schoolID,
                'academic_yearID' => $year->academic_yearID,
                'classID' => $class->classID,
                'subclassID' => $subclass->subclassID,
                'roll_number' => $n,
                'status' => 'Active',
                'promotion_status' => 'Pending',
                'joined_date' => '2026-01-15',
                'enrolled_by_name' => 'Transport Demo Seeder',
            ]);
            $studentCount++;
        }
    }

    DB::commit();

    $summary = [
        'schoolID' => $school->schoolID,
        'school_name' => $school->school_name,
        'registration_number' => $reg,
        'admin_username' => $reg,
        'admin_password' => $adminPassword,
        'environment' => 'Demo',
        'school_type' => 'Secondary',
        'academic_yearID' => $year->academic_yearID,
        'year_name' => $year->year_name,
        'termID' => $term->termID,
        'teachers' => count($teachers),
        'classes' => count($classDefs),
        'subclasses' => count($subclasses),
        'parents' => $parentCount,
        'students' => $studentCount,
        'teacher_logins' => array_map(fn ($t) => [
            'username' => $t->employee_number,
            'password' => 'teacher123',
            'name' => trim($t->first_name . ' ' . $t->last_name),
        ], $teachers),
    ];

    $outPath = __DIR__ . '/transport_demo_school.json';
    file_put_contents($outPath, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    out('=== TRANSPORT DEMO SCHOOL CREATED ===');
    out('schoolID=' . $summary['schoolID']);
    out('school_name=' . $summary['school_name']);
    out('admin_username=' . $summary['admin_username']);
    out('admin_password=' . $summary['admin_password']);
    out('academic_year=' . $summary['year_name'] . ' (ID ' . $summary['academic_yearID'] . ')');
    out('term=Term 1 (ID ' . $summary['termID'] . ')');
    out('teachers=' . $summary['teachers'] . ' classes=' . $summary['classes'] . ' subclasses=' . $summary['subclasses']);
    out('parents=' . $summary['parents'] . ' students=' . $summary['students']);
    out('teacher_password=teacher123');
    foreach ($summary['teacher_logins'] as $tl) {
        out('  teacher ' . $tl['name'] . ' -> ' . $tl['username']);
    }
    out('summary_file=' . $outPath);
} catch (Throwable $e) {
    DB::rollBack();
    out('FAILED: ' . $e->getMessage());
    out($e->getFile() . ':' . $e->getLine());
    exit(1);
}
