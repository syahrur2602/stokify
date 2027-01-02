<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
</head>
<body>

    <h2>Daftar User</h2>
    <a href="{{ route('admin.create') }}">Tambah User</a>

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
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $item)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->role }}</td>
                    <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif'}}</td>
                    <td>
                        <a href="{{ route('admin.show', $item->id) }}">Detail</a>
                        <a href="{{ route('admin.edit', $item->id) }}">Edit</a>
                        <form action="{{ route('admin.toggle', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit">Ubah Status</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links('pagination::simple-tailwind') }}
    
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>
</body>
</html>