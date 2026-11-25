<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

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
        $request->validate(['status' => ['required', 'in:diterima,ditolak']]);

        abort_unless($user->role === 'pelanggan', 403);

        if ($user->status_akun !== 'menunggu') {
            return back()->with('error', 'Akun ini sudah diproses sebelumnya.');
        }

        $user->update(['status_akun' => $request->status]);

        return back()->with('success', "Akun {$user->name} berhasil {$request->status}.");
    }
}