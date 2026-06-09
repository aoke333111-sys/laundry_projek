<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'nama', 'alamat', 'whatsapp', 'layanan', 'tanggal', 'jam', 'status', 'berat', 'harga', 'latitude', 'longitude'
    ];
}
