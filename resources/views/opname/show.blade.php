@extends('layouts.app')
@section('title', $opname->code)
@section('content')
@php $counted = $items->whereNotNull('counted_qty'); $ok = $counted->filter(fn ($i) => $i->counted_qty === $i->system_qty)->count(); @endphp
<div class="head"><div><a class="small" href="{{ route('opname.index') }}">&larr; Semua opname</a><h1 style="margin-top:6px">{{ $opname->code }} <span class="badge {{ $opname->status === 'selesai' ? 'ok' : 'warn' }}">{{ $opname->status === 'selesai' ? 'Selesai' : 'Draf' }}</span></h1><p>{{ $opname->scope }} &middot; {{ $items->count() }} produk @if ($counted->count())&middot; akurasi {{ round($ok / max(1, $counted->count()) * 100) }}% ({{ $ok }}/{{ $counted->count() }} sesuai)@endif</p></div>
    @if ($opname->status === 'draft')<div class="toolbar">
        <button class="btn" type="submit" form="f-count">Simpan hitungan</button>
        @can('admin')<form method="post" action="{{ route('opname.finish', $opname) }}" data-confirm="Selesaikan opname dan koreksi stok sesuai hitungan fisik? Tindakan ini tidak dapat dibatalkan.">@csrf<button class="btn pri" type="submit">Selesaikan dan terapkan</button></form>@endcan
    </div>@endif</div>
<form id="f-count" method="post" action="{{ route('opname.update', $opname) }}">@csrf @method('PUT')
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Produk</th><th>Rak</th><th class="num">Sistem</th><th class="num" style="width:150px">Hitung fisik</th><th class="num">Selisih</th></tr></thead><tbody>
@foreach ($items as $i)
    @php $d = $i->diff(); @endphp
    <tr><td><span class="name">{{ $i->product->name }}</span><div class="sub mono">{{ $i->product->sku }}</div></td><td class="mono small">{{ $i->product->rack ?: '-' }}</td><td class="num">{{ $i->system_qty }}</td>
        <td class="num">@if ($opname->status === 'draft')<input class="input mono cnt" style="text-align:right;padding:7px 10px" type="number" min="0" name="counts[{{ $i->id }}]" value="{{ $i->counted_qty }}" data-sys="{{ $i->system_qty }}" aria-label="Hitung fisik {{ $i->product->name }}">@else{{ $i->counted_qty ?? '-' }}@endif</td>
        <td class="num diff">@if ($d !== null)<span class="badge plain {{ $d === 0 ? 'ok' : 'warn' }}">{{ $d > 0 ? '+' : '' }}{{ $d }}</span>@else<span class="muted">-</span>@endif</td></tr>
@endforeach
</tbody></table></div></form>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.cnt').forEach(function (inp) {
  inp.addEventListener('input', function () {
    var cell = inp.closest('tr').querySelector('.diff'); if (inp.value === '') { cell.innerHTML = '<span class="muted">-</span>'; return; }
    var d = parseInt(inp.value, 10) - parseInt(inp.dataset.sys, 10);
    cell.innerHTML = '<span class="badge plain ' + (d === 0 ? 'ok' : 'warn') + '">' + (d > 0 ? '+' : '') + d + '</span>';
  });
});
</script>
@endpush
