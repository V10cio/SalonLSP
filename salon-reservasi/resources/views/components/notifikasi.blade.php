@php
    $daftar = [];

    foreach (['success' => 'Berhasil', 'error' => 'Gagal', 'warning' => 'Perhatian', 'info' => 'Informasi'] as $tipe => $judul) {
        if (session($tipe)) {
            $daftar[] = ['icon' => $tipe, 'title' => $judul, 'text' => session($tipe)];
        }
    }

    $wa = session('wa');
    if ($wa) {
        $daftar[] = [
            'icon' => $wa['icon'] ?? 'success',
            'title' => $wa['judul'],
            'text' => $wa['teks'],
            'wa' => ['url' => $wa['url'], 'tombol' => $wa['tombol'] ?? 'Kirim via WhatsApp'],
        ];
    }

    if ($errors->any()) {
        $judulError = request()->routeIs('login') ? 'Login gagal'
            : (request()->routeIs('register') ? 'Pendaftaran gagal' : 'Periksa kembali isian Anda');

        $html = '<ul style="text-align:left;margin:0;padding-left:1.1rem;list-style:disc">';
        foreach ($errors->all() as $pesan) {
            $html .= '<li>'.e($pesan).'</li>';
        }
        $html .= '</ul>';

        $daftar[] = ['icon' => 'error', 'title' => $judulError, 'html' => $html];
    }
@endphp

@if (count($daftar))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.tampilkanNotifikasi(@json($daftar));
        });
    </script>
@endif