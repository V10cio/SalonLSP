@props(['action'])

<form method="POST" action="{{ $action }}" class="inline-flex gap-1">
    @csrf
    @method('PATCH')
    <button type="submit" name="status" value="diterima" data-confirm="Terima data ini?"
            class="px-2 py-1 bg-green-600 text-white rounded text-xs">Terima</button>
    <button type="submit" name="status" value="ditolak" data-confirm="Tolak data ini?"
            class="px-2 py-1 bg-red-600 text-white rounded text-xs">Tolak</button>
</form>