<x-app-layout>

    <div class="px-4 sm:px-6 lg:px-8 py-8 min-h-screen text-white">

        <div class="max-w-2xl mx-auto">

            <div class="mb-8">
                <p class="text-sm text-blue-300 mb-2">
                    Kategori Baru
                </p>

                <h1 class="text-3xl font-extrabold tracking-tight">
                    Tambah Kategori
                </h1>

                <p class="text-gray-400 mt-2">
                    Buat kategori untuk mengelompokkan pemasukan dan pengeluaran.
                </p>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl">

                <form action="{{ route('categories.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-300">
                            Nama Kategori
                        </label>

                        <input type="text"
                               name="name"
                               class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500"
                               placeholder="Contoh: Makan, Gaji, Transportasi"
                               required>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-300">
                            Tipe
                        </label>

                        <select name="type"
                                class="w-full rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 focus:border-blue-500 focus:ring-blue-500"
                                required>
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-3">

                        <button type="submit"
                                class="w-full sm:w-auto rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                            Simpan Kategori
                        </button>

                        <a href="{{ route('categories.index') }}"
                           class="w-full sm:w-auto text-center rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 px-6 py-3 font-semibold text-gray-200 transition">
                            Batal
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>