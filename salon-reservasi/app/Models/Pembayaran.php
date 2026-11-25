<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $fillable = ['reservasi_id', 'bukti_bayar', 'jumlah', 'status'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
}
