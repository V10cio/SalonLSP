<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.akun.index') }}" class="bg-white p-6 shadow rounded block">
                <div class="text-3xl font-bold">{{ $akunMenunggu }}</div>
                <div class="text-sm text-gray-600">Akun menunggu verifikasi</div>
            </a>
            <a href="{{ route('admin.reservasi.index') }}" class="bg-white p-6 shadow rounded block">
                <div class="text-3xl font-bold">{{ $reservasiMenunggu }}</div>
                <div class="text-sm text-gray-600">Reservasi menunggu verifikasi</div>
            </a>
            <a href="{{ route('admin.pembayaran.index') }}" class="bg-white p-6 shadow rounded block">
                <div class="text-3xl font-bold">{{ $pembayaranMenunggu }}</div>
                <div class="text-sm text-gray-600">Pembayaran menunggu verifikasi</div>
            </a>
            <a href="{{ route('admin.pengumuman.index') }}" class="bg-white p-6 shadow rounded block">
                <div class="text-3xl font-bold">{{ $totalPengumuman }}</div>
                <div class="text-sm text-gray-600">Total pengumuman</div>
            </a>
        </div>
    </div>
</x-app-layout>