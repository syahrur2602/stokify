<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
</head>
<body>

    <h2>Detail Transaksi</h2>
    <p>Produk   : {{ $stockTransaction->product->name }}</p>
    <p>Kategori : {{ $stockTransaction->product->category->name }}</p>
    <p>Supplier : {{ $stockTransaction->supplier?->name ?? '-'}}</p>
    <p>User     : {{ $stockTransaction->user->name }}</p>
    <p>Tipe     : {{ $stockTransaction->type }}</p>
    <p>Alasan   : {{ $stockTransaction->reason }}</p>
    <p>Jumlah   : {{ $stockTransaction->quantity }}</p>
    <p>Catatan  : {{ $stockTransaction?->notes ?? '-'}}</p>
    <p>Tanggal  : {{ $stockTransaction->transaction_date->format('d-m-Y H:i') }}</p>

    <a href="{{ route('stockTransaction.index') }}">Kembali</a>
    
</body>
</html>