<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
    :root {
        --shop-primary: #FF7A3C;   /* Orange principal */
        --shop-secondary: #FF8FB7; /* Rose doux */
        --shop-bg: #FFF7F2;        /* Fond de la boutique */
        --shop-text: #1F2933;      /* Texte principal */
    }

    body {
        background-color: var(--shop-bg);
        color: var(--shop-text);
    }

    /* Fond principal au lieu du bg-gray-100 Tailwind */
    .bg-shop {
        background-color: var(--shop-bg);
    }

    /* Exemple de bouton principal boutique */
    .btn-shop-primary {
        background-color: var(--shop-primary);
        border-radius: 999px;
        border: none;
        color: #fff;
        padding: 8px 18px;
        font-weight: 600;
    }
    .btn-shop-primary:hover {
        background-color: #e86628;
        color: #fff;
    }

    .btn-shop-outline {
        border-radius: 999px;
        border: 1px solid var(--shop-primary);
        color: var(--shop-primary);
        padding: 8px 18px;
        font-weight: 600;
        background: transparent;
    }
    .btn-shop-outline:hover {
        background-color: var(--shop-primary);
        color: #fff;
    }
</style>

    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-shop">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </main>
        </div>
    </body>
</html>
