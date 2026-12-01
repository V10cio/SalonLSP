<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pengumuman;
use App\Models\Reservasi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah = [
            'akun' => User::where('role', 'pelanggan')->where('status_akun', 'menunggu')->count(),
            'reservasi' => Reservasi::where('status', 'menunggu')->count(),
            'pembayaran' => Pembayaran::where('status', 'menunggu')->count(),
        ];

        $daftar = [
            'akun' => User::where('role', 'pelanggan')->where('status_akun', 'menunggu')->latest()->take(5)->get(),
            'reservasi' => Reservasi::with(['user', 'perawatan'])->where('status', 'menunggu')->latest()->take(5)->get(),
            'pembayaran' => Pembayaran::with(['reservasi.user', 'reservasi.perawatan'])->where('status', 'menunggu')->latest()->take(5)->get(),
        ];

        $ringkasan = [
            'pelanggan' => User::where('role', 'pelanggan')->where('status_akun', 'diterima')->count(),
            'hariIni' => Reservasi::whereDate('tanggal', today())->where('status', 'diterima')->count(),
            'totalReservasi' => Reservasi::count(),
            'pengumuman' => Pengumuman::count(),
        ];

        $pendapatan = Pembayaran::where('status', 'diterima')->sum('jumlah');

        // Reservasi 7 hari ke depan (tidak termasuk yang ditolak)
        $perHari = Reservasi::whereBetween('tanggal', [now()->toDateString(), now()->addDays(6)->toDateString()])
            ->where('status', '!=', 'ditolak')
            ->selectRaw('tanggal, count(*) as jumlah')
            ->groupBy('tanggal')
            ->pluck('jumlah', 'tanggal');

        $grafik = collect(range(0, 6))->map(function ($i) use ($perHari) {
            $d = now()->addDays($i);

            return [
                'label' => $d->locale('id')->translatedFormat('D'),
                'tanggal' => $d->format('d/m'),
                'jumlah' => (int) ($perHari[$d->toDateString()] ?? 0),
            ];
        });

        $jam = now()->hour;
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        return view('admin.dashboard', [
            'sapaan' => $sapaan,
            'tanggalHariIni' => now()->locale('id')->translatedFormat('l, d F Y'),
            'jumlah' => $jumlah,
            'daftar' => $daftar,
            'ringkasan' => $ringkasan,
            'pendapatan' => $pendapatan,
            'grafik' => $grafik,
            'maks' => max(1, $grafik->max('jumlah')),
        ]);
    }

    public function notifikasi()
    {
        return response()->json([
            'admin.akun.index' => User::where('role', 'pelanggan')->where('status_akun', 'menunggu')->count(),
            'admin.reservasi.index' => Reservasi::where('status', 'menunggu')->count(),
            'admin.pembayaran.index' => Pembayaran::where('status', 'menunggu')->count(),
        ]);
    }
}
