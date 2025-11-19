<x-guest-layout>
    <!-- Left Side (Form) -->
    <div class="col-md-7 d-flex flex-column justify-content-center align-items-center left-panel">
        <h3 class="welcome-text mb-4">Welcome to UNIPeer, where dreams come true and future flies ever higher</h3>
        <div class="login-box text-center bg-white p-4 rounded-4 shadow-lg mb-2">
            <div class="profile-circle mx-auto">
                <img src="images/logo.png" alt="Profile Icon" class="img-fluid">
            </div>

            <form method="POST" action="{{ route('register') }}" class="mt-4">
                @csrf
                <div class="mb-3">
                    <!-- Student ID -->
                    <!-- <x-input-label for="student_id" :value="__('Student ID')" /> -->
                    <x-text-input id="student_id" class="form-control form-control-lg" type="text" name="student_id" :value="old('student_id')" placeholder="Student ID" required autofocus />

                </div>
                <div class="mb-3">
                    <!-- Email Address -->
                    <!-- <x-input-label for="email" :value="__('Email')" /> -->
                    <x-text-input id="email" class="form-control form-control-lg" type="email" name="email" :value="old('email')" placeholder="Email" required autofocus />

                </div>
                <div class="mb-3">
                    <!-- Password -->
                    <!-- <x-input-label for="password" :value="__('Password')" /> -->
                    <x-text-input id="password" class="form-control form-control-lg"
                        type="password"
                        name="password"
                        placeholder="Password"
                        required autocomplete="current-password" />
                </div>
                <div class="mb-3">
                    <!-- Confirm Password -->
                    <!-- <x-input-label for="password_confirmation" :value="__('Confirm Password')" /> -->
                    <x-text-input id="password_confirmation" class="form-control form-control-lg"
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm Password"
                        required autocomplete="new-password" />
                </div>
                <x-input-error :messages="$errors->get('student_id')" class="mt-2 text-black" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-black" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-black" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                <x-primary-button class="btn btn-lg btn-signup w-100 mb-2">
                    {{ __('Register') }}
                </x-primary-button>
            </form>

        </div>
    </div>
</x-guest-layout>