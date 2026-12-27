@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
@php $t = fn ($k) => $byType->get($k); $rp = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.'); @endphp
<div class="head"><div><h1>Laporan persediaan</h1><p>Periode {{ $from->format('d/m/Y') }} - {{ $to->format('d/m/Y') }}</p></div>
    <form class="toolbar" method="get"><input class="input" type="date" name="from" value="{{ $from->toDateString() }}" aria-label="Dari"><input class="input" type="date" name="to" value="{{ $to->toDateString() }}" aria-label="Sampai"><button class="btn" type="submit">Tampilkan</button>
        <a class="btn pri" href="{{ route('laporan.csv', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">Unduh CSV</a></form></div>
<div class="grid g4">
    <div class="card kpi"><div class="l">Nilai persediaan saat ini</div><div class="v mono" style="font-size:21px">{{ $rp($valuation) }}</div></div>
    <div class="card kpi"><div class="l">Barang masuk</div><div class="v">{{ $t('masuk')->qty ?? 0 }}</div><div class="n">{{ $rp($t('masuk')->value ?? 0) }}</div></div>
    <div class="card kpi"><div class="l">Barang keluar</div><div class="v">{{ $t('keluar')->qty ?? 0 }}</div><div class="n">{{ $rp($t('keluar')->value ?? 0) }} (biaya)</div></div>
    <div class="card kpi"><div class="l">Dibuang (waste)</div><div class="v" style="color:var(--bad)">{{ $t('buang')->qty ?? 0 }}</div><div class="n">kerugian {{ $rp($t('buang')->value ?? 0) }}</div></div>
</div>
<div class="grid g2" style="align-items:start">
    <div><h2 style="margin-bottom:10px">Analisis ABC (barang keluar)</h2><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Produk</th><th class="num">Jumlah</th><th class="num">Nilai</th><th class="num">Porsi</th><th>Kelas</th></tr></thead><tbody>
    @forelse ($abc as $r)<tr><td><span class="name">{{ $r->name }}</span><div class="sub mono">{{ $r->sku }}</div></td><td class="num">{{ $r->qty }}</td><td class="num small">{{ $rp($r->value) }}</td><td class="num">{{ $r->share }}%</td><td><span class="badge plain {{ ['A' => 'ok', 'B' => 'info', 'C' => ''][$r->grade] }}">{{ $r->grade }}</span></td></tr>
    @empty<tr><td colspan="5" class="empty">Belum ada barang keluar pada periode ini.</td></tr>@endforelse</tbody></table></div>
    <p class="small muted">Kelas A: produk yang menyumbang sekitar 70% nilai keluar, B hingga 90%, sisanya C.</p></div>
    <div style="display:flex;flex-direction:column;gap:20px"><div><h2 style="margin-bottom:10px">Nilai persediaan per kategori</h2><div class="tbl-wrap"><table class="tbl"><thead><tr><th>Kategori</th><th class="num">Unit</th><th class="num">Nilai</th></tr></thead><tbody>
    @foreach ($perCategory as $c)<tr><td>{{ $c->category }}</td><td class="num">{{ $c->qty }}</td><td class="num small">{{ $rp($c->value) }}</td></tr>@endforeach</tbody></table></div></div>
    <div><h2 style="margin-bottom:10px">Tidak bergerak 30 hari</h2><div class="card flat">@forelse ($dead as $d)<div style="display:flex;justify-content:space-between;padding:6px 0;border-top:1px solid var(--line)"><span>{{ $d->name }}</span><span class="mono small muted">{{ $d->sku }}</span></div>@empty<span class="muted">Semua produk bergerak dalam 30 hari terakhir.</span>@endforelse</div></div></div>
</div>
@endsection
