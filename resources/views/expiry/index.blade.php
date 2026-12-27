@extends('layouts.app')
@section('title', 'Kedaluwarsa')
@section('content')
<div class="head"><div><h1>Pantauan kedaluwarsa</h1><p>Batch dengan tanggal kedaluwarsa terdekat. Barang yang sudah lewat tidak dapat dikeluarkan, hanya dibuang.</p></div></div>
<div class="chips">
    <a class="chip {{ $f === 'lewat' ? 'on' : '' }}" href="{{ route('kedaluwarsa.index', ['f' => 'lewat']) }}">Sudah lewat ({{ $count['lewat'] }})</a>
    <a class="chip {{ $f === '7' ? 'on' : '' }}" href="{{ route('kedaluwarsa.index', ['f' => '7']) }}">&le; 7 hari ({{ $count['lewat'] + $count['7'] }})</a>
    <a class="chip {{ $f === '30' ? 'on' : '' }}" href="{{ route('kedaluwarsa.index', ['f' => '30']) }}">&le; 30 hari ({{ $count['lewat'] + $count['7'] + $count['30'] }})</a>
    <a class="chip {{ $f === 'semua' ? 'on' : '' }}" href="{{ route('kedaluwarsa.index', ['f' => 'semua']) }}">Semua ber-ED</a>
</div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Produk</th><th>Batch</th><th>ED</th><th>Sisa waktu</th><th class="num">Jumlah</th><th class="num">Nilai</th><th></th></tr></thead><tbody>
@forelse ($batches as $b)
    <tr><td><a class="name" href="{{ route('stok.show', $b->product_id) }}">{{ $b->product->name }}</a><div class="sub mono">{{ $b->product->sku }} &middot; rak {{ $b->product->rack ?: '-' }}</div></td>
        <td class="mono small">{{ $b->batch_code }}</td><td class="mono small">{{ $b->expires_at->format('d/m/Y') }}</td><td>@include('partials.estatus', ['b' => $b])</td>
        <td class="num">{{ $b->qty }} {{ $b->product->unit }}</td><td class="num small">Rp {{ number_format($b->qty * $b->cost, 0, ',', '.') }}</td>
        <td class="act"><button class="btn sm {{ $b->daysLeft() < 0 ? 'danger' : 'ghost' }}" type="button" data-open="#d-dispose" data-action="{{ route('kedaluwarsa.dispose', $b) }}" data-fill="{{ json_encode(['qty' => $b->qty]) }}">Buang</button></td></tr>
@empty<tr><td colspan="7" class="empty">Tidak ada batch pada rentang ini. Bagus!</td></tr>@endforelse
</tbody></table></div>
{{ $batches->links() }}
@include('partials.dispose-dialog')
@endsection
