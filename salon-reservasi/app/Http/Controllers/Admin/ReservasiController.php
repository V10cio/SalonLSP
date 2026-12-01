<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Support\WhatsApp;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['user', 'perawatan', 'pembayaran'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $request->validate(['status' => ['required', 'in:diterima,ditolak']], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi tidak valid.',
        ]);

        $reservasi->load(['user', 'perawatan']);
        $rincian = "{$reservasi->user->name} - {$reservasi->perawatan->nama} ("
            . Carbon::parse($reservasi->tanggal)->format('d-m-Y') . ', ' . substr($reservasi->jam, 0, 5) . ')';

        if ($reservasi->status !== 'menunggu') {
            return back()->with('warning', "Reservasi {$rincian} sudah diproses sebelumnya.");
        }

        $reservasi->update(['status' => $request->status]);

        $diterima = $request->status === 'diterima';
        $nama = $reservasi->user->name;
        $teks = $diterima
            ? "Reservasi {$rincian} diterima. Pelanggan dapat melakukan pembayaran."
            : "Reservasi {$rincian} ditolak.";

        $pesanWa = $diterima
            ? "Halo {$nama}, reservasi Anda ({$rincian}) sudah *diterima*. Silakan lakukan pembayaran melalui akun Anda: " . WhatsApp::tautan('login')
            : "Halo {$nama}, mohon maaf, reservasi Anda ({$rincian}) *ditolak*. Silakan pilih jadwal lain.";

        $wa = WhatsApp::notif(
            'Reservasi diproses',
            $teks . ' Kabari pelanggan lewat WhatsApp?',
            WhatsApp::link($reservasi->user->no_hp, $pesanWa),
            'Kabari Pelanggan',
            $diterima ? 'success' : 'info'
        );

        return $wa
            ? back()->with('wa', $wa)
            : back()->with($diterima ? 'success' : 'info', $teks);
    }
}
