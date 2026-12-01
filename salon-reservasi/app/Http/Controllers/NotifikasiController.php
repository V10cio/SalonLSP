<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function feed(Request $request)
    {
        $user = $request->user();

        // Notifikasi yang belum pernah tampil sebagai toast
        $baru = Notifikasi::where('user_id', $user->id)
            ->whereNull('ditoast_at')
            ->orderBy('id')
            ->get();

        if ($baru->isNotEmpty()) {
            Notifikasi::whereIn('id', $baru->pluck('id'))->update(['ditoast_at' => now()]);
        }

        $data = [
            'baru' => $baru->map(fn ($n) => $this->bentuk($n))->values(),
            'belum_dibaca' => Notifikasi::where('user_id', $user->id)->whereNull('dibaca_at')->count(),
            'terbaru' => Notifikasi::where('user_id', $user->id)->latest('id')->take(8)->get()
                ->map(fn ($n) => $this->bentuk($n))->values(),
        ];

        if ($user->role === 'admin') {
            $data['badge'] = [
                'admin.akun.index' => User::where('role', 'pelanggan')->where('status_akun', 'menunggu')->count(),
                'admin.reservasi.index' => Reservasi::where('status', 'menunggu')->count(),
                'admin.pembayaran.index' => Pembayaran::where('status', 'menunggu')->count(),
            ];
        }

        return response()->json($data);
    }

    // Tandai dibaca lalu arahkan ke halaman terkait
    public function buka(Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->user_id === auth()->id(), 403);

        $notifikasi->update(['dibaca_at' => $notifikasi->dibaca_at ?? now()]);

        return redirect($notifikasi->url ?: route('dashboard'));
    }

    public function bacaSemua(Request $request)
    {
        Notifikasi::where('user_id', $request->user()->id)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return back();
    }

    private function bentuk(Notifikasi $n): array
    {
        return [
            'id' => $n->id,
            'tipe' => $n->tipe,
            'judul' => $n->judul,
            'pesan' => $n->pesan,
            'dibaca' => (bool) $n->dibaca_at,
            'waktu' => $n->created_at->locale('id')->diffForHumans(),
            'buka' => route('notifikasi.buka', $n, false),
        ];
    }
}
