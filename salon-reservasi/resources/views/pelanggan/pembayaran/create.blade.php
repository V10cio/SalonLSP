<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Konfirmasi Pembayaran</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="bg-white p-6 shadow rounded mb-4 text-sm space-y-1">
            <div>Perawatan: <b>{{ $reservasi->perawatan->nama }}</b></div>
            <div>Jadwal: {{ \Carbon\Carbon::parse($reservasi->tanggal)->format('d-m-Y') }}, {{ substr($reservasi->jam, 0, 5) }}</div>
            <div>Total bayar: <b>Rp {{ number_format($reservasi->perawatan->harga, 0, ',', '.') }}</b></div>
            <div class="pt-2 text-gray-600">
                Transfer ke rekening BCA 1234567890 a.n. Salon Cantik, lalu unggah bukti transfer di bawah ini.
            </div>
        </div>

        <form method="POST" action="{{ route('pelanggan.pembayaran.store', $reservasi) }}"
              enctype="multipart/form-data" class="bg-white p-6 shadow rounded space-y-4">
            @csrf

            <div>
                <x-input-label for="bukti_bayar" value="Bukti Transfer (JPG/PNG, maks. 2 MB)" />
                <input id="bukti_bayar" type="file" name="bukti_bayar" accept="image/png,image/jpeg"
                       class="block mt-1 w-full text-sm" required>
                <x-input-error :messages="$errors->get('bukti_bayar')" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Kirim Bukti Pembayaran</x-primary-button>
                <a href="{{ route('pelanggan.reservasi.index') }}" class="text-sm underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>