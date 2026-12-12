@php
    // Sesuaikan nama file logo dengan yang ada di public/images/
    $logo = 'images/logo.png';
    $bg = 'images/bgrn.jpg';
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Mangkuto Minang</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
            background-image: linear-gradient(rgba(0, 0, 0, .25), rgba(0, 0, 0, .25)), url('{{ asset($bg) }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .login-card {
            width: 100%;
            max-width: 365px;
            background: #fff;
            border-radius: 6px;
            border-top: 7px solid #1e2f45;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .35);
            overflow: hidden;
        }
        .login-body { padding: 26px 30px 20px; }
        .login-logo { max-width: 150px; max-height: 110px; object-fit: contain; }
        .login-title { font-size: 1.9rem; font-weight: 700; color: #1e2f45; margin: 6px 0 2px; }
        .login-footer { background: #f7f8fa; border-top: 1px solid #e5e7eb; text-align: center; padding: 14px; }
        .login-footer a { color: #212529; }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-body">
            <div class="text-center mb-3">
                <img src="{{ asset($logo) }}" alt="Logo" class="login-logo"
                    onerror="this.style.display='none'">
                <div class="login-title">Mangkuto Minang</div>
                <div class="text-muted">Masuk ke halaman administrator</div>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.action') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fs-5 mb-1">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        value="{{ old('username') }}" placeholder="Masukkan username"
                        autocomplete="off" autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fs-5 mb-1">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password" autocomplete="current-password">
                </div>

                <!-- Akun demo (hapus blok ini jika tidak ingin menampilkan akun) -->
                <div class="alert alert-info py-2">
                    <strong>Akun Demo</strong><br>
                    Username: admin<br>
                    Password: aditya123
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>

        <div class="login-footer">
            <a href="{{ url('/') }}">&larr; Kembali ke Website</a>
        </div>
    </div>
</body>

</html>