<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Finansia') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-[#050816] text-white antialiased overflow-x-hidden">

    <div class="relative min-h-screen">

        <!-- Background Glow -->
        <div class="fixed inset-0 pointer-events-none">
            <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-3xl"></div>
            <div class="absolute top-1/3 -right-40 w-[500px] h-[500px] bg-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-1/4 w-[400px] h-[400px] bg-indigo-500/10 rounded-full blur-3xl"></div>
        </div>

        <!-- Navbar -->
        <nav class="relative z-10 max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-application-logo class="w-10 h-10 fill-current text-blue-500" />
                <span class="text-xl font-bold tracking-wide">
                    FINANSIA
                </span>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="rounded-2xl bg-blue-600 hover:bg-blue-500 px-5 py-2 text-sm font-semibold shadow-lg shadow-blue-600/30 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm text-gray-300 hover:text-white transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-2xl bg-blue-600 hover:bg-blue-500 px-5 py-2 text-sm font-semibold shadow-lg shadow-blue-600/30 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Hero -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 pt-10 pb-20 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

            <!-- Left Content -->
            <section>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-blue-300 mb-6">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Personal Finance Dashboard
                </div>

                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    Kelola uang harianmu dengan
                    <span class="text-blue-400">
                        lebih mudah.
                    </span>
                </h1>

                <p class="mt-6 text-gray-400 text-lg leading-relaxed max-w-xl">
                    FINANSIA membantu kamu mencatat pemasukan, pengeluaran,
                    kategori transaksi, melihat saldo akhir, grafik keuangan,
                    dan riwayat transaksi dalam satu aplikasi modern.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="text-center rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 font-semibold shadow-lg shadow-blue-600/30 transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="text-center rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 font-semibold shadow-lg shadow-blue-600/30 transition">
                            Mulai Sekarang
                        </a>

                        <a href="{{ route('login') }}"
                           class="text-center rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 px-6 py-3 font-semibold transition">
                            Masuk Akun
                        </a>
                    @endauth
                </div>

                <div class="mt-10 grid grid-cols-3 gap-4 max-w-xl">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-bold text-green-400">CRUD</p>
                        <p class="text-xs text-gray-400 mt-1">Transaksi</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-bold text-blue-400">Grafik</p>
                        <p class="text-xs text-gray-400 mt-1">Keuangan</p>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-bold text-purple-400">Filter</p>
                        <p class="text-xs text-gray-400 mt-1">Riwayat</p>
                    </div>
                </div>
            </section>

            <!-- Right Preview Card -->
            <section class="relative">
                <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl p-5">

                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <p class="text-sm text-gray-400">
                                Dashboard Preview
                            </p>
                            <h2 class="text-xl font-bold">
                                Ringkasan Keuangan
                            </h2>
                        </div>

                        <div class="rounded-2xl bg-blue-600/20 text-blue-300 px-3 py-2 text-sm">
                            Mei 2026
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                        <div class="rounded-3xl bg-green-500/15 border border-green-400/20 p-4">
                            <p class="text-sm text-green-300">Pemasukan</p>
                            <p class="text-2xl font-bold mt-2">Rp 2.5jt</p>
                        </div>

                        <div class="rounded-3xl bg-red-500/15 border border-red-400/20 p-4">
                            <p class="text-sm text-red-300">Pengeluaran</p>
                            <p class="text-2xl font-bold mt-2">Rp 850rb</p>
                        </div>

                        <div class="rounded-3xl bg-blue-500/15 border border-blue-400/20 p-4">
                            <p class="text-sm text-blue-300">Saldo</p>
                            <p class="text-2xl font-bold mt-2">Rp 1.65jt</p>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-[#0B1020] border border-white/10 p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold">
                                Transaksi Terbaru
                            </h3>
                            <span class="text-xs text-blue-400">Lihat semua</span>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-green-500/20 flex items-center justify-center text-green-300">
                                        +
                                    </div>
                                    <div>
                                        <p class="font-medium">Gaji Bulanan</p>
                                        <p class="text-sm text-gray-500">Pemasukan</p>
                                    </div>
                                </div>
                                <p class="text-green-400 font-semibold">+ Rp 2.500.000</p>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-red-500/20 flex items-center justify-center text-red-300">
                                        -
                                    </div>
                                    <div>
                                        <p class="font-medium">Makan Siang</p>
                                        <p class="text-sm text-gray-500">Pengeluaran</p>
                                    </div>
                                </div>
                                <p class="text-red-400 font-semibold">- Rp 25.000</p>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-red-500/20 flex items-center justify-center text-red-300">
                                        -
                                    </div>
                                    <div>
                                        <p class="font-medium">Transportasi</p>
                                        <p class="text-sm text-gray-500">Pengeluaran</p>
                                    </div>
                                </div>
                                <p class="text-red-400 font-semibold">- Rp 15.000</p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </main>

    </div>
</body>
</html>