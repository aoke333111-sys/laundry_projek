<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Berkah Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --accent: #a78bfa;
            --cyan: #26b1c4;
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

        /* Animated background blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 0;
            animation: float 8s ease-in-out infinite;
        }

        .blob-1 {
            width: 350px;
            height: 350px;
            background: rgba(99, 102, 241, 0.18);
            top: -80px;
            right: -50px;
            animation-delay: 0s;
        }

        .blob-2 {
            width: 450px;
            height: 450px;
            background: rgba(168, 85, 247, 0.12);
            bottom: -120px;
            left: -100px;
            animation-delay: -4s;
        }

        .blob-3 {
            width: 250px;
            height: 250px;
            background: rgba(38, 177, 196, 0.12);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -2s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        /* Grid dots overlay */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
        }

        .portal-container {
            width: 100%;
            max-width: 860px;
            padding: 3rem;
            z-index: 1;
            animation: fadeUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .header .brand-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1.2rem;
            box-shadow: 0 8px 30px rgba(99, 102, 241, 0.3);
        }

        .header h1 {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(to right, #818cf8, #c084fc, #26b1c4);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 4s linear infinite;
            margin-bottom: 0.6rem;
            letter-spacing: -0.5px;
        }

        @keyframes shimmer {
            to { background-position: 200% center; }
        }

        .header p {
            color: var(--text-muted);
            font-size: 1.1rem;
            font-weight: 400;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        .card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-decoration: none;
            color: var(--text-main);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1rem;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .card:hover::before {
            opacity: 1;
        }

        .card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 20px 40px -12px rgba(99, 102, 241, 0.25);
        }

        .card-icon {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            transition: transform 0.4s ease;
        }

        .card:hover .card-icon {
            transform: scale(1.1) rotate(-3deg);
        }

        .card-user .card-icon {
            background: linear-gradient(135deg, rgba(38, 177, 196, 0.2), rgba(38, 177, 196, 0.05));
            border: 1px solid rgba(38, 177, 196, 0.25);
            color: #26b1c4;
        }

        .card-admin .card-icon {
            background: linear-gradient(135deg, rgba(167, 139, 250, 0.2), rgba(167, 139, 250, 0.05));
            border: 1px solid rgba(167, 139, 250, 0.25);
            color: #a78bfa;
        }

        .card h3 {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .card .card-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .card .card-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 50px;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .card-user .card-badge {
            background: rgba(38, 177, 196, 0.12);
            color: #26b1c4;
            border: 1px solid rgba(38, 177, 196, 0.2);
        }

        .card-admin .card-badge {
            background: rgba(167, 139, 250, 0.12);
            color: #a78bfa;
            border: 1px solid rgba(167, 139, 250, 0.2);
        }

        .card .card-features {
            list-style: none;
            margin-top: 0.5rem;
            padding: 0;
            text-align: left;
            width: 100%;
        }

        .card .card-features li {
            font-size: 0.85rem;
            color: var(--text-muted);
            padding: 6px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card .card-features li i {
            font-size: 1rem;
        }

        .card-user .card-features li i { color: #26b1c4; }
        .card-admin .card-features li i { color: #a78bfa; }

        @media (max-width: 768px) {
            .cards-grid {
                grid-template-columns: 1fr;
            }
            .portal-container {
                padding: 1.5rem;
                margin: 1rem;
            }
            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="portal-container">
        <div class="header">
            <div class="brand-icon">🧺</div>
            <h1>Berkah Laundry</h1>
            <p>Pilih cara masuk untuk melanjutkan layanan Anda</p>
        </div>

        <div class="cards-grid">
            {{-- Card Pengguna --}}
            <a href="{{ route('login') }}" class="card card-user">
                <div class="card-icon">
                    <i class='bx bx-user'></i>
                </div>
                <h3>Masuk Sebagai Pelanggan</h3>
                <p class="card-desc">Login atau daftar akun baru untuk membuat reservasi laundry dan cek status pesanan Anda.</p>
                <ul class="card-features">
                    <li><i class='bx bx-check-circle'></i> Login dengan email & password</li>
                    <li><i class='bx bx-check-circle'></i> Daftar akun baru (gratis)</li>
                    <li><i class='bx bx-check-circle'></i> Reservasi & cek status pesanan</li>
                </ul>
                <span class="card-badge"><i class='bx bx-right-arrow-alt'></i> Login / Register</span>
            </a>

            {{-- Card Admin --}}
            <a href="{{ route('admin.login') }}" class="card card-admin">
                <div class="card-icon">
                    <i class='bx bx-shield-quarter'></i>
                </div>
                <h3>Masuk Sebagai Admin</h3>
                <p class="card-desc">Akses dashboard pengelola untuk mengelola pesanan, pelanggan, dan laporan keuangan.</p>
                <ul class="card-features">
                    <li><i class='bx bx-check-circle'></i> Login dengan kredensial admin</li>
                    <li><i class='bx bx-check-circle'></i> Kelola pesanan & pelanggan</li>
                    <li><i class='bx bx-check-circle'></i> Lihat laporan & pendapatan</li>
                </ul>
                <span class="card-badge"><i class='bx bx-lock-alt'></i> Khusus Admin</span>
            </a>
        </div>
    </div>
</body>
</html>
