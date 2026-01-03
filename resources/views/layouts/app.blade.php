<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Dashboard')</title>

    <!-- Custom CSS (Bootstrap/Icons included) -->
    <link rel="stylesheet" href="{{ asset('css/panel_styles.css') }}">
    @stack('styles')
</head>

<body class="loading bg-light">

    <!-- ===== NAVBAR ===== -->
    <header class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
        <div class="container-fluid d-flex align-items-center justify-content-between">

            <!-- Brand + Left Sidebar Toggle -->
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-primary p-1 d-flex align-items-center justify-content-center"
                    id="sidebarToggle" aria-label="Toggle left sidebar">
                    <span class="material-icons">menu</span>
                </button>

                <a class="navbar-brand d-flex align-items-center ms-2" href="/index">
                    <span class="material-icons me-1">school</span>
                    <span class="logo-text">UNIPeer</span>
                </a>
            </div>

            <!-- Right actions -->
            <div class="navbar-actions d-flex align-items-center gap-3">

                {{-- Home Button (Role-aware) --}}
                @php
                $role = session('active_role', 'learner');

                $dashboardRoute = match ($role) {
                'admin' => 'admin.dashboard',
                'tutor' => 'tutor.dashboard',
                default => 'learner.dashboard',
                };
                @endphp

                <a href="{{ route($dashboardRoute) }}"
                    class="btn btn-outline-primary notif-btn d-flex align-items-center justify-content-center {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}"
                    title="Home"
                    data-bs-toggle="tooltip"
                    data-bs-placement="bottom">
                    <span class="material-icons">home</span>
                </a>


                <!-- Notifications -->
                <div class="dropdown">
                    <button class="btn btn-outline-primary notif-btn d-flex align-items-center justify-content-center {{ request()->routeIs('notifications*') ? 'active' : '' }}"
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
                <button class="btn btn-outline-primary notif-btn p-1 d-flex align-items-center justify-content-center"
                    id="rightSidebarToggle" aria-label="Toggle right sidebar">
                    <span class="material-icons">calendar_today</span>
                </button>

                {{-- Role Switcher --}}
                @php
                $activeRole = session('active_role', 'learner');
                $roles = auth()->user()->roles->pluck('name'); // ['learner','tutor','admin']
                @endphp

                @if($roles->count() > 1)
                <div class="dropdown">
                    <button class="btn btn-outline-primary d-flex align-items-center gap-1"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="font-size: 14px;">
                        <span class="material-icons" style="font-size:18px;">swap_horiz</span>
                        Acting as:
                        <strong class="text-capitalize">{{ $activeRole }}</strong>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li class="dropdown-header text-muted" style="font-size: 12px;">
                            Switch Role
                        </li>

                        @foreach($roles as $role)
                        <li>
                            <form method="POST" action="{{ route('switch.role') }}">
                                @csrf
                                <input type="hidden" name="role" value="{{ $role }}">

                                <button type="submit"
                                    class="dropdown-item d-flex align-items-center {{ $activeRole === $role ? 'active fw-semibold' : '' }}">
                                    <span class="material-icons me-2 text-primary" style="font-size:18px;">
                                        {{ $role === 'admin' ? 'admin_panel_settings' : ($role === 'tutor' ? 'school' : 'person') }}
                                    </span>
                                    <span class="text-capitalize">{{ $role }}</span>

                                    @if($activeRole === $role)
                                    <span class="ms-auto text-success material-icons" style="font-size:18px;">check</span>
                                    @endif
                                </button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif


                <!-- Avatar -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary rounded-circle avatar-btn d-flex align-items-center justify-content-center"
                        id="avatarDropdown" data-bs-toggle="dropdown" style="width: 38px; height: 38px;">
                        <img src="{{ asset('images/9.png') }}" class="rounded-circle" style="width:32px; height:32px;">
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                        <li><a class="dropdown-item d-flex align-items-center" href="#"><span class="material-icons me-2 text-primary">person</span>Profile</a></li>
                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('settings.account') }}"><span class="material-icons me-2 text-success">settings</span>Settings</a></li>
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

        @unless (request()->is('settings*'))
        <!-- LEFT SIDEBAR -->
        <nav id="sidebar" class="sidebar bg-light border-end shadow-sm collapsed">

            <div class="sidebar-header p-3 border-bottom">
                <h6 class="mb-0 text-uppercase text-muted">
                    {{ ucfirst(session('active_role', 'learner')) }} Panel
                </h6>
            </div>

            {{-- Role-based sidebar --}}
            @includeIf('layouts.partials.sidebar.' . session('active_role'))
        </nav>
        @endunless

        {{-- PROFILE PAGES --}}
        @if(request()->is('settings*'))
        <div class="container-fluid px-2 py-5 mb-5">
            <div class="row">
                <!-- PROFILE SIDEBAR -->
                <div class="col-3 mb-3 mb-md-0">
                    @yield('sidebar')
                </div>

                <!-- PROFILE MAIN CONTENT -->
                <div class="col-lg-8 col-md-8">
                    @yield('content')
                </div>
            </div>
        </div>
        @endif

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        @unless (request()->is('settings*'))
        <!-- MAIN CONTENT AREA for pages other than settings -->
        <main class="dashboard-content flex-grow-1 p-4 mt-1">
            @yield('content')
        </main>
        @endunless

        <!-- RIGHT SIDEBAR -->
        <aside id="rightSidebar" class="right-sidebar bg-white border-start shadow-sm collapsed">
            <div class="p-3">
                <h6 class="text-uppercase text-muted mb-2">Calendar</h6>
                <div class="card calendar-card p-2 mb-3 shadow-sm rounded">
                    <div id="calendar" class="calendar-container"></div>
                </div>

                <hr class="my-3">

                <h6 class="text-uppercase text-muted mb-2">Upcoming Sessions</h6>

                <div id="upcomingSessionsData" class="d-none" data-sessions='@json($jsSessions)'></div>

                <ul class="list-group upcoming-sessions">

                    @forelse ($upcomingSessions as $session)
                    <li class="list-group-item d-flex justify-content-between align-items-center">

                        <span>
                            {{ $session->subject->name }}

                            <small class="text-muted d-block">
                                @if ($session->tutor_id === auth()->id())
                                With {{ $session->learner->profile->full_name ?? 'Learner' }}
                                @else
                                With {{ $session->tutor->profile->full_name ?? 'Tutor' }}
                                @endif
                            </small>
                        </span>

                        <span class="badge bg-primary">
                            {{ $session->start_at->format('d M') }}
                        </span>

                    </li>
                    @empty
                    <li class="list-group-item text-muted text-center">
                        No upcoming sessions
                    </li>
                    @endforelse

                </ul>
            </div>
        </aside>

    </div>

    <!-- JS -->
     @stack('scripts')
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/panel.js') }}"></script>

</body>

</html>