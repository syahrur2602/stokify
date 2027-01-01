<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>
<body>

    <h2>Edit User</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form action="{{ route('admin.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div>
            <label for="input-name">Nama</label>
            <input type="text" id="input-name" name="name" value="{{ $user->name }}" required>
            <br>
        </div>

        <div>
            <label for="input-email">Email</label>
            <input type="email" id="input-email" name="email" value="{{ $user->email }}" required>
            <br>
        </div>

        <div>
            <label for="input-role">Role</label>

            <select name="role" id="input-role">
                <option value="admin" @selected(old('role', $user->role) == 'admin')>
                    Admin
                </option>

                <option value="staff" @selected(old('role', $user->role) == 'staff')>
                    Staff
                </option>
            </select>
            <br>
        </div>

        <div>
            <label for="input-password">Password</label>
            <input type="password" id="input-password" name="password">
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('admin.index') }}">Kembali</a>
    </form>
    
</body>
</html>