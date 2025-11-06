<div class="text-center mb-4">
    <h4 class="fw-bold">👨‍🏫 Teacher Panel</h4>
</div>

<a href="{{ route('teacher.dashboard') }}" class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">🏠
    Dashboard</a>
<a href="{{ route('teacher.subjects') }}" class="{{ request()->routeIs('teacher.subjects') ? 'active' : '' }}">📚
    Subjects</a>
<a href="{{ route('teacher.students') }}" class="{{ request()->routeIs('teacher.students') ? 'active' : '' }}">👩‍🎓
    Students</a>
<a href="{{ route('teacher.marks') }}" class="{{ request()->routeIs('teacher.marks') ? 'active' : '' }}">🧾 Marks</a>
<a href="{{ route('teacher.attendance') }}" class="{{ request()->routeIs('teacher.attendance') ? 'active' : '' }}">📅
    Attendance</a>
<a href="{{ route('teacher.timetable') }}" class="{{ request()->routeIs('teacher.timetable') ? 'active' : '' }}">🗓️ My
    Timetable</a>
<a href="{{ route('teacher.profile') }}" class="{{ request()->routeIs('teacher.profile') ? 'active' : '' }}">👤 My
    Profile</a>

<hr class="text-white">