@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="head"><div><a class="small" href="{{ route('stok.index') }}">&larr; Semua produk</a><h1 style="margin-top:6px">{{ $product->name }} @include('partials.pstatus', ['p' => $product])</h1><p class="mono">{{ $product->sku }} &middot; {{ $product->category }} &middot; rak {{ $product->rack ?: '-' }}</p></div>
    <div class="toolbar"><button class="btn pri" data-open="#d-move" data-fill="{{ json_encode(['type' => 'masuk']) }}">Catat pergerakan</button>
        @can('admin')<form method="post" action="{{ route('stok.destroy', $product) }}" data-confirm="Hapus produk ini beserta seluruh batch dan riwayatnya?">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>@endcan</div></div>
<div class="grid g4">
    <div class="card kpi"><div class="l">Stok saat ini</div><div class="v">{{ $product->stock() }} <small class="muted" style="font:500 14px var(--font)">{{ $product->unit }}</small></div><div class="n">minimum {{ $product->min_stock }}, pesan ulang {{ $product->reorder_qty }}</div></div>
    <div class="card kpi"><div class="l">Nilai persediaan</div><div class="v mono" style="font-size:22px">Rp {{ number_format($batches->sum(fn ($b) => $b->qty * $b->cost), 0, ',', '.') }}</div><div class="n">{{ $batches->count() }} batch aktif</div></div>
    <div class="card kpi"><div class="l">Harga</div><div class="v mono" style="font-size:20px">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</div><div class="n">beli Rp {{ number_format($product->buy_price, 0, ',', '.') }}</div></div>
    <div class="card kpi"><div class="l">Supplier</div><div class="v" style="font-size:17px">{{ $product->supplier?->name ?? '-' }}</div><div class="n">{{ $product->track_expiry ? 'melacak ED' : 'tanpa ED' }}</div></div>
</div>
<div><h2 style="margin-bottom:10px">Batch aktif (urutan FEFO)</h2>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Batch</th><th>Diterima</th><th>ED</th><th>Sisa / awal</th><th>Biaya</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($batches as $b)
    <tr><td class="mono">{{ $b->batch_code }}</td><td class="small">{{ $b->received_at->format('d/m/Y') }}</td><td class="mono small">{{ $b->expires_at ? $b->expires_at->format('d/m/Y') : '-' }}</td>
        <td class="mono"><b>{{ $b->qty }}</b> / {{ $b->initial_qty }}</td><td class="mono small">Rp {{ number_format($b->cost, 0, ',', '.') }}</td><td>@include('partials.estatus', ['b' => $b])</td>
        <td class="act"><button class="btn sm ghost" type="button" data-open="#d-dispose" data-action="{{ route('kedaluwarsa.dispose', $b) }}" data-fill="{{ json_encode(['qty' => $b->qty]) }}">Buang</button></td></tr>
@empty<tr><td colspan="7" class="empty">Belum ada stok. Catat barang masuk untuk membuat batch.</td></tr>@endforelse
</tbody></table></div></div>
<div><h2 style="margin-bottom:10px">Riwayat terakhir</h2>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Waktu</th><th>Jenis</th><th class="num">Jumlah</th><th>Batch</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>
@forelse ($moves as $m)
    <tr><td class="small nowrap">{{ $m->created_at->format('d/m H:i') }}</td><td>@include('partials.mtype', ['t' => $m->type])</td><td class="num">{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td><td class="mono small">{{ $m->batch?->batch_code ?? '-' }}</td><td class="small">{{ $m->user?->name ?? '-' }}</td><td class="small muted">{{ $m->note ?: $m->reference }}</td></tr>
@empty<tr><td colspan="6" class="empty">Belum ada riwayat.</td></tr>@endforelse
</tbody></table></div></div>
@include('partials.move-dialog', ['fixedProduct' => $product])
@include('partials.dispose-dialog')
@endsection
