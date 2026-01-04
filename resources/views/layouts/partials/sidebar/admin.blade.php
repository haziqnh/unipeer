<ul class="nav flex-column p-2">
    <li class="nav-item">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Dashboard">
            <span class="material-icons me-2">dashboard</span> <span class="nav-text">Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="User Management">
            <span class="material-icons me-2">people</span> <span class="nav-text">User Management</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->is('admin/subjects*') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Subject Management">
            <span class="material-icons me-2">book</span> <span class="nav-text">Subject Management</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.tutor-applications.index') }}" class="nav-link {{ request()->is('admin/tutor-applications*') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Tutor Application">
            <span class="material-icons me-2">person_add</span> <span class="nav-text">Tutor Application</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.tutoring-requests.index') }}" class="nav-link {{ request()->is('admin/tutoring-requests*') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Tutoring Requests">
            <span class="material-icons me-2">school</span> <span class="nav-text">Tutoring Requests</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.matches.index') }}" class="nav-link {{ request()->is('admin/matches*') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Matches">
            <span class="material-icons me-2">link</span> <span class="nav-text">Matches</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('admin.sessions.index') }}" class="nav-link {{ request()->is('admin/sessions*') ? 'active' : '' }} d-flex align-items-center"
            data-bs-toggle="tooltip"
            data-bs-placement="right"
            title="Sessions">
            <span class="material-icons me-2">event</span> <span class="nav-text">Sessions</span>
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