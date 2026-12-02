<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Support\WhatsApp;

class AkunController extends Controller
{
    public function index(Request $request)
{
    $status = in_array($request->query('status'), ['menunggu', 'diterima', 'ditolak'])
        ? $request->query('status')
        : null;
    $cari = trim((string) $request->query('cari'));

    $akun = User::where('role', 'pelanggan')
        ->when($status, fn ($q) => $q->where('status_akun', $status))
        ->when($cari !== '', fn ($q) => $q->where(function ($w) use ($cari) {
            $w->where('name', 'like', "%{$cari}%")
              ->orWhere('email', 'like', "%{$cari}%");
        }))
        ->orderByRaw("FIELD(status_akun, 'menunggu', 'diterima', 'ditolak')")
        ->latest()
        ->paginate(5)
        ->withQueryString();

    // Halaman terakhir kosong (misalnya setelah data diproses): arahkan ke halaman terakhir yang ada
    if ($akun->isEmpty() && $akun->currentPage() > 1) {
        return redirect()->route('admin.akun.index', array_merge($request->query(), ['page' => $akun->lastPage()]));
    }

    // Jumlah per status untuk tab (tidak terpengaruh pencarian dan halaman)
    $hitung = User::where('role', 'pelanggan')
        ->selectRaw('status_akun, count(*) as jumlah')
        ->groupBy('status_akun')
        ->pluck('jumlah', 'status_akun');

    return view('admin.akun.index', compact('akun', 'hitung', 'status', 'cari'));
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
