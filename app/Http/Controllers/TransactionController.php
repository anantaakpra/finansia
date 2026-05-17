<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('category')
            ->where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                  ->orWhereHas('category', function ($cq) use ($request) {
                      $cq->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        // Filter kategori (baru)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter tipe income/expense (baru)
        if ($request->filled('type')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        $transactions = $query->orderBy('date', 'desc')->get();

        // Ambil semua kategori milik user untuk dropdown filter
        $categories = Category::where('user_id', Auth::id())->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'amount'       => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'date'         => 'required|date',
        ]);

        Transaction::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'amount'      => $request->amount,
            'description' => $request->description,
            'date'        => $request->date,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) abort(403);
        $categories = Category::where('user_id', Auth::id())->get();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) abort(403);

        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'amount'       => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'date'         => 'required|date',
        ]);

        $transaction->update([
            'category_id' => $request->category_id,
            'amount'      => $request->amount,
            'description' => $request->description,
            'date'        => $request->date,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) abort(403);
        $transaction->delete();
        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    public function exportPdf()
    {
        $transactions = Transaction::with('category')
            ->where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();

        $totalIncome  = $transactions->filter(fn($t) => $t->category?->type === 'income')->sum('amount');
        $totalExpense = $transactions->filter(fn($t) => $t->category?->type === 'expense')->sum('amount');
        $balance      = $totalIncome - $totalExpense;

        $pdf = Pdf::loadView('transactions.pdf', compact(
            'transactions', 'totalIncome', 'totalExpense', 'balance'
        ));

        return $pdf->download('laporan-keuangan-finansia.pdf');
    }
}