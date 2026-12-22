<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Cherry Pet Clinic')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            color: #5A6472;
            background: #FFFFFF;
            line-height: 1.6;
        }

        .auth-wrapper { display: flex; min-height: 100vh; }

        .auth-kiri {
            flex: 1;
            background: url('/images/auth-bg.png') center/cover no-repeat;
            position: relative;
        }
        .auth-kiri::before {
            content: '';
            position: absolute;
            inset: 0;
        }

        .auth-kanan {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #FFFFFF;
        }

        .auth-card {
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            border: 1px solid #CBD6EA;
            border-radius: 20px;
            padding: 50px 40px;
        }

        .auth-judul {
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
            color: #1C1C24;
        }
        .auth-subjudul {
            text-align: center;
            color: #8292A1;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .auth-info {
            font-size: 13px;
            color: #8292A1;
            margin-bottom: 20px;
        }

        .form-grup { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #5A6472;
        }
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #CBD6EA;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: border-color .2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #B35463;
        }
        .form-input::placeholder {
            color: #8292A1;
        }

        .password-wrapper { position: relative; }
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #8292A1;
            display: flex;
            align-items: center;
            padding: 4px;
        }
        .password-toggle svg { width: 20px; height: 20px; }
        .tersembunyi { display: none; }

        .input-wrapper { position: relative; }

        .input-icon-left {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8292A1;
            pointer-events: none;
            display: flex;
        }
        .input-icon-left svg { width: 18px; height: 18px; }

        .form-input.has-left  { padding-left: 42px; }
        .form-input.has-right { padding-right: 42px; }

        .lupa-sandi { text-align: right; margin: 10px 0 20px; }
        .lupa-sandi a {
            color: #B35463;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }
        .lupa-sandi a:hover { text-decoration: underline; }

        .tombol-masuk {
            width: 100%;
            padding: 16px;
            background: #B35463;
            color: #FFF;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: background .2s;
            margin-bottom: 20px;
        }
        .tombol-masuk:hover { background: #A63A47; }

        .link-daftar { text-align: center; font-size: 14px; color: #8292A1; }
        .link-daftar a {
            color: #B35463;
            font-weight: 600;
            text-decoration: none;
        }
        .link-daftar a:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .auth-wrapper { flex-direction: column; }
            .auth-kiri { min-height: 240px; }
            .auth-kanan { padding: 30px 20px; }
            .auth-card { padding: 30px 25px; }
            .auth-judul { font-size: 24px; }
        }
        .tersembunyi { display: none !important; }
    </style>

    @stack('styles')
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-kiri"></div>
        <div class="auth-kanan">
            @yield('isi')
        </div>
    </div>

    @stack('scripts')

</body>
</html>