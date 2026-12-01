<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'tipe', 'judul', 'pesan', 'url', 'dibaca_at', 'ditoast_at'];

    protected $casts = [
        'dibaca_at' => 'datetime',
        'ditoast_at' => 'datetime',
    ];

    public static function kirim(User $user, string $judul, string $pesan, ?string $url = null, string $tipe = 'info'): self
    {
        return self::create([
            'user_id' => $user->id,
            'tipe' => $tipe,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
        ]);
    }

    public static function kirimKeAdmin(string $judul, string $pesan, ?string $url = null, string $tipe = 'info'): void
    {
        User::where('role', 'admin')->get()
            ->each(fn (User $admin) => self::kirim($admin, $judul, $pesan, $url, $tipe));
    }
}
