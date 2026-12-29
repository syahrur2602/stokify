<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>

    <h2>Registrasi</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <div>
            <label for="input-name">Nama</label>
            <input type="text" id="input-name" name="name" value="{{ old('name') }}" required>
            <br>
        </div>

        <div>
            <label for="input-email">Email</label>
            <input type="email" id="input-email" name="email" value="{{ old('email') }}" required>
            <br>
        </div>

        <!-- nanti ditambah fitur mata, buat cek asil input password dalam bentuk teks -->
        <div>
            <label for="input-password">Password</label>
            <input type="password" id="input-password" name="password" required>
            <br>
        </div>

        <div>
            <label for="input-passwordConfirmation">Konfirmasi Password</label>
            <input type="password" id="input-passwordConfirmation" name="password_confirmation" required>
            <br>
        </div>

        <button type="submit">Daftar</button>
        <a href="{{ route('login') }}">Sudah punya akun? Masuk</a>
    </form>
    
</body>
</html>