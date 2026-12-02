<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
   public function index(Request $request)
{
    $cari = trim((string) $request->query('cari'));

    $pengumuman = Pengumuman::query()
        ->when($cari !== '', fn ($q) => $q->where(function ($w) use ($cari) {
            $w->where('judul', 'like', "%{$cari}%")
              ->orWhere('isi', 'like', "%{$cari}%");
        }))
        ->latest()
        ->paginate(5)
        ->withQueryString();

    // Halaman terakhir kosong (misalnya sesudah menghapus): pindah ke halaman terakhir yang ada
    if ($pengumuman->isEmpty() && $pengumuman->currentPage() > 1) {
        return redirect()->route('admin.pengumuman.index', array_merge($request->query(), ['page' => $pengumuman->lastPage()]));
    }

    return view('admin.pengumuman.index', compact('pengumuman', 'cari'));
}

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        try {
            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('pengumuman', 'public');
            }

            Pengumuman::create($data);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Pengumuman gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$data['judul']}\" berhasil ditambahkan.");
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $data = $this->validasi($request);

        try {
            if ($request->hasFile('gambar')) {
                if ($pengumuman->gambar) {
                    Storage::disk('public')->delete($pengumuman->gambar);
                }
                $data['gambar'] = $request->file('gambar')->store('pengumuman', 'public');
            }

            $pengumuman->update($data);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Pengumuman gagal diubah. Silakan coba lagi.');
        }

        return redirect()->route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$data['judul']}\" berhasil diubah.");
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $judul = $pengumuman->judul;

        try {
            if ($pengumuman->gambar) {
                Storage::disk('public')->delete($pengumuman->gambar);
            }

            $pengumuman->delete();
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', "Pengumuman \"{$judul}\" gagal dihapus. Silakan coba lagi.");
        }

        return back()->with('success', "Pengumuman \"{$judul}\" berhasil dihapus.");
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'video_url' => ['nullable', 'url', 'max:255'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'gambar.image' => 'File gambar tidak valid.',
            'gambar.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Unggahan gambar gagal. Ukuran file kemungkinan melebihi batas server.',
            'video_url.url' => 'Link video tidak valid. Awali dengan https://',
        ]);
    }
}