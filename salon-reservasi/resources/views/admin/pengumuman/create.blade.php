<x-app-layout>
    <x-slot name="header">
        <h2>Tambah Pengumuman</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="POST" action="{{ route('admin.pengumuman.store') }}" enctype="multipart/form-data"
              class="grid lg:grid-cols-3 gap-6">
            @include('admin.pengumuman._form', ['pengumuman' => null])
        </form>
    </div>
</x-app-layout>