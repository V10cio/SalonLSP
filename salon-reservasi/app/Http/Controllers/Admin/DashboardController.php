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
        return view('admin.dashboard', [
            'akunMenunggu' => User::where('role', 'pelanggan')->where('status_akun', 'menunggu')->count(),
            'reservasiMenunggu' => Reservasi::where('status', 'menunggu')->count(),
            'pembayaranMenunggu' => Pembayaran::where('status', 'menunggu')->count(),
            'totalPengumuman' => Pengumuman::count(),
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
