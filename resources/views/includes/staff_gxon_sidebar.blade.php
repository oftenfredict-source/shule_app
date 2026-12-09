{{-- Staff (matron, patron, accountant, ...) GXON sidebar. Same shell as the teacher portal. --}}
@php
    $sessStaffID = Session::get('staffID');
    $sessSchoolID = Session::get('schoolID');
    $sessUserType = Session::get('user_type');

    $perm = (isset($staffPermissionsByCategory) && $staffPermissionsByCategory instanceof \Illuminate\Support\Collection)
        ? $staffPermissionsByCategory
        : collect();
    if ($perm->isEmpty() && $sessStaffID) {
        $navStaffRow = \App\Models\OtherStaff::find($sessStaffID);
        if ($navStaffRow && $navStaffRow->profession_id) {
            $perm = \App\Models\StaffPermission::where('profession_id', $navStaffRow->profession_id)
                ->get(['name', 'permission_category'])
                ->groupBy('permission_category');
        }
    }

    $hostelSvc = app(\App\Services\HostelSupervisorService::class);
    $isHostelStaff = $hostelSvc->isHostelStaff();

    $isStudentRequester = $sessStaffID && $sessSchoolID
        ? \Illuminate\Support\Facades\DB::table('student_permission_requesters')
            ->where('schoolID', $sessSchoolID)
            ->where('user_id', $sessStaffID)
            ->where('user_type', 'staff')
            ->where('is_active', true)
            ->exists()
        : false;
    $staffHasInventoryAccess = app(\App\Services\StoreAccessService::class)->currentUserHasStoreAccess((int) $sessSchoolID);
    $staffHasBlackBookAccess = app(\App\Services\BlackBookAccessService::class)->currentUserHasManageAccess((int) $sessSchoolID);

    $unreadSuggestions = 0;
    $unreadIncidents = 0;
    if ($sessStaffID && $sessSchoolID) {
        try {
            $unreadSuggestions = \App\Models\StaffFeedback::where('schoolID', $sessSchoolID)->where('staffID', $sessStaffID)
                ->where('type', 'suggestion')->where('is_read_by_staff', false)->count();
            $unreadIncidents = \App\Models\StaffFeedback::where('schoolID', $sessSchoolID)->where('staffID', $sessStaffID)
                ->where('type', 'incident')->where('is_read_by_staff', false)->count();
        } catch (\Throwable $e) {
        }
    }

    // Management links, shown only for the permission categories the staff profession was given.
    $mgmtMap = [
        'examination' => [['manageExamination', 'Examinations']],
        'subject' => [['manageSubjects', 'Subjects']],
        'subject_analysis' => [['admin.subject_analysis', 'Topic Analysis']],
        'classes' => [['manageClasses', 'Classes']],
        'result' => [['manageResults', 'Results']],
        'student_attendance' => [['manageAttendance', 'Student Attendance']],
        'teacher_attendance' => [['manageTeacherStaffAttendance', 'Teacher and Staff Attendance']],
        'attendance' => [['manageAttendance', 'Student Attendance'], ['manageTeacherStaffAttendance', 'Teacher and Staff Attendance']],
        'student' => [['manage_student', 'Students'], ['admin.pending_students.index', 'Pending Registrations']],
        'parent' => [['manage_parents', 'Parents']],
        'timetable' => [['timeTable', 'Timetable']],
        'fees' => [['manage_fees', 'Fees Structure'], ['view_payments', 'Payments']],
        'accommodation' => [['manage_accomodation', 'Accommodation']],
        'library' => [['manage_library', 'Library']],
        'calendar' => [['admin.calendar', 'Calendar']],
        'fingerprint' => [['fingerprint_device_settings', 'Fingerprint']],
        'task' => [['taskManagement', 'Tasks']],
        'sms' => [['sms_notification', 'SMS Information']],
        'teacher' => [['manageTeachers', 'Teachers Management']],
        'staff' => [['manageTeachers', 'Staff Management']],
        'revenue' => [['manage_revenue', 'Revenue']],
        'expenses' => [['manage_expenses', 'Expenses']],
        'resources' => [['manage_incoming_resources', 'Resources']],
        'accountant' => [
            ['accountant.expenses.index', 'Accountant Module'], ['accountant.income.index', 'School Income'],
            ['accountant.budget.index', 'School Budget'], ['accountant.expense_categories.index', 'Expense Categories'],
            ['accountant.income_categories.index', 'Income Categories'], ['accountant.reports.index', 'Financial Reports'],
        ],
        'goal' => [['admin.goals.index', 'Goal Management']],
        'hr' => [['admin.hr.permission', 'HR Operations']],
        'school' => [['school', 'School']],
        'sponsor' => [['manage_sponsors', 'Sponsors Management']],
        'department' => [['sgpm.departments.index', 'Departments Management']],
        'student_id_card' => [['admin.student_id_cards', 'Student ID Card']],
        'teacher_duty' => [['admin.teacher_duties', 'Teacher Duty']],
        'feedback' => [['admin.suggestions', 'Feedback Management']],
        'staff_feedback' => [['admin.staff.suggestions', 'Staff Feedback']],
        'performance' => [['admin.performance', 'Performance Management']],
        'printing_unit' => [['admin.printing_unit', 'Printing Unit']],
        'school_visitors' => [['admin.school_visitors', 'School Visitors']],
        'scheme_of_work' => [['admin.schemeOfWork', 'Scheme of Work']],
        'lesson_plans' => [['admin.lessonPlans', 'Lesson Plans']],
        'academic_years' => [['admin.academicYears', 'Academic Years']],
    ];
    $mgmtItems = [];
    $seenRoutes = [];
    foreach ($mgmtMap as $category => $links) {
        if (!$perm->has($category)) { continue; }
        foreach ($links as [$routeName, $label]) {
            if (isset($seenRoutes[$routeName.'|'.$label]) || !\Illuminate\Support\Facades\Route::has($routeName)) { continue; }
            $seenRoutes[$routeName.'|'.$label] = true;
            $mgmtItems[] = [$routeName, $label];
        }
    }
    $mgmtOpen = false;
    foreach ($mgmtItems as [$r]) { if (request()->routeIs($r)) { $mgmtOpen = true; } }
    $feedbackOpen = request()->routeIs('staff.suggestions', 'staff.incidents');
    $hrOpen = request()->routeIs('staff.permissions', 'staff.leave', 'staff.payroll', 'admin.hr.permissions.pending_approvals');
    $kpiOpen = request()->routeIs('sgpm.tasks.index', 'sgpm.performance.staff');
