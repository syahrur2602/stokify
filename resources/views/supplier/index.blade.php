<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Supplier</title>
</head>
<body>

    <h2>Daftar Supplier</h2>
    @can('create', \App\Models\Supplier::class)
        <a href="{{ route('supplier.create') }}">Tambah Supplier</a>
    @endcan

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
                    <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                    <td>{{ $items->name }}</td>
                    <td>{{ $items->phone }}</td>
                    <td>{{ $items->email }}</td>
                    <td>{{ $items->address }}</td>
                    <td>
                        @can('view', $items)
                            <a href="{{ route('supplier.show', $items->id) }}">Detail</a>
                        @endcan
                        
                        @can('update', $items)
                            <a href="{{ route('supplier.edit', $items->id) }}">Edit</a>
                        @endcan
                        
                        @can('delete', $items)
                            <form action="{{ route('supplier.destroy', $items->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $suppliers->links('pagination::simple-tailwind') }}

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
    
</body>
</html>