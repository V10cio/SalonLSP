<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['user', 'perawatan'])
            ->orderByRaw("FIELD(status, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function update(Request $request, Reservasi $reservasi)
    {
        $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        if ($reservasi->status !== 'menunggu') {
            return back()->with('error', 'Reservasi ini sudah diproses sebelumnya.');
        }

        $reservasi->update(['status' => $request->status]);

        return back()->with('success', "Reservasi berhasil {$request->status}.");
    }
}