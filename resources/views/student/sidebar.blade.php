<div class="text-center mb-4">
    <h4 class="fw-bold">🎓 Student Panel</h4>
</div>

<a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">🏠
    Dashboard</a>
<a href="{{ route('student.subjects') }}" class="{{ request()->routeIs('student.subjects') ? 'active' : '' }}">📚 My
    Subjects</a>
<a href="{{ route('student.marks') }}" class="{{ request()->routeIs('student.marks') ? 'active' : '' }}">🧾 My Marks</a>
<a href="{{ route('student.attendance') }}" class="{{ request()->routeIs('student.attendance') ? 'active' : '' }}">📅 My
    Attendance</a>
<a href="{{ route('student.exams') }}" class="{{ request()->routeIs('student.exams') ? 'active' : '' }}">🧠 My Exams</a>
<a href="{{ route('student.timetable') }}" class="{{ request()->routeIs('student.timetable') ? 'active' : '' }}">🗓️
    Class Timetable</a>
<a href="{{ route('student.profile') }}" class="{{ request()->routeIs('student.profile') ? 'active' : '' }}"><i
        class="bi bi-person-circle me-2"></i> My Profile</a>

<hr class="text-white">