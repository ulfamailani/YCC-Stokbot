@extends('layouts.app')
@section('title', 'Stok')
@section('content')
<div class="head"><div><h1>Stok produk</h1><p>Stok = jumlah seluruh batch. Status mengikuti stok minimum tiap produk.</p></div>
    <div class="toolbar">
        <button class="btn" data-open="#d-move">Catat pergerakan</button>
        @can('admin')<button class="btn pri" data-open="#d-prod" data-action="{{ route('stok.store') }}" data-method="POST">+ Produk</button>@endcan
    </div></div>
<form class="toolbar" method="get">
    <input class="input grow" name="q" value="{{ request('q') }}" placeholder="Cari nama, SKU, atau kategori" aria-label="Cari produk">
    <select class="select" name="category" aria-label="Kategori"><option value="">Semua kategori</option>@foreach ($categories as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
    <select class="select" name="rack" aria-label="Rak"><option value="">Semua rak</option>@foreach ($racks as $r)<option @selected(request('rack') === $r)>{{ $r }}</option>@endforeach</select>
    <select class="select" name="status" aria-label="Status"><option value="">Semua status</option>@foreach (['aman' => 'Aman', 'menipis' => 'Menipis', 'kritis' => 'Kritis', 'habis' => 'Habis', 'rendah' => 'Perlu perhatian'] as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select>
    <button class="btn" type="submit">Terapkan</button>
</form>
<div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>Produk</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Status</th><th>ED terdekat</th><th></th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        @php $pct = $p->min_stock > 0 ? min(100, round($p->stock() / ($p->min_stock * 2) * 100)) : 100; $tone = ['habis' => 'bad', 'kritis' => 'bad', 'menipis' => 'warn', 'aman' => ''][$p->status()]; @endphp
        <tr>
            <td><a class="name" href="{{ route('stok.show', $p) }}">{{ $p->name }}</a><div class="sub mono">{{ $p->sku }}</div></td>
            <td>{{ $p->category }}</td><td class="mono">{{ $p->rack ?: '-' }}</td>
            <td style="min-width:150px"><div class="mono" style="margin-bottom:5px"><b>{{ $p->stock() }}</b> <span class="muted">/ min {{ $p->min_stock }} {{ $p->unit }}</span></div><div class="bar {{ $tone }}"><i style="width:{{ $pct }}%"></i></div></td>
            <td>@include('partials.pstatus', ['p' => $p])</td>
            <td class="mono small">{{ $p->next_expiry ? \Illuminate\Support\Carbon::parse($p->next_expiry)->format('d/m/Y') : '-' }}</td>
            <td class="act"><a class="btn sm ghost" href="{{ route('stok.show', $p) }}">Detail</a>
                @can('admin')<button class="btn sm ghost" type="button" data-open="#d-prod" data-action="{{ route('stok.update', $p) }}" data-method="PUT" data-fill="{{ json_encode($p->only(['sku', 'name', 'category', 'unit', 'min_stock', 'reorder_qty', 'buy_price', 'sell_price', 'rack', 'supplier_id']) + ['track_expiry' => $p->track_expiry]) }}">Ubah</button>@endcan</td>
        </tr>
    @empty
        <tr><td colspan="7" class="empty">Tidak ada produk yang cocok.</td></tr>
    @endforelse
    </tbody></table></div>
{{ $products->links() }}
@include('partials.move-dialog', ['products' => $allProducts])
@can('admin')
<dialog class="dlg" id="d-prod" aria-labelledby="d-prod-t">
<form method="post" action="{{ route('stok.store') }}">@csrf<input type="hidden" name="_method" value="POST">
    <div class="hd"><h2 id="d-prod-t">Data produk</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd">
        <div class="row"><div class="field"><label for="p-sku">SKU</label><input class="input mono" id="p-sku" name="sku" required maxlength="40"></div><div class="field"><label for="p-name">Nama produk</label><input class="input" id="p-name" name="name" required maxlength="120"></div></div>
        <div class="row3 row"><div class="field"><label for="p-cat">Kategori</label><input class="input" id="p-cat" name="category" list="cats" required maxlength="60"><datalist id="cats">@foreach ($categories as $c)<option value="{{ $c }}">@endforeach</datalist></div>
            <div class="field"><label for="p-unit">Satuan</label><input class="input" id="p-unit" name="unit" value="pcs" required maxlength="20"></div>
            <div class="field"><label for="p-rack">Rak</label><input class="input" id="p-rack" name="rack" maxlength="20" placeholder="mis. B3"></div></div>
        <div class="row3 row"><div class="field"><label for="p-min">Stok minimum</label><input class="input" id="p-min" name="min_stock" type="number" min="0" value="10" required></div>
            <div class="field"><label for="p-re">Jumlah pesan ulang</label><input class="input" id="p-re" name="reorder_qty" type="number" min="1" value="24" required></div>
            <div class="field"><label for="p-sup">Supplier</label><select class="select" id="p-sup" name="supplier_id"><option value="">- tanpa supplier -</option>@foreach ($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div></div>
        <div class="row"><div class="field"><label for="p-buy">Harga beli (Rp)</label><input class="input" id="p-buy" name="buy_price" type="number" min="0" value="0" required></div><div class="field"><label for="p-sell">Harga jual (Rp)</label><input class="input" id="p-sell" name="sell_price" type="number" min="0" value="0" required></div></div>
        <label class="check" style="margin-bottom:14px"><input type="checkbox" name="track_expiry" value="1" checked> Produk memiliki tanggal kedaluwarsa</label>
        <div class="row"><div class="field"><label for="p-iq">Stok awal (hanya saat tambah)</label><input class="input" id="p-iq" name="initial_qty" type="number" min="0" placeholder="0"></div><div class="field"><label for="p-ied">ED stok awal</label><input class="input" id="p-ied" name="initial_expires_at" type="date"></div></div>
    </div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div>
</form></dialog>
@endcan
@endsection
