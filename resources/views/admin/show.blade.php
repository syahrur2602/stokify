<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User</title>
</head>
<body>

    <h2>Detail User</h2>
    <p>Nama  : {{ $user->name }}</p>
    <p>Email : {{ $user->email }}</p>
    <p>Status: {{ $user->is_active ? "Aktif" : "Nonaktif" }}</p>
    <p>Role  : {{ $user->role }}</p>

    <h2>Riwayat Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($transactions as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->type }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->transaction_date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <a href="{{ route('admin.index') }}">Kembali</a>
</body>
</html>