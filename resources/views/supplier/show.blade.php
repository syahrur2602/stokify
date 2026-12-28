<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Supplier</title>
</head>
<body>

    <h2>Detail Supplier</h2>

    <p>Nama Supplier: {{ $supplier->name }}</p>
    <p>No HP: {{ $supplier->phone }}</p>
    <p>Email: {{ $supplier->email }}</p>
    <p>Alamat: {{ $supplier->address }}</p>

    <a href="{{ route('supplier.index') }}">Kembali</a>
    
</body>
</html>