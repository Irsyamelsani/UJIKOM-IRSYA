<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Tampilan Utama Tabel Transaksi
    public function loans()
    {
        $loans = Loan::latest()->get();
        return view('admin.loans.index', compact('loans'));
    }

    // Tampilan Form Input Transaksi
    public function createLoan()
    {
        return view('admin.loans.create');
    }

    // Proses Simpan Transaksi
    public function storeLoan(Request $request)
    {
        $request->validate([
            'peminjam' => 'required',
            'buku' => 'required',
            'tgl_pinjam' => 'required|date',
        ]);

        Loan::create([
            'peminjam' => $request->peminjam,
            'buku' => $request->buku,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status' => 'DIPINJAM',
        ]);

        return redirect()->route('loans.index')->with('success', 'Transaksi Berhasil!');
    }

    // --- FUNGSI ANGGOTA LAINNYA ---
    public function index() {
        $members = Member::all();
        return view('admin.members.index', compact('members'));
    }

    public function create() { return view('admin.members.create'); }

    public function store(Request $request) {
        $data = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:members',
            'alamat' => 'required',
        ]);
        Member::create($data);
        return redirect()->route('members.index');
    }
}