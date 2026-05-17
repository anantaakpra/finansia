<x-app-layout>

    <div class="px-4 sm:px-6 lg:px-8 py-8 min-h-screen text-white">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm text-blue-300 mb-2">Riwayat Keuangan</p>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Daftar Transaksi</h1>
                <p class="text-gray-400 mt-2">Kelola dan pantau semua pemasukan serta pengeluaran kamu.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('transactions.export.pdf') }}"
                   class="inline-flex items-center gap-2 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/10 px-5 py-3 font-semibold transition">
                    📄 Export PDF
                </a>
                <a href="{{ route('transactions.create') }}"
                   class="inline-flex items-center gap-2 rounded-2xl bg-blue-600 hover:bg-blue-500 px-5 py-3 font-semibold shadow-lg shadow-blue-600/30 transition">
                    ＋ Tambah Transaksi
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-green-400/20 bg-green-500/10 text-green-300 px-5 py-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Mini Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
            <div class="rounded-[2rem] border border-blue-400/20 bg-blue-500/10 backdrop-blur-xl p-5 shadow-xl">
                <p class="text-sm text-blue-300">Total Data</p>
                <h2 class="text-3xl font-bold mt-2">{{ $transactions->count() }}</h2>
                <p class="text-sm text-gray-400 mt-1">Transaksi ditampilkan</p>
            </div>
            <div class="rounded-[2rem] border border-green-400/20 bg-green-500/10 backdrop-blur-xl p-5 shadow-xl">
                <p class="text-sm text-green-300">Total Pemasukan</p>
                <h2 class="text-xl font-bold mt-2">
                    Rp {{ number_format($transactions->filter(fn($t) => $t->category?->type == 'income')->sum('amount'), 0, ',', '.') }}
                </h2>
                <p class="text-sm text-gray-400 mt-1">
                    {{ $transactions->filter(fn($t) => $t->category?->type == 'income')->count() }} transaksi
                </p>
            </div>
            <div class="rounded-[2rem] border border-red-400/20 bg-red-500/10 backdrop-blur-xl p-5 shadow-xl">
                <p class="text-sm text-red-300">Total Pengeluaran</p>
                <h2 class="text-xl font-bold mt-2">
                    Rp {{ number_format($transactions->filter(fn($t) => $t->category?->type == 'expense')->sum('amount'), 0, ',', '.') }}
                </h2>
                <p class="text-sm text-gray-400 mt-1">
                    {{ $transactions->filter(fn($t) => $t->category?->type == 'expense')->count() }} transaksi
                </p>
            </div>
        </div>

        <!-- Filter -->
        <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-5 mb-8 shadow-2xl">
            <form method="GET" action="{{ route('transactions.index') }}"
                  class="grid grid-cols-1 md:grid-cols-6 gap-3">

                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari transaksi..."
                       class="rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 placeholder-gray-500 focus:border-blue-500 focus:ring-blue-500">

                <select name="month"
                        class="rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Bulan</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $bln)
                        <option value="{{ $i + 1 }}" {{ request('month') == $i + 1 ? 'selected' : '' }}>{{ $bln }}</option>
                    @endforeach
                </select>

                <select name="year"
                        class="rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Tahun</option>
                    @foreach(range(now()->year, now()->year - 4) as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>

                <select name="category_id"
                        class="rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <select name="type"
                        class="rounded-2xl border border-white/10 bg-[#0B1020] px-4 py-3 text-gray-200 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Tipe</option>
                    <option value="income"  {{ request('type') == 'income'  ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 rounded-2xl bg-blue-600 hover:bg-blue-500 px-4 py-3 font-semibold transition">
                        Filter
                    </button>
                    <a href="{{ route('transactions.index') }}"
                       class="flex-1 rounded-2xl bg-white/10 hover:bg-white/20 px-4 py-3 font-semibold text-center transition">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        <!-- Tabel Transaksi -->
        <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl overflow-hidden">

            @if($transactions->isEmpty())
                <div class="px-5 py-20 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-blue-500/10 border border-blue-400/20 flex items-center justify-center text-4xl text-blue-300 mb-5">💳</div>
                    <h3 class="text-xl font-bold text-white mb-2">Tidak Ada Transaksi</h3>
                    <p class="text-gray-400 max-w-sm mx-auto">Coba ubah filter atau tambah transaksi baru.</p>
                    <a href="{{ route('transactions.create') }}"
                       class="inline-flex items-center gap-2 mt-6 rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 text-sm font-semibold transition">
                        ＋ Tambah Transaksi
                    </a>
                </div>
            @else
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-white/10 text-gray-400 bg-white/5">
                                <th class="text-left px-6 py-4">Tanggal</th>
                                <th class="text-left px-6 py-4">Kategori</th>
                                <th class="text-left px-6 py-4">Keterangan</th>
                                <th class="text-left px-6 py-4">Tipe</th>
                                <th class="text-right px-6 py-4">Jumlah</th>
                                <th class="text-center px-6 py-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($transactions as $transaction)
                                <tr class="hover:bg-white/5 transition group">

                                    <td class="px-6 py-4 text-gray-300 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 font-medium">
                                        {{ $transaction->category->name }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-400 max-w-[200px] truncate">
                                        {{ $transaction->description ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($transaction->category->type == 'income')
                                            <span class="inline-flex items-center gap-1 rounded-full bg-green-500/15 border border-green-400/20 text-green-300 text-xs px-3 py-1 font-medium">
                                                ↑ Pemasukan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-red-500/15 border border-red-400/20 text-red-300 text-xs px-3 py-1 font-medium">
                                                ↓ Pengeluaran
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right font-bold whitespace-nowrap {{ $transaction->category->type == 'income' ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $transaction->category->type == 'income' ? '+' : '-' }}
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('transactions.edit', $transaction) }}"
                                               class="rounded-xl bg-blue-500/10 hover:bg-blue-500/30 border border-blue-400/20 text-blue-300 px-3 py-2 text-xs font-medium transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('transactions.destroy', $transaction) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-xl bg-red-500/10 hover:bg-red-500/30 border border-red-400/20 text-red-300 px-3 py-2 text-xs font-medium transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden divide-y divide-white/5">
                    @foreach($transactions as $transaction)
                        <div class="px-5 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    @if($transaction->category->type == 'income')
                                        <div class="w-10 h-10 rounded-xl bg-green-500/20 text-green-300 flex items-center justify-center font-bold">↑</div>
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-red-500/20 text-red-300 flex items-center justify-center font-bold">↓</div>
                                    @endif
                                    <div>
                                        <p class="font-semibold">{{ $transaction->category->name }}</p>
                                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</p>
                                        @if($transaction->description)
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $transaction->description }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-bold {{ $transaction->category->type == 'income' ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $transaction->category->type == 'income' ? '+' : '-' }}
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                    <div class="flex gap-2 mt-2 justify-end">
                                        <a href="{{ route('transactions.edit', $transaction) }}"
                                           class="text-xs text-blue-300 hover:text-blue-200">Edit</a>
                                        <form action="{{ route('transactions.destroy', $transaction) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-red-300 hover:text-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Footer total -->
                <div class="border-t border-white/10 px-6 py-4 bg-white/5 flex flex-col md:flex-row md:items-center md:justify-between gap-2 text-sm">
                    <p class="text-gray-400">Menampilkan <span class="text-white font-semibold">{{ $transactions->count() }}</span> transaksi</p>
                    <div class="flex gap-6">
                        <span class="text-green-400 font-semibold">
                            + Rp {{ number_format($transactions->filter(fn($t) => $t->category?->type == 'income')->sum('amount'), 0, ',', '.') }}
                        </span>
                        <span class="text-red-400 font-semibold">
                            - Rp {{ number_format($transactions->filter(fn($t) => $t->category?->type == 'expense')->sum('amount'), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            @endif

        </div>

    </div>

</x-app-layout>