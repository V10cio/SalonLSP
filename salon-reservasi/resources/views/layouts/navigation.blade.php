@php
    $menu =
        auth()->user()->role === 'admin'
            ? [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                ['Akun', 'admin.akun.index', 'admin.akun.*'],
                ['Reservasi', 'admin.reservasi.index', 'admin.reservasi.*'],
                ['Pembayaran', 'admin.pembayaran.index', 'admin.pembayaran.*'],
                ['Pengumuman', 'admin.pengumuman.index', 'admin.pengumuman.*'],
            ]
            : [
                ['Dashboard', 'pelanggan.dashboard', 'pelanggan.dashboard'],
                ['Reservasi', 'pelanggan.reservasi.index', 'pelanggan.reservasi.*'],
                ['Pengumuman', 'pelanggan.pengumuman.index', 'pelanggan.pengumuman.*'],
            ];
@endphp

@php
    $jumlahMenunggu = [];

    if (auth()->user()->role === 'admin') {
        $jumlahMenunggu = [
            'admin.akun.index' => \App\Models\User::where('role', 'pelanggan')
                ->where('status_akun', 'menunggu')
                ->count(),
            'admin.reservasi.index' => \App\Models\Reservasi::where('status', 'menunggu')->count(),
            'admin.pembayaran.index' => \App\Models\Pembayaran::where('status', 'menunggu')->count(),
        ];
    }
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-10">
                <a href="{{ url('/') }}" class="lux-brand">{{ config('app.name') }}</a>

                <div class="hidden sm:flex items-center gap-6">
                    @foreach ($menu as [$label, $rute, $pola])
                        <a href="{{ route($rute) }}"
                            class="lux-link {{ request()->routeIs($pola) ? 'lux-link-active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="lux-link inline-flex items-center gap-2">
                            {{ Auth::user()->name }}
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = ! open" class="sm:hidden p-2" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="sm:hidden border-t border-neutral-200 bg-white">
        <div class="px-4 py-4 space-y-4">
            @foreach ($menu as [$label, $rute, $pola])
                <a href="{{ route($rute) }}"
                    class="lux-link block {{ request()->routeIs($pola) ? 'lux-link-active' : '' }}">{{ $label }}
                    @if (isset($jumlahMenunggu[$rute]))
                        <span data-badge="{{ $rute }}"
                            class="{{ $jumlahMenunggu[$rute] > 0 ? '' : 'hidden' }} ml-1 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-red-600 text-white text-[10px] leading-none">{{ $jumlahMenunggu[$rute] }}</span>
                    @endif
                </a>
            @endforeach
            <a href="{{ route('profile.edit') }}" class="lux-link block">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="lux-link">Keluar</button>
            </form>
        </div>
    </div>
</nav>
