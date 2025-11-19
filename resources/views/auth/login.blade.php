<x-guest-layout>
    <!-- Left Side (Form) -->
    <div class="col-md-7 d-flex flex-column justify-content-center align-items-center left-panel">
        <h3 class="welcome-text mb-4">Welcome back, ready to kickstart your journey in learning?</h3>
        <div class="login-box text-center bg-white p-4 rounded-4 shadow-lg mb-2">
            <div class="profile-circle mx-auto">
                <img src="images/logo.png" alt="Profile Icon" class="img-fluid">
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-4">
                @csrf
                <div class="mb-3">
                    <!-- Student ID -->
                    <!-- <x-input-label for="student_id" :value="__('Student ID')" /> -->
                    <x-text-input id="student_id" class="form-control form-control-lg" type="text" name="student_id" :value="old('student_id')" placeholder="Student ID" required autofocus />
                    
                </div>
                <div class="mb-3">
                    <!-- Password -->
                    <!-- <x-input-label for="password" :value="__('Password')" /> -->
                    <x-text-input id="password" class="form-control form-control-lg"
                                    type="password"
                                    name="password"
                                    placeholder="Password"
                                    required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-black" />
                    <x-input-error :messages="$errors->get('student_id')" class="mt-2 text-black" />
                </div>
                <div class="mb-3 form-check text-start">
                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                    <label for="remember_me" class="form-check-label text-black">{{ __('Remember me') }}</label>
                </div>
                <x-primary-button class="btn btn-login btn-lg w-100 mb-2">
                    {{ __('Log in') }}
                </x-primary-button>
                <p style="color: #4b4b4b">or</p>
                        <button type="button" class="btn btn-register btn-lg w-100" onclick="window.location.href='/register'">Register</button>
            </form>

        </div>
    </div>
</x-guest-layout>