<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori</title>
</head>
<body>
    <h2>Daftar Kategori</h2>
    @can('create', \App\Models\Category::class)
        <a href="{{ route('category.create') }}">Tambah Kategori</a>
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
                <th>ID</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($categories as $items)
                <tr>
                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                    <td>{{ $items->name }}</td>
                    <td>{{ $items->description }}</td>
                    <td>
                        @can('view', $items)
                            <a href="{{ route('category.show', $items->id) }}">Detail</a>
                        @endcan
                        
                        @can('update', $items)
                            <a href="{{ route('category.edit', $items->id) }}">Edit</a>
                        @endcan
                        
                        @can('delete', $items)
                            <form action="{{ route('category.destroy', $items->id) }}" method="POST">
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

    {{ $categories->links('pagination::simple-tailwind') }}

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
</body>
</html>