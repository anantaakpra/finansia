<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-white">
            Selamat Datang Kembali
        </h2>

        <p class="text-sm text-gray-400 mt-2">
            Masuk untuk melanjutkan mengelola keuanganmu.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                Email
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="Masukkan email"
                   class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40 outline-none transition">

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                Password
            </label>

            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Masukkan password"
                   class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/40 outline-none transition">

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Remember Me + Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="rounded border-white/20 bg-white/10 text-blue-600 focus:ring-blue-500">

                <span class="ms-2 text-sm text-gray-400">
                    Ingat saya
                </span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-sm text-blue-400 hover:text-blue-300 transition">
                    Lupa password?
                </a>
            @endif
        </div>

        <!-- Button -->
        <button type="submit"
                class="w-full rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 shadow-lg shadow-blue-600/30 transition">
            Masuk
        </button>

        <!-- Register Link -->
        <p class="text-center text-sm text-gray-400">
            Belum punya akun?
            <a href="{{ route('register') }}"
               class="text-blue-400 hover:text-blue-300 font-semibold">
                Daftar sekarang
            </a>
        </p>
    </form>
</x-guest-layout>