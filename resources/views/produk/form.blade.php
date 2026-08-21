<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4">Tambah Data Produk</h2>

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <b>Perhatian</b>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('produk/create') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="kategori_produk" class="form-label">Kategori Produk</label>
                <select name="kategori_produk" id="kategori_produk" class="form-select">
                    <option value="" disabled @selected(old('kategori_produk') === null)>-- Pilih Kategori --</option>
                    <option value="elektronik" @selected(old('kategori_produk') == 'elektronik')>Elektronik</option>
                    <option value="pakaian" @selected(old('kategori_produk') == 'pakaian')>Pakaian</option>
                    <option value="makanan" @selected(old('kategori_produk') == 'makanan')>Makanan</option>
                    <option value="lainnya" @selected(old('kategori_produk') == 'lainnya')>Lainnya</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" id="nama_produk" class="form-control" value="{{ old('nama_produk') }}">
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" class="form-control" value="{{ old('stok') }}">
            </div>

            <div class="mb-3">
                <label for="harga_produk" class="form-label">Harga Produk</label>
                <input type="number" name="harga_produk" id="harga_produk" class="form-control" value="{{ old('harga_produk') }}">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</body>
</html>
