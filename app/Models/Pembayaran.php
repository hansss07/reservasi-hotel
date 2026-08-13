<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'id_reservasi',
        'status_pembayaran',
        'metode_pembayaran',
        'jumlah_pembayaran',
        'tgl_pembayaran',
        'bukti_pembayaran',
    ];

    // Relasi ke Reservasi
    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi');
    }

    public function user()
    {
        return $this->belongsToThrough(User::class, Reservasi::class);
    }
}

