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
                    <li><a href="{{ url('/admin/history-pelanggan') }}" class="active"><i class='bx bx-history'></i> <span>History Pelanggan</span></a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ url('/') }}" class="btn-logout"><i class='bx bx-log-out'></i> <span>Keluar</span></a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <h1>History Pelanggan</h1>
                <div class="header-actions">
                    <button class="btn-add-customer"><i class='bx bx-plus'></i> Tambah Pelanggan</button>
                </div>
            </header>

            <section class="table-container">
                <div class="table-header-tools">
                    <input type="text" class="search-input" placeholder="Cari Pelanggan...">
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Total Order</th>
                            <th>Status Member</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><strong>Randi Prosetyo</strong></td>
                            <td>0812-4455-6677</td>
                            <td>Jl. Merdeka No. 12, Lumajang</td>
                            <td>12 Kali</td>
                            <td><span class="badge gold">Gold</span></td>
                            <td>
                                <button class="btn-icon"><i class='bx bx-edit-alt'></i></button>
                                <button class="btn-icon delete"><i class='bx bx-trash'></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><strong>Siska Putri</strong></td>
                            <td>0857-1122-3344</td>
                            <td>Perum Citra Garden Blok A5</td>
                            <td>3 Kali</td>
                            <td><span class="badge silver">Silver</span></td>
                            <td>
                                <button class="btn-icon"><i class='bx bx-edit-alt'></i></button>
                                <button class="btn-icon delete"><i class='bx bx-trash'></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>

</html>
