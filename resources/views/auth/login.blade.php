<x-guest-layout>
    <div class="ka-login-card">
        <div class="ka-login-mobile-brand">
            <x-application-logo class="ka-login-mobile-logo" />
            <span>KA-AGRI FARM</span>
        </div>

        <div class="ka-login-heading">
            <p>WELCOME BACK</p>
            <h1>Sign in to your workspace</h1>
            <span>Enter your account details to continue.</span>
        </div>

        <x-auth-session-status class="ka-auth-session" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="ka-login-form">
            @csrf

            <div class="ka-login-field">
                <label for="email">Email address</label>
                <div class="ka-login-input-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="m4 7 8 6 8-6"/>
                    </svg>
                    <input id="email" type="email" name="email"
                        value="{{ old('email', $rememberedEmail ?? '') }}" required autofocus
                        autocomplete="username" placeholder="name@example.com">
                </div>
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div class="ka-login-field">
                <label for="password">Password</label>
                <div class="ka-login-input-wrap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <rect x="4" y="10" width="16" height="11" rx="3"/>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                    </svg>
                    <input id="password" type="password" name="password" required
                        autocomplete="current-password" placeholder="Enter your password">

                    <button type="button" id="togglePassword" class="ka-password-toggle"
                        aria-label="Show password" title="Show password">
                        <svg id="eyeOpenIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" aria-hidden="true">
                            <path d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eyeClosedIcon" class="hidden" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.25 0 9.75 7 9.75 7a16 16 0 0 1-3.1 3.9M6.2 6.2C3.7 8 2.25 12 2.25 12s3.5 7 9.75 7c1.3 0 2.5-.3 3.5-.8"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div class="ka-login-options">
                <label for="remember_me" class="ka-login-remember">
                    <input id="remember_me" type="checkbox" name="remember" value="1"
                        @if (!empty($rememberedEmail)) checked @endif>
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="ka-login-submit">
                <span>Sign in</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeOpenIcon = document.getElementById('eyeOpenIcon');
            const eyeClosedIcon = document.getElementById('eyeClosedIcon');

            if (passwordInput && toggleButton) {
                toggleButton.addEventListener('click', function() {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    eyeOpenIcon.classList.toggle('hidden', !isPassword);
                    eyeClosedIcon.classList.toggle('hidden', isPassword);
                    toggleButton.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                });
            }
        });
    </script>
</x-guest-layout>
