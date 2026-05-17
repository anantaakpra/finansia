<x-app-layout>

    <div class="px-4 sm:px-6 lg:px-8 py-8 min-h-screen text-white">

        <div class="max-w-2xl mx-auto">

            <!-- Header -->
            <div class="mb-8">

                <p class="text-sm text-yellow-300 mb-2">
                    Edit Transaksi
                </p>

                <h1 class="text-3xl font-extrabold tracking-tight">
                    Perbarui Transaksi
                </h1>

                <p class="text-gray-400 mt-2">
                    Ubah detail transaksi pemasukan atau pengeluaran kamu.
                </p>

            </div>

            <!-- Card -->
            <div class="rounded-[2rem]
                        border border-white/10
                        bg-white/5
                        backdrop-blur-xl
                        p-6
                        shadow-2xl">

                <form action="{{ route('transactions.update', $transaction->id) }}"
                      method="POST"
                      class="space-y-5">

                    @csrf
                    @method('PUT')

                    <!-- Category -->
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-300">
                            Kategori
                        </label>

                        <select name="category_id"
                                class="w-full rounded-2xl border border-white/10 bg-[#0B1020]
                                       px-4 py-3 text-gray-200
                                       focus:border-yellow-500 focus:ring-yellow-500"
                                required>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ $transaction->category_id == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}
                                    -
                                    {{ $category->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Amount -->
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-300">
                            Jumlah
                        </label>

                        <input type="number"
                               name="amount"
                               value="{{ $transaction->amount }}"
                               class="w-full rounded-2xl border border-white/10 bg-[#0B1020]
                                      px-4 py-3 text-gray-200
                                      placeholder-gray-500
                                      focus:border-yellow-500 focus:ring-yellow-500"
                               placeholder="Contoh: 15000"
                               required>

                    </div>

                    <!-- Description -->
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-300">
                            Keterangan
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="w-full rounded-2xl border border-white/10 bg-[#0B1020]
                                         px-4 py-3 text-gray-200
                                         placeholder-gray-500
                                         focus:border-yellow-500 focus:ring-yellow-500"
                                  placeholder="Contoh: Beli makan siang">{{ $transaction->description }}</textarea>

                    </div>

                    <!-- Date -->
                    <div>

                        <label class="block mb-2 text-sm font-medium text-gray-300">
                            Tanggal
                        </label>

                        <input type="date"
                               name="date"
                               value="{{ $transaction->date }}"
                               class="w-full rounded-2xl border border-white/10 bg-[#0B1020]
                                      px-4 py-3 text-gray-200
                                      focus:border-yellow-500 focus:ring-yellow-500"
                               required>

                    </div>

                    <!-- Action -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-3">

                        <button type="submit"
                                class="w-full sm:w-auto rounded-2xl
                                       bg-yellow-500 hover:bg-yellow-400
                                       px-6 py-3 font-semibold text-black
                                       shadow-lg shadow-yellow-500/20 transition">

                            Update Transaksi

                        </button>

                        <a href="{{ route('transactions.index') }}"
                           class="w-full sm:w-auto text-center
                                  rounded-2xl border border-white/10
                                  bg-white/5 hover:bg-white/10
                                  px-6 py-3 font-semibold text-gray-200 transition">

                            Batal

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>