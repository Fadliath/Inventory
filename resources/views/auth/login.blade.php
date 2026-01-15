<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sahabat Sukses Electric</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
        }
        .login-wrapper {
            min-height: 100vh;
            display: grid;
            place-items: center;
        }
        .card-login {
            max-width: 420px;
            width: 100%;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 16px;
        }
        .logo-login {
            max-width: 240px;
            height: auto;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="card card-login">
        <div class="card-body p-4">

            <div class="text-center mb-3">
                <!-- LOGO -->
                <img src="{{ asset('images/logos.png') }}" alt="Logo Perusahaan" class="logo-login mb-2">
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username / Email</label>
                    <input
                        type="text"
                        name="login"
                        class="form-control"
                        placeholder="username atau email"
                        value="{{ old('login') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="password"
                        required
                    >
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Ingat saya
                    </label>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    Masuk
                </button>
            </form>
        </div>

        <div class="text-center small text-muted pb-3">
            &copy; {{ date('Y') }} Sahabat Sukses Electric
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
