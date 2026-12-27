@extends('layouts.app')
@section('title', $po->po_no)
@section('content')
@php $tone = ['draft' => 'warn', 'dipesan' => 'info', 'diterima' => 'ok', 'batal' => 'bad'][$po->status]; @endphp
<div class="head"><div><a class="small" href="{{ route('po.index') }}">&larr; Semua PO</a><h1 style="margin-top:6px" class="mono">{{ $po->po_no }} <span class="badge {{ $tone }}" style="font-family:var(--font)">{{ ucfirst($po->status) }}</span></h1>
    <p>{{ $po->supplier?->name ?? 'Tanpa supplier' }} &middot; dibuat {{ $po->created_at->format('d/m/Y') }} oleh {{ $po->user?->name ?? '-' }}@if ($po->note) &middot; {{ $po->note }}@endif</p></div>
    <div class="toolbar">
        @if ($po->status === 'dipesan')<button class="btn pri" data-open="#d-recv">Terima barang</button>@endif
        @can('admin')
            @if ($po->status === 'draft')<form method="post" action="{{ route('po.status', $po) }}">@csrf<input type="hidden" name="to" value="dipesan"><button class="btn pri" type="submit" @disabled($po->items->isEmpty())>Tandai dipesan</button></form>@endif
            @if (in_array($po->status, ['draft', 'dipesan']))<form method="post" action="{{ route('po.status', $po) }}" data-confirm="Batalkan PO ini?">@csrf<input type="hidden" name="to" value="batal"><button class="btn danger" type="submit">Batalkan</button></form>@endif
        @endcan
    </div></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Produk</th><th class="num">Jumlah</th><th class="num">Harga satuan</th><th class="num">Subtotal</th><th></th></tr></thead><tbody>
@forelse ($po->items as $i)
    <tr><td><span class="name">{{ $i->product->name }}</span><div class="sub mono">{{ $i->product->sku }}</div></td><td class="num">{{ $i->qty }} {{ $i->product->unit }}</td><td class="num small">Rp {{ number_format($i->unit_cost, 0, ',', '.') }}</td><td class="num small">Rp {{ number_format($i->qty * $i->unit_cost, 0, ',', '.') }}</td>
        <td class="act">@if ($po->status === 'draft')@can('admin')<form method="post" action="{{ route('po.item.remove', [$po, $i]) }}" style="display:inline">@csrf @method('DELETE')<button class="btn sm danger" type="submit">Hapus</button></form>@endcan @endif</td></tr>
@empty<tr><td colspan="5" class="empty">PO belum memiliki item.</td></tr>@endforelse
</tbody>@if ($po->items->count())<tfoot><tr><td colspan="3" class="right muted" style="padding:12px 14px">Total</td><td class="num" style="padding:12px 14px"><b>Rp {{ number_format($po->total(), 0, ',', '.') }}</b></td><td></td></tr></tfoot>@endif</table></div>
@if ($po->status === 'draft')@can('admin')
<form class="card flat" method="post" action="{{ route('po.item.add', $po) }}">@csrf
    <h2>Tambah item</h2>
    <div class="row3 row"><div class="field"><label for="ai-p">Produk</label><select class="select" id="ai-p" name="product_id">@foreach ($products as $p)<option value="{{ $p->id }}">{{ $p->sku }} - {{ $p->name }}</option>@endforeach</select></div>
        <div class="field"><label for="ai-q">Jumlah</label><input class="input" id="ai-q" name="qty" type="number" min="1" required></div>
        <div class="field"><label for="ai-c">Harga satuan (kosong = harga master)</label><input class="input" id="ai-c" name="unit_cost" type="number" min="0"></div></div>
    <button class="btn" type="submit">Tambahkan</button></form>
@endcan @endif
@if ($po->status === 'dipesan')
<dialog class="dlg" id="d-recv" aria-labelledby="d-recv-t"><form method="post" action="{{ route('po.receive', $po) }}">@csrf
    <div class="hd"><h2 id="d-recv-t">Terima barang</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><p class="small muted" style="margin-top:0">Isi jumlah yang benar-benar diterima dan tanggal kedaluwarsa (bila ada). Setiap baris menjadi batch baru.</p>
    @foreach ($po->items as $i)
        <div class="row" style="margin-bottom:12px"><div><div class="name">{{ $i->product->name }}</div><div class="small muted">dipesan {{ $i->qty }} {{ $i->product->unit }}</div></div>
            <div class="row" style="grid-template-columns:90px 1fr"><input class="input" type="number" min="0" name="received[{{ $i->id }}]" value="{{ $i->qty }}" aria-label="Diterima {{ $i->product->name }}">@if ($i->product->track_expiry)<input class="input" type="date" name="expires[{{ $i->id }}]" min="{{ today()->toDateString() }}" aria-label="ED {{ $i->product->name }}">@else<span class="small muted" style="align-self:center">tanpa ED</span>@endif</div></div>
    @endforeach</div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Terima dan tambah stok</button></div></form></dialog>
@endif
@endsection
