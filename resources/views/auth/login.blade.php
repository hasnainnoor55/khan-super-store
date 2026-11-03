<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Khan Super Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f9fa, #e8f5e9);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0,0,0,.12);
        }

        .logo {
            width: 70px;
            height: 70px;
            margin: auto;
            border-radius: 50%;
            background: #198754;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        /* Password Input field inside icon style */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 45px; /* Icon ke liye space */
        }

        .toggle-password-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            z-index: 10;
        }

        .toggle-password-icon:hover {
            color: #198754;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="logo mb-3">
            <i class="fa-solid fa-store"></i>
        </div>

        <h2 class="fw-bold mb-1">Welcome Back</h2>
        <p class="text-muted">Login to Khan Super Store</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                id="email"
                class="form-control form-control-lg"
                value="{{ old('email') }}"
                required
                autofocus
            >
        </div>

        <!-- Password Field with Embedded Eye Icon -->
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">
                Password
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control form-control-lg"
                    required
                >
                <i class="fa-regular fa-eye toggle-password-icon" id="toggleIcon"></i>
            </div>
        </div>

        <div class="form-check mb-4">
            <input
                class="form-check-input"
                type="checkbox"
                name="remember"
                id="remember"
            >

            <label class="form-check-label" for="remember">
                Remember me
            </label>
        </div>

        <button type="submit" class="btn btn-success btn-lg w-100">
            <i class="fa-solid fa-right-to-bracket me-2"></i>
            Login
        </button>
    </form>

    <div class="text-center mt-4">
        <p class="mb-2">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-success fw-semibold">
                Register
            </a>
        </p>

        <a href="{{ route('home') }}" class="text-muted text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Back to Store
        </a>
    </div>

</div>

<!-- JavaScript for Embedded Toggle Icon -->
<script>
    document.getElementById('toggleIcon').addEventListener('click', function () {
        const passwordInput = document.getElementById('password');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            this.classList.remove('fa-eye');
            this.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            this.classList.remove('fa-eye-slash');
            this.classList.add('fa-eye');
        }
    });
</script>

</body>
</html>