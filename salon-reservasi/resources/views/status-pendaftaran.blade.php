<x-guest-layout>
    <h1 class="text-xl font-semibold mb-4">Cek Status Pendaftaran</h1>

    @if (session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('status-pendaftaran') }}">
        <x-input-label for="email" value="Email yang didaftarkan" />
        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
            :value="request('email')" required />
        <div class="mt-4">
            <x-primary-button>Cek Status</x-primary-button>
        </div>
    </form>

    @if ($dicari)
        <div class="mt-6 text-sm">
            @if (! $user)
                <div class="p-3 rounded bg-red-100 text-red-800">
                    Email tidak ditemukan. Pastikan email yang dimasukkan sudah benar.
                </div>
            @elseif ($user->status_akun === 'menunggu')
                <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                    Status: <b>Menunggu verifikasi</b>. Admin belum memproses pendaftaran Anda.
                </div>
            @elseif ($user->status_akun === 'diterima')
                <div class="p-3 rounded bg-green-100 text-green-800">
                    Status: <b>Diterima</b>. Silakan <a class="underline" href="{{ route('login') }}">login</a>.
                </div>
            @else
                <div class="p-3 rounded bg-red-100 text-red-800">
                    Status: <b>Ditolak</b>. Pendaftaran Anda tidak disetujui.
                </div>
            @endif
        </div>
    @endif

    <div class="mt-6 text-sm">
        <a class="underline" href="{{ route('login') }}">Ke halaman login</a>
    </div>
</x-guest-layout>