<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Kyuto Mochi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-body d-flex justify-content-center align-items-center vh-100">
    <div class="login-card card p-4 shadow-lg text-center fade-in">
        <h4 class="mb-3 login-title">
            <i class="fa-solid fa-cookie-bite me-2 text-pink"></i>
            <span class="fw-bold text-pink">Kyuuto Mochi</span>
        </h4>
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="mb-3 text-start">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control login-input" required>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control login-input" required>
            </div>
            <button class="btn btn-login w-100 mt-2" type="submit">Login</button>
        </form>
    </div>
    <script>
        document.querySelectorAll('.login-input').forEach(input => {
            input.addEventListener('focus', () => input.classList.add('focus'));
            input.addEventListener('blur', () => input.classList.remove('focus'));
        });
    </script>
</body>
</html>
