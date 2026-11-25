<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Pengumuman</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" enctype="multipart/form-data"
              class="bg-white p-6 shadow rounded space-y-4">
            @method('PUT')
            @include('admin.pengumuman._form', ['pengumuman' => $pengumuman])
        </form>
    </div>
</x-app-layout>