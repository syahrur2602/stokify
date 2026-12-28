<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori</title>
</head>
<body>

    <h2>Detail Kategori</h2>

    <p>Nama Kategori: {{ $category->name }}</p>
    <p>Deskripsi    : {{ $category->description }}</p>

    <a href="{{ route('category.index') }}">Kembali</a>
    
</body>
</html>