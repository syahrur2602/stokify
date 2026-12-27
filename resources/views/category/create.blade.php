<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
</head>
<body>

    <h2>Tambah Kategori</h2>

    <form action="{{ route('category.store') }}" method="POST">
        @csrf

        <div>
            <label for="input-name">Nama Kategori</label>
            <input type="text" id="input-name" name="name" required>
        </div>

        <div>
            <label for="input-description">Deskripsi</label>
            <input type="text" id="input-description" name="description">
        </div>

        <button type="submit">Tambah</button>
        <a href="{{ route('category.index') }}">Kembali</a>
    </form>
    
</body>
</html>