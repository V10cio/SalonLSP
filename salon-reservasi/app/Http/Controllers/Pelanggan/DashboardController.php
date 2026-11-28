<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['perawatan', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        $pengingat = [];

        foreach ($reservasi as $r) {
            $nama = $r->perawatan->nama;
            $tgl = Carbon::parse($r->tanggal)->format('d-m-Y');
            $jam = substr($r->jam, 0, 5);
            $bayar = route('pelanggan.pembayaran.create', $r);

            if ($r->status === 'menunggu') {
                $pengingat[] = ['tipe' => 'info', 'pesan' => "Reservasi {$nama} ({$tgl}, {$jam}) menunggu verifikasi admin."];
            } elseif ($r->status === 'ditolak') {
                $pengingat[] = ['tipe' => 'error', 'pesan' => "Reservasi {$nama} ({$tgl}) ditolak admin. Silakan pilih jadwal lain.",
                    'link' => route('pelanggan.reservasi.create'), 'aksi' => 'Buat reservasi baru'];
            } elseif (! $r->pembayaran) {
                $pengingat[] = ['tipe' => 'warning', 'pesan' => "Reservasi {$nama} ({$tgl}, {$jam}) diterima. Silakan lakukan pembayaran.",
                    'link' => $bayar, 'aksi' => 'Bayar sekarang'];
            } elseif ($r->pembayaran->status === 'menunggu') {
                $pengingat[] = ['tipe' => 'info', 'pesan' => "Pembayaran {$nama} sedang diverifikasi admin."];
            } elseif ($r->pembayaran->status === 'ditolak') {
                $pengingat[] = ['tipe' => 'error', 'pesan' => "Bukti pembayaran {$nama} ditolak. Silakan unggah ulang bukti yang jelas.",
                    'link' => $bayar, 'aksi' => 'Unggah ulang'];
            } else {
                $pengingat[] = ['tipe' => 'success', 'pesan' => "Reservasi {$nama} terkonfirmasi. Sampai jumpa pada {$tgl} pukul {$jam}."];
            }
        }

        return view('pelanggan.dashboard', compact('pengingat'));
    }
}