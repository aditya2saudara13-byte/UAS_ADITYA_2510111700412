<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Mangkuto Minang</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body class="login-page">
    <div class="login-card">
        <div class="login-side">
            <a href="{{ url('/') }}" class="brand">Mangkuto Minang</a>
            <div>
                <div class="kicker mb-2">Masakan Minang &amp; Nusantara</div>
                <h2>Kelola Dapur Resto Nusantara</h2>
            </div>
        </div>

        <div class="login-form">
            <div class="kicker mb-2">Halaman Administrator</div>
            <h1 class="mb-4">Login Admin</h1>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.action') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="off" autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password" autocomplete="current-password">
                </div>

                <!-- Akun demo (hapus blok ini jika tidak ingin ditampilkan) -->
                <div class="login-demo mb-3">
                    <strong>Akun Demo</strong><br>
                    Username: admin &middot; Password: aditya123
                </div>

                <button type="submit" class="btn btn-mm rounded-pill w-100 py-2 fw-semibold">Login</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ url('/') }}" class="section-link">&larr; Kembali ke Website</a>
            </div>
        </div>
    </div>
</body>

</html>