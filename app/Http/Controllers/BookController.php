<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Menampilkan daftar buku untuk ADMIN (Tabel)
     */
    public function indexAdmin()
    {
        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

    /**
     * Menampilkan daftar buku untuk USER (Katalog Card)
     */
    public function indexUser()
    {
        $books = Book::latest()->get();
        return view('user.katalog', compact('books'));
    }

    /**
     * Form Tambah Buku
     */
    public function create()
    {
        return view('admin.books.create');
    }

    /**
     * Simpan Buku Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ]);

        Book::create([
            'judul'    => $request->judul,
            'penulis'  => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun'    => $request->tahun_terbit, // Map ke kolom 'tahun' di DB
            'stok'     => $request->stok,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Form Edit Buku
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    /**
     * Update Data Buku
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'        => 'required',
            'penulis'      => 'required',
            'penerbit'     => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ]);

        $book = Book::findOrFail($id);
        $book->update([
            'judul'    => $request->judul,
            'penulis'  => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun'    => $request->tahun_terbit,
            'stok'     => $request->stok,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Hapus Buku
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}