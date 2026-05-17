<x-guest-layout>

    <div class="mb-8 text-center">

        <h1 class="text-3xl font-extrabold text-white tracking-tight">
            Buat Akun FINANSIA
        </h1>

        <p class="text-gray-400 mt-3 text-sm">
            Kelola keuangan pribadi dengan tampilan modern dan mudah digunakan.
        </p>

    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>

            <label for="name"
                   class="block mb-2 text-sm font-medium text-gray-300">
                Nama Lengkap
            </label>

            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Masukkan nama lengkap"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />

        </div>

        <!-- Email -->
        <div>

            <label for="email"
                   class="block mb-2 text-sm font-medium text-gray-300">
                Email
            </label>

            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   placeholder="Masukkan email"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />

        </div>

        <!-- Password -->
        <div>

            <label for="password"
                   class="block mb-2 text-sm font-medium text-gray-300">
                Password
            </label>

            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password"
                   placeholder="Masukkan password"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />

        </div>

        <!-- Confirm Password -->
        <div>

            <label for="password_confirmation"
                   class="block mb-2 text-sm font-medium text-gray-300">
                Konfirmasi Password
            </label>

            <input id="password_confirmation"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password"
                   placeholder="Ulangi password"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />

        </div>

        <!-- Footer -->
        <div class="flex flex-col gap-4 pt-3">

            <button type="submit"
                    class="w-full rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                Daftar Sekarang
            </button>

            <a href="{{ route('login') }}"
               class="text-center text-sm text-gray-400 hover:text-white transition">
                Sudah punya akun? Login
            </a>

        </div>

    </form>

</x-guest-layout>