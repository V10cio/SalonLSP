<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function create(Reservasi $reservasi)
    {
        $this->pastikanBolehBayar($reservasi);

        return view('pelanggan.pembayaran.create', compact('reservasi'));
    }

    public function store(Request $request, Reservasi $reservasi)
    {
        $this->pastikanBolehBayar($reservasi);

        $request->validate([
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        Pembayaran::updateOrCreate(
            ['reservasi_id' => $reservasi->id],
            [
                'bukti_bayar' => $path,
                'jumlah' => $reservasi->perawatan->harga,
                'status' => 'menunggu',
            ]
        );

        return redirect()->route('pelanggan.reservasi.index')
            ->with('success', 'Bukti pembayaran terkirim. Mohon tunggu verifikasi admin.');
    }

    private function pastikanBolehBayar(Reservasi $reservasi): void
    {
        abort_unless($reservasi->user_id === auth()->id(), 403);
        abort_unless($reservasi->status === 'diterima', 403, 'Reservasi belum diterima admin.');

        $pembayaran = $reservasi->pembayaran;
        abort_if($pembayaran && $pembayaran->status !== 'ditolak', 403, 'Pembayaran sudah dikirim.');
    }
}