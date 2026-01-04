<ul class="nav flex-column p-2">
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <span class="material-icons me-2">dashboard</span> <span class="nav-text">Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
            <span class="material-icons me-2">people</span> <span class="nav-text">User Management</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->is('admin/subjects*') ? 'active' : '' }}">
            <span class="material-icons me-2">book</span> <span class="nav-text">Subject Management</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.tutor-applications.index') }}" class="nav-link {{ request()->is('admin/tutor-applications*') ? 'active' : '' }}">
            <span class="material-icons me-2">person_add</span> <span class="nav-text">Tutor Application</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.tutoring-requests.index') }}" class="nav-link {{ request()->is('admin/tutoring-requests*') ? 'active' : '' }}">
            <span class="material-icons me-2">school</span> <span class="nav-text">Tutoring Requests</span>
        </a>
    </li>

    <li class="nav-item mt-auto">
        <a href="#"
            class="nav-link text-danger d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Logout"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <span class="material-icons me-2">logout</span>
            <span class="nav-text">Logout</span>
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
            @csrf
        </form>
    </li>
</ul>