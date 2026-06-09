<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Berkah Laundry</title>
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
        <li><a href="{{ url('/admin/dashboard') }}" class="active"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
        <li><a href="{{ url('/admin/pesanan') }}"><i class='bx bx-shopping-bag'></i> <span>Pesanan Masuk</span></a></li>
        <li><a href="{{ url('/admin/pelanggan') }}"><i class='bx bx-user'></i> <span>Data Pelanggan</span></a></li>
    </ul>
</nav>
            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" style="padding: 0 20px;">
                    @csrf
                    <button type="submit" class="btn-logout" style="width: 100%; background: none; border: none; text-align: left; cursor: pointer; color: #94a3b8; padding: 15px 0;">
                        <i class='bx bx-log-out'></i> <span style="margin-left: 10px;">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <h1>Dashboard Ringkasan</h1>
                <div class="admin-profile">
                    <span>Halo, Admin</span>
                    <img src="https://ui-avatars.com/api/?name=Admin+Chingu&background=26b1c4&color=fff" alt="Avatar">
                </div>
            </header>

            <section class="stats-grid">
                <div class="stat-card">
                    <p>Total Pesanan</p>
                    <h3>{{ $total ?? 0 }}</h3>
                </div>
                <div class="stat-card">
                    <p>Dalam Proses</p>
                    <h3 style="color: #f39c12;">{{ $proses ?? 0 }}</h3>
                </div>
                <div class="stat-card">
                    <p>Selesai</p>
                    <h3 style="color: #27ae60;">{{ $selesai ?? 0 }}</h3>
                </div>
                <div class="stat-card">
                    <p>Pendapatan (Est)</p>
                    <h3 style="color: #26b1c4;">IDR {{ number_format($pendapatan ?? 0, 0, ',', '.') }}</h3>
                </div>
            </section>

            <section class="table-container">
                <div class="table-header">
                    <h2>Pesanan Terbaru</h2>
                    
                    @if(session('success'))
                        <div style="background: #27ae60; color: white; padding: 10px; border-radius: 5px; margin-left: 15px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <button class="btn-refresh" onclick="location.reload();"><i class='bx bx-refresh'></i> Refresh Data</button>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($reservations))
                            @forelse($reservations as $index => $res)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $res->nama }}</strong>
                                    @if($res->latitude && $res->longitude)
                                        <br>
                                        <a href="https://www.google.com/maps?q={{ $res->latitude }},{{ $res->longitude }}" target="_blank" style="display: inline-flex; align-items: center; gap: 3px; color: #26b1c4; font-size: 0.75rem; text-decoration: none; font-weight: bold; margin-top: 3px;">
                                            <i class='bx bx-map-pin'></i> Peta 🗺️
                                        </a>
                                    @endif
                                </td>
                                <td>{{ $res->layanan }}</td>
                                <td>
                                    @if($res->status == 'Proses')
                                        <span class="badge warning">Proses</span>
                                    @else
                                        <span class="badge success">Selesai</span>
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
                                            <button type="submit" class="btn-action-custom btn-delete-custom" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus Reservasi">
                                                <i class='bx bx-trash'></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="text-align: center;">Belum ada pesanan masuk.</td>
                            </tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>

</html>
