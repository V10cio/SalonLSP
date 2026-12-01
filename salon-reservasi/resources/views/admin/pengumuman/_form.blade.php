@csrf

<div class="lg:col-span-2 bg-white border border-neutral-200 p-6 md:p-8 space-y-6"
     x-data="{ preview: @js($pengumuman?->gambar ? asset('storage/'.$pengumuman->gambar) : null), nama: '' }">

    <div>
        <x-input-label for="judul" value="Judul" />
        <x-text-input id="judul" class="block mt-2 w-full" type="text" name="judul"
            :value="old('judul', $pengumuman?->judul)" required />
        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="isi" value="Isi Pengumuman" />
        <textarea id="isi" name="isi" rows="6" required
                  class="block mt-2 w-full border-neutral-300">{{ old('isi', $pengumuman?->isi) }}</textarea>
        <x-input-error :messages="$errors->get('isi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="gambar" value="Gambar (opsional)" />
        <label for="gambar"
               class="block mt-2 border border-dashed border-neutral-300 hover:border-[#b08d57] cursor-pointer text-center p-6 transition">
            <template x-if="!preview">
                <div>
                    <x-ikon-perawatan nama="gambar" class="lux-ph-icon w-10 h-10 mx-auto text-[#b08d57]" />
                    <div class="mt-2 text-sm">Klik untuk memilih gambar</div>
                    <div class="text-xs text-neutral-400 mt-1">JPG, PNG, atau WEBP, maksimal 2 MB</div>
                </div>
            </template>
            <template x-if="preview">
                <div>
                    <img :src="preview" alt="Pratinjau gambar" class="mx-auto max-h-56 border border-neutral-200">
                    <div class="text-xs text-neutral-500 mt-2" x-text="nama"></div>
                    <div class="text-xs mt-1" style="color:#b08d57">Klik untuk mengganti gambar</div>
                </div>
            </template>
        </label>
        <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp" class="sr-only"
               @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); nama = f.name; }">
        <x-input-error :messages="$errors->get('gambar')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="video_url" value="Link Video (opsional)" />
        <x-text-input id="video_url" class="block mt-2 w-full" type="url" name="video_url"
            :value="old('video_url', $pengumuman?->video_url)" placeholder="https://www.youtube.com/watch?v=..." />
        <x-input-error :messages="$errors->get('video_url')" class="mt-2" />
    </div>

    <div class="flex items-center gap-5 pt-2">
        <x-primary-button>Simpan</x-primary-button>
        <a href="{{ route('admin.pengumuman.index') }}" class="lux-link">Batal</a>
    </div>
</div>

<aside class="bg-black text-white p-6 md:p-8 h-fit">
    <div class="lux-eyebrow mb-1" style="color:#e6cfa3">Tips</div>
    <h3 class="lux-serif text-2xl mb-4">Pengumuman yang Menarik</h3>
    <ul class="space-y-3 text-sm text-neutral-400 font-light list-disc pl-4">
        <li>Gunakan judul singkat dan jelas, misalnya nama promo.</li>
        <li>Tambahkan gambar landscape agar tampil rapi di kartu.</li>
        <li>Link video YouTube akan tampil sebagai thumbnail dengan tombol putar.</li>
        <li>Pengumuman terbaru tampil paling atas di halaman pelanggan dan landing page.</li>
    </ul>
</aside>