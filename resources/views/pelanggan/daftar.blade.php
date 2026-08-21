@extends('layouts.app')

@section('title', 'Daftar Pelanggan')

@section('content')
    <h1 class="mb-4">Daftar Pelanggan</h1>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Nomor HP</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->nomor_hp }}</td>
                            <td>{{ $item->email }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">Belum ada data pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $pelanggan->links() }}
        </div>
    </div>
@endsection
