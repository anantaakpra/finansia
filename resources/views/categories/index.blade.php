<x-app-layout>

    <div class="px-4 sm:px-6 lg:px-8 py-8 min-h-screen text-white">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm text-blue-300 mb-2">Manajemen Kategori</p>

                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                    Daftar Kategori
                </h1>

                <p class="text-gray-400 mt-2">
                    Kelompokkan pemasukan dan pengeluaran agar transaksi lebih rapi.
                </p>
            </div>

            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center rounded-2xl bg-blue-600 hover:bg-blue-500 px-5 py-3 font-semibold shadow-lg shadow-blue-600/30 transition">
                + Tambah Kategori
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-green-400/20 bg-green-500/10 text-green-300 px-5 py-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="hidden md:block rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl overflow-hidden">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="text-left text-sm text-gray-400 border-b border-white/10">
                        <th class="pb-4">Nama Kategori</th>
                        <th class="pb-4">Tipe</th>
                        <th class="pb-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition">
                            <td class="py-4 font-semibold text-white">
                                {{ $category->name }}
                            </td>

                            <td class="py-4">
                                @if($category->type == 'income')
                                    <span class="rounded-full bg-green-500/10 border border-green-400/20 text-green-300 px-3 py-1 text-xs">
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-500/10 border border-red-400/20 text-red-300 px-3 py-1 text-xs">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 text-center">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="rounded-xl bg-yellow-500/15 hover:bg-yellow-500/25 text-yellow-300 px-3 py-2 text-sm transition">
                                    Edit
                                </a>

                                <button type="button"
                                        onclick="openCategoryDeleteModal('{{ $category->id }}')"
                                        class="rounded-xl bg-red-500/15 hover:bg-red-500/25 text-red-300 px-3 py-2 text-sm ml-2 transition">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-10 text-center text-gray-400">
                                Belum ada kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="md:hidden space-y-4 pb-28">
            @forelse($categories as $category)
                <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-5 shadow-xl">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            @if($category->type == 'income')
                                <div class="w-12 h-12 rounded-2xl bg-green-500/20 text-green-300 flex items-center justify-center text-xl">
                                    +
                                </div>
                            @else
                                <div class="w-12 h-12 rounded-2xl bg-red-500/20 text-red-300 flex items-center justify-center text-xl">
                                    -
                                </div>
                            @endif

                            <div>
                                <p class="font-bold">{{ $category->name }}</p>
                                <p class="text-sm text-gray-400">
                                    {{ $category->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </p>
                            </div>
                        </div>

                        @if($category->type == 'income')
                            <span class="rounded-full bg-green-500/10 border border-green-400/20 text-green-300 px-3 py-1 text-xs">
                                Income
                            </span>
                        @else
                            <span class="rounded-full bg-red-500/10 border border-red-400/20 text-red-300 px-3 py-1 text-xs">
                                Expense
                            </span>
                        @endif
                    </div>

                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="flex-1 rounded-2xl bg-yellow-500/15 text-yellow-300 text-center py-2 text-sm font-semibold">
                            Edit
                        </a>

                        <button type="button"
                                onclick="openCategoryDeleteModal('{{ $category->id }}')"
                                class="flex-1 rounded-2xl bg-red-500/15 text-red-300 py-2 text-sm font-semibold">
                            Hapus
                        </button>
                    </div>
                </div>
            @empty
                <div class="rounded-[2rem] border border-dashed border-white/10 bg-white/5 px-5 py-12 text-center">
                    <p class="text-gray-400">Belum ada kategori.</p>

                    <a href="{{ route('categories.create') }}"
                       class="inline-block mt-4 rounded-2xl bg-blue-600 hover:bg-blue-500 px-5 py-2 text-sm font-semibold transition">
                        Tambah Kategori Pertama
                    </a>
                </div>
            @endforelse
        </div>

    </div>

    <!-- Delete Modal -->
    <div id="categoryDeleteModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm px-4">

        <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-[#0B1020] p-6 shadow-2xl">

            <div class="text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-red-500/10 border border-red-400/20 flex items-center justify-center text-4xl text-red-300 mb-5">
                    🗑️
                </div>

                <h2 class="text-2xl font-bold text-white">
                    Hapus Kategori?
                </h2>

                <p class="text-gray-400 mt-3">
                    Kategori yang dihapus tidak dapat dikembalikan lagi.
                </p>
            </div>

            <form id="categoryDeleteForm" method="POST" class="mt-6">
                @csrf
                @method('DELETE')

                <div class="flex gap-3">
                    <button type="button"
                            onclick="closeCategoryDeleteModal()"
                            class="flex-1 rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 px-5 py-3 font-semibold text-gray-200 transition">
                        Batal
                    </button>

                    <button type="submit"
                            class="flex-1 rounded-2xl bg-red-500 hover:bg-red-400 px-5 py-3 font-semibold text-white transition">
                        Ya, Hapus
                    </button>
                </div>
            </form>

        </div>

    </div>

    <script>
        function openCategoryDeleteModal(id) {
            const modal = document.getElementById('categoryDeleteModal');
            const form = document.getElementById('categoryDeleteForm');

            form.action = `/categories/${id}`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCategoryDeleteModal() {
            const modal = document.getElementById('categoryDeleteModal');

            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>

</x-app-layout>