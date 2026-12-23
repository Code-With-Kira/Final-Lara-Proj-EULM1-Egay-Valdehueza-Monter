<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>KA-AGRI FARM | Inventory & Sales Management System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <main class="ka-auth-page" style="--ka-auth-curve: url('{{ asset('images/login-background.svg') }}'); --ka-auth-photo: url('{{ asset('images/lush-tea-plantation-harvesters.png') }}');">
        <section class="ka-auth-shell" aria-label="Account access">
            <div class="ka-auth-panel">
                {{ $slot }}
            </div>
        </section>

        <div class="ka-auth-motivation" aria-hidden="true">
            <p>YOUR FARM, YOUR FUTURE</p>
            <h2>Grow smarter.<br>Harvest better.</h2>
            <span>Sign in to manage every harvest, inventory update, and sale in one place.</span>
        </div>
    </main>

</body>

</html>
