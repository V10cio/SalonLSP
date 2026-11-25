<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Reservasi</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <form method="POST" action="{{ route('pelanggan.reservasi.store') }}" class="bg-white p-6 shadow rounded space-y-4">
            @csrf

            <div>
                <x-input-label for="perawatan_id" value="Jenis Perawatan" />
                <select id="perawatan_id" name="perawatan_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">-- Pilih perawatan --</option>
                    @foreach ($perawatan as $p)
                        <option value="{{ $p->id }}" @selected(old('perawatan_id') == $p->id)>
                            {{ $p->nama }} - Rp {{ number_format($p->harga, 0, ',', '.') }} ({{ $p->durasi_menit }} menit)
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('perawatan_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tanggal" value="Tanggal" />
                <x-text-input id="tanggal" class="block mt-1 w-full" type="date" name="tanggal"
                    :value="old('tanggal')" min="{{ now()->toDateString() }}" required />
                <x-input-error :messages="$errors->get('tanggal')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="jam" value="Jam" />
                <x-text-input id="jam" class="block mt-1 w-full" type="time" name="jam"
                    :value="old('jam')" required />
                <x-input-error :messages="$errors->get('jam')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="catatan" value="Catatan (opsional)" />
                <textarea id="catatan" name="catatan" rows="3"
                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('catatan') }}</textarea>
                <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Kirim Reservasi</x-primary-button>
                <a href="{{ route('pelanggan.reservasi.index') }}" class="text-sm underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>