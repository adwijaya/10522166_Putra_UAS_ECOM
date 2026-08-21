<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Produk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalPelanggan = Pelanggan::count();

        return view('dashboard', compact('totalProduk', 'totalPelanggan'));
    }

    public function produk()
    {
        $produk = Produk::orderBy('id')->paginate(15);

        return view('produk.daftar', compact('produk'));
    }

    public function pelanggan()
    {
        $pelanggan = Pelanggan::orderBy('id')->paginate(15);

        return view('pelanggan.daftar', compact('pelanggan'));
    }
}
