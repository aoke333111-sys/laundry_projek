<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Pelanggan - Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .badge.bronze {
            background: rgba(205, 127, 50, 0.15);
            color: #cd7f32;
            border: 1px solid rgba(205, 127, 50, 0.3);
        }
    </style>
</head>

<body>

    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <h2>Berkah Laundry<span>Admin</span></h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="{{ url('/admin/dashboard') }}"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
                    <li><a href="{{ url('/admin/pesanan') }}"><i class='bx bx-shopping-bag'></i> <span>Pesanan Masuk</span></a></li>
                    <li><a href="{{ url('/admin/pelanggan') }}" class="active"><i class='bx bx-user'></i> <span>Data Pelanggan</span></a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ url('/') }}" class="btn-logout"><i class='bx bx-log-out'></i> <span>Keluar</span></a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <h1>History Pelanggan & Total Order</h1>
            </header>

            <section class="table-container">
                <div class="table-header-tools" style="margin-bottom: 20px;">
                    <form action="{{ url('/admin/pelanggan') }}" method="GET" style="display: flex; gap: 10px; width: 100%; max-width: 450px;">
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="search-input" placeholder="Cari nama, whatsapp, alamat..." style="flex-grow: 1; width: auto;">
                        <button type="submit" class="btn-action" style="padding: 10px 20px; display: inline-flex; align-items: center; gap: 5px;"><i class='bx bx-search'></i> Cari</button>
                        @if(!empty($search))
                            <a href="{{ url('/admin/pelanggan') }}" class="btn-action" style="background-color: #95a5a6; color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;"><i class='bx bx-reset'></i> Reset</a>
                        @endif
                    </form>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Kontak</th>
                            <th>Alamat Terakhir</th>
                            <th>Jumlah Reservasi</th>
                            <th>Total Belanja</th>
                            <th>Status Member</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $customer)
                        @php
                            $status = 'Bronze';
                            $badgeClass = 'bronze';
                            if ($customer->total_order >= 10) {
                                $status = 'Gold';
                                $badgeClass = 'gold';
                            } elseif ($customer->total_order >= 5) {
                                $status = 'Silver';
                                $badgeClass = 'silver';
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $customer->nama }}</strong></td>
                            <td>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->whatsapp) }}" target="_blank" style="color: #26b1c4; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class='bx bxl-whatsapp' style="font-size: 1.1rem; color: #2ecc71;"></i> {{ $customer->whatsapp }}
                                </a>
                            </td>
                            <td>{{ $customer->alamat }}</td>
                            <td><strong style="color: #26b1c4; font-size: 1.05rem;">{{ $customer->total_order }}</strong> Kali</td>
                            <td><strong>IDR {{ number_format($customer->total_harga ?? 0, 0, ',', '.') }}</strong></td>
                            <td><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                            <td>
                                <a href="{{ url('/admin/pesanan?search='.$customer->whatsapp) }}" class="btn-action" style="text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" title="Lihat semua riwayat pesanan pelanggan ini">
                                    <i class='bx bx-list-ul'></i> Riwayat Pesanan
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #a0aab2; padding: 30px;">Belum ada riwayat pesanan pelanggan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>

</html>
