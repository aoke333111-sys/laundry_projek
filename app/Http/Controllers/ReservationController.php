<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Reservation;

class ReservationController extends Controller
{
    // Frontend: Simpan reservasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'whatsapp' => 'required|string',
            'layanan' => 'required|string',
            'tanggal' => 'nullable|date',
            'jam' => 'nullable',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
        ]);

        Reservation::create($validated);

        return redirect()->back()->with('success', 'Reservasi berhasil dibuat! Kami akan segera menghubungi Anda.');
    }

    // Frontend: Halaman Cek Status Pesanan
    public function cekStatus()
    {
        return view('cek_status');
    }

    // Frontend: Proses Cek Status Pesanan
    public function cekStatusPost(Request $request)
    {
        $request->validate([
            'whatsapp' => 'required|string'
        ]);

        $whatsapp = $request->whatsapp;
        $reservations = Reservation::where('whatsapp', $whatsapp)->latest()->get();

        return view('cek_status', compact('reservations', 'whatsapp'));
    }

    // Backend: Tampilkan di Admin Dashboard
    public function index()
    {
        $reservations = Reservation::latest()->get();
        
        $total = Reservation::count();
        $proses = Reservation::where('status', 'Proses')->count();
        $selesai = Reservation::where('status', 'Selesai')->count();

        // Pendapatan berdasarkan harga total pesanan selesai
        $pendapatan = Reservation::where('status', 'Selesai')->sum('harga');

        return view('admin_dashboard', compact('reservations', 'total', 'proses', 'selesai', 'pendapatan'));
    }

    // Backend: Form Edit
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);
        return view('admin.edit_pesanan', compact('reservation'));
    }

    // Backend: Update
    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'whatsapp' => 'required|string',
            'layanan' => 'required|string',
            'tanggal' => 'nullable|date',
            'jam' => 'nullable',
            'status' => 'required|string',
            'berat' => 'required|numeric|min:0',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
        ]);

        $harga_per_kg = 5000;
        if ($validated['layanan'] == 'daily') {
            $harga_per_kg = 8000;
        }

        $validated['harga'] = $validated['berat'] * $harga_per_kg;

        $reservation->update($validated);

        return redirect('/admin/dashboard')->with('success', 'Pesanan berhasil diperbarui.');
    }

    // Backend: Delete
    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect('/admin/dashboard')->with('success', 'Pesanan berhasil dihapus.');
    }

    // Backend: Halaman Pesanan Masuk
    public function pesananMasuk(Request $request)
    {
        $search = $request->input('search');
        $query = Reservation::latest();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $reservations = $query->get();
        return view('pesanan_masuk', compact('reservations', 'search'));
    }

    // Backend: Tandai Selesai Cepat
    public function markAsFinished($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'Selesai']);

        return redirect()->back()->with('success', 'Pesanan berhasil diselesaikan!');
    }

    // Backend: Halaman History Pelanggan & Total Order
    public function pelanggan(Request $request)
    {
        $search = $request->input('search');

        // Mengelompokkan berdasarkan nomor WhatsApp unik
        $query = Reservation::selectRaw('
            max(id) as last_reservation_id,
            whatsapp,
            max(nama) as nama,
            max(alamat) as alamat,
            count(id) as total_order,
            sum(harga) as total_harga
        ')->groupBy('whatsapp');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderBy('total_order', 'desc')->get();

        return view('data_pelanggan', compact('customers', 'search'));
    }
}
