<section class="space-y-6">
    <div class="rounded-2xl border border-red-400/20 bg-red-500/10 px-5 py-4">
        <p class="text-sm text-red-200">
            Setelah akun dihapus, semua data akun akan ikut terhapus secara permanen.
        </p>
    </div>

    <button x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="rounded-2xl bg-red-600 hover:bg-red-500 px-6 py-3 font-semibold text-white shadow-lg shadow-red-600/20 transition">
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-[#0B1020] text-white">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-white">
                Yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Masukkan password untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Password</label>

                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Masukkan password"
                       class="w-full rounded-2xl border border-white/10 bg-[#050816] px-4 py-3 text-gray-200 placeholder-gray-500 focus:border-red-500 focus:ring-red-500">

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-400" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 px-5 py-2 text-gray-200 transition">
                    Batal
                </button>

                <button type="submit"
                        class="rounded-2xl bg-red-600 hover:bg-red-500 px-5 py-2 font-semibold text-white transition">
                    Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>