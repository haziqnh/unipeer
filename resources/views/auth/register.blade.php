<x-guest-layout>
    <h4 class="text-center mb-3">Create Account</h4>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID</label>
            <div class="input-group">
                <span class="input-group-text bg-white @error('student_id') border-danger text-danger @enderror">
                    <span class="material-icons">badge</span>
                </span>
                <input type="text"
                    name="student_id"
                    id="student_id"
                    class="form-control @error('student_id') is-invalid @enderror"
                    value="{{ old('student_id') }}"
                    placeholder="52123456789" data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Student ID must be a number (6-20 digits)"
                    required
                    autofocus>
            </div>
            <x-input-error :messages="$errors->get('student_id')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white @error('email') border-danger text-danger @enderror">
                    <span class="material-icons">mail</span>
                </span>
                <input type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="example@student.com" data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Enter a valid email address"
                    required>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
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
                    title="Password must be at least 8 characters"
                    required
                    autocomplete="new-password">
                <span class="input-group-text bg-white password-toggle @error('password') border-danger @enderror"
                    style="cursor: pointer;"
                    data-toggle="password"
                    data-target="passwordInput">
                    <span class="material-icons">visibility_off</span>
                </span>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-group password-group">
                <span class="input-group-text bg-white @error('password_confirmation') border-danger text-danger @enderror">
                    <span class="material-icons">lock</span>
                </span>
                <input type="password"
                    name="password_confirmation"
                    id="confirmPasswordInput"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    placeholder="Re-enter your password" data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Re-enter your password"
                    required>
                <span class="input-group-text bg-white password-toggle @error('password_confirmation') border-danger @enderror"
                    style="cursor: pointer;"
                    data-toggle="password"
                    data-target="confirmPasswordInput">
                    <span class="material-icons">visibility_off</span>
                </span>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <button type="submit" class="btn btn-primary w-100 login-btn mt-2">
            {{ __('Register') }}
        </button>
    </form>

    <p class="text-center mt-3 small">
        Already have an account?
        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Login</a>
    </p>
</x-guest-layout>