<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Supplier</title>
</head>
<body>

    <h2>Daftar Supplier</h2>
    <a href="{{ route('supplier.create') }}">Tambah Supplier</a>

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
                <th>Nama</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($suppliers as $items)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $items->name }}</td>
                    <td>{{ $items->phone }}</td>
                    <td>{{ $items->email }}</td>
                    <td>{{ $items->address }}</td>
                    <td>
                        <a href="{{ route('supplier.show', $items->id) }}">Detail</a>
                        <a href="{{ route('supplier.edit', $items->id) }}">Edit</a>
                        <form action="{{ route('supplier.destroy', $items->id) }}" method="POST">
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