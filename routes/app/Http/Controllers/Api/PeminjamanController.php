<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // 1. LIHAT DAFTAR PINJAMAN SAYA (GET)
    public function index()
    {
        try {
            // Mengambil data pinjaman milik user yang login + info bukunya
            $peminjaman = Peminjaman::with('book')
                          ->where('user_id', Auth::id())
                          ->get();

            return response()->json([
                'message' => 'Daftar peminjaman berhasil dimuat',
                'data' => $peminjaman
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memuat data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // 2. PINJAM BUKU (POST)
    public function store(Request $request)
    {
        try {
            $request->validate([
                'book_id' => 'required|exists:books,id',
                'tanggal_kembali' => 'required|date',
            ]);

            $book = Book::findOrFail($request->book_id);

            if ($book->stok <= 0) {
                return response()->json(['message' => 'Stok buku habis!'], 400);
            }

            $book->decrement('stok');

            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'book_id' => $request->book_id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'Dipinjam',
            ]);

            return response()->json(['message' => 'Peminjaman Berhasil!', 'data' => $peminjaman], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan sistem', 'error' => $e->getMessage()], 500);
        }
    }

    // 3. BALIKIN BUKU (PUT)
    public function update(Request $request, $id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status === 'Dikembalikan') {
                return response()->json(['message' => 'Buku ini sudah dikembalikan!'], 400);
            }

            $peminjaman->update(['status' => 'Dikembalikan']);

            $book = Book::findOrFail($peminjaman->book_id);
            $book->increment('stok');

            return response()->json(['message' => 'Buku berhasil dikembalikan!', 'data' => $peminjaman], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memproses pengembalian', 'error' => $e->getMessage()], 500);
        }
    }
}