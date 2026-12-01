<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Perawatan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Support\WhatsApp;
use App\Models\Notifikasi;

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
        ], [
            'perawatan_id.required' => 'Silakan pilih jenis perawatan.',
            'perawatan_id.exists' => 'Perawatan yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal reservasi wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.after_or_equal' => 'Tanggal reservasi tidak boleh sebelum hari ini.',
            'jam.required' => 'Jam reservasi wajib diisi.',
            'jam.date_format' => 'Format jam tidak valid.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $tanggal = Carbon::parse($data['tanggal'])->format('d-m-Y');

        if ($data['tanggal'] === now()->toDateString() && $data['jam'] <= now()->format('H:i')) {
            return back()->withInput()
                ->with('error', 'Jam reservasi sudah lewat. Pilih jam yang masih tersedia hari ini.');
        }

        $bentrok = Reservasi::where('tanggal', $data['tanggal'])
            ->where('jam', $data['jam'])
            ->where('status', '!=', 'ditolak')
            ->exists();

        if ($bentrok) {
            return back()->withInput()
                ->with('error', "Jadwal {$tanggal} pukul {$data['jam']} sudah terisi. Silakan pilih tanggal atau jam lain.");
        }

        $reservasi = Reservasi::create($data + [
            'user_id' => auth()->id(),
            'status' => 'menunggu',
        ]);

        $perawatan = Perawatan::find($data['perawatan_id']);
        $teks = "Reservasi {$perawatan->nama} pada {$tanggal} pukul {$data['jam']} berhasil dibuat. Menunggu verifikasi admin.";

        Notifikasi::kirimKeAdmin(
    'Reservasi baru',
    auth()->user()->name." memesan {$perawatan->nama} pada {$tanggal} pukul {$data['jam']}.",
    route('admin.reservasi.index', [], false)
);

        $pesanWa = 'Halo Admin ' . config('app.name') . ",\n\n" .
            'Saya ' . auth()->user()->name . " telah membuat reservasi:\n" .
            "• Perawatan: {$perawatan->nama}\n" .
            "• Jadwal: {$tanggal} pukul {$data['jam']}\n" .
            '• Catatan: ' . ($reservasi->catatan ?: '-') . "\n\n" .
            'Mohon reservasi saya diverifikasi. Terima kasih.';

        $wa = WhatsApp::notif(
            'Reservasi berhasil dibuat',
            $teks . ' Kirim pesan ke admin agar segera diverifikasi?',
            WhatsApp::keAdmin($pesanWa),
            'Kabari Admin via WhatsApp'
        );

        $redirect = redirect()->route('pelanggan.reservasi.index');

        return $wa ? $redirect->with('wa', $wa) : $redirect->with('success', $teks);
    }
}
