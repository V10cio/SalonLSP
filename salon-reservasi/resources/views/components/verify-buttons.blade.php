@props(['action'])

<form method="POST" action="{{ $action }}" class="inline-flex gap-2">
    @csrf
    @method('PATCH')
    <button type="submit" name="status" value="diterima" data-confirm="Terima data ini?"
            class="lux-btn lux-btn-xs">Terima</button>
    <button type="submit" name="status" value="ditolak" data-confirm="Tolak data ini?"
            class="lux-btn-danger lux-btn-xs">Tolak</button>
</form>