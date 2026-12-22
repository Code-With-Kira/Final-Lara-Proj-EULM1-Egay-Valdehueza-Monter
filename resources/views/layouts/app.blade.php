
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $pageTitle = match (true) {
            request()->routeIs('dashboard') => 'Dashboard',
            request()->routeIs('users.*') => 'User Management',
            request()->routeIs('categories.*') => 'Categories',
            request()->routeIs('units.*') => 'Units',
            request()->routeIs('suppliers.*') => 'Suppliers',
            request()->routeIs('customers.*') => 'Customers',
            request()->routeIs('products.*') => 'Products',
            request()->routeIs('product-batches.*') => 'Product Batches',
            request()->routeIs('stock-movements.*') => 'Stock Movements',
            request()->routeIs('purchases.*') => 'Purchases',
            request()->routeIs('sales.*') => 'Sales',
            request()->routeIs('payments.*') => 'Payments',
            request()->routeIs('reports.*') => 'Reports & Analytics',
            request()->routeIs('inventory-alerts.*') => 'Inventory Alerts',
            request()->routeIs('profile.*') => 'Profile Settings',
            default => 'CaaKaAgriFarm',
        };
    @endphp

    <title>
        @yield('title', $pageTitle) | {{ config('app.name', 'CaaKaAgriFarm') }}
    </title>

    <script>
        if (localStorage.getItem('ka-theme') === 'dark') {
            document.documentElement.classList.add('ka-dark-theme');
        }
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="ka-navigation-progress" aria-hidden="true"></div>

    <div class="ka-shell" x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true', darkMode: localStorage.getItem('ka-theme') === 'dark' }"
        :class="{ 'ka-sidebar-collapsed': sidebarCollapsed, 'ka-dark': darkMode }"
        @keydown.escape.window="if (sidebarOpen) { sidebarOpen = false; $nextTick(() => $refs.mobileMenu.focus()) }">
        <script>
            if (document.documentElement.classList.contains('ka-dark-theme')) {
                document.currentScript.parentElement.classList.add('ka-dark');
            }
        </script>

        @include('layouts.navigation')

        <div class="ka-main">

            <header class="ka-topbar">
                <button
                    type="button"
                    class="ka-mobile-menu"
                    @click="sidebarOpen = !sidebarOpen"
                    x-ref="mobileMenu"
                    aria-label="Toggle navigation"
                    aria-controls="primary-sidebar"
                    :aria-expanded="sidebarOpen"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="ka-topbar-context">
                    <span class="ka-topbar-context-dot"></span>
                    <span>Operations active</span>
                </div>

                <a href="{{ route('inventory-alerts.index') }}"
                    class="ka-notification-button"
                    aria-label="View inventory alerts">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z"/>
                        <path d="M10 21h4"/>
                    </svg>
                </a>

                <div class="ka-settings-menu" x-data="{ open: false }"
                    @click.outside="open = false"
                    @keydown.escape.stop="open = false; $refs.settingsTrigger.focus()">
                    <button type="button" class="ka-topbar-user ka-profile-link"
                        x-ref="settingsTrigger"
                        @click="open = !open"
                        :aria-expanded="open"
                        aria-controls="account-settings-menu"
                        aria-label="Account settings for {{ auth()->user()->name }}">
                        <span class="ka-user-info">
                            <span class="ka-user-name">{{ auth()->user()->name }}</span>
                            <span class="ka-user-role">{{ ucfirst(auth()->user()->role) }}</span>
                        </span>
                        @if (auth()->user()->profile_photo_path)
                            <img
                                src="{{ Storage::disk('public')->url(auth()->user()->profile_photo_path) }}"
                                alt=""
                                class="ka-user-avatar"
                            >
                        @else
                            <span class="ka-user-avatar" aria-hidden="true">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif
                    </button>

                    <div id="account-settings-menu" class="ka-settings-dropdown"
                        x-cloak x-show="open" x-transition.origin.top.right
                        aria-label="Settings">
                        <div class="ka-settings-dropdown-heading">
                            <span>ACCOUNT SETTINGS</span>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>

                        <div class="ka-theme-setting">
                            <span class="ka-settings-label">Appearance</span>
                            <div class="ka-theme-options" role="group" aria-label="Color theme">
                                <button type="button" class="ka-theme-option"
                                    :class="{ 'is-selected': !darkMode }"
                                    :aria-pressed="!darkMode"
                                    @click="darkMode = false; localStorage.setItem('ka-theme', 'light')">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <circle cx="12" cy="12" r="4"/>
                                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
                                    </svg>
                                    <span>Light</span>
                                </button>
                                <button type="button" class="ka-theme-option"
                                    :class="{ 'is-selected': darkMode }"
                                    :aria-pressed="darkMode"
                                    @click="darkMode = true; localStorage.setItem('ka-theme', 'dark')">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5 8.5 8.5 0 1 0 20.5 14.2Z"/>
                                    </svg>
                                    <span>Dark</span>
                                </button>
                            </div>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="ka-settings-dropdown-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            </svg>
                            <span>Profile &amp; security</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="ka-settings-dropdown-link ka-settings-signout">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M10 17l5-5-5-5m5 5H3"/>
                                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                                </svg>
                                <span>Sign out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="ka-content">

                @isset($header)
                    <div class="ka-page-heading">
                        {{ $header }}
                    </div>
                @endisset

                <x-flash-messages />

                {{ $slot }}

            </main>
        </div>
    </div>
</body>
</html>
