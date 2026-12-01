<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Support\WhatsApp;
use App\Models\Notifikasi;

class PembayaranController extends Controller
{
    public function create(Reservasi $reservasi)
    {
        if ($tolak = $this->tolakJikaTidakBoleh($reservasi)) {
            return $tolak;
        }

        return view('pelanggan.pembayaran.create', compact('reservasi'));
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        if ($tolak = $this->tolakJikaTidakBoleh($reservasi)) {
            return $tolak;
        }

        $request->validate([
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'Bukti transfer wajib diunggah.',
            'bukti_bayar.image' => 'File harus berupa gambar.',
            'bukti_bayar.mimes' => 'Format bukti transfer harus JPG atau PNG.',
            'bukti_bayar.max' => 'Ukuran bukti transfer maksimal 2 MB.',
            'bukti_bayar.uploaded' => 'Unggahan gagal. Ukuran file kemungkinan melebihi batas server.',
        ]);

        try {
            $lama = $reservasi->pembayaran?->bukti_bayar;
            $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

            Pembayaran::updateOrCreate(
                ['reservasi_id' => $reservasi->id],
                [
                    'bukti_bayar' => $path,
                    'jumlah' => $reservasi->perawatan->harga,
                    'status' => 'menunggu',
                ]
            );

            if ($lama) {
                Storage::disk('public')->delete($lama);
            }
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Bukti pembayaran gagal disimpan. Silakan coba lagi.');
        }

        $jumlah = number_format($reservasi->perawatan->harga, 0, ',', '.');
        Notifikasi::kirimKeAdmin(
    'Bukti pembayaran baru',
    auth()->user()->name." mengunggah bukti pembayaran Rp {$jumlah} untuk {$reservasi->perawatan->nama}.",
    route('admin.pembayaran.index', [], false)
);
        $teks = "Bukti pembayaran Rp {$jumlah} berhasil dikirim. Menunggu verifikasi admin.";

        $pesanWa = 'Halo Admin ' . config('app.name') . ",\n\n" .
            'Saya ' . auth()->user()->name . " sudah mengunggah bukti pembayaran:\n" .
            "• Perawatan: {$reservasi->perawatan->nama}\n" .
            '• Jadwal: ' . \Carbon\Carbon::parse($reservasi->tanggal)->format('d-m-Y') . ' pukul ' . substr($reservasi->jam, 0, 5) . "\n" .
            "• Jumlah: Rp {$jumlah}\n\n" .
            'Mohon pembayaran saya diverifikasi. Terima kasih.';

        $wa = WhatsApp::notif(
            'Bukti pembayaran terkirim',
            $teks . ' Kabari admin lewat WhatsApp agar segera dicek?',
            WhatsApp::keAdmin($pesanWa),
            'Kabari Admin via WhatsApp'
        );

        $redirect = redirect()->route('pelanggan.reservasi.index');

        return $wa ? $redirect->with('wa', $wa) : $redirect->with('success', $teks);
    }

    private function tolakJikaTidakBoleh(Reservasi $reservasi)
    {
        abort_unless($reservasi->user_id === auth()->id(), 403);

        if ($reservasi->status !== 'diterima') {
            return redirect()->route('pelanggan.reservasi.index')
                ->with('error', 'Pembayaran belum bisa dilakukan karena reservasi belum diterima admin.');
        }

        $pembayaran = $reservasi->pembayaran;

        if ($pembayaran && $pembayaran->status !== 'ditolak') {
            return redirect()->route('pelanggan.reservasi.index')
                ->with('warning', 'Bukti pembayaran untuk reservasi ini sudah dikirim dan sedang atau sudah diproses.');
        }

        return null;
    }
}
