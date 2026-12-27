<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit kategori</title>
</head>
<body>
    <h2>Edit Kategori</h2>

    <form action="{{ route('category.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="input-name">Nama Kategori</label>
            <input type="text" id="input-name" name="name" value="{{ $category->name }}" required>
        </div>

        <div>
            <label for="input-description">Deskripsi</label>
            <input type="text" id="input-description" name="description" value="{{ $category->description }}">
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('category.index') }}">Kembali</a>
    </form>
    
</body>
</html>