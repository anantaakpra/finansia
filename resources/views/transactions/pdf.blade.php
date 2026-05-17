<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Finansia</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; padding: 30px; }

        .header { text-align: center; margin-bottom: 24px; border-bottom: 2px solid #3b82f6; padding-bottom: 16px; }
        .header h1 { font-size: 22px; font-weight: bold; color: #1e40af; }
        .header p { color: #64748b; margin-top: 4px; }

        .summary { display: flex; gap: 12px; margin-bottom: 24px; }
        .summary-card { flex: 1; padding: 12px 16px; border-radius: 8px; }
        .summary-card.income { background: #f0fdf4; border: 1px solid #86efac; }
        .summary-card.expense { background: #fef2f2; border: 1px solid #fca5a5; }
        .summary-card.balance { background: #eff6ff; border: 1px solid #93c5fd; }
        .summary-card p { font-size: 11px; color: #64748b; }
        .summary-card h2 { font-size: 15px; font-weight: bold; margin-top: 4px; }
        .summary-card.income h2 { color: #16a34a; }
        .summary-card.expense h2 { color: #dc2626; }
        .summary-card.balance h2 { color: #1d4ed8; }

        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        thead tr { background: #1e40af; color: white; }
        thead th { padding: 10px 12px; text-align: left; font-size: 11px; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:nth-child(odd) { background: #ffffff; }
        tbody td { padding: 9px 12px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }

        .badge-income { background: #dcfce7; color: #16a34a; padding: 2px 8px; border-radius: 99px; font-size: 10px; font-weight: bold; }
        .badge-expense { background: #fee2e2; color: #dc2626; padding: 2px 8px; border-radius: 99px; font-size: 10px; font-weight: bold; }

        .amount-income { color: #16a34a; font-weight: bold; }
        .amount-expense { color: #dc2626; font-weight: bold; }

        tfoot tr { background: #1e293b; color: white; }
        tfoot td { padding: 10px 12px; font-weight: bold; font-size: 11px; }

        .footer { margin-top: 24px; text-align: center; color: #94a3b8; font-size: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>$ Laporan Keuangan Finansia</h1>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
    </div>

    <div class="summary">
        <div class="summary-card income">
            <p>Total Pemasukan</p>
            <h2>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h2>
        </div>
        <div class="summary-card expense">
            <p>Total Pengeluaran</p>
            <h2>Rp {{ number_format($totalExpense, 0, ',', '.') }}</h2>
        </div>
        <div class="summary-card balance">
            <p>Saldo Akhir</p>
            <h2>Rp {{ number_format($balance, 0, ',', '.') }}</h2>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Tipe</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $i => $transaction)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</td>
                    <td>{{ $transaction->category->name }}</td>
                    <td>{{ $transaction->description ?? '-' }}</td>
                    <td>
                        @if($transaction->category->type == 'income')
                            <span class="badge-income">Pemasukan</span>
                        @else
                            <span class="badge-expense">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="{{ $transaction->category->type == 'income' ? 'amount-income' : 'amount-expense' }}">
                        {{ $transaction->category->type == 'income' ? '+' : '-' }}
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">Total Transaksi: {{ $transactions->count() }}</td>
                <td>Rp {{ number_format($balance, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dokumen ini dibuat otomatis oleh sistem Finansia</p>
    </div>

</body>
</html>