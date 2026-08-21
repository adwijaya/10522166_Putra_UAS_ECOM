<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belajar Laravel</title>
</head>
<body>
    <h1>Halo, {{ $nama }}!</h1>
    <p>Alamat saya di {{ $alamat }}.</p>
    <p>Hobi saya adalah:</p>
    <ul>
        @foreach ($hobi as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
</body>
</html>
