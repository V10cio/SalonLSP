<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $pengumuman = Pengumuman::latest()->paginate(5)->withQueryString();

        if ($pengumuman->isEmpty() && $pengumuman->currentPage() > 1) {
            return redirect()->route('pelanggan.pengumuman.index', ['page' => $pengumuman->lastPage()]);
        }

        return view('pelanggan.pengumuman.index', compact('pengumuman'));
    }
}