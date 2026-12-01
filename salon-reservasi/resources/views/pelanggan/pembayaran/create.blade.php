<x-app-layout>
    <x-slot name="header">
        <h2>Konfirmasi Pembayaran</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid lg:grid-cols-5 gap-6">

        <section class="lg:col-span-2 bg-black text-white p-6 md:p-8 h-fit">
            <div class="lux-eyebrow mb-1" style="color:#e6cfa3">Rincian</div>
            <h3 class="lux-serif text-3xl">{{ $reservasi->perawatan->nama }}</h3>

            <div class="mt-6 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-neutral-400">Jadwal</span>
                    <span>{{ \Carbon\Carbon::parse($reservasi->tanggal)->locale('id')->translatedFormat('d F Y') }}, {{ substr($reservasi->jam, 0, 5) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-400">Durasi</span>
                    <span>{{ $reservasi->perawatan->durasi_menit }} menit</span>
                </div>
                <div class="flex justify-between items-baseline pt-4 mt-4 border-t border-neutral-700">
                    <span class="text-neutral-400">Total bayar</span>
                    <span class="lux-serif text-4xl" style="color:#e6cfa3">
                        Rp {{ number_format($reservasi->perawatan->harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-neutral-700" x-data="{ ok: false }">
                <div class="lux-eyebrow mb-2" style="color:#e6cfa3">Transfer ke</div>
                <div class="text-sm text-neutral-400">Bank BCA a.n. Salon Cantik</div>
                <div class="flex items-center justify-between gap-4 mt-1">
                    <span class="lux-serif text-3xl tracking-wider">1234567890</span>
                    <button type="button" class="lux-link" style="color:#e6cfa3"
                            @click="navigator.clipboard.writeText('1234567890'); ok = true; setTimeout(() => ok = false, 2000)"
                            x-text="ok ? 'Tersalin ✓' : 'Salin'"></button>
                </div>
            </div>
        </section>

        <section class="lg:col-span-3 bg-white border border-neutral-200 p-6 md:p-8">
            <div class="lux-eyebrow mb-1">Langkah terakhir</div>
            <h3 class="lux-serif text-3xl mb-6">Unggah Bukti Transfer</h3>

            <form method="POST" action="{{ route('pelanggan.pembayaran.store', $reservasi) }}"
                  enctype="multipart/form-data" x-data="{ preview: null, nama: '' }">
                @csrf

                <label for="bukti_bayar"
                       class="block border border-dashed border-neutral-300 hover:border-[#b08d57] cursor-pointer text-center p-8 transition">
                    <template x-if="!preview">
                        <div>
                            <x-ikon-perawatan nama="bukti" class="lux-ph-icon w-12 h-12 mx-auto text-[#b08d57]" />
                            <div class="mt-3 text-sm">Klik untuk memilih gambar bukti transfer</div>
                            <div class="text-xs text-neutral-400 mt-1">JPG atau PNG, maksimal 2 MB</div>
                        </div>
                    </template>
                    <template x-if="preview">
                        <div>
                            <img :src="preview" alt="Pratinjau bukti transfer" class="mx-auto max-h-72 border border-neutral-200">
                            <div class="text-xs text-neutral-500 mt-3" x-text="nama"></div>
                            <div class="text-xs mt-1" style="color:#b08d57">Klik untuk mengganti gambar</div>
                        </div>
                    </template>
                </label>

                <input id="bukti_bayar" type="file" name="bukti_bayar" accept="image/png,image/jpeg" class="sr-only" required
                       @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); nama = f.name; }">
                <x-input-error :messages="$errors->get('bukti_bayar')" class="mt-2" />

                <div class="flex items-center gap-5 mt-6">
                    <x-primary-button>Kirim Bukti Pembayaran</x-primary-button>
                    <a href="{{ route('pelanggan.reservasi.index') }}" class="lux-link">Batal</a>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>