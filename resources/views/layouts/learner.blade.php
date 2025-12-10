<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Learner Panel')</title>

    <!-- Custom CSS (Bootstrap/Icons included) -->
    <link rel="stylesheet" href="{{ asset('css/panel_styles.css') }}">
    @stack('styles')
</head>

<body class="loading">

    <!-- ===== NAVBAR ===== -->
    <header class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
        <div class="container-fluid d-flex align-items-center justify-content-between">

            <!-- Brand + Left Sidebar Toggle -->
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-primary p-1 d-flex align-items-center justify-content-center"
                    id="sidebarToggle" aria-label="Toggle left sidebar">
                    <span class="material-icons">menu</span>
                </button>

                <a class="navbar-brand d-flex align-items-center ms-2" href="#">
                    <span class="material-icons me-1">school</span>
                    <span class="logo-text">UNIPeer</span>
                </a>
            </div>

            <!-- Right actions -->
            <div class="navbar-actions d-flex align-items-center gap-3">

                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-outline-primary notif-btn d-flex align-items-center justify-content-center"
                        id="notifDropdown" data-bs-toggle="dropdown">

                        <span class="material-icons">notifications</span>

                        @if($unreadCount > 0)
                        <span class="badge">{{ $unreadCount }}</span>
                        @endif

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0 notif-dropdown">

                        <li class="dropdown-header fw-bold text-primary px-3 pt-3 pb-2 d-flex justify-content-between align-items-center">
                            <span>Notifications</span>

                            @if($unreadCount > 0)
                            <a href="{{ route('notifications.readAll') }}"
                                class="text-primary fw-normal"
                                style="font-size: 13px;">
                                Mark all as read
                            </a>
                            @endif
                        </li>

                        <li>
                            <hr class="dropdown-divider m-0">
                        </li>

                        @forelse ($notifications as $noti)

                        <li class="{{ $noti->pivot->read_at ? 'notif-read' : 'notif-unread' }}">
                            <a href="{{ route('notifications.read', $noti->id) }}" class="dropdown-item d-flex align-items-start py-3">

                                {{-- Icon --}}
                                <span class="material-icons {{ $noti->icon_data['color'] }} me-3" style="font-size:22px;">
                                    {{ $noti->icon_data['icon'] }}
                                </span>

                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark">
                                        {{ $noti->title }}
                                    </div>

                                    <small class="text-muted text-wrap">
                                        {{ $noti->body }}
                                    </small>

                                    <br>
                                    <small class="text-muted">
                                        {{ $noti->pivot->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider m-0">
                        </li>

                        @empty

                        <li>
                            <div class="dropdown-item py-3 text-center text-muted">
                                No notifications
                            </div>
                        </li>

                        <li>
                            <hr class="dropdown-divider m-0">
                        </li>
                        @endforelse

                        <li>
                            <a class="dropdown-item text-center text-primary fw-semibold py-2"
                                href="{{ route('notifications.index') }}">
                                View All
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Right Sidebar Toggle -->
                <button class="btn btn-outline-primary p-1 d-flex align-items-center justify-content-center"
                    id="rightSidebarToggle" aria-label="Toggle right sidebar">
                    <span class="material-icons">calendar_today</span>
                </button>

                <!-- Avatar -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary rounded-circle avatar-btn d-flex align-items-center justify-content-center"
                        id="avatarDropdown" data-bs-toggle="dropdown" style="width: 38px; height: 38px;">
                        <img src="{{ asset('images/9.png') }}" class="rounded-circle" style="width:32px; height:32px;">
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                        <li><a class="dropdown-item d-flex align-items-center" href="#"><span class="material-icons me-2 text-primary">person</span>Profile</a></li>
                        <li><a class="dropdown-item d-flex align-items-center" href="#"><span class="material-icons me-2 text-success">settings</span>Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item d-flex align-items-center text-danger">
                                    <span class="material-icons me-2">logout</span>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </header>

    <!-- ===== MAIN WRAPPER ===== -->
    <div class="dashboard d-flex">

        @if (!request()->is('notifications'))
        <!-- LEFT SIDEBAR -->
        <nav id="sidebar" class="sidebar bg-light border-end shadow-sm collapsed">
            <div class="sidebar-header p-3 border-bottom">
                <h6 class="mb-0 text-uppercase text-muted">Navigation</h6>
            </div>

            <ul class="nav flex-column p-2">
                <li class="nav-item">
                    <a href="{{ route('learner.dashboard') }}" class="nav-link {{ request()->is('learner/dashboard') ? 'active' : '' }} d-flex align-items-center" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="Dashboard">
                        <span class="material-icons me-2">dashboard</span> <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="tooltip"
                        data-bs-placement="right" title="My Subjects">
                        <span class="material-icons me-2">book</span> <span class="nav-text">My Subjects</span>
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
        </nav>
        @endif

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- MAIN CONTENT AREA -->
        <main class="dashboard-content flex-grow-1 p-4 mt-1">
            @yield('content')
        </main>

        <!-- RIGHT SIDEBAR -->
        <aside id="rightSidebar" class="right-sidebar bg-white border-start shadow-sm collapsed">
            <div class="p-3">
                <h6 class="text-uppercase text-muted mb-2">Calendar</h6>
                <div class="card calendar-card p-2 mb-3 shadow-sm rounded">
                    <div id="calendar" class="calendar-container"></div>
                </div>

                <hr class="my-3">

                <h6 class="text-uppercase text-muted mb-2">Upcoming Sessions</h6>
                <ul class="list-group upcoming-sessions">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Technical Math 2</span>
                        <span class="badge bg-primary">2025-11-10</span>
                    </li>
                </ul>
            </div>
        </aside>

    </div>

    <!-- JS -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/panel.js') }}"></script>
    @stack('scripts')

</body>

</html>