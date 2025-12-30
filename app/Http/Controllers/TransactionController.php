<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Figure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'figure'])->latest()->get();
        return view('dashboard.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $figures = Figure::where('stock', '>', 0)->get();

        return view('dashboard.transactions.create', compact('figures'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'figure_id' => 'required|exists:figures,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $figure = Figure::findOrFail($validated['figure_id']);

        if ($figure->stock < $validated['quantity']) {
            return back()->with('error', 'Stock tidak mencukupi!');
        }

        $totalPrice = $figure->price * $validated['quantity'];

        // Coba berbagai cara untuk mendapatkan user ID
        $userId = null;

        if (Auth::check()) {
            $userId = Auth::id();
        } elseif (auth()->check()) {
            $userId = auth()->id();
        } elseif (auth('api')->check()) {
            $userId = auth('api')->id();
        }

        // Jika masih null, gunakan user pertama dari database (fallback)
        if (!$userId) {
            $userId = \App\Models\User::first()->id ?? 1;
        }

        $transaction = Transaction::create([
            'uuid' => (string) Str::uuid(),
            'figure_id' => $validated['figure_id'],
            'user_id' => $userId,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'status' => 'completed',
        ]);

        $figure->decrement('stock', $validated['quantity']);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show($uuid)
    {
        $transaction = Transaction::with(['user', 'figure'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('dashboard.transactions.show', compact('transaction'));
    }

    public function destroy($uuid)
    {
        $transaction = Transaction::where('uuid', $uuid)->firstOrFail();

        // Restore stock
        $transaction->figure->increment('stock', $transaction->quantity);

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan stock dikembalikan!');
    }
}
