<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna - Berkah Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --accent: #26b1c4;
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
            --glass-bg: rgba(255, 255, 255, 0.04);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-gradient);
            color: var(--text-main);
            overflow: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 0;
            animation: float 8s ease-in-out infinite;
        }
        .blob-1 { width: 300px; height: 300px; background: rgba(38, 177, 196, 0.18); top: -80px; right: -50px; }
        .blob-2 { width: 400px; height: 400px; background: rgba(99, 102, 241, 0.12); bottom: -120px; left: -100px; animation-delay: -4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-25px) scale(1.04); }
        }

        .page-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 560px;
            z-index: 1;
            animation: fadeUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.5);
            border: 1px solid var(--glass-border);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Left Panel - Branding */
        .brand-panel {
            flex: 1;
            background: linear-gradient(160deg, rgba(38, 177, 196, 0.15) 0%, rgba(99, 102, 241, 0.1) 100%);
            backdrop-filter: blur(20px);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid var(--glass-border);
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(38, 177, 196, 0.08);
            bottom: -60px;
            left: -60px;
        }

        .brand-panel .brand-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 6px 20px rgba(38, 177, 196, 0.3);
        }

        .brand-panel h2 {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(to right, #26b1c4, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.8rem;
        }

        .brand-panel p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .brand-features {
            list-style: none;
            padding: 0;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-muted);
            font-size: 0.88rem;
            padding: 8px 0;
        }

        .brand-features li i {
            color: var(--accent);
            font-size: 1.1rem;
        }

        /* Right Panel - Form */
        .form-panel {
            flex: 1;
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-panel .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            transition: color 0.3s ease;
        }
        .form-panel .back-link:hover { color: #fff; }

        .form-panel h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .form-panel .subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.3rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            padding-left: 2.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(38, 177, 196, 0.1);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .input-wrapper:focus-within i {
            color: var(--accent);
        }

        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.8rem;
            font-family: 'Outfit', sans-serif;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(38, 177, 196, 0.35);
        }
        .btn-submit:active { transform: translateY(0); }

        .footer-links {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .footer-links a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .footer-links a:hover { color: #818cf8; }

        .alert-box {
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
            text-align: center;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: #4ade80;
        }

        @media (max-width: 768px) {
            .page-wrapper {
                flex-direction: column;
                margin: 1rem;
                min-height: auto;
            }
            .brand-panel {
                border-right: none;
                border-bottom: 1px solid var(--glass-border);
                padding: 2rem;
            }
            .brand-features { display: none; }
            .form-panel { padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="page-wrapper">
        {{-- Left: Branding --}}
        <div class="brand-panel">
            <div class="brand-icon">🧺</div>
            <h2>Berkah Laundry</h2>
            <p>Selamat datang kembali! Masuk ke akun Anda untuk membuat reservasi laundry dan melihat status pesanan.</p>
            <ul class="brand-features">
                <li><i class='bx bx-check-circle'></i> Reservasi cepat dan mudah</li>
                <li><i class='bx bx-check-circle'></i> Pilih lokasi penjemputan via peta</li>
                <li><i class='bx bx-check-circle'></i> Cek status pesanan real-time</li>
                <li><i class='bx bx-check-circle'></i> Pickup dalam 30 menit</li>
            </ul>
        </div>

        {{-- Right: Login Form --}}
        <div class="form-panel">
            <a href="{{ route('portal') }}" class="back-link"><i class='bx bx-arrow-back'></i> Kembali ke Portal</a>

            <h1>Login Pengguna</h1>
            <p class="subtitle">Masukkan email dan password untuk melanjutkan</p>

            @if(session('error'))
                <div class="alert-box alert-error">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert-box alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <div class="input-wrapper">
                        <i class='bx bx-envelope'></i>
                        <input type="email" id="email" name="email" class="input-field" placeholder="nama@email.com" required value="{{ old('email') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class='bx bx-lock-alt'></i>
                        <input type="password" id="password" name="password" class="input-field" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Masuk</button>
            </form>

            <div class="footer-links">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>
