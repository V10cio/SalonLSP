<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StatusPendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $user = null;
        $dicari = $request->filled('email');

        if ($dicari) {
            $user = User::where('email', $request->email)
                ->where('role', 'pelanggan')
                ->first();
        }

        return view('status-pendaftaran', compact('user', 'dicari'));
    }
}