@php($status = $status ?? 'Menunggu')

@if ($status === 'Selesai')
    <span class="badge badge-success px-3 py-2">Selesai</span>
@elseif ($status === 'Proses')
    <span class="badge badge-warning px-3 py-2">Proses</span>
@else
    <span class="badge badge-secondary px-3 py-2">Menunggu</span>
@endif
