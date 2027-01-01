<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat User</title>
</head>
<body>

    <h2>Buat User</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif
    
    <form action="{{ route('admin.store') }}" method="POST">
        @csrf

        <div>
            <label for="input-name">Nama</label>
            <input type="text" id="input-name" name="name" required>
            <br>
        </div>

        <div>
            <label for="input-email">Email</label>
            <input type="email" id="input-email" name="email" required>
            <br>
        </div>

        <div>
            <select name="role" id="input-role" required>
                <option value="" disabled selected>-- Pilih Role --</option>
                <option value="staff" @selected(old('role') == 'staff')>Staff</option>
                <option value="admin" @selected(old('role') == 'admin')>Admin</option>
            </select>
        </div>

        <div>
            <label for="input-password">Password</label>
            <input type="password" id="input-password" name="password" required>
            <br>
        </div>

        <button type="submit">Buat</button>
        <a href="{{ route('admin.index') }}">Kembali</a>
    </form>
</body>
</html>