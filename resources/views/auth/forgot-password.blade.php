<x-guest-layout>

    <div class="mb-6">

        <h2 class="text-lg font-bold" style="color: var(--ka-text);">
            Forgot Your Password?
        </h2>

        <p class="mt-2 text-sm leading-relaxed" style="color: var(--ka-muted);">
            No problem. Enter your registered email address below.
            We will send you a password reset link if your account
            is eligible for password recovery.
        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email Address')" />

            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center" style="background: var(--ka-green);">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>

    </form>

    <!-- Back to Login -->
    <div class="mt-6 border-t pt-5 text-center" style="border-color: var(--ka-border);">

        <a href="{{ route('login') }}" class="text-sm font-semibold hover:underline" style="color: var(--ka-green);">

            &larr; Back to Login

        </a>

    </div>

</x-guest-layout>
