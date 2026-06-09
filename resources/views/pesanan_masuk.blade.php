<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
                    <li><a href="{{ url('/admin/pesanan') }}" class="active"><i class='bx bx-shopping-bag'></i> <span>Pesanan Masuk</span></a></li>
                    <li><a href="{{ url('/admin/pelanggan') }}"><i class='bx bx-user'></i> <span>Data Pelanggan</span></a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ url('/') }}" class="btn-logout"><i class='bx bx-log-out'></i> <span>Keluar</span></a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <h1>Daftar Pesanan Masuk</h1>
                <form action="{{ url('/admin/pesanan') }}" method="GET" class="search-box" style="display: flex; gap: 8px;">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, whatsapp, alamat...">
                    <button type="submit" class="btn-action" style="padding: 10px 15px; display: inline-flex; align-items: center; justify-content: center;"><i class='bx bx-search'></i></button>
                    @if(!empty($search))
                        <a href="{{ url('/admin/pesanan') }}" class="btn-action" style="background-color: #95a5a6; color: white; text-decoration: none; padding: 10px 15px; display: inline-flex; align-items: center; justify-content: center;"><i class='bx bx-reset'></i></a>
                    @endif
                </form>
            </header>

            <section class="table-container">
                <div class="filter-options">
                    <button class="filter-btn active">Semua</button>
                    <button class="filter-btn">Baru</button>
                    <button class="filter-btn">Proses</button>
                    <button class="filter-btn">Selesai</button>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal Reservasi</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $res)
                        <tr>
                            <td>#{{ str_pad($res->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $res->tanggal ? date('d M Y', strtotime($res->tanggal)) : $res->created_at->format('d M Y') }}</td>
                            <td>
                                <strong>{{ $res->nama }}</strong><br>
                                <small style="color: #a0aab2;">{{ $res->whatsapp }}</small><br>
                                <small style="color: #94a3b8; display: block; margin-top: 4px; line-height: 1.3;">{{ $res->alamat }}</small>
                                @if($res->latitude && $res->longitude)
                                    <a href="https://www.google.com/maps?q={{ $res->latitude }},{{ $res->longitude }}" target="_blank" style="display: inline-flex; align-items: center; gap: 4px; color: #26b1c4; font-size: 0.75rem; text-decoration: none; font-weight: bold; margin-top: 6px;">
                                        <i class='bx bx-map-pin'></i> Lihat Rute Peta 🗺️
                                    </a>
                                @endif
                            </td>
                            <td>{{ ucfirst($res->layanan) }}</td>
                            <td>
                                @if($res->status == 'Proses')
                                    <span class="badge warning">Proses</span>
                                @elseif($res->status == 'Selesai')
                                    <span class="badge success">Selesai</span>
                                @else
                                    <span class="badge info">{{ $res->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($res->status != 'Selesai')
                                    <form action="{{ url('/admin/pesanan/'.$res->id.'/finish') }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-action-custom btn-finish-custom" title="Tandai Selesai">
                                            <i class='bx bx-check-double'></i> Selesai
                                        </button>
                                    </form>
                                    @endif

                                    <a href="{{ url('/admin/pesanan/'.$res->id.'/edit') }}" class="btn-action-custom btn-edit-custom">
                                        <i class='bx bx-edit'></i> Edit
                                    </a>
                                    
                                    <form action="{{ url('/admin/pesanan/'.$res->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-custom btn-delete-custom" onclick="return confirm('Hapus pesanan ini?')" title="Hapus Reservasi">
                                            <i class='bx bx-trash'></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>

</html>
