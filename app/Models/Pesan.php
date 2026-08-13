<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    use HasFactory;

    protected $table = 'pesan';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'nama', 
        'email', 
        'pesan',
        'tanggapan', 

    ];

    // Dalam model Pesan.php

}