@endphp

<ul class="menubar" id="teacherMenubar">
    <li class="menu-heading"><span class="menu-label">{{ __('teacher.nav.main') }}</span></li>
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('staffDashboard', 'hostel.dashboard') ? 'active' : '' }}"
           href="{{ $isHostelStaff ? route('hostel.dashboard') : route('staffDashboard') }}">
            <i class="fi fi-rr-apps"></i><span class="menu-label">{{ __('teacher.nav.dashboard') }}</span>
        </a>
    </li>
    @if(!empty($isHostelStaff))
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('hostel.reports') ? 'active' : '' }}" href="{{ route('hostel.reports') }}">
            <i class="fi fi-rr-clipboard-list-check"></i><span class="menu-label">My Hostel Report</span>
        </a>
    </li>
    @endif
    @if($isStudentRequester)
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('staff.student_permission*') ? 'active' : '' }}" href="{{ route('staff.student_permission') }}">
            <i class="fi fi-rr-user-add"></i><span class="menu-label">Student Permission</span>
        </a>
    </li>
    @endif
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('staff.store_requisitions*') ? 'active' : '' }}" href="{{ route('staff.store_requisitions') }}">
            <i class="fi fi-rr-clipboard"></i><span class="menu-label">{{ __('teacher.nav.requisitions') }}</span>
        </a>
    </li>
    @if($staffHasInventoryAccess && $sessUserType === 'Staff')
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('manage_store') ? 'active' : '' }}" href="{{ route('manage_store') }}">
            <i class="fi fi-rr-box"></i><span class="menu-label">{{ __('teacher.nav.inventory') }}</span>
        </a>
    </li>
    @endif
    @if($staffHasBlackBookAccess && $sessUserType === 'Staff')
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('manage_black_book') ? 'active' : '' }}" href="{{ route('manage_black_book') }}">
            <i class="fi fi-rr-book"></i><span class="menu-label">{{ __('teacher.nav.black_book') }}</span>
        </a>
    </li>
    @endif

    <li class="menu-item menu-arrow {{ $feedbackOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $feedbackOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-comment"></i><span class="menu-label">Suggestions &amp; Incidents</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('staff.suggestions') ? 'active' : '' }}" href="{{ route('staff.suggestions') }}">
                    <span class="menu-label">Suggestions</span>
                    @if($unreadSuggestions > 0)<span class="badge sx-menu-badge">{{ $unreadSuggestions }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('staff.incidents') ? 'active' : '' }}" href="{{ route('staff.incidents') }}">
                    <span class="menu-label">Incidents</span>
                    @if($unreadIncidents > 0)<span class="badge sx-menu-badge">{{ $unreadIncidents }}</span>@endif
                </a>
            </li>
        </ul>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('teacher.nav.hr_goals') }}</span></li>
    @unless($isHostelStaff)
    <li class="menu-item menu-arrow {{ $hrOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $hrOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-briefcase"></i><span class="menu-label">HR Requests</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('staff.permissions') ? 'active' : '' }}" href="{{ route('staff.permissions') }}"><span class="menu-label">Permission</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.hr.permissions.pending_approvals') ? 'active' : '' }}" href="{{ route('admin.hr.permissions.pending_approvals') }}"><span class="menu-label">Permission Approvals</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('staff.leave') ? 'active' : '' }}" href="{{ route('staff.leave') }}"><span class="menu-label">Leave</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('staff.payroll') ? 'active' : '' }}" href="{{ route('staff.payroll') }}"><span class="menu-label">Payroll</span></a></li>
        </ul>
    </li>
    @endunless
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('member.goals.myTasks') ? 'active' : '' }}" href="{{ route('member.goals.myTasks') }}">
            <i class="fi fi-rr-list-check"></i><span class="menu-label">My Assigned Tasks</span>
        </a>
    </li>
    <li class="menu-item menu-arrow {{ $kpiOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $kpiOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-star"></i><span class="menu-label">My Tasks &amp; KPIs</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('sgpm.tasks.index') ? 'active' : '' }}" href="{{ route('sgpm.tasks.index') }}"><span class="menu-label">My Tasks</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('sgpm.performance.staff') ? 'active' : '' }}" href="{{ route('sgpm.performance.staff') }}"><span class="menu-label">My Scorecard</span></a></li>
        </ul>
    </li>

    @if(count($mgmtItems) > 0 && !$isHostelStaff)
    <li class="menu-heading"><span class="menu-label">{{ __('teacher.nav.admin') }}</span></li>
    <li class="menu-item menu-arrow {{ $mgmtOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $mgmtOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-settings"></i><span class="menu-label">{{ __('teacher.nav.management') }}</span>
        </a>
        <ul class="menu-inner">
            @foreach($mgmtItems as [$routeName, $label])
                <li class="menu-item"><a class="menu-link {{ request()->routeIs($routeName) ? 'active' : '' }}" href="{{ route($routeName) }}"><span class="menu-label">{{ $label }}</span></a></li>
            @endforeach
        </ul>
    </li>
    @endif

    <li class="menu-heading"><span class="menu-label">{{ __('teacher.nav.account') }}</span></li>
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('staff.profile') ? 'active' : '' }}" href="{{ route('staff.profile') }}">
            <i class="fi fi-rr-user"></i><span class="menu-label">{{ __('teacher.nav.profile') }}</span>
        </a>
    </li>
    <li class="menu-item">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="menu-link w-100 border-0 bg-transparent text-start">
                <i class="fi fi-sr-exit"></i><span class="menu-label">{{ __('teacher.nav.logout') }}</span>
            </button>
        </form>
    </li>
</ul>
