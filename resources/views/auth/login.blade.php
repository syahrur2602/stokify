<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

    <h2>Login</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        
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

        <button type="submit">Masuk</button>
    </form>
    
</body>
</html>