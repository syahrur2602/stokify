<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier</title>
</head>
<body>

    <h2>Edit Supplier</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="input-name">Nama Supplier</label>
            <input type="text" id="input-name" name="name" value="{{ $supplier->name }}" required>
            <br>
        </div>

        <div>
            <label for="input-phone">No HP</label>
            <input type="text" id="input-phone" name="phone" value="{{ $supplier->phone }}">
            <br>
        </div>

        <div>
            <label for="input-email">Email</label>
            <input type="email" id="input-email" name="email" value="{{ $supplier->email }}">
            <br>
        </div>

        <div>
            <label for="input-address">Alamat</label>
            <input type="text" id="input-address" name="address" value="{{ $supplier->address }}">
            <br>
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('supplier.index') }}">Kembali</a>
    </form>
    
</body>
</html>