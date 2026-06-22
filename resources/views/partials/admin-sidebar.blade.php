@php
    $user = auth()->user();
    $role = $user?->role?->slug;

    $adminActive = fn (string|array $patterns) => request()->routeIs(...(array) $patterns) ? 'active' : '';
    $adminOpen = fn (array $patterns) => request()->routeIs(...$patterns) ? 'open' : '';

    $parentStudent = null;

    if ($role === 'parent' && $user) {
        $parent = \App\Models\SchoolParent::where('user_id', $user->id)->first();

        if ($parent) {
            $studentId = \Illuminate\Support\Facades\DB::table('student_parent')
                ->where('parent_id', $parent->id)
                ->value('student_id');

            if ($studentId) {
                $parentStudent = \App\Models\Student::find($studentId);
            }
        }
    }
@endphp

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <a href="{{ route($user->dashboardRoute()) }}" class="brand-link">
            <span class="brand-logo">
                <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda Group of School Logo">
            </span>
            <span class="brand-text">
                <strong>Rakhshinda Group<br>of School</strong>
                <small>Management System</small>
            </span>
        </a>
    </div>

    <div class="sidebar-menu-wrap">
        <nav class="sidebar-menu">
            @if($role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $adminActive('admin.dashboard') }}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.branches.index') }}" class="sidebar-link {{ $adminActive('admin.branches.*') }}">
                    <i class="bi bi-building"></i>
                    <span>Branches / Campuses</span>
                </a>

                <div class="sidebar-group {{ $adminOpen(['admin.students.*', 'admin.parents.*', 'admin.teachers.*', 'admin.admissions.*']) }}">
                    <button class="sidebar-dropdown" type="button">
                        <span><i class="bi bi-people"></i>People</span>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                    </button>
                    <div class="sidebar-submenu">
                        <a href="{{ route('admin.admissions.index') }}" class="sidebar-sublink">Admissions</a>
                        <a href="{{ route('admin.students.index') }}" class="sidebar-sublink">Students</a>
                        <a href="{{ route('admin.parents.index') }}" class="sidebar-sublink">Families</a>
                        <a href="{{ route('admin.teachers.index') }}" class="sidebar-sublink">Staff</a>
                        <a href="{{ route('admin.students.import.index') }}" class="sidebar-sublink">Bulk Import</a>
                        <a href="{{ route('admin.students.photos.import.index') }}" class="sidebar-sublink">Photo Import</a>
                    </div>
                </div>

                <div class="sidebar-group {{ $adminOpen(['admin.classes.*', 'admin.sections.*', 'admin.subjects.*', 'admin.attendance.*', 'admin.exams.*', 'admin.marks.*', 'admin.results.*', 'admin.timetable.*']) }}">
                    <button class="sidebar-dropdown" type="button">
                        <span><i class="bi bi-journal-bookmark"></i>Academics</span>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                    </button>
                    <div class="sidebar-submenu">
                        <a href="{{ route('admin.classes.index') }}" class="sidebar-sublink">Classes</a>
                        <a href="{{ route('admin.sections.index') }}" class="sidebar-sublink">Sections</a>
                        <a href="{{ route('admin.subjects.index') }}" class="sidebar-sublink">Subjects</a>
                        <a href="{{ route('admin.attendance.index') }}" class="sidebar-sublink">Attendance</a>
                        <a href="{{ route('admin.attendance.report') }}" class="sidebar-sublink">Attendance Report</a>
                        <a href="{{ route('admin.exams.index') }}" class="sidebar-sublink">Exam Management</a>
                        <a href="{{ route('admin.marks.index') }}" class="sidebar-sublink">Marks Entry</a>
                        <a href="{{ route('admin.results.index') }}" class="sidebar-sublink">Results</a>
                        <a href="{{ route('admin.timetable.index') }}" class="sidebar-sublink">Timetable</a>
                    </div>
                </div>

                <div class="sidebar-group {{ $adminOpen(['admin.fees.*', 'admin.reports.*']) }}">
                    <button class="sidebar-dropdown" type="button">
                        <span><i class="bi bi-cash-stack"></i>Finance & Reports</span>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                    </button>
                    <div class="sidebar-submenu">
                        <a href="{{ route('admin.fees.index') }}" class="sidebar-sublink">Fee Management</a>
                        <a href="{{ route('admin.fees.generate.index') }}" class="sidebar-sublink">Monthly Fee Generation</a>
                        <a href="{{ route('admin.fees.index') }}" class="sidebar-sublink">Individual Transactions</a>
                        <a href="{{ route('admin.parents.index') }}" class="sidebar-sublink">Family Transactions</a>
                        <a href="{{ route('admin.fee-managers.index') }}" class="sidebar-sublink">Fee Managers</a>
                        <a href="{{ route('admin.reports.fees') }}" class="sidebar-sublink">Ledger</a>
                        <a href="{{ route('admin.reports.index') }}" class="sidebar-sublink">Reports</a>
                    </div>
                </div>

                <a href="{{ route('admin.notices.index') }}" class="sidebar-link {{ $adminActive('admin.notices.*') }}">
                    <i class="bi bi-megaphone"></i>
                    <span>Communication</span>
                </a>

                <a href="{{ route('admin.leaves.index') }}" class="sidebar-link {{ $adminActive('admin.leaves.*') }}">
                    <i class="bi bi-calendar2-week"></i>
                    <span>Leave Requests</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ $adminActive('admin.settings.*') }}">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            @elseif($role === 'teacher')
                <a href="{{ route('teacher.dashboard') }}" class="sidebar-link {{ $adminActive('teacher.dashboard') }}"><i class="bi bi-grid"></i><span>Dashboard</span></a>
                <a href="{{ route('teacher.classes') }}" class="sidebar-link {{ $adminActive('teacher.classes') }}"><i class="bi bi-building"></i><span>My Classes</span></a>
                <a href="{{ route('teacher.subjects') }}" class="sidebar-link {{ $adminActive('teacher.subjects') }}"><i class="bi bi-journal-bookmark"></i><span>My Subjects</span></a>
                <a href="{{ route('teacher.students') }}" class="sidebar-link {{ $adminActive('teacher.students') }}"><i class="bi bi-mortarboard"></i><span>Students</span></a>
                <a href="{{ route('teacher.attendance.index') }}" class="sidebar-link {{ $adminActive('teacher.attendance.*') }}"><i class="bi bi-calendar-check"></i><span>Attendance</span></a>
                <a href="{{ route('teacher.marks.index') }}" class="sidebar-link {{ $adminActive('teacher.marks.*') }}"><i class="bi bi-pencil-square"></i><span>Marks</span></a>
                <a href="{{ route('teacher.notices.index') }}" class="sidebar-link {{ $adminActive('teacher.notices.*') }}"><i class="bi bi-megaphone"></i><span>Notices</span></a>
                <a href="{{ route('teacher.leaves.index') }}" class="sidebar-link {{ $adminActive('teacher.leaves.*') }}"><i class="bi bi-calendar2-week"></i><span>Leave Requests</span></a>
            @elseif($role === 'student')
                <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ $adminActive('student.dashboard') }}"><i class="bi bi-grid"></i><span>Dashboard</span></a>
                <a href="{{ route('student.profile') }}" class="sidebar-link {{ $adminActive('student.profile') }}"><i class="bi bi-person-badge"></i><span>My Profile</span></a>
                <a href="{{ route('student.attendance') }}" class="sidebar-link {{ $adminActive('student.attendance') }}"><i class="bi bi-calendar-check"></i><span>Attendance</span></a>
                <a href="{{ route('student.marks') }}" class="sidebar-link {{ $adminActive('student.marks') }}"><i class="bi bi-award"></i><span>Marks</span></a>
                <a href="{{ route('student.fees') }}" class="sidebar-link {{ $adminActive('student.fees') }}"><i class="bi bi-cash-coin"></i><span>Fees</span></a>
                <a href="{{ route('student.notices') }}" class="sidebar-link {{ $adminActive('student.notices') }}"><i class="bi bi-megaphone"></i><span>Notices</span></a>
                <a href="{{ route('student.leaves.index') }}" class="sidebar-link {{ $adminActive('student.leaves.*') }}"><i class="bi bi-calendar2-week"></i><span>Leave Requests</span></a>
            @elseif($role === 'parent')
    <a href="{{ route('parent.dashboard') }}" class="sidebar-link {{ $adminActive('parent.dashboard') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('parent.dashboard') }}" class="sidebar-link">
        <i class="bi bi-person-badge"></i>
        <span>Profile</span>
    </a>

    @if($parentStudent)
        <a href="{{ route('parent.child.attendance', $parentStudent->id) }}" class="sidebar-link {{ $adminActive('parent.child.attendance') }}">
            <i class="bi bi-calendar-check"></i>
            <span>Attendance</span>
        </a>

        <a href="{{ route('parent.child.fees', $parentStudent->id) }}" class="sidebar-link {{ $adminActive('parent.child.fees') }}">
            <i class="bi bi-cash-coin"></i>
            <span>Fees</span>
        </a>

        <a href="{{ route('parent.child.result', $parentStudent->id) }}" class="sidebar-link {{ $adminActive('parent.child.result') }}">
            <i class="bi bi-award"></i>
            <span>Result</span>
        </a>
    @endif

    <a href="{{ route('parent.notices') }}" class="sidebar-link {{ $adminActive('parent.notices') }}">
        <i class="bi bi-megaphone"></i>
        <span>Notices</span>
    </a>

    <a href="{{ route('parent.leaves.create') }}" class="sidebar-link {{ $adminActive('parent.leaves.create') }}">
        <i class="bi bi-plus-square"></i>
        <span>Submit Leave</span>
    </a>

    <a href="{{ route('parent.leaves.index') }}" class="sidebar-link {{ $adminActive('parent.leaves.*') }}">
        <i class="bi bi-calendar2-week"></i>
        <span>Leave Requests</span>
    </a>
@endif

            <form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
                @csrf
                <button type="submit" class="sidebar-link logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>
</aside>
