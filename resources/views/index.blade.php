<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkah Laundry Express</title>
   <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #btn-get-loc:hover {
            background-color: #1a8f9f !important;
            transform: translateY(-2px);
        }
        #btn-get-loc:active {
            transform: translateY(0);
        }
        .leaflet-container {
            font-family: 'Montserrat', sans-serif !important;
        }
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
                <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                <a href="{{ route('cek_status') }}" class="nav-link">Cek Status Pesanan</a>
                @auth
                <form action="{{ route('user.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer; color: white; font-size: inherit; font-family: inherit; font-weight: inherit;">Logout</button>
                </form>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-text">
                <h1>Laundry <br> Express di <br> Indonesia</h1>
            </div>
            <div class="hero-features">
                <div class="feature-card">
                    <div class="icon">🚚</div>
                    <p>Pickup dalam 30 menit</p>
                </div>
                <div class="feature-card">
                    <div class="icon">💰</div>
                    <p>Harga Mulai Dari IDR 8.000</p>
                </div>
                <div class="feature-card">
                    <div class="icon">👕</div>
                    <p>Express 3 Jam Selesai</p>
                </div>
            </div>
        </section>

        <section class="reservation-form">
            <div class="form-container">
                <h2>Reservasi Laundry</h2>

                @if(session('success'))
                    <div style="background: #27ae60; color: white; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
                        {{ session('success') }}
                    </div>
                @endif

                <form id="laundryForm" method="POST" action="{{ url('/reservasi') }}">
                    @csrf
                    <div class="input-group">
                        <input type="text" id="nama" name="nama" placeholder="Nama" required>
                        <input type="text" id="alamat" name="alamat" placeholder="Alamat (atau pilih di peta)" required>
                        <input type="tel" id="whatsapp" name="whatsapp" placeholder="Whatsapp" required>
                    </div>

                    <!-- Peta Lokasi Reservasi -->
                    <div style="margin-bottom: 20px; text-align: left;">
                        <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #1c2627; font-size: 0.95rem;">📍 Pilih Lokasi Penjemputan di Peta</label>
                        <div id="map" style="height: 300px; border-radius: 12px; border: 2px solid #26b1c4; box-shadow: 0 4px 15px rgba(38, 177, 196, 0.15); margin-bottom: 12px; z-index: 1;"></div>
                        <div style="display: flex; gap: 10px; align-items: center; justify-content: space-between; flex-wrap: wrap;">
                            <button type="button" id="btn-get-loc" style="background-color: #26b1c4; color: #011830; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-family: inherit; font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(38, 177, 196, 0.2);">
                                🎯 Gunakan Lokasi Saat Ini
                            </button>
                            <span id="loc-status" style="font-size: 0.85rem; color: #64748b; font-weight: 500;">Geser penanda (marker) untuk menyesuaikan lokasi</span>
                        </div>
                    </div>
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">

                    <div class="input-group">
                        <select id="layanan" name="layanan">
                            <option value="daily">Cuci setrika</option>
                            <option value="setrika">Setrika Saja</option>
                            <option value="express">Cuci Saja</option>
                        </select>
                        <input type="date" id="tanggal" name="tanggal">
                        <input type="time" id="jam" name="jam">
                    </div>
                    <button type="submit" class="btn-pickup">Pickup Now 🚚</button>
                </form>
            </div>
        </section>
    </main>
    <section class="services">
        <div class="services-title">
            <h2>Berkah Laundry</h2>
            <p> Menerima Laundry</p>

        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🧺</div>
                <h3>Daily Kiloan</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🔌</div>
                <h3>Cuci & Setrika</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">👟</div>
                <h3>Laundry Sepatu</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🎒</div>
                <h3>Laundry Tas</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🕌</div>
                <h3>Laundry Karpet</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🪟</div>
                <h3>Laundry Gorden</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🛒</div>
                <h3>Laundry Stroller</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🧸</div>
                <h3>Laundry Boneka</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">🛏️</div>
                <h3>Laundry Bed Cover</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">📑</div>
                <h3>Laundry Sprei</h3>
            </div>
            <div class="service-card">
                <div class="service-icon">☁️</div>
                <h3>Laundry Sarung Bantal</h3>
            </div>
        </div>
    </section>
    <script src="script.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Default location: Jakarta
            var defaultLat = -6.2088;
            var defaultLng = 106.8456;
            
            var latInput = document.getElementById('latitude');
            var lngInput = document.getElementById('longitude');
            var alamatInput = document.getElementById('alamat');
            var locStatus = document.getElementById('loc-status');
            
            // Inisialisasi Peta
            var map = L.map('map').setView([defaultLat, defaultLng], 13);
            
            // Tile Layer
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
            
            // Tambah Marker
            var marker = L.marker([defaultLat, defaultLng], {
                draggable: true,
                icon: customIcon
            }).addTo(map);
            
            // Set initial values
            latInput.value = defaultLat;
            lngInput.value = defaultLng;
            
            // Update coordinates on marker drag or move
            function updateCoordinates(lat, lng) {
                latInput.value = lat.toFixed(6);
                lngInput.value = lng.toFixed(6);
                
                // Reverse Geocoding via Nominatim
                locStatus.innerText = "Mencari alamat...";
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`, {
                    headers: {
                        'User-Agent': 'BerkahLaundryExpress/1.0'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data && data.display_name) {
                        alamatInput.value = data.display_name;
                        locStatus.innerText = "Lokasi terkonfirmasi";
                    } else {
                        locStatus.innerText = "Alamat tidak ditemukan, silakan tulis manual.";
                    }
                })
                .catch(err => {
                    console.error(err);
                    locStatus.innerText = "Lokasi berhasil diatur";
                });
            }
            
            // Event dragend
            marker.on('dragend', function(e) {
                var position = marker.getLatLng();
                updateCoordinates(position.lat, position.lng);
            });
            
            // Event click map
            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                updateCoordinates(e.latlng.lat, e.latlng.lng);
            });
            
            // Gunakan Lokasi Saat Ini
            var btnGetLoc = document.getElementById('btn-get-loc');
            btnGetLoc.addEventListener('click', function() {
                if (navigator.geolocation) {
                    locStatus.innerText = "Mengakses GPS...";
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;
                        
                        map.setView([lat, lng], 17);
                        marker.setLatLng([lat, lng]);
                        updateCoordinates(lat, lng);
                    }, function(error) {
                        locStatus.innerText = "Gagal mengakses GPS: " + error.message;
                    }, {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    });
                } else {
                    locStatus.innerText = "Browser tidak mendukung Geolocation.";
                }
            });
        });
    </script>
</body>

</html>
