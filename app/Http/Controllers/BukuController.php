<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    // Menampilkan data buku
    public function index()
    {
        $bukus = Buku::all();

        return view('buku.index', compact('bukus'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        return view('buku.create');
    }

    // Menyimpan data buku
    public function store(Request $request)
    {
         // Validasi input
        $request->validate([
            'kode_buku' => 'required|unique:buku,kode_buku',
            'judul_buku' => 'required',
            'kategori' => 'required'
        ]);

        // Menyimpan data ke database
        Buku::create($request->all());

         // Redirect ke halaman data
        return redirect('/buku')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
