<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID</label>
            <div class="input-group">
                <span class="input-group-text bg-white @error('student_id') border-danger text-danger @enderror">
                    <span class="material-icons">person</span>
                </span>
                <input type="text"
                    name="student_id"
                    id="student_id"
                    class="form-control @error('student_id') is-invalid @enderror"
                    value="{{ old('student_id') }}"
                    placeholder="52123456789" data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Enter your Student ID"
                    required
                    autofocus>
            </div>
            <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group password-group">
                <span class="input-group-text bg-white @error('password') border-danger text-danger @enderror">
                    <span class="material-icons">lock</span>
                </span>
                <input type="password"
                    name="password"
                    id="passwordInput"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Enter your password" data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Enter your password"
                    required
                    autocomplete="current-password">

                <span class="input-group-text bg-white password-toggle @error('password') border-danger @enderror"
                    style="cursor: pointer;"
                    data-toggle="password"
                    data-target="passwordInput">
                    <span class="material-icons">visibility_off</span>
                </span>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="d-flex justify-content-between mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>
            @if (Route::has('password.request'))
            <a href="#" class="text-primary small text-decoration-none">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-100 login-btn">
            {{ __('Log in') }}
        </button>
    </form>

    <p class="text-center mt-4 small">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-bold">Register</a>
    </p>
</x-guest-layout>