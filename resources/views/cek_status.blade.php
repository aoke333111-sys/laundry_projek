<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pesanan - Berkah Laundry</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        .status-result {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            background: #fafafa;
            text-align: left;
        }
        .status-result h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .status-item {
            margin-bottom: 10px;
            padding: 10px;
            border-left: 4px solid #2980b9;
            background: #070606;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .badge-proses  {  color: #d9f010; padding: 3px 8px; border-radius: 3px; font-size: 0.85em; }
        .badge-selesai { color: #d9ff02; padding: 3px 8px; border-radius: 3px; font-size: 0.85em; }
    </style>
</head>

<body>

    <header>
        <div class="navbar">
            <div class="logo">
                <span class="brand">Berkah Laundry</span>
                <p>Laundry Express</p>
            </div>
            <div class="nav-links">
                <a href="{{ url('/') }}" class="nav-link">Beranda</a>
                <a href="{{ route('cek_status') }}" class="nav-link">Cek Status Pesanan</a>
            </div>
        </div>
    </header>

    <main>
        <section class="reservation-form" style="padding-top: 120px; min-height: 80vh;">
            <div class="form-container">
                <h2>Cek Status Pesanan</h2>
                <p style="margin-bottom: 20px; color: #555;">Masukkan nomor WhatsApp Anda untuk mengecek status pesanan.</p>

                <form method="POST" action="{{ route('cek_status.post') }}">
                    @csrf
                    <div class="input-group">
                        <input type="tel" id="whatsapp" name="whatsapp" placeholder="Nomor Whatsapp (Cth: 08123456789)" required value="{{ old('whatsapp', $whatsapp ?? '') }}">
                    </div>
                    <button type="submit" class="btn-pickup">Cek Status 🔍</button>
                </form>

                @if(isset($reservations))
                    <div class="status-result">
                        @if($reservations->count() > 0)
                            <h3>Hasil Pencarian:</h3>
                            @foreach($reservations as $res)
                                <div class="status-item">
                                    <strong>Nama:</strong> {{ $res->nama }} <br>
                                    <strong>Layanan:</strong> {{ ucfirst($res->layanan) }} <br>
                                    <strong>Tanggal:</strong> {{ $res->created_at->format('d M Y') }} <br>
                                    <strong>Status:</strong>
                                    @if($res->status == 'Selesai')
                                        <span class="badge-selesai">{{ $res->status }}</span>
                                    @else
                                        <span class="badge-proses">{{ $res->status }}</span>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div style="background: #e74c3c; color: white; padding: 10px; border-radius: 5px;">
                                Tidak ada pesanan ditemukan untuk nomor WhatsApp tersebut.
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </main>

</body>

</html>
