<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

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
        $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $pembayaran->update(['status' => $request->status]);

        return back()->with('success', "Pembayaran berhasil {$request->status}.");
    }
}