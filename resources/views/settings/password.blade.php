@extends('layouts.app')

@section('title', 'Password Settings')

@section('sidebar')
@include('settings.partials.sidebar')
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <h5 class="mb-4">Password Settings</h5>

        <form method="POST" action="{{ route('settings.password.update') }}">
            @csrf
            @method('PUT')

            <!-- Current Password -->
            <div class="mb-3">
                <label class="form-label">Current Password <span class="text-danger">*</span></label>
                <input type="password" name="current_password" class="form-control" required>
            </div>

            <!-- New Password -->
            <div class="mb-3">
                <label class="form-label">New Password <span class="text-danger">*</span></label>
                <input type="password" name="password" id="password" class="form-control" required>
                
                <!-- Strength meter bar -->
                <div class="mt-2">
                    <div id="strength-bar" class="w-100 rounded" style="height: 6px; background: #e9ecef;"></div>
                </div>

                <!-- Strength text -->
                <small id="strength-text" class="text-muted"></small>
            </div>

            <!-- Confirm New Password -->
            <div class="mb-3">
                <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                <small id="match-text" class="small"></small>
            </div>

            <button class="btn btn-primary">Update Password</button>
        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');
    const bar = document.getElementById('strength-bar');
    const text = document.getElementById('strength-text');
    const matchText = document.getElementById('match-text');

    // Password strength meter
    passwordInput.addEventListener('input', function () {
        const val = passwordInput.value;
        let strength = 0;

        if (val.length >= 8) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;

        switch (strength) {
            case 0:
                bar.style.width = "0%";
                bar.style.background = "#e9ecef";
                text.textContent = "";
                break;
            case 1:
                bar.style.width = "25%";
                bar.style.background = "#dc3545";
                text.textContent = "Very Weak";
                text.className = "text-danger small";
                break;
            case 2:
                bar.style.width = "50%";
                bar.style.background = "#fd7e14";
                text.textContent = "Weak";
                text.className = "text-warning small";
                break;
            case 3:
                bar.style.width = "75%";
                bar.style.background = "#ffc107";
                text.textContent = "Medium";
                text.className = "text-primary small";
                break;
            case 4:
                bar.style.width = "100%";
                bar.style.background = "#28a745";
                text.textContent = "Strong";
                text.className = "text-success small";
                break;
        }

        checkMatch();
    });

    // Confirm password match
    confirmInput.addEventListener('input', checkMatch);

    function checkMatch() {
        const passVal = passwordInput.value;
        const confirmVal = confirmInput.value;

        if (!confirmVal) {
            matchText.textContent = '';
            return;
        }

        if (passVal === confirmVal) {
            matchText.textContent = "Passwords match";
            matchText.className = "text-success small";
        } else {
            matchText.textContent = "Passwords do not match";
            matchText.className = "text-danger small";
        }
    }
</script>
@endpush
