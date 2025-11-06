<div class="text-center mb-4">
    <h4 class="fw-bold">🧑‍💼 Admin Panel</h4>
</div>

<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">🏠
    Dashboard</a>
<a href="{{ route('admin.teachers.index') }}" class="{{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">👨‍🏫
    Teachers</a>
<a href="{{ route('admin.classes.index') }}" class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">🏫
    Classes</a>
<a href="{{ route('admin.exams.index') }}" class="{{ request()->routeIs('admin.exams.*') ? 'active' : '' }}">🧾
    Exams</a>
<a href="{{ route('admin.timetable.index') }}" class="{{ request()->routeIs('admin.timetable.*') ? 'active' : '' }}">📅
    Timetable</a>
<a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">👤 My
    Profile</a>

<hr class="text-white">