@extends('layouts.app')
@section('title', 'Masuk-Keluar')
@section('content')
<div class="head"><div><h1>Masuk dan keluar</h1><p>Seluruh pergerakan stok tercatat per batch beserta nilainya.</p></div><button class="btn pri" data-open="#d-move">Catat pergerakan</button></div>
<form class="toolbar" method="get">
    <input class="input grow" name="q" value="{{ request('q') }}" placeholder="Cari produk atau SKU" aria-label="Cari">
    <select class="select" name="type" aria-label="Jenis"><option value="">Semua jenis</option>@foreach (['masuk' => 'Masuk', 'keluar' => 'Keluar', 'buang' => 'Dibuang', 'koreksi' => 'Koreksi'] as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach</select>
    <input class="input" type="date" name="from" value="{{ request('from') }}" aria-label="Dari tanggal"><input class="input" type="date" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal">
    <button class="btn" type="submit">Terapkan</button>
</form>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="num">Jumlah</th><th>Batch</th><th class="num">Nilai</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>
@forelse ($moves as $m)
    <tr><td class="small nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td><td><a class="name" href="{{ route('stok.show', $m->product_id) }}">{{ $m->product?->name }}</a><div class="sub mono">{{ $m->product?->sku }}</div></td>
        <td>@include('partials.mtype', ['t' => $m->type])</td><td class="num">{{ $m->qty > 0 ? '+' : '' }}{{ $m->qty }}</td><td class="mono small">{{ $m->batch?->batch_code ?? '-' }}</td>
        <td class="num small">Rp {{ number_format($m->value, 0, ',', '.') }}</td><td class="small">{{ $m->user?->name ?? '-' }}</td><td class="small muted">{{ $m->note ?: $m->reference }}</td></tr>
@empty<tr><td colspan="8" class="empty">Belum ada pergerakan yang cocok.</td></tr>@endforelse
</tbody></table></div>
{{ $moves->links() }}
@include('partials.move-dialog')
@endsection
