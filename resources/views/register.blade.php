<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Portofolio Bara</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #080d18;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: white;
        }

        .wrapper {
            width: 950px;
            max-width: 100%;
            display: flex;
            background: #111827;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid #263449;
        }

        .left {
            width: 45%;
            background: linear-gradient(145deg, #2563eb, #172554);
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left h1 {
            font-size: 38px;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .left h1 span {
            color: #bfdbfe;
        }

        .left p {
            color: #dbeafe;
            line-height: 1.8;
            font-size: 15px;
        }

        .left .tagline {
            margin-top: 35px;
            font-size: 12px;
            letter-spacing: 2px;
            color: #bfdbfe;
        }

        .right {
            width: 55%;
            padding: 45px 50px;
        }

        .brand {
            color: #60a5fa;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .right h2 {
            font-size: 29px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            color: #e5e7eb;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 9px;
            color: white;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        input::placeholder {
            color: #6b7280;
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .register-btn:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #9ca3af;
            font-size: 14px;
        }

        .login-link a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-link {
            text-align: center;
            margin-top: 12px;
            font-size: 13px;
        }

        .back-link a {
            color: #9ca3af;
            text-decoration: none;
        }

        .back-link a:hover {
            color: #60a5fa;
        }

        .error {
            background: #450a0a;
            border: 1px solid #991b1b;
            color: #fca5a5;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }

        @media (max-width: 700px) {
            .left {
                display: none;
            }

            .right {
                width: 100%;
                padding: 35px 25px;
            }

            .wrapper {
                max-width: 450px;
            }
        }
    </style>
</head>
<body>

    <div class="wrapper">

        <div class="left">
            <h1>CREATE YOUR <span>ACCOUNT.</span></h1>

            <p>
                Bergabung dan kenali lebih jauh Portofolio Bara.
                Buat akun untuk mengakses halaman portofolio
                dan melihat berbagai karya serta pengalaman saya.
            </p>

            <div class="tagline">
                PERSONAL PORTFOLIO WEBSITE
            </div>
        </div>

        <div class="right">

            <div class="brand">PORTOFOLIO BARA.</div>

            <h2>Create Account</h2>

            <p class="subtitle">
                Silakan isi data berikut untuk membuat akun baru.
            </p>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        required
                    >
                </div>

                <button type="submit" class="register-btn">
                    Create Account
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login sekarang</a>
            </div>

            <div class="back-link">
                <a href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
            </div>

            <div class="footer">
                &copy; 2026 Portofolio Bara. All Rights Reserved.
            </div>

        </div>

    </div>

</body>
</html>