<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4">Data Produk Berhasil Disimpan</h2>

        <table class="table table-bordered">
            <tr>
                <th>Kategori Produk</th>
                <td>{{ $kategori_produk }}</td>
            </tr>
            <tr>
                <th>Nama Produk</th>
                <td>{{ $nama_produk }}</td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>{{ $stok }}</td>
            </tr>
            <tr>
                <th>Harga Produk</th>
                <td>{{ $harga_produk }}</td>
            </tr>
        </table>

        <a href="{{ url('produk/create') }}" class="btn btn-secondary">Tambah Produk Lagi</a>
    </div>
</body>
</html>
