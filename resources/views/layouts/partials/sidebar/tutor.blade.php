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
                    <a href="{{ route('tutor.myRequests') }}" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="My Request">
                        <span class="material-icons me-2">how_to_vote</span> <span class="nav-text">My Request</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tutor.mySessions') }}" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="My Sessions">
                        <span class="material-icons me-2">auto_stories</span> <span class="nav-text">My Sessions</span>
                    </a>
                </li>

    <li class="nav-item">
        <a href="{{ route('learner.tutorApplication') }}" class="nav-link {{ request()->is('learner/tutor-application') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="Become a Tutor">
            <span class="material-icons me-2">people</span> <span class="nav-text">Become a Tutor</span>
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