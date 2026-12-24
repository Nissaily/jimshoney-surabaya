
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | Jimshoney Surabaya</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff5f8, #f8c9da);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #492538;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 38px;
            border-radius: 20px;
            box-shadow: 0 12px 35px #d9417925;
        }

        .logo {
            text-align: center;
            color: #d94179;
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .tagline {
            text-align: center;
            color: #aa7489;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #ffe7f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            margin: 0 0 10px;
        }

        .description {
            text-align: center;
            color: #956a7d;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin: 17px 0 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #efbfd0;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #e95488;
            box-shadow: 0 0 0 3px #e9548820;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            font-size: 13px;
            color: #79576a;
        }

        .remember input {
            accent-color: #e95488;
        }

        .btn {
            width: 100%;
            background: #e95488;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 10px;
            margin-top: 25px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            background: #cc3973;
        }

        .error-box {
            background: #fff0f1;
            color: #b72d48;
            border: 1px solid #f2a9b6;
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
        }

        .back {
            display: block;
            text-align: center;
            color: #d94179;
            text-decoration: none;
            margin-top: 25px;
            font-size: 14px;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #aa7489;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 28px 23px;
            }

            .logo {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <main class="login-container">

        <!-- LOGO -->
        <div class="logo">
            JIMS HONEY
        </div>

        <p class="tagline">
            You Deserve The Best
        </p>

        <!-- JUDUL LOGIN -->
        <div class="icon">
            🔐
        </div>

        <h1>Login Admin</h1>

        <p class="description">
            Masuk untuk mengelola produk, stok,
            pesanan, pembayaran, dan laporan
            penjualan Jimshoney Surabaya.
        </p>

        <!-- PESAN ERROR -->
        @if ($errors->any())
            <div class="error-box" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- FORM LOGIN ADMIN -->
        <form
            action="{{ route('admin.login.submit') }}"
            method="POST"
        >
            @csrf

            <!-- EMAIL -->
            <label for="email">
                Email Admin
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email admin"
                autocomplete="username"
                required
            >

            <!-- PASSWORD -->
            <label for="password">
                Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password admin"
                autocomplete="current-password"
                required
            >

            <!-- INGAT SAYA -->
            <label class="remember">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >
                Ingat saya
            </label>

            <!-- TOMBOL LOGIN -->
            <button type="submit" class="btn">
                Masuk ke Dashboard
            </button>

        </form>

        <!-- KEMBALI -->
        <a href="{{ route('pilih-akun') }}" class="back">
            ← Kembali ke Pilihan Akun
        </a>

        <p class="footer">
            &copy; {{ date('Y') }} Jimshoney Surabaya
        </p>

    </main>

</body>
</html>
