<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Dimsum Maknyus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            overflow-x: hidden;
            background: linear-gradient(-45deg, #fff7ed, #ffedd5, #fed7aa, #fff1e6);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: 28px;
            padding: 38px;
            box-shadow: 0 25px 70px rgba(154, 52, 18, .16);
            backdrop-filter: blur(15px);
            animation: cardEnter .7s ease;
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(30px) scale(.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .logo-wrapper {
            width: 115px;
            height: 115px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 25px;
            background: #fff7ed;
            box-shadow: 0 8px 25px rgba(154, 52, 18, .10);
            animation: logoFloat 3s ease-in-out infinite;
        }

        .logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .brand {
            color: #9a3412;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .subtitle {
            color: #78716c;
            font-size: 13px;
        }

        .customer-btn {
            background: linear-gradient(135deg, #9a3412, #c2410c);
            color: white;
            border: none;
            border-radius: 15px;
            padding: 15px;
            font-weight: 700;
            transition: .3s;
        }

        .customer-btn:hover {
            background: linear-gradient(135deg, #7c2d12, #9a3412);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(154, 52, 18, .2);
        }

        .role-btn {
            width: 100%;
            border: 1.5px solid #fed7aa;
            background: #fff7ed;
            border-radius: 15px;
            padding: 16px 10px;
            color: #9a3412;
            font-weight: 600;
            transition: .3s;
        }

        .role-btn:hover {
            transform: translateY(-3px);
            border-color: #ea580c;
            box-shadow: 0 8px 18px rgba(234, 88, 12, .10);
        }

        .role-btn.active {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            border-color: #ea580c;
            color: white;
            box-shadow: 0 8px 20px rgba(234, 88, 12, .2);
        }

        .role-icon {
            display: block;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #e7e5e4;
            transition: .3s;
        }

        .form-control:focus {
            border-color: #ea580c;
            box-shadow: 0 0 0 4px rgba(234, 88, 12, .10);
        }

        .login-submit {
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .login-submit:hover {
            background: linear-gradient(135deg, #c2410c, #9a3412);
            color: white;
            transform: translateY(-2px);
        }

        .login-submit:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #78716c;
            cursor: pointer;
        }

        .login-form {
            display: none;
        }

        .login-form.show {
            display: block;
            animation: formEnter .4s ease;
        }

        @keyframes formEnter {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .role-label {
            display: inline-block;
            background: #ffedd5;
            color: #9a3412;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .footer-text {
            color: #a8a29e;
            font-size: 11px;
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }

            .login-card {
                padding: 25px;
                border-radius: 22px;
            }

            .logo-wrapper {
                width: 95px;
                height: 95px;
            }

            .logo {
                width: 75px;
                height: 75px;
            }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">

        <div class="logo-wrapper">
            <img src="{{ asset('images/logo-dimsum.jpeg') }}"
                 alt="Logo Dimsum Maknyus"
                 class="logo">
        </div>

        <h2 class="brand">Dimsum Maknyus</h2>

        <p class="subtitle">
            Selamat Datang
        </p>

    </div>

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger rounded-3 small">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success rounded-3 small">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 small">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- AKSES PELANGGAN --}}
    <a href="{{ route('home') }}"
       class="btn customer-btn w-100 mb-4">
        🛍️ Lanjut sebagai Pelanggan
    </a>

    <div class="text-center mb-3">
        <small class="text-muted">
            ── Login khusus pengelola ──
        </small>
    </div>

    {{-- PILIH ROLE --}}
    <div class="row g-3 mb-4">

        <div class="col-6">
            <button type="button"
                    class="role-btn"
                    id="adminBtn"
                    onclick="showLogin('admin')">

                <span class="role-icon">👨‍💼</span>
                Login Admin
            </button>
        </div>

        <div class="col-6">
            <button type="button"
                    class="role-btn"
                    id="directorBtn"
                    onclick="showLogin('director')">

                <span class="role-icon">📊</span>
                Login Direktur
            </button>
        </div>

    </div>

    {{-- FORM LOGIN --}}
    <form action="{{ route('login.process') }}"
          method="POST"
          id="loginForm"
          class="login-form">

        @csrf

        <input type="hidden"
               name="role"
               id="selectedRole">

        <div class="text-center mb-3">
            <span class="role-label" id="roleLabel"></span>

            <h5 class="fw-bold" id="formTitle"></h5>

            <p class="text-muted small">
                Masukkan email dan password akun kamu.
            </p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold small">
                Email
            </label>

            <input type="email"
                   name="email"
                   id="email"
                   class="form-control"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email"
                   autocomplete="username"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold small">
                Password
            </label>

            <div class="password-wrapper">
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       autocomplete="current-password"
                       required>

                <button type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        id="togglePassword">
                    👁️
                </button>
            </div>
        </div>

        <button type="submit"
                class="btn login-submit w-100"
                id="loginSubmit">

            <span id="submitText">Login Sekarang →</span>
        </button>

    </form>

    <div class="text-center mt-4">
        <small class="footer-text">
            © {{ date('Y') }} Dimsum Maknyus
            <br>
            Rasa Boleh Tanding Harga Bersaing
        </small>
    </div>

</div>

<script>
    function showLogin(role) {

        const loginForm = document.getElementById('loginForm');
        const selectedRole = document.getElementById('selectedRole');
        const formTitle = document.getElementById('formTitle');
        const roleLabel = document.getElementById('roleLabel');

        const adminBtn = document.getElementById('adminBtn');
        const directorBtn = document.getElementById('directorBtn');

        loginForm.classList.remove('show');

        selectedRole.value = role;

        if (role === 'admin') {
            formTitle.innerText = 'Login Admin';
            roleLabel.innerText = '👨‍💼 AKSES ADMIN';
        } else {
            formTitle.innerText = 'Login Direktur';
            roleLabel.innerText = '📊 AKSES DIREKTUR';
        }

        adminBtn.classList.toggle('active', role === 'admin');
        directorBtn.classList.toggle('active', role === 'director');

        setTimeout(() => {
            loginForm.classList.add('show');
        }, 50);
    }

    function togglePassword() {

        const password = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        if (password.type === 'password') {
            password.type = 'text';
            toggleButton.innerText = '🙈';
        } else {
            password.type = 'password';
            toggleButton.innerText = '👁️';
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function () {

        const submitButton = document.getElementById('loginSubmit');
        const submitText = document.getElementById('submitText');

        submitButton.disabled = true;
        submitText.innerText = 'Memproses login...';
    });

    // Membuka kembali role yang dipilih jika login gagal
    const oldRole = @json(old('role'));

    if (oldRole === 'admin' || oldRole === 'director') {
        showLogin(oldRole);
    }
</script>

</body>
</html>
