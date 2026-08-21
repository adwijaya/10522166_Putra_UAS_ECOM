<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $nama = 'Belajar Laravel';
        $alamat = 'Bandung';
        $hobi = ['Membaca', 'Menulis', 'Olahraga'];

        return view('produk.index', compact('nama', 'alamat', 'hobi'));
    }

    public function create()
    {
        return view('produk.form');
    }

    public function store(Request $request)
    {
        $rules = [
            'kategori_produk' => 'required|in:elektronik,pakaian,makanan,lainnya',
            'nama_produk' => 'required|string|max:255',
            'stok' => 'required|integer|min:1',
            'harga_produk' => 'required|numeric|min:1000',
        ];

        $validated = $request->validate($rules);

        return view('produk.show', $validated);
    }
}
