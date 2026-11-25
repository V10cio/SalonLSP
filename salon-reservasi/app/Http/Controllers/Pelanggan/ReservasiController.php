<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Perawatan;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['perawatan', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pelanggan.reservasi.index', compact('reservasi'));
    }

    public function create()
    {
        $perawatan = Perawatan::orderBy('nama')->get();

        return view('pelanggan.reservasi.create', compact('perawatan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'perawatan_id' => ['required', 'exists:perawatan,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam' => ['required', 'date_format:H:i'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $bentrok = Reservasi::where('tanggal', $data['tanggal'])
            ->where('jam', $data['jam'])
            ->where('status', '!=', 'ditolak')
            ->exists();

        if ($bentrok) {
            return back()->withInput()
                ->with('error', 'Jadwal pada tanggal dan jam tersebut sudah terisi. Silakan pilih waktu lain.');
        }

        Reservasi::create($data + [
            'user_id' => auth()->id(),
            'status' => 'menunggu',
        ]);

        return redirect()->route('pelanggan.reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat. Mohon tunggu verifikasi admin.');
    }
}