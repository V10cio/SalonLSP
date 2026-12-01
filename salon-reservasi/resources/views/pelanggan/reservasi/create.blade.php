@php
    $daftar = $perawatan->mapWithKeys(fn ($p) => [$p->id => [
        'nama' => $p->nama,
        'deskripsi' => $p->deskripsi,
        'harga' => 'Rp '.number_format($p->harga, 0, ',', '.'),
        'durasi' => $p->durasi_menit.' menit',
    ]])->all();

    $jamPilihan = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2>Buat Reservasi</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route('pelanggan.reservasi.store') }}" class="grid lg:grid-cols-3 gap-6"
              x-data="{ pilih: @js((string) old('perawatan_id', request('perawatan'))), jam: @js((string) old('jam')), daftar: @js($daftar) }">
            @csrf

            <div class="lg:col-span-2 bg-white border border-neutral-200 p-6 md:p-8 space-y-6">
                <div>
                    <div class="lux-eyebrow mb-1">Langkah 1</div>
                    <x-input-label for="perawatan_id" value="Jenis Perawatan" />
                    <select id="perawatan_id" name="perawatan_id" x-model="pilih" required
                            class="block mt-2 w-full border-neutral-300">
                        <option value="">-- Pilih perawatan --</option>
                        @foreach ($perawatan as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('perawatan_id')" class="mt-2" />
                </div>

                <div>
                    <div class="lux-eyebrow mb-1">Langkah 2</div>
                    <x-input-label for="tanggal" value="Tanggal" />
                    <x-text-input id="tanggal" class="block mt-2 w-full" type="date" name="tanggal"
                        :value="old('tanggal')" min="{{ now()->toDateString() }}" required />
                    <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
                </div>

                <div>
                    <div class="lux-eyebrow mb-1">Langkah 3</div>
                    <x-input-label for="jam" value="Jam" />
                    <input id="jam" type="time" name="jam" x-model="jam" required
                           class="block mt-2 w-full border-neutral-300">
                    <div class="flex flex-wrap gap-2 mt-3">
                        @foreach ($jamPilihan as $j)
                            <button type="button" @click="jam = '{{ $j }}'"
                                    :class="jam === '{{ $j }}' ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-300 hover:border-black'"
                                    class="px-3 py-1.5 border text-xs tracking-wider transition">{{ $j }}</button>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('jam')" class="mt-2" />
                </div>

                <div>
                    <div class="lux-eyebrow mb-1">Opsional</div>
                    <x-input-label for="catatan" value="Catatan" />
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Misalnya permintaan khusus atau alergi"
                              class="block mt-2 w-full border-neutral-300">{{ old('catatan') }}</textarea>
                    <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                </div>

                <div class="flex items-center gap-5 pt-2">
                    <x-primary-button>Kirim Reservasi</x-primary-button>
                    <a href="{{ route('pelanggan.reservasi.index') }}" class="lux-link">Batal</a>
                </div>
            </div>

            <aside class="bg-black text-white p-6 md:p-8 h-fit lg:sticky lg:top-6">
                <div class="lux-eyebrow mb-1" style="color:#e6cfa3">Ringkasan</div>
                <h3 class="lux-serif text-2xl mb-5">Pilihan Anda</h3>

                <p x-show="!daftar[pilih]" class="text-sm text-neutral-400">
                    Pilih perawatan untuk melihat rincian harga dan durasinya.
                </p>

                <template x-if="daftar[pilih]">
                    <div>
                        <div class="lux-serif text-3xl" x-text="daftar[pilih].nama"></div>
                        <p class="text-sm text-neutral-400 font-light mt-2" x-text="daftar[pilih].deskripsi"></p>

                        <div class="mt-6 pt-5 border-t border-neutral-700 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-neutral-400">Durasi</span>
                                <span x-text="daftar[pilih].durasi"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-neutral-400">Jam</span>
                                <span x-text="jam || '-'"></span>
                            </div>
                            <div class="flex justify-between items-baseline pt-2">
                                <span class="text-neutral-400">Harga</span>
                                <span class="lux-serif text-3xl" style="color:#e6cfa3" x-text="daftar[pilih].harga"></span>
                            </div>
                        </div>
                    </div>
                </template>

                <p class="mt-6 text-xs text-neutral-500 leading-relaxed">
                    Reservasi akan diverifikasi admin terlebih dahulu. Setelah diterima, Anda dapat melakukan pembayaran.
                </p>
            </aside>
        </form>
    </div>
</x-app-layout>