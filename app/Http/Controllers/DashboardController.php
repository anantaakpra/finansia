<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $transactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->get();

        $totalIncome = $transactions
            ->filter(fn($t) => $t->category?->type === 'income')
            ->sum('amount');

        $totalExpense = $transactions
            ->filter(fn($t) => $t->category?->type === 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        // Data chart + ringkasan bulanan
        $monthlyIncome   = [];
        $monthlyExpense  = [];
        $monthlySummary  = [];

        $namabulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April',   5 => 'Mei',       6 => 'Juni',
            7 => 'Juli',    8 => 'Agustus',   9 => 'September',
            10 => 'Oktober',11 => 'November', 12 => 'Desember'
        ];

        for ($m = 1; $m <= 12; $m++) {
            $monthly = Transaction::with('category')
                ->where('user_id', $userId)
                ->whereYear('date', now()->year)
                ->whereMonth('date', $m)
                ->get();

            $inc = $monthly->filter(fn($t) => $t->category?->type === 'income')->sum('amount');
            $exp = $monthly->filter(fn($t) => $t->category?->type === 'expense')->sum('amount');

            $monthlyIncome[]  = $inc;
            $monthlyExpense[] = $exp;

            $monthlySummary[] = [
                'bulan'      => $namabulan[$m],
                'income'     => $inc,
                'expense'    => $exp,
                'balance'    => $inc - $exp,
            ];
        }

        // 5 transaksi terbaru
        $recentTransactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'monthlyIncome',
            'monthlyExpense',
            'monthlySummary',
            'recentTransactions'
        ));
    }
}