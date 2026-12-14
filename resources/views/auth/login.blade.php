<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Sarana Kantin Al Hasra</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<div class="login-bg p-3">
    <div class="card border-0 shadow-lg rounded-4" style="width:100%;max-width:420px">
        <div class="card-body p-4">
            <div class="text-center mb-3"><i class="bi bi-shop text-brand fs-1"></i><h4 class="fw-bold mb-0">Login Admin</h4><div class="text-muted small">Sarana Kantin Al Hasra</div></div>
            @include('partials.flash')
            <form method="POST" action="{{ route('login.proses') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-brand w-100">Login</button>
            </form>
            <div class="alert alert-warning small mt-3 mb-2"><strong>Akun penguji:</strong><br>Username: <code>admin</code><br>Password: <code>admin12345</code></div>
            <a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke beranda</a>
        </div>
    </div>
</div>
</body>
</html>
