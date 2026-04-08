<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])->latest()->get();
        $books = Book::where('stok', '>', 0)->get();
        $users = User::where('role', 'siswa')->get();
        return view('loans.index', compact('loans', 'books', 'users'));
    }

    public function store(Request $request)
    {
        $book = Book::findOrFail($request->book_id);
        if ($book->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis!');
        }

        $book->decrement('stok');
        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'loan_date' => $request->loan_date,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman Berhasil Dicatat!');
    }

    public function update(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['return_date' => now(), 'status' => 'kembali']);
        $loan->book->increment('stok');
        return redirect()->route('loans.index')->with('success', 'Buku Telah Dikembalikan!');
    }

    public function print()
    {
        $loans = Loan::with(['user', 'book'])->latest()->get();
        return view('loans.print', compact('loans'));
    }
}