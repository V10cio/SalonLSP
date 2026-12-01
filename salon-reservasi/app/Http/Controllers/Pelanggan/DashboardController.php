<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\Perawatan;
use App\Models\Reservasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $semua = Reservasi::with(['perawatan', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $waktu = fn ($r) => Carbon::parse($r->tanggal)->toDateString().' '.$r->jam;

        // Statistik
        $statistik = [
            'total' => $semua->count(),
            'menunggu' => $semua->where('status', 'menunggu')->count(),
            'diterima' => $semua->where('status', 'diterima')->count(),
            'perluBayar' => $semua->filter(fn ($r) => $r->status === 'diterima'
                && (! $r->pembayaran || $r->pembayaran->status === 'ditolak'))->count(),
        ];

        // Jadwal berikutnya (reservasi diterima yang waktunya belum lewat)
        $berikutnya = $semua
            ->filter(fn ($r) => $r->status === 'diterima' && Carbon::parse($waktu($r))->isFuture())
            ->sortBy($waktu)
            ->first();

        $waktuBerikutnya = $berikutnya ? Carbon::parse($waktu($berikutnya))->locale('id') : null;

        // Progres reservasi terakhir
        $terakhir = $semua->first();
        $progres = ['selesai' => 0, 'gagal' => false];

        if ($terakhir) {
            if ($terakhir->status === 'menunggu') {
                $progres = ['selesai' => 1, 'gagal' => false];
            } elseif ($terakhir->status === 'ditolak') {
                $progres = ['selesai' => 1, 'gagal' => true];
            } elseif (! $terakhir->pembayaran || $terakhir->pembayaran->status === 'menunggu') {
                $progres = ['selesai' => 2, 'gagal' => false];
            } elseif ($terakhir->pembayaran->status === 'ditolak') {
                $progres = ['selesai' => 2, 'gagal' => true];
            } else {
                $progres = ['selesai' => 4, 'gagal' => false];
            }
        }

        // Pengingat
        $pengingat = [];

        foreach ($semua->take(5) as $r) {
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

        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        return view('pelanggan.dashboard', [
            'sapaan' => $sapaan,
            'tanggalHariIni' => now()->locale('id')->translatedFormat('l, d F Y'),
            'statistik' => $statistik,
            'berikutnya' => $berikutnya,
            'waktuBerikutnya' => $waktuBerikutnya,
            'terakhir' => $terakhir,
            'progres' => $progres,
            'pengingat' => $pengingat,
            'riwayat' => $semua->take(5),
            'pengumuman' => Pengumuman::latest()->take(3)->get(),
            'perawatan' => Perawatan::orderBy('nama')->get(),
        ]);
    }
}