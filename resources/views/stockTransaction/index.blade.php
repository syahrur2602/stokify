<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Transaksi</title>
</head>
<body>

    <h2>Daftar Transaksi</h2>
    <a href="{{ route('stockTransaction.create') }}">Tambah Transaksi</a>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Tipe</th>
                <th>Alasan</th>
                <th>Jumlah</th>
                <th>Supplier</th>
                <th>Dicatat oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($stockTransactions as $item)
                <tr>
                    <td>{{ $stockTransactions->firstItem() + $loop->index }}</td>
                    <td>{{ $item->transaction_date->format('d-m-Y H:i') }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                    <td>{{ $item->reason }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->supplier->name ?? '-' }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>
                        <a href="{{ route('stockTransaction.show', $item->id) }}">Lihat Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $stockTransactions->links('pagination::simple-tailwind') }}

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
    
</body>
</html>