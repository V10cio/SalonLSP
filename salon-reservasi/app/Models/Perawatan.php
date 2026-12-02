<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perawatan extends Model
{
    protected $table = 'perawatan';

    protected $fillable = ['nama', 'kategori', 'deskripsi', 'harga', 'durasi_menit', 'gambar'];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
}