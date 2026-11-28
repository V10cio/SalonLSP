<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Support\WhatsApp;

class AkunController extends Controller
{
    public function index()
    {
        $akun = User::where('role', 'pelanggan')
            ->orderByRaw("FIELD(status_akun, 'menunggu', 'diterima', 'ditolak')")
            ->latest()
            ->get();

        return view('admin.akun.index', compact('akun'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate(['status' => ['required', 'in:diterima,ditolak']], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi tidak valid.',
        ]);

        abort_unless($user->role === 'pelanggan', 403);

        $rincian = "{$user->name} ({$user->email})";

        if ($user->status_akun !== 'menunggu') {
            return back()->with('warning', "Akun {$rincian} sudah diproses sebelumnya.");
        }

        $user->update(['status_akun' => $request->status]);

        $diterima = $request->status === 'diterima';
        $teks = $diterima
            ? "Akun {$rincian} diterima. Pelanggan sekarang dapat login."
            : "Akun {$rincian} ditolak.";

        $pesanWa = $diterima
            ? "Halo {$user->name}, akun Anda di " . config('app.name') . ' sudah *diterima*. Silakan login di: ' . WhatsApp::tautan('login')
            : "Halo {$user->name}, mohon maaf, pendaftaran akun Anda di " . config('app.name') . ' *ditolak*. Silakan hubungi kami jika ada pertanyaan.';

        $wa = WhatsApp::notif(
            'Akun diproses',
            $teks . ' Kabari pelanggan lewat WhatsApp?',
            WhatsApp::link($user->no_hp, $pesanWa),
            'Kabari Pelanggan',
            $diterima ? 'success' : 'info'
        );

        return $wa
            ? back()->with('wa', $wa)
            : back()->with($diterima ? 'success' : 'info', $teks);
    }
}
