<x-app-layout>

    <div class="px-4 sm:px-6 lg:px-8 py-8 min-h-screen text-white">

        <!-- Header -->
        <div class="mb-8">
            <p class="text-sm text-blue-300 mb-2">Ringkasan Keuangan</p>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Dashboard Finansia</h1>
            <p class="text-gray-400 mt-2">Pantau pemasukan, pengeluaran, dan saldo kamu dalam satu tampilan.</p>
        </div>

        <!-- Card Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="rounded-[2rem] border border-green-400/20 bg-gradient-to-br from-green-500/10 to-emerald-500/5 backdrop-blur-xl p-6 shadow-xl hover:shadow-green-500/20 transition duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-300 font-medium">Total Pemasukan</p>
                        <h2 class="text-3xl font-bold mt-3 text-white tracking-tight">
                            Rp {{ number_format($totalIncome, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-green-500/20 border border-green-400/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H9M17 7V15" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-[2rem] border border-red-400/20 bg-gradient-to-br from-red-500/10 to-rose-500/5 backdrop-blur-xl p-6 shadow-xl hover:shadow-red-500/20 transition duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-red-300 font-medium">Total Pengeluaran</p>
                        <h2 class="text-3xl font-bold mt-3 text-white tracking-tight">
                            Rp {{ number_format($totalExpense, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-red-500/20 border border-red-400/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7L17 17M17 17H9M17 17V9" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-[2rem] border border-blue-400/20 bg-gradient-to-br from-blue-500/10 to-cyan-500/5 backdrop-blur-xl p-6 shadow-xl hover:shadow-blue-500/20 transition duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-300 font-medium">Saldo Akhir</p>
                        <h2 class="text-3xl font-bold mt-3 text-white tracking-tight">
                            Rp {{ number_format($balance, 0, ',', '.') }}
                        </h2>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-500/20 border border-blue-400/20 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        <!-- Grafik + Quick Action -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold">Grafik Keuangan Bulanan</h2>
                        <p class="text-sm text-gray-400 mt-1">Tren pemasukan dan pengeluaran Januari sampai Desember.</p>
                    </div>
                    <span class="text-xs text-blue-300 bg-blue-500/10 border border-blue-400/20 px-3 py-1 rounded-full">
                        {{ now()->year }}
                    </span>
                </div>
                <div class="h-[320px]">
                    <canvas id="financeChart"></canvas>
                </div>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl">
                <h2 class="text-xl font-bold mb-4">Aksi Cepat</h2>
                <div class="space-y-3">
                    <a href="{{ route('transactions.create') }}"
                       class="flex items-center justify-between rounded-3xl bg-blue-600 hover:bg-blue-500 px-5 py-4 transition shadow-lg shadow-blue-600/20">
                        <span class="font-semibold">Tambah Transaksi</span>
                        <span class="text-2xl">＋</span>
                    </a>
                    <a href="{{ route('categories.create') }}"
                       class="flex items-center justify-between rounded-3xl bg-white/5 hover:bg-white/10 border border-white/10 px-5 py-4 transition">
                        <span class="font-semibold">Tambah Kategori</span>
                        <span class="text-xl">📂</span>
                    </a>
                    <a href="{{ route('transactions.index') }}"
                       class="flex items-center justify-between rounded-3xl bg-white/5 hover:bg-white/10 border border-white/10 px-5 py-4 transition">
                        <span class="font-semibold">Lihat Riwayat</span>
                        <span class="text-xl">↗</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Ringkasan Per Bulan -->
        <div class="mt-8 rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold">Ringkasan Per Bulan</h2>
                    <p class="text-sm text-gray-400 mt-1">Rincian keuangan setiap bulan di tahun {{ now()->year }}.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-gray-400">
                            <th class="text-left pb-3 pl-2">Bulan</th>
                            <th class="text-right pb-3">Pemasukan</th>
                            <th class="text-right pb-3">Pengeluaran</th>
                            <th class="text-right pb-3 pr-2">Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($monthlySummary as $row)
                            <tr class="hover:bg-white/5 transition {{ $loop->iteration == now()->month ? 'bg-blue-500/10' : '' }}">
                                <td class="py-3 pl-2 font-medium flex items-center gap-2">
                                    @if($loop->iteration == now()->month)
                                        <span class="w-2 h-2 rounded-full bg-blue-400 inline-block"></span>
                                    @else
                                        <span class="w-2 h-2 rounded-full bg-white/10 inline-block"></span>
                                    @endif
                                    {{ $row['bulan'] }}
                                </td>
                                <td class="py-3 text-right text-green-400">
                                    {{ $row['income'] > 0 ? 'Rp ' . number_format($row['income'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3 text-right text-red-400">
                                    {{ $row['expense'] > 0 ? 'Rp ' . number_format($row['expense'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3 text-right pr-2 font-semibold {{ $row['balance'] >= 0 ? 'text-white' : 'text-red-400' }}">
                                    {{ $row['income'] > 0 || $row['expense'] > 0 ? 'Rp ' . number_format($row['balance'], 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-white/20 font-bold text-white">
                            <td class="pt-4 pl-2">Total</td>
                            <td class="pt-4 text-right text-green-400">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                            <td class="pt-4 text-right text-red-400">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                            <td class="pt-4 text-right pr-2 {{ $balance >= 0 ? 'text-white' : 'text-red-400' }}">
                                Rp {{ number_format($balance, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Financial Insight -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="rounded-[2rem] border border-blue-400/20 bg-gradient-to-br from-blue-500/10 to-cyan-500/5 backdrop-blur-xl p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm text-blue-300">Rasio Pemasukan</p>
                        <h3 class="text-3xl font-bold text-white mt-2">
                            {{ ($totalIncome + $totalExpense) > 0 ? round(($totalIncome / ($totalIncome + $totalExpense)) * 100) : 0 }}%
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-500/20 flex items-center justify-center text-2xl">📈</div>
                </div>
                <p class="text-sm text-gray-400">Persentase pemasukan dibanding total arus keuangan.</p>
            </div>

            <div class="rounded-[2rem] border border-red-400/20 bg-gradient-to-br from-red-500/10 to-rose-500/5 backdrop-blur-xl p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm text-red-300">Rasio Pengeluaran</p>
                        <h3 class="text-3xl font-bold text-white mt-2">
                            {{ ($totalIncome + $totalExpense) > 0 ? round(($totalExpense / ($totalIncome + $totalExpense)) * 100) : 0 }}%
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-red-500/20 flex items-center justify-center text-2xl">📉</div>
                </div>
                <p class="text-sm text-gray-400">Persentase pengeluaran dari seluruh transaksi.</p>
            </div>

            <div class="rounded-[2rem] border border-emerald-400/20 bg-gradient-to-br from-emerald-500/10 to-green-500/5 backdrop-blur-xl p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm text-emerald-300">Status Keuangan</p>
                        <h3 class="text-2xl font-bold text-white mt-2">
                            @if($balance > 0) Sehat
                            @elseif($balance == 0) Stabil
                            @else Boros
                            @endif
                        </h3>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-2xl">💰</div>
                </div>
                <p class="text-sm text-gray-400">Analisis sederhana berdasarkan saldo akhir kamu.</p>
            </div>

        </div>

        <!-- Smart Financial Insight -->
        <div class="mt-8">
            @php
                $expenseRatio = ($totalIncome > 0) ? round(($totalExpense / $totalIncome) * 100) : 0;
            @endphp

            @if($balance > 0 && $expenseRatio <= 70)
                <div class="rounded-[2rem] border border-emerald-400/20 bg-gradient-to-br from-emerald-500/10 to-green-500/5 backdrop-blur-xl p-6 shadow-2xl">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-3xl bg-emerald-500/20 border border-emerald-400/20 flex items-center justify-center text-3xl">💹</div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Kondisi Keuangan Sangat Baik</h2>
                                <p class="text-gray-300 mt-2 leading-relaxed">Pengeluaran kamu masih terkendali dan saldo tetap positif. Pertahankan pola keuangan seperti ini agar tabungan terus bertambah.</p>
                            </div>
                        </div>
                        <div class="rounded-3xl bg-emerald-500/10 border border-emerald-400/20 px-5 py-4 text-center min-w-[160px]">
                            <p class="text-sm text-emerald-300">Rasio Pengeluaran</p>
                            <h3 class="text-4xl font-extrabold text-white mt-2">{{ $expenseRatio }}%</h3>
                        </div>
                    </div>
                </div>
            @elseif($balance > 0 && $expenseRatio <= 100)
                <div class="rounded-[2rem] border border-yellow-400/20 bg-gradient-to-br from-yellow-500/10 to-orange-500/5 backdrop-blur-xl p-6 shadow-2xl">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-3xl bg-yellow-500/20 border border-yellow-400/20 flex items-center justify-center text-3xl">⚠️</div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Pengeluaran Mulai Tinggi</h2>
                                <p class="text-gray-300 mt-2 leading-relaxed">Keuangan masih aman, tetapi pengeluaran mulai mendekati total pemasukan. Coba kurangi transaksi yang kurang penting.</p>
                            </div>
                        </div>
                        <div class="rounded-3xl bg-yellow-500/10 border border-yellow-400/20 px-5 py-4 text-center min-w-[160px]">
                            <p class="text-sm text-yellow-300">Rasio Pengeluaran</p>
                            <h3 class="text-4xl font-extrabold text-white mt-2">{{ $expenseRatio }}%</h3>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-[2rem] border border-red-400/20 bg-gradient-to-br from-red-500/10 to-rose-500/5 backdrop-blur-xl p-6 shadow-2xl">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-3xl bg-red-500/20 border border-red-400/20 flex items-center justify-center text-3xl">📉</div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Keuangan Perlu Diperhatikan</h2>
                                <p class="text-gray-300 mt-2 leading-relaxed">Pengeluaran sudah melebihi atau hampir sama dengan pemasukan. Disarankan mulai mengatur ulang budgeting.</p>
                            </div>
                        </div>
                        <div class="rounded-3xl bg-red-500/10 border border-red-400/20 px-5 py-4 text-center min-w-[160px]">
                            <p class="text-sm text-red-300">Rasio Pengeluaran</p>
                            <h3 class="text-4xl font-extrabold text-white mt-2">{{ $expenseRatio }}%</h3>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Transaksi Terbaru -->
        <div class="mt-8 rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold">Transaksi Terbaru</h2>
                    <p class="text-sm text-gray-400 mt-1">Aktivitas keuangan terakhir kamu.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-sm text-blue-300 hover:text-blue-200">Lihat semua</a>
            </div>

            <div class="space-y-3">
                @forelse($recentTransactions as $transaction)
                    <div class="flex items-center justify-between rounded-3xl border border-white/10 bg-[#0B1020]/70 px-5 py-4 hover:bg-white/10 transition">
                        <div class="flex items-center gap-4">
                            @if($transaction->category->type == 'income')
                                <div class="w-12 h-12 rounded-2xl bg-green-500/20 text-green-300 flex items-center justify-center text-xl">+</div>
                            @else
                                <div class="w-12 h-12 rounded-2xl bg-red-500/20 text-red-300 flex items-center justify-center text-xl">-</div>
                            @endif
                            <div>
                                <p class="font-semibold">{{ $transaction->category->name }}</p>
                                <p class="text-sm text-gray-400">{{ $transaction->description ?? 'Tidak ada keterangan' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold {{ $transaction->category->type == 'income' ? 'text-green-400' : 'text-red-400' }}">
                                {{ $transaction->category->type == 'income' ? '+' : '-' }}
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">{{ $transaction->date }}</p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-white/10 bg-white/5 px-5 py-14 text-center">
                        <div class="w-20 h-20 mx-auto rounded-full bg-blue-500/10 border border-blue-400/20 flex items-center justify-center text-4xl text-blue-300 mb-5">💳</div>
                        <h3 class="text-xl font-bold text-white mb-2">Belum Ada Transaksi</h3>
                        <p class="text-gray-400 max-w-sm mx-auto">Mulai catat pemasukan dan pengeluaran untuk melihat analisis keuangan kamu.</p>
                        <a href="{{ route('transactions.create') }}"
                           class="inline-flex items-center gap-2 mt-6 rounded-2xl bg-blue-600 hover:bg-blue-500 px-6 py-3 text-sm font-semibold transition shadow-lg shadow-blue-600/20">
                            <span class="text-lg">＋</span> Tambah Transaksi
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financeChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'],
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: @json($monthlyIncome),
                            borderColor: 'rgba(59, 130, 246, 1)',
                            backgroundColor: 'rgba(59, 130, 246, 0.12)',
                            fill: true, tension: 0.4, borderWidth: 3,
                            pointRadius: 5, pointHoverRadius: 7,
                            pointBackgroundColor: '#3B82F6',
                            pointBorderWidth: 2, pointBorderColor: '#ffffff'
                        },
                        {
                            label: 'Pengeluaran',
                            data: @json($monthlyExpense),
                            borderColor: 'rgba(239, 68, 68, 1)',
                            backgroundColor: 'rgba(239, 68, 68, 0.10)',
                            fill: true, tension: 0.4, borderWidth: 3,
                            pointRadius: 5, pointHoverRadius: 7,
                            pointBackgroundColor: '#EF4444',
                            pointBorderWidth: 2, pointBorderColor: '#ffffff'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#CBD5E1', usePointStyle: true, pointStyle: 'circle' } },
                        tooltip: {
                            backgroundColor: '#0B1020',
                            borderColor: 'rgba(255,255,255,0.08)',
                            borderWidth: 1,
                            titleColor: '#ffffff', bodyColor: '#CBD5E1',
                            padding: 14, cornerRadius: 14,
                            callbacks: {
                                label: ctx => ctx.dataset.label + ': Rp ' + ctx.raw.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: { ticks: { color: '#CBD5E1' }, grid: { display: false } },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#94A3B8', callback: val => 'Rp ' + val.toLocaleString('id-ID') },
                            grid: { color: 'rgba(255,255,255,0.05)' }
                        }
                    }
                }
            });
        }
    </script>

</x-app-layout>