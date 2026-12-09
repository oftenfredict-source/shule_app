{{-- Admin GXON sidebar menu (ported from includes/Admin_nav.blade.php, layout only) --}}
@php
    $admSessSchoolID = Session::get('schoolID');

    // ---- Academic Management: unread notes / past papers badges ----
    $navNoteBell = \App\Models\SubjectNote::unreadAdminCounts((int) $admSessSchoolID);
    $navUnreadNotes = (int) ($navNoteBell['note'] ?? 0);
    $navUnreadPastPapers = (int) ($navNoteBell['past_paper'] ?? 0);
    $navAcademicMaterialCount = $navUnreadNotes + $navUnreadPastPapers;

    // ---- Student Identity Card: active classes ----
    $navClasses = $admSessSchoolID
        ? \App\Models\ClassModel::where('schoolID', $admSessSchoolID)->where('status', 'Active')->orderBy('class_name', 'asc')->get()
        : collect();

    // ---- Services: learning portal flag ----
    $admStudentPortalEnabled = \App\Models\School::where('schoolID', $admSessSchoolID)->value('student_portal_enabled');

    // ---- HR Operations: permission badges ----
    $permCount = 0;
    $parentPermissionNoticeCount = 0;
    if ($admSessSchoolID && \Illuminate\Support\Facades\Schema::hasTable('permission_approval_chains') && \Illuminate\Support\Facades\Schema::hasTable('permission_requests')) {
        $permCount = \App\Models\PermissionRequest::where('schoolID', $admSessSchoolID)
            ->where('status', 'pending')
            ->where(function ($q) {
                $q->where('current_approval_order', 0)
                    ->orWhere('current_approval_order', '>', function ($sub) {
                        $sub->selectRaw('COALESCE(MAX(approval_order), 0)')
                            ->from('permission_approval_chains')
                            ->whereColumn('permission_approval_chains.schoolID', 'permission_requests.schoolID')
                            ->whereColumn('permission_approval_chains.permission_type', 'permission_requests.requester_type');
                    });
            })->count();
    }
    if ($admSessSchoolID && \Illuminate\Support\Facades\Schema::hasTable('student_permissions')) {
        try {
            $parentPermissionNoticeCount = \Illuminate\Support\Facades\DB::table('student_permissions')
                ->where('schoolID', $admSessSchoolID)
                ->where('requester_type', 'parent')
                ->where('status', 'pending')
                ->count();
        } catch (\Throwable $e) {
            $parentPermissionNoticeCount = 0;
        }
    }
    $hrPermissionNoticeCount = $permCount + $parentPermissionNoticeCount;

    // ---- Duties Book: pending (Sent) reports ----
    $pendingDutyReports = \App\Models\DailyDutyReport::where('schoolID', $admSessSchoolID)
        ->where('status', 'Sent')
        ->count();

    // ---- Reports & Analytics: unread feedback ----
    $unreadSuggestions = 0;
    $unreadIncidents = 0;
    $unreadStaffSuggestions = 0;
    $unreadStaffIncidents = 0;
    if ($admSessSchoolID) {
        $unreadSuggestions = \App\Models\TeacherFeedback::where('schoolID', $admSessSchoolID)
            ->where('type', 'suggestion')->where('is_read_by_admin', false)->count();
        $unreadIncidents = \App\Models\TeacherFeedback::where('schoolID', $admSessSchoolID)
            ->where('type', 'incident')->where('is_read_by_admin', false)->count();
        $unreadStaffSuggestions = \App\Models\StaffFeedback::where('schoolID', $admSessSchoolID)
            ->where('type', 'suggestion')->where('is_read_by_admin', false)->count();
        $unreadStaffIncidents = \App\Models\StaffFeedback::where('schoolID', $admSessSchoolID)
            ->where('type', 'incident')->where('is_read_by_admin', false)->count();
    }

    // ---- Accountant Module: pending expenses ----
    $navPendingExpenses = $admSessSchoolID
        ? \App\Models\Expense::where('schoolID', $admSessSchoolID)->where('status', 'Pending')->count()
        : 0;

    // ---- Open state per group ----
    $admUserOpen = request()->routeIs(['school', 'manageTeachers', 'manage_student', 'admin.pending_students.*', 'manage_parents', 'manage_sponsors', 'admin.school_visitors']);
    $admAcademicOpen = $navAcademicMaterialCount > 0 || request()->routeIs([
        'manageClasses', 'school.online_admission.*', 'manageSubjects', 'admin.notes*', 'admin.past_papers*', 'home_packages.release*', 'manage_fees',
        'view_payments', 'manage_library', 'manageResults', 'admin.add_results', 'admin.subject_analysis',
        'manageExamination', 'character_assessment',
    ]);
    $admBlackBookOpen = request()->routeIs(['black_book.report_student', 'manage_black_book']);
    $admAttendanceOpen = request()->routeIs(['manageAttendance', 'manageTeacherStaffAttendance']);
    $admIdCardOpen = request()->routeIs(['admin.student_id_cards', 'admin.teacher_id_cards', 'admin.staff_id_cards', 'admin.teacher_id_cards_page', 'admin.staff_id_cards_page']);
    $admStaffIdCardOpen = request()->routeIs(['admin.teacher_id_cards', 'admin.staff_id_cards', 'admin.teacher_id_cards_page', 'admin.staff_id_cards_page']);
    $admPlanningOpen = request()->routeIs(['timeTable', 'admin.calendar', 'admin.schemeOfWork', 'admin.lessonPlans', 'admin.logbook', 'admin.academicYears']);
    $admServicesOpen = request()->routeIs(['taskManagement', 'fingerprint_device_settings', 'manage_accomodation', 'admin.hostel.reports', 'admin.hostel.sick_reports', 'admin.transport.*', 'sms_notification', 'student_portal.materials', 'admin.printing_unit']);
    $admInventoryOpen = request()->routeIs(['manage_store']);
    $admResourcesOpen = request()->routeIs(['manage_incoming_resources', 'manage_outgoing_resources']);
    $admHrOpen = request()->routeIs(['admin.hr.permission', 'admin.hr.permissions.pending_approvals']);
    $admDutiesOpen = request()->routeIs(['admin.teacher_duties', 'admin.teacher_duties.report']);
    $admReportsOpen = request()->routeIs(['admin.suggestions', 'admin.incidents', 'admin.staff.suggestions', 'admin.staff.incidents', 'admin.performance']);
    $admAccountantOpen = request()->routeIs(['accountant.*']);
    $admGoalsOpen = request()->routeIs(['admin.goals.*']);
    $admBoardOpen = request()->routeIs(['admin.school_board.*']);
    $admDeptOpen = request()->routeIs(['sgpm.departments.*']);
    $admSystemOpen = request()->routeIs(['admin.system.*']);
    $admOpenTickets = 0;
    if ($admSessSchoolID && \Illuminate\Support\Facades\Schema::hasTable('school_support_tickets')) {
        $admOpenTickets = \App\Models\SchoolSupportTicket::where('schoolID', $admSessSchoolID)
            ->whereIn('status', ['open', 'in_progress', 'waiting'])
            ->count();
    }
@endphp

<ul class="menubar" id="adminMenubar">
    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.main') }}</span></li>
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('AdminDashboard') ? 'active' : '' }}" href="{{ route('AdminDashboard') }}">
            <i class="fi fi-rr-apps"></i><span class="menu-label">{{ __('admin.nav.dashboard') }}</span>
        </a>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.management') }}</span></li>

    {{-- User Management --}}
    <li class="menu-item menu-arrow {{ $admUserOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admUserOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-users"></i><span class="menu-label">{{ __('admin.nav.user_management') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('school') ? 'active' : '' }}" href="{{ route('school') }}"><span class="menu-label">{{ __('admin.nav.school') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageTeachers') ? 'active' : '' }}" href="{{ route('manageTeachers') }}"><span class="menu-label">{{ __('admin.nav.teachers_staff') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_student') ? 'active' : '' }}" href="{{ route('manage_student') }}"><span class="menu-label">{{ __('admin.nav.students') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.pending_students.*') ? 'active' : '' }}" href="{{ route('admin.pending_students.index') }}"><span class="menu-label">{{ __('admin.nav.pending_registrations') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_parents') ? 'active' : '' }}" href="{{ route('manage_parents') }}"><span class="menu-label">{{ __('admin.nav.parents_guardians') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_sponsors') ? 'active' : '' }}" href="{{ route('manage_sponsors') }}"><span class="menu-label">{{ __('admin.nav.sponsors') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_visitors') ? 'active' : '' }}" href="{{ route('admin.school_visitors') }}"><span class="menu-label">{{ __('admin.nav.school_visitors') }}</span></a></li>
        </ul>
    </li>

    {{-- Academic Management --}}
    <li class="menu-item menu-arrow {{ $admAcademicOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admAcademicOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-graduation-cap"></i><span class="menu-label">{{ __('admin.nav.academic_management') }}</span>
            @if($navAcademicMaterialCount > 0)
                <span class="badge sx-menu-badge" id="navAcademicMaterialBadge">{{ $navAcademicMaterialCount }}</span>
            @endif
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageClasses') ? 'active' : '' }}" href="{{ route('manageClasses') }}"><span class="menu-label">{{ __('admin.nav.classes') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('school.online_admission.*') ? 'active' : '' }}" href="{{ route('school.online_admission.index') }}"><span class="menu-label">{{ __('admin.nav.online_admission') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageSubjects') ? 'active' : '' }}" href="{{ route('manageSubjects') }}"><span class="menu-label">{{ __('admin.nav.subjects') }}</span></a></li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.notes*') ? 'active' : '' }}" href="{{ route('admin.notes') }}">
                    <span class="menu-label">{{ __('admin.nav.notes') }}</span>
                    @if($navUnreadNotes > 0)<span class="badge sx-menu-badge" id="navNotesCountBadge">{{ $navUnreadNotes }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.past_papers*') ? 'active' : '' }}" href="{{ route('admin.past_papers') }}">
                    <span class="menu-label">{{ __('admin.nav.past_papers') }}</span>
                    @if($navUnreadPastPapers > 0)<span class="badge sx-menu-badge" id="navPastPapersCountBadge">{{ $navUnreadPastPapers }}</span>@endif
                </a>
            </li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('home_packages.release*') ? 'active' : '' }}" href="{{ route('home_packages.release') }}"><span class="menu-label">{{ __('admin.nav.home_package') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_fees') ? 'active' : '' }}" href="{{ route('manage_fees') }}"><span class="menu-label">{{ __('admin.nav.fees_structure') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('view_payments') ? 'active' : '' }}" href="{{ route('view_payments') }}"><span class="menu-label">{{ __('admin.nav.payments') }}</span></a></li>
            <li class="menu-item"><a class="menu-link" href="{{ route('manage_fees') }}" onclick="setTimeout(() => { $('#openAgreementModalBtn_Exp').click() }, 500);"><span class="menu-label">{{ __('admin.nav.fee_agreements') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_library') ? 'active' : '' }}" href="{{ route('manage_library') }}"><span class="menu-label">{{ __('admin.nav.library') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageResults') ? 'active' : '' }}" href="{{ route('manageResults') }}"><span class="menu-label">{{ __('admin.nav.results') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.add_results') ? 'active' : '' }}" href="{{ route('admin.add_results') }}"><span class="menu-label">{{ __('admin.nav.add_results') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.subject_analysis') ? 'active' : '' }}" href="{{ route('admin.subject_analysis') }}"><span class="menu-label">{{ __('admin.nav.topic_analysis') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageExamination') ? 'active' : '' }}" href="{{ route('manageExamination') }}"><span class="menu-label">{{ __('admin.nav.examinations') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('character_assessment') ? 'active' : '' }}" href="{{ route('character_assessment') }}"><span class="menu-label">{{ __('admin.nav.character_assessment') }}</span></a></li>
        </ul>
    </li>

    {{-- Black Book --}}
    <li class="menu-item menu-arrow {{ $admBlackBookOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admBlackBookOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-book"></i><span class="menu-label">{{ __('admin.nav.black_book') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('black_book.report_student') ? 'active' : '' }}" href="{{ route('black_book.report_student') }}"><span class="menu-label">{{ __('admin.nav.report_student') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_black_book') ? 'active' : '' }}" href="{{ route('manage_black_book') }}"><span class="menu-label">{{ __('admin.nav.black_book_details') }}</span></a></li>
        </ul>
    </li>

    {{-- Attendance --}}
    <li class="menu-item menu-arrow {{ $admAttendanceOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admAttendanceOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-calendar-check"></i><span class="menu-label">{{ __('admin.nav.attendance') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageAttendance') ? 'active' : '' }}" href="{{ route('manageAttendance') }}"><span class="menu-label">{{ __('admin.nav.student_attendance') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manageTeacherStaffAttendance') ? 'active' : '' }}" href="{{ route('manageTeacherStaffAttendance') }}"><span class="menu-label">{{ __('admin.nav.teacher_staff_attendance') }}</span></a></li>
        </ul>
    </li>

    {{-- Student Identity Card --}}
    <li class="menu-item menu-arrow {{ request()->routeIs(['admin.student_id_cards']) ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ request()->routeIs(['admin.student_id_cards']) ? 'open active' : '' }}">
            <i class="fi fi-rr-id-badge"></i><span class="menu-label">{{ __('admin.nav.student_id_card') }}</span>
        </a>
        <ul class="menu-inner">
            @if($navClasses->isEmpty())
                <li class="menu-item"><a class="menu-link text-muted small" href="#"><span class="menu-label">{{ __('admin.nav.no_classes') }}</span></a></li>
            @else
                @foreach($navClasses as $nc)
                    @php
                        $encryptedNavClassId = strtr(
                            \Illuminate\Support\Facades\Crypt::encryptString((string) $nc->classID),
                            ['+' => '-', '/' => '_']
                        );
                    @endphp
                    <li class="menu-item"><a class="menu-link" href="{{ route('admin.student_id_cards', $encryptedNavClassId) }}"><span class="menu-label">{{ $nc->class_name }}</span></a></li>
                @endforeach
            @endif
        </ul>
    </li>

    {{-- Teachers & Staff Identity Cards --}}
    <li class="menu-item menu-arrow {{ $admStaffIdCardOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admStaffIdCardOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-id-badge"></i><span class="menu-label">{{ __('admin.nav.staff_id_cards') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.teacher_id_cards') ? 'active' : '' }}" href="{{ route('admin.teacher_id_cards') }}"><span class="menu-label">{{ __('admin.nav.teacher_id_cards') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.staff_id_cards') ? 'active' : '' }}" href="{{ route('admin.staff_id_cards') }}"><span class="menu-label">{{ __('admin.nav.other_staff_id_cards') }}</span></a></li>
        </ul>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.operations') }}</span></li>

    {{-- Planning & Scheduling --}}
    <li class="menu-item menu-arrow {{ $admPlanningOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admPlanningOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-calendar"></i><span class="menu-label">{{ __('admin.nav.planning_scheduling') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('timeTable') ? 'active' : '' }}" href="{{ route('timeTable') }}"><span class="menu-label">{{ __('admin.nav.time_tables') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.calendar') ? 'active' : '' }}" href="{{ route('admin.calendar') }}"><span class="menu-label">{{ __('admin.nav.calendar') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.schemeOfWork') ? 'active' : '' }}" href="{{ route('admin.schemeOfWork') }}"><span class="menu-label">{{ __('admin.nav.scheme_of_work') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.lessonPlans') ? 'active' : '' }}" href="{{ route('admin.lessonPlans') }}"><span class="menu-label">{{ __('admin.nav.lesson_plans') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.logbook') ? 'active' : '' }}" href="{{ route('admin.logbook') }}"><span class="menu-label">{{ __('admin.nav.logbook') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.academicYears') ? 'active' : '' }}" href="{{ route('admin.academicYears') }}"><span class="menu-label">{{ __('admin.nav.academic_years') }}</span></a></li>
        </ul>
    </li>

    {{-- Services --}}
    <li class="menu-item menu-arrow {{ $admServicesOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admServicesOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-settings"></i><span class="menu-label">{{ __('admin.nav.services') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('taskManagement') ? 'active' : '' }}" href="{{ route('taskManagement') }}"><span class="menu-label">{{ __('admin.nav.tasks') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('fingerprint_device_settings') ? 'active' : '' }}" href="{{ route('fingerprint_device_settings') }}"><span class="menu-label">{{ __('admin.nav.fingerprint') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_accomodation') ? 'active' : '' }}" href="{{ route('manage_accomodation') }}"><span class="menu-label">{{ __('admin.nav.hostel') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs(['admin.hostel.reports', 'admin.hostel.sick_reports']) ? 'active' : '' }}" href="{{ route('admin.hostel.reports') }}"><span class="menu-label">{{ __('admin.nav.hostel_report') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.transport.setup') ? 'active' : '' }}" href="{{ route('admin.transport.setup') }}"><span class="menu-label">Transport Setup</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.transport.students*') ? 'active' : '' }}" href="{{ route('admin.transport.students') }}"><span class="menu-label">Transport Students</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.transport.boarding*') ? 'active' : '' }}" href="{{ route('admin.transport.boarding') }}"><span class="menu-label">Transport Boarding</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.transport.reports*') ? 'active' : '' }}" href="{{ route('admin.transport.reports') }}"><span class="menu-label">Transport Reports</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('sms_notification') ? 'active' : '' }}" href="{{ route('sms_notification') }}"><span class="menu-label">{{ __('admin.nav.sms_information') }}</span></a></li>
            @if($admStudentPortalEnabled)
                <li class="menu-item"><a class="menu-link {{ request()->routeIs('student_portal.materials') ? 'active' : '' }}" href="{{ route('student_portal.materials') }}"><span class="menu-label">{{ __('admin.nav.learning_portal') }}</span></a></li>
            @endif
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.printing_unit') ? 'active' : '' }}" href="{{ route('admin.printing_unit') }}"><span class="menu-label">{{ __('admin.nav.printing_unit') }}</span></a></li>
        </ul>
    </li>

    {{-- Inventory --}}
    <li class="menu-item menu-arrow {{ $admInventoryOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admInventoryOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-box"></i><span class="menu-label">{{ __('admin.nav.inventory') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link" href="{{ route('manage_store') }}"><span class="menu-label">{{ __('admin.nav.manage_store') }}</span></a></li>
            <li class="menu-item"><a class="menu-link" href="{{ route('manage_store', ['open' => 'requisitions']) }}"><span class="menu-label">{{ __('admin.nav.requisition_requests') }}</span></a></li>
        </ul>
    </li>

    {{-- School Resources --}}
    <li class="menu-item menu-arrow {{ $admResourcesOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admResourcesOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-apps-add"></i><span class="menu-label">{{ __('admin.nav.school_resources') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_incoming_resources') ? 'active' : '' }}" href="{{ route('manage_incoming_resources') }}"><span class="menu-label">{{ __('admin.nav.incoming_resources') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('manage_outgoing_resources') ? 'active' : '' }}" href="{{ route('manage_outgoing_resources') }}"><span class="menu-label">{{ __('admin.nav.outgoing_resources') }}</span></a></li>
        </ul>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.hr_reports') }}</span></li>

    {{-- HR Operations --}}
    <li class="menu-item menu-arrow {{ $admHrOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admHrOpen ? 'open active' : '' }}" title="{{ $hrPermissionNoticeCount > 0 ? $hrPermissionNoticeCount.' pending permission(s) — approve/reject to clear' : '' }}">
            <i class="fi fi-rr-briefcase"></i><span class="menu-label">{{ __('admin.nav.hr_operations') }}</span>
            @if($hrPermissionNoticeCount > 0)
                <span class="badge sx-menu-badge">{{ $hrPermissionNoticeCount }}</span>
            @endif
        </a>
        <ul class="menu-inner">
            {{-- Leave and Payroll intentionally omitted (commented out in Admin_nav) --}}
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.hr.permission') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('admin.hr.permission') ? route('admin.hr.permission') : '#' }}">
                    <span class="menu-label">{{ __('admin.nav.permission') }}</span>
                    @if($parentPermissionNoticeCount > 0)<span class="badge sx-menu-badge">{{ $parentPermissionNoticeCount }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.hr.permissions.pending_approvals') ? 'active' : '' }}" href="{{ route('admin.hr.permissions.pending_approvals') }}">
                    <span class="menu-label">{{ __('admin.nav.permission_approvals') }}</span>
                    @if($permCount > 0)<span class="badge sx-menu-badge">{{ $permCount }}</span>@endif
                </a>
            </li>
        </ul>
    </li>

    {{-- Duties Book --}}
    <li class="menu-item menu-arrow {{ $admDutiesOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admDutiesOpen ? 'open active' : '' }}" title="{{ $pendingDutyReports > 0 ? $pendingDutyReports.' duty report(s) waiting — open Teacher on Duties → View & Sign to clear' : '' }}">
            <i class="fi fi-rr-notebook"></i><span class="menu-label">{{ __('admin.nav.duties_book') }}</span>
            @if($pendingDutyReports > 0)
                <span class="badge sx-menu-badge">{{ $pendingDutyReports }}</span>
            @endif
        </a>
        <ul class="menu-inner">
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.teacher_duties') ? 'active' : '' }}" href="{{ route('admin.teacher_duties') }}">
                    <span class="menu-label">{{ __('admin.nav.teacher_on_duties') }}</span>
                    @if($pendingDutyReports > 0)<span class="badge sx-menu-badge">{{ $pendingDutyReports }}</span>@endif
                </a>
            </li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.teacher_duties.report') ? 'active' : '' }}" href="{{ route('admin.teacher_duties.report') }}"><span class="menu-label">{{ __('admin.nav.report') }}</span></a></li>
        </ul>
    </li>

    {{-- Reports & Analytics --}}
    <li class="menu-item menu-arrow {{ $admReportsOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admReportsOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-chart-histogram"></i><span class="menu-label">{{ __('admin.nav.reports_analytics') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.suggestions') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('admin.suggestions') ? route('admin.suggestions') : '#' }}">
                    <span class="menu-label">{{ __('admin.nav.suggestions') }}</span>
                    @if($unreadSuggestions > 0)<span class="badge sx-menu-badge">{{ $unreadSuggestions }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.incidents') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('admin.incidents') ? route('admin.incidents') : '#' }}">
                    <span class="menu-label">{{ __('admin.nav.incidents') }}</span>
                    @if($unreadIncidents > 0)<span class="badge sx-menu-badge">{{ $unreadIncidents }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.staff.suggestions') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('admin.staff.suggestions') ? route('admin.staff.suggestions') : '#' }}">
                    <span class="menu-label">{{ __('admin.nav.staff_suggestions') }}</span>
                    @if($unreadStaffSuggestions > 0)<span class="badge sx-menu-badge">{{ $unreadStaffSuggestions }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.staff.incidents') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('admin.staff.incidents') ? route('admin.staff.incidents') : '#' }}">
                    <span class="menu-label">{{ __('admin.nav.staff_incidents') }}</span>
                    @if($unreadStaffIncidents > 0)<span class="badge sx-menu-badge">{{ $unreadStaffIncidents }}</span>@endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.performance') ? 'active' : '' }}" href="{{ \Illuminate\Support\Facades\Route::has('admin.performance') ? route('admin.performance') : '#' }}">
                    <span class="menu-label">{{ __('admin.nav.performance') }}</span>
                </a>
            </li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.printing_unit') ? 'active' : '' }}" href="{{ route('admin.printing_unit') }}"><span class="menu-label">{{ __('admin.nav.printing_unit') }}</span></a></li>
        </ul>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.finance_governance') }}</span></li>

    {{-- Accountant Module --}}
    <li class="menu-item menu-arrow {{ $admAccountantOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admAccountantOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-calculator"></i><span class="menu-label">{{ __('admin.nav.accountant_module') }}</span>
            @if($navPendingExpenses > 0)
                <span class="badge sx-menu-badge">{{ $navPendingExpenses }}</span>
            @endif
        </a>
        <ul class="menu-inner">
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('accountant.expenses.*') ? 'active' : '' }}" href="{{ route('accountant.expenses.index') }}">
                    <span class="menu-label">{{ __('admin.nav.school_expenses') }}</span>
                    @if($navPendingExpenses > 0)<span class="badge sx-menu-badge">{{ $navPendingExpenses }}</span>@endif
                </a>
            </li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.income.*') ? 'active' : '' }}" href="{{ route('accountant.income.index') }}"><span class="menu-label">{{ __('admin.nav.school_income') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.budget.*') ? 'active' : '' }}" href="{{ route('accountant.budget.index') }}"><span class="menu-label">{{ __('admin.nav.school_budget') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.expense_categories.*') ? 'active' : '' }}" href="{{ route('accountant.expense_categories.index') }}"><span class="menu-label">{{ __('admin.nav.expense_categories') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.income_categories.*') ? 'active' : '' }}" href="{{ route('accountant.income_categories.index') }}"><span class="menu-label">{{ __('admin.nav.income_categories') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.reports.index') || request()->routeIs('accountant.reports.chart_data') || request()->routeIs('accountant.reports.export*') ? 'active' : '' }}" href="{{ route('accountant.reports.index') }}"><span class="menu-label">{{ __('admin.nav.financial_reports') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.reports.ledger*') ? 'active' : '' }}" href="{{ route('accountant.reports.ledger') }}"><span class="menu-label">{{ __('admin.nav.ledger_book') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('accountant.reports.profit_loss*') ? 'active' : '' }}" href="{{ route('accountant.reports.profit_loss') }}"><span class="menu-label">{{ __('admin.nav.profit_and_loss') }}</span></a></li>
        </ul>
    </li>

    {{-- Goal Management --}}
    <li class="menu-item menu-arrow {{ $admGoalsOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admGoalsOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-bullseye"></i><span class="menu-label">{{ __('admin.nav.goal_management') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.goals.create') ? 'active' : '' }}" href="{{ route('admin.goals.create') }}"><span class="menu-label">{{ __('admin.nav.create_goal') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.goals.index') ? 'active' : '' }}" href="{{ route('admin.goals.index') }}"><span class="menu-label">{{ __('admin.nav.goal_list') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.goals.reports') ? 'active' : '' }}" href="{{ route('admin.goals.reports') }}"><span class="menu-label">{{ __('admin.nav.goal_reports') }}</span></a></li>
        </ul>
    </li>

    {{-- School Board --}}
    <li class="menu-item menu-arrow {{ $admBoardOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admBoardOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-bank"></i><span class="menu-label">{{ __('admin.nav.school_board') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.dashboard') ? 'active' : '' }}" href="{{ route('admin.school_board.dashboard') }}"><span class="menu-label">{{ __('admin.nav.board_dashboard') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.members') ? 'active' : '' }}" href="{{ route('admin.school_board.members') }}"><span class="menu-label">{{ __('admin.nav.board_members') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.committees') ? 'active' : '' }}" href="{{ route('admin.school_board.committees') }}"><span class="menu-label">{{ __('admin.nav.committees') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.meetings') ? 'active' : '' }}" href="{{ route('admin.school_board.meetings') }}"><span class="menu-label">{{ __('admin.nav.meetings') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.minutes') ? 'active' : '' }}" href="{{ route('admin.school_board.minutes') }}"><span class="menu-label">{{ __('admin.nav.minutes') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.resolutions') ? 'active' : '' }}" href="{{ route('admin.school_board.resolutions') }}"><span class="menu-label">{{ __('admin.nav.resolutions') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.action_items') ? 'active' : '' }}" href="{{ route('admin.school_board.action_items') }}"><span class="menu-label">{{ __('admin.nav.action_items') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.documents') ? 'active' : '' }}" href="{{ route('admin.school_board.documents') }}"><span class="menu-label">{{ __('admin.nav.documents') }}</span></a></li>
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('admin.school_board.reports') ? 'active' : '' }}" href="{{ route('admin.school_board.reports') }}"><span class="menu-label">{{ __('admin.nav.reports') }}</span></a></li>
        </ul>
    </li>

    {{-- School Depertments (SGPM goal/objective/performance links are commented out in Admin_nav) --}}
    <li class="menu-item menu-arrow {{ $admDeptOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admDeptOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-sitemap"></i><span class="menu-label">{{ __('admin.nav.school_departments') }}</span>
        </a>
        <ul class="menu-inner">
            <li class="menu-item"><a class="menu-link {{ request()->routeIs('sgpm.departments.*') ? 'active' : '' }}" href="{{ route('sgpm.departments.index') }}"><span class="menu-label">{{ __('admin.nav.departments') }}</span></a></li>
        </ul>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.system') }}</span></li>
    <li class="menu-item menu-arrow {{ $admSystemOpen ? 'open' : '' }}">
        <a href="javascript:void(0);" class="menu-link {{ $admSystemOpen ? 'open active' : '' }}">
            <i class="fi fi-rr-settings-sliders"></i>
            <span class="menu-label">{{ __('admin.nav.system_settings') }}</span>
            @if($admOpenTickets > 0)
                <span class="badge sx-menu-badge">{{ $admOpenTickets }}</span>
            @endif
        </a>
        <ul class="menu-inner">
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.system.settings*') ? 'active' : '' }}" href="{{ route('admin.system.settings') }}">
                    <span class="menu-label">{{ __('admin.nav.system_setting') }}</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.system.logs*') ? 'active' : '' }}" href="{{ route('admin.system.logs') }}">
                    <span class="menu-label">{{ __('admin.nav.system_logs') }}</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.system.sessions*') ? 'active' : '' }}" href="{{ route('admin.system.sessions') }}">
                    <span class="menu-label">{{ __('admin.nav.user_sessions') }}</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.system.otp*') ? 'active' : '' }}" href="{{ route('admin.system.otp') }}">
                    <span class="menu-label">{{ __('admin.nav.otp_management') }}</span>
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.system.tickets*') ? 'active' : '' }}" href="{{ route('admin.system.tickets') }}">
                    <span class="menu-label">{{ __('admin.nav.support_tickets') }}</span>
                    @if($admOpenTickets > 0)
                        <span class="badge sx-menu-badge">{{ $admOpenTickets }}</span>
                    @endif
                </a>
            </li>
            <li class="menu-item">
                <a class="menu-link {{ request()->routeIs('admin.system.security') ? 'active' : '' }}" href="{{ route('admin.system.security') }}">
                    <span class="menu-label">{{ __('admin.nav.security_overview') }}</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="menu-heading"><span class="menu-label">{{ __('admin.nav.account') }}</span></li>
    <li class="menu-item">
        <a class="menu-link {{ request()->routeIs('admin.change_password') ? 'active' : '' }}" href="{{ route('admin.change_password') }}">
            <i class="fi fi-rr-lock"></i><span class="menu-label">{{ __('admin.change_password') }}</span>
        </a>
    </li>
    <li class="menu-item">
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="menu-link w-100 border-0 bg-transparent text-start">
                <i class="fi fi-sr-exit"></i><span class="menu-label">{{ __('admin.logout') }}</span>
            </button>
        </form>
    </li>
</ul>
