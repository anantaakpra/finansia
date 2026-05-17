<x-app-layout>
    <div class="py-8 px-6 bg-gray-100 min-h-screen">
        <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Edit Kategori
            </h1>

            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Nama Kategori</label>
                    <input type="text" name="name"
                           value="{{ $category->name }}"
                           class="border rounded-lg w-full p-2"
                           required>
                </div>

                <div class="mb-6">
                    <label class="block mb-1 font-medium">Tipe</label>
                    <select name="type" class="border rounded-lg w-full p-2" required>
                        <option value="income" {{ $category->type == 'income' ? 'selected' : '' }}>
                            Pemasukan
                        </option>
                        <option value="expense" {{ $category->type == 'expense' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        Update
                    </button>

                    <a href="{{ route('categories.index') }}"
                       class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>