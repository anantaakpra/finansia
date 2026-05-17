<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Finansia') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#050816] text-white overflow-hidden">

    <!-- Background -->
    <div class="fixed inset-0 overflow-hidden">

        <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-3xl"></div>

        <div class="absolute top-1/3 -right-40 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl"></div>

        <div class="absolute bottom-0 left-1/4 w-[400px] h-[400px] bg-indigo-500/10 rounded-full blur-3xl"></div>

    </div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="flex flex-col items-center mb-8">

                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-blue-500" />
                </a>

                <h1 class="text-4xl font-bold mt-4 tracking-wide">
                    FINANSIA
                </h1>

                <p class="text-gray-400 mt-2 text-center">
                    Kelola keuanganmu dengan modern dan mudah.
                </p>

            </div>

            <!-- Auth Card -->
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 shadow-2xl rounded-3xl px-8 py-8">

                {{ $slot }}

            </div>

        </div>

    </div>

</body>

</html>