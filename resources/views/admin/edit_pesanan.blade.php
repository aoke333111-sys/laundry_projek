<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .form-edit-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            max-width: 600px;
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-submit {
            background-color: #26b1c4;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-cancel {
            background-color: #95a5a6;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            display: inline-block;
            margin-left: 10px;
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
                    <li><a href="{{ url('/admin/dashboard') }}" class="active"><i class='bx bx-grid-alt'></i> <span>Dashboard</span></a></li>
                    <li><a href="{{ url('/admin/pesanan') }}"><i class='bx bx-shopping-bag'></i> <span>Pesanan Masuk</span></a></li>
                    <li><a href="{{ url('/admin/pelanggan') }}"><i class='bx bx-user'></i> <span>Data Pelanggan</span></a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ url('/') }}" class="btn-logout"><i class='bx bx-log-out'></i> <span>Keluar</span></a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <h1>Edit Pesanan #{{ $reservation->id }}</h1>
            </header>

            <section class="form-edit-container">
                <form action="{{ url('/admin/pesanan/'.$reservation->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama" value="{{ $reservation->nama }}" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="3" required>{{ $reservation->alamat }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Lokasi Koordinat Peta</label>
                        <div id="map" style="height: 250px; border-radius: 8px; border: 1px solid #ccc; margin-bottom: 10px; z-index: 1;"></div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div>
                                <label style="font-size: 0.8rem; color: #555; display: block; margin-bottom: 3px;">Latitude</label>
                                <input type="text" id="latitude" name="latitude" value="{{ $reservation->latitude }}" placeholder="Misal: -6.2088">
                            </div>
                            <div>
                                <label style="font-size: 0.8rem; color: #555; display: block; margin-bottom: 3px;">Longitude</label>
                                <input type="text" id="longitude" name="longitude" value="{{ $reservation->longitude }}" placeholder="Misal: 106.8456">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ $reservation->whatsapp }}" required>
                    </div>

                    <div class="form-group">
                        <label>Layanan</label>
                        <select name="layanan" required>
                            <option value="daily" {{ $reservation->layanan == 'daily' ? 'selected' : '' }}>Cuci setrika</option>
                            <option value="setrika" {{ $reservation->layanan == 'setrika' ? 'selected' : '' }}>Setrika Saja</option>
                            <option value="express" {{ $reservation->layanan == 'express' ? 'selected' : '' }}>Cuci Saja</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $reservation->tanggal }}">
                    </div>

                    <div class="form-group">
                        <label>Jam</label>
                        <input type="time" name="jam" value="{{ $reservation->jam }}">
                    </div>

                    <div class="form-group">
                        <label>Berat (Kg)</label>
                        <input type="number" step="0.1" name="berat" value="{{ $reservation->berat ?? '' }}" placeholder="Masukkan berat laundry" required>
                    </div>

                    @if($reservation->harga)
                    <div class="form-group">
                        <label>Harga Total</label>
                        <input type="text" value="IDR {{ number_format($reservation->harga, 0, ',', '.') }}" readonly style="background-color: #f8f9fa;">
                    </div>
                    @endif

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="Proses" {{ $reservation->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                            <option value="Selesai" {{ $reservation->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-submit">Simpan Perubahan</button>
                    <a href="{{ url('/admin/dashboard') }}" class="btn-cancel">Batal</a>
                </form>
            </section>
        </main>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var latInput = document.getElementById('latitude');
            var lngInput = document.getElementById('longitude');
            
            // Default ke Jakarta jika kosong
            var initialLat = parseFloat(latInput.value) || -6.2088;
            var initialLng = parseFloat(lngInput.value) || 106.8456;
            
            var map = L.map('map').setView([initialLat, initialLng], 15);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Custom Premium SVG Marker
            var customIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="
                    background-color: #26b1c4;
                    width: 30px;
                    height: 30px;
                    border-radius: 50% 50% 50% 0;
                    transform: rotate(-45deg);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border: 2px solid white;
                    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
                ">
                    <div style="
                        background-color: #011830;
                        width: 12px;
                        height: 12px;
                        border-radius: 50%;
                    "></div>
                </div>`,
                iconSize: [30, 42],
                iconAnchor: [15, 30]
            });
            
            var marker = L.marker([initialLat, initialLng], {
                draggable: true,
                icon: customIcon
            }).addTo(map);
            
            // Event dragend
            marker.on('dragend', function(e) {
                var position = marker.getLatLng();
                latInput.value = position.lat.toFixed(6);
                lngInput.value = position.lng.toFixed(6);
            });
            
            // Event click map
            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                latInput.value = e.latlng.lat.toFixed(6);
                lngInput.value = e.latlng.lng.toFixed(6);
            });
            
            // Event input manual
            function updateMapFromInputs() {
                var lat = parseFloat(latInput.value);
                var lng = parseFloat(lngInput.value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.panTo([lat, lng]);
                }
            }
            latInput.addEventListener('change', updateMapFromInputs);
            lngInput.addEventListener('change', updateMapFromInputs);
        });
    </script>
</body>
</html>
