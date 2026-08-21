@extends('layouts.app')

@section('title', 'Dashboard E-Commerce')

@section('content')
    <h1 class="mb-4">Dashboard</h1>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card text-bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <p class="display-5 mb-3">{{ $totalProduk }}</p>
                    <a href="{{ url('produk') }}" class="btn btn-light btn-sm">Lihat Daftar Produk &raquo;</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card text-bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Pelanggan</h5>
                    <p class="display-5 mb-3">{{ $totalPelanggan }}</p>
                    <a href="{{ url('pelanggan') }}" class="btn btn-light btn-sm">Lihat Daftar Pelanggan &raquo;</a>
                </div>
            </div>
        </div>
    </div>
@endsection
