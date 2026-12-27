@extends('layouts.app')
@section('title', 'Purchase Order')
@section('content')
<div class="head"><div><h1>Purchase order</h1><p>Pesanan ke supplier. Barang yang diterima otomatis menjadi batch baru.</p></div>
    @can('admin')<div class="toolbar"><form method="post" action="{{ route('po.suggest') }}">@csrf<button class="btn" type="submit">Buat dari saran stok</button></form><button class="btn pri" data-open="#d-po">PO manual</button></div>@endcan</div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>No. PO</th><th>Supplier</th><th class="num">Item</th><th class="num">Total</th><th>Status</th><th>Dibuat</th><th></th></tr></thead><tbody>
@forelse ($orders as $o)
    @php $tone = ['draft' => 'warn', 'dipesan' => 'info', 'diterima' => 'ok', 'batal' => 'bad'][$o->status]; @endphp
    <tr><td class="mono name">{{ $o->po_no }}</td><td>{{ $o->supplier?->name ?? 'Tanpa supplier' }}</td><td class="num">{{ $o->items->count() }}</td><td class="num small">Rp {{ number_format($o->total(), 0, ',', '.') }}</td>
        <td><span class="badge {{ $tone }}">{{ ucfirst($o->status) }}</span></td><td class="small">{{ $o->created_at->format('d/m/Y') }}</td><td class="act"><a class="btn sm ghost" href="{{ route('po.show', $o) }}">Buka</a></td></tr>
@empty<tr><td colspan="7" class="empty">Belum ada PO.</td></tr>@endforelse
</tbody></table></div>
{{ $orders->links() }}
@can('admin')
<dialog class="dlg" id="d-po" aria-labelledby="d-po-t"><form method="post" action="{{ route('po.store') }}">@csrf
    <div class="hd"><h2 id="d-po-t">PO manual</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="po-sup">Supplier</label><select class="select" id="po-sup" name="supplier_id"><option value="">- pilih nanti -</option>@foreach ($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
        <div class="field"><label for="po-note">Catatan</label><input class="input" id="po-note" name="note" maxlength="150"></div></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Buat draf</button></div></form></dialog>
@endcan
@endsection
