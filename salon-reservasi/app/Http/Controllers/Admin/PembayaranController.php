<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use App\Support\WhatsApp;
use App\Models\Notifikasi;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with(['reservasi.user', 'reservasi.perawatan'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate(['status' => ['required', 'in:diterima,ditolak']], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi tidak valid.',
        ]);

        $pembayaran->load(['reservasi.user', 'reservasi.perawatan']);
        $rincian = $pembayaran->reservasi->user->name . ' - ' . $pembayaran->reservasi->perawatan->nama
            . ' (Rp ' . number_format($pembayaran->jumlah, 0, ',', '.') . ')';

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('warning', "Pembayaran {$rincian} sudah diproses sebelumnya.");
        }

        $pembayaran->update(['status' => $request->status]);

        $diterima = $request->status === 'diterima';
        $nama = $pembayaran->reservasi->user->name;
        $jumlahRp = number_format($pembayaran->jumlah, 0, ',', '.');
$layanan = $pembayaran->reservasi->perawatan->nama;

Notifikasi::kirim(
    $pembayaran->reservasi->user,
    $diterima ? 'Pembayaran diterima' : 'Pembayaran ditolak',
    $diterima
        ? "Pembayaran {$layanan} sebesar Rp {$jumlahRp} diterima. Sampai jumpa di salon!"
        : "Bukti pembayaran {$layanan} ditolak. Silakan unggah ulang bukti yang jelas.",
    route('pelanggan.reservasi.index', [], false),
    $diterima ? 'success' : 'error'
);
        $teks = $diterima
            ? "Pembayaran {$rincian} diterima."
            : "Pembayaran {$rincian} ditolak. Pelanggan dapat mengunggah ulang bukti transfer.";

        $pesanWa = $diterima
            ? "Halo {$nama}, pembayaran Anda ({$rincian}) sudah *diterima*. Sampai jumpa di " . config('app.name') . '!'
            : "Halo {$nama}, bukti pembayaran Anda ({$rincian}) *ditolak*. Mohon unggah ulang bukti transfer yang jelas melalui akun Anda: " . WhatsApp::tautan('login');

        $wa = WhatsApp::notif(
            'Pembayaran diproses',
            $teks . ' Kabari pelanggan lewat WhatsApp?',
            WhatsApp::link($pembayaran->reservasi->user->no_hp, $pesanWa),
            'Kabari Pelanggan',
            $diterima ? 'success' : 'info'
        );

        return $wa
            ? back()->with('wa', $wa)
            : back()->with($diterima ? 'success' : 'info', $teks);
    }
}
