<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Response; // <-- Pastikan ini ada
use Illuminate\Support\Facades\Auth; // <-- Pastikan ini ada

class TransactionController extends Controller
{
    /**
     * (ADMIN ONLY) Menampilkan semua transaksi.
     */
    public function index()
    {
        // Eager load relasi 'user' dan 'book' agar lebih efisien
        $transactions = Transaction::with(['user', 'book'])->get();
        return response()->json($transactions);
    }

    /**
     * (CUSTOMER ONLY) Menyimpan transaksi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
            'status' => 'sometimes|string|in:pending,paid,shipped',
        ]);

        // Ambil ID user yang sedang login
        // JANGAN PERNAH percaya user_id dari request body
        $validated['user_id'] = Auth::id(); 

        $transaction = Transaction::create($validated);

        // Muat relasi agar respons JSON lebih informatif
        $transaction->load(['user', 'book']);

        return response()->json($transaction, 201);
    }

    /**
     * (CUSTOMER ONLY) Menampilkan detail transaksi.
     */
    public function show(Transaction $transaction)
    {
        // LOGIKA KEAMANAN:
        // Cek apakah user_id di transaksi ini SAMA DENGAN ID user yang sedang login.
        if (Auth::id() !== $transaction->user_id) {
            return response()->json(['message' => 'Forbidden: You do not own this transaction.'], 403);
        }

        // Jika lolos, tampilkan
        return response()->json($transaction->load(['user', 'book']));
    }

    /**
     * (CUSTOMER ONLY) Mengupdate transaksi.
     */
    public function update(Request $request, Transaction $transaction)
    {
        // LOGIKA KEAMANAN (SAMA DENGAN SHOW):
        // Pastikan user hanya bisa mengupdate transaksi miliknya sendiri.
        if (Auth::id() !== $transaction->user_id) {
            return response()->json(['message' => 'Forbidden: You do not own this transaction.'], 403);
        }

        $validated = $request->validate([
            'quantity' => 'sometimes|integer|min:1',
            'total_price' => 'sometimes|numeric',
            'status' => 'sometimes|string|in:pending,paid,shipped',
            // book_id dan user_id biasanya tidak boleh diubah
        ]);

        $transaction->update($validated);

        // Muat relasi agar respons JSON lebih informatif
        return response()->json($transaction->load(['user', 'book']));
    }

    /**
     * (ADMIN ONLY) Menghapus transaksi.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        
        // 204 No Content adalah respons standar untuk delete sukses
        return response()->noContent(); // atau return response(null, 204);
    }
}
