@csrf

<div>
    <x-input-label for="judul" value="Judul" />
    <x-text-input id="judul" class="block mt-1 w-full" type="text" name="judul"
        :value="old('judul', $pengumuman?->judul)" required />
    <x-input-error :messages="$errors->get('judul')" class="mt-2" />
</div>

<div>
    <x-input-label for="isi" value="Isi Pengumuman" />
    <textarea id="isi" name="isi" rows="5" required
        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('isi', $pengumuman?->isi) }}</textarea>
    <x-input-error :messages="$errors->get('isi')" class="mt-2" />
</div>

<div>
    <x-input-label for="gambar" value="Gambar (opsional, JPG/PNG/WEBP, maks. 2 MB)" />
    @if ($pengumuman?->gambar)
        <img src="{{ asset('storage/'.$pengumuman->gambar) }}" alt="" class="h-24 rounded my-2">
        <div class="text-xs text-gray-500 mb-1">Unggah gambar baru untuk mengganti gambar ini.</div>
    @endif
    <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp" class="block mt-1 w-full text-sm">
    <x-input-error :messages="$errors->get('gambar')" class="mt-2" />
</div>

<div>
    <x-input-label for="video_url" value="Link Video (opsional, misalnya link YouTube)" />
    <x-text-input id="video_url" class="block mt-1 w-full" type="url" name="video_url"
        :value="old('video_url', $pengumuman?->video_url)" placeholder="https://www.youtube.com/watch?v=..." />
    <x-input-error :messages="$errors->get('video_url')" class="mt-2" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('admin.pengumuman.index') }}" class="text-sm underline">Batal</a>
</div>