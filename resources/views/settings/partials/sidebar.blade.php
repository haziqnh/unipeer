<div class="card border-0 shadow-sm">
    <div class="card-body py-3">

        <h6 class="text-uppercase small text-muted mb-3">Settings</h6>

        <div class="list-group list-group-flush">
            @php
            $role = session('active_role', 'learner');

            $dashboardRoute = match ($role) {
            'admin' => 'admin.dashboard',
            'tutor' => 'tutor.dashboard',
            default => 'learner.dashboard',
            };
            @endphp

            <!-- Back to Dashboard -->
            <a href="{{ route($dashboardRoute) }}"
                class="list-group-item d-flex align-items-center gap-2 mb-3 back-dashboard-link"
                style="
        border-radius: 8px;
        background-color: #f8f9fa;
        border: 1px dashed #dee2e6;
        transition: all 0.2s ease;
   "
                onmouseover="this.style.backgroundColor='#eef1f4'"
                onmouseout="this.style.backgroundColor='#f8f9fa'">

                <i class="material-icons text-secondary" style="font-size:20px;">
                    arrow_back
                </i>

                <span class="fw-semibold text-dark">
                    Back to Dashboard
                </span>

                <span class="ms-auto material-icons text-muted" style="font-size:18px;">
                    dashboard
                </span>
            </a>


            <!-- My Profile -->
            <a href="{{ route('settings.account') }}"
                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between 
               {{ request()->routeIs('settings.account') ? 'active bg-primary text-white' : 'bg-transparent' }}"
                style="border-radius: 6px;">

                <div class="d-flex align-items-center gap-2">
                    <i class="material-icons {{ request()->routeIs('settings.account') ? 'text-white' : 'text-primary' }}">
                        person
                    </i>
                    <span>My Profile</span>
                </div>

                <!-- Chevron -->
                <i class="material-icons {{ request()->routeIs('settings.account') ? 'text-white' : 'text-muted' }}">
                    chevron_right
                </i>
            </a>

            <!-- Password Setting -->
            <a href="{{ route('settings.password') }}"
                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between 
               {{ request()->routeIs('settings.password') ? 'active bg-primary text-white' : 'bg-transparent' }}"
                style="border-radius: 6px;">

                <div class="d-flex align-items-center gap-2">
                    <i class="material-icons {{ request()->routeIs('settings.password') ? 'text-white' : 'text-primary' }}">
                        lock
                    </i>
                    <span>Password Setting</span>
                </div>

                <!-- Chevron -->
                <i class="material-icons {{ request()->routeIs('settings.password') ? 'text-white' : 'text-muted' }}">
                    chevron_right
                </i>
            </a>

        </div>

    </div>
</div>