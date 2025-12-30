<ul class="nav flex-column p-2">
    <li class="nav-item">
        <a href="{{ route('tutor.dashboard') }}" class="nav-link {{ request()->is('tutor/dashboard') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Dashboard">
            <span class="material-icons me-2">dashboard</span> <span class="nav-text">Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="#" class="nav-link d-flex align-items-center">
            <span class="material-icons me-2">book</span> <span class="nav-text">My Subjects</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('tutor.availability.index') }}" class="nav-link {{ request()->is('tutor/availability') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Availability">
            <span class="material-icons me-2">event_available</span> <span class="nav-text">My Availability</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('tutor.session-requests.index') }}" class="nav-link {{ request()->is('tutor/session-requests*') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Session Requests">
            <span class="material-icons me-2">schedule</span> <span class="nav-text">Session Requests</span>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('tutor.sessions.index') }}" class="nav-link {{ request()->is('tutor/my-sessions*') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip"
            data-bs-placement="right" title="My Sessions">
            <span class="material-icons me-2">event</span> <span class="nav-text">My Sessions</span>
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