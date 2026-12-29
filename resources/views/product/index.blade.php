<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
</head>
<body>
    <h2>Daftar Produk</h2>
    <a href="{{ route('product.create') }}">Tambah Produk</a>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>SKU</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($products as $items)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $items->sku }}</td>
                    <td>{{ $items->name }}</td>
                    <td>{{ $items->category->name }}</td>
                    <td>Rp {{ number_format($items->selling_price, 0, ',', '.') }}</td>
                    <td>
                    {{ $items->stock }}
                    @if ($items->stock <= $items->minimum_stock)
                    <small>(menipis)</small>
                    @endif
                    </td>
                    <td>
                        <a href="{{ route('product.show', $items->id) }}">Detail</a>
                        <a href="{{ route('product.edit', $items->id) }}">Edit</a>
                        <form action="{{ route('product.destroy', $items->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
</body>
</html>