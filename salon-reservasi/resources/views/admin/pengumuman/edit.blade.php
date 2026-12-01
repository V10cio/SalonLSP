<x-app-layout>
    <x-slot name="header">
        <h2>Ubah Pengumuman</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" enctype="multipart/form-data"
              class="grid lg:grid-cols-3 gap-6">
            @method('PUT')
            @include('admin.pengumuman._form', ['pengumuman' => $pengumuman])
        </form>
    </div>
</x-app-layout>