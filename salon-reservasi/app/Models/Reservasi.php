<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $fillable = ['user_id', 'perawatan_id', 'tanggal', 'jam', 'catatan', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perawatan()
    {
        return $this->belongsTo(Perawatan::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
