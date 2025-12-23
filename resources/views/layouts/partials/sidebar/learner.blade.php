<ul class="nav flex-column p-2">
    <li class="nav-item">
        <a href="{{ route('learner.dashboard') }}" class="nav-link {{ request()->is('learner/dashboard') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip"
            data-bs-placement="right" title="Dashboard">
            <span class="material-icons me-2">dashboard</span> <span class="nav-text">Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
                    <a href="{{ route('learner.findTutor') }}" class="nav-link {{ request()->is('learner/find-tutor') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="Find a Tutor">
                        <span class="material-icons me-2">person_add_alt</span> <span class="nav-text">Find a Tutor</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('learner.myRequests') }}" class="nav-link {{ request()->is('learner/myRequests') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="My Requests">
                        <span class="material-icons me-2">how_to_vote</span> <span class="nav-text">My Request</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('learner.mySessions') }}" class="nav-link {{ request()->is('learner/my-sessions') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="My Sessions">
                        <span class="material-icons me-2">auto_stories</span> <span class="nav-text">My Sessions</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('learner.mySubjects') }}" class="nav-link {{ request()->is('learner/my-subjects') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="My Subjects">
                        <span class="material-icons me-2">book</span> <span class="nav-text">My Subjects</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('learner.tutorApplication') }}" class="nav-link {{ request()->is('learner/tutor-application') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="Become a Tutor">
                        <span class="material-icons me-2">people</span> <span class="nav-text">Become a Tutor</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('learner.feedback') }}" class="nav-link {{ request()->is('learner/feedback') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="right" title="Feedback & Rating">
                        <span class="material-icons me-2">rate_review</span> <span class="nav-text">Feedback & Rating</span>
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