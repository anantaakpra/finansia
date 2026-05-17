<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block mb-2 text-sm font-medium text-gray-300">
                Password Saat Ini
            </label>

            <input id="update_password_current_password"
                   name="current_password"
                   type="password"
                   autocomplete="current-password"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-400" />
        </div>

        <div>
            <label for="update_password_password" class="block mb-2 text-sm font-medium text-gray-300">
                Password Baru
            </label>

            <input id="update_password_password"
                   name="password"
                   type="password"
                   autocomplete="new-password"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-400" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block mb-2 text-sm font-medium text-gray-300">
                Konfirmasi Password Baru
            </label>

            <input id="update_password_password_confirmation"
                   name="password_confirmation"
                   type="password"
                   autocomplete="new-password"
                   class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-green-400">
                    Password berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>