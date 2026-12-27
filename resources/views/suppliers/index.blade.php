@extends('layouts.app')
@section('title', 'Supplier')
@section('content')
<div class="head"><div><h1>Supplier</h1><p>Pemasok barang. Dipakai pada produk dan PO.</p></div><button class="btn pri" data-open="#d-sup" data-action="{{ route('supplier.store') }}" data-method="POST">+ Supplier</button></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th class="num">Produk</th><th></th></tr></thead><tbody>
@forelse ($suppliers as $s)
    <tr><td class="name">{{ $s->name }}</td><td class="mono small">{{ $s->phone ?: '-' }}</td><td class="small">{{ $s->email ?: '-' }}</td><td class="small muted">{{ $s->address ?: '-' }}</td><td class="num">{{ $s->products_count }}</td>
        <td class="act"><button class="btn sm ghost" type="button" data-open="#d-sup" data-action="{{ route('supplier.update', $s) }}" data-method="PUT" data-fill="{{ json_encode($s->only(['name', 'phone', 'email', 'address'])) }}">Ubah</button>
            <form method="post" action="{{ route('supplier.destroy', $s) }}" style="display:inline" data-confirm="Hapus supplier {{ $s->name }}? Produknya menjadi tanpa supplier.">@csrf @method('DELETE')<button class="btn sm danger" type="submit">Hapus</button></form></td></tr>
@empty<tr><td colspan="6" class="empty">Belum ada supplier.</td></tr>@endforelse
</tbody></table></div>
<dialog class="dlg" id="d-sup" aria-labelledby="d-sup-t"><form method="post" action="{{ route('supplier.store') }}">@csrf<input type="hidden" name="_method" value="POST">
    <div class="hd"><h2 id="d-sup-t">Data supplier</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="s-name">Nama</label><input class="input" id="s-name" name="name" required maxlength="120"></div>
        <div class="row"><div class="field"><label for="s-ph">Telepon</label><input class="input" id="s-ph" name="phone" maxlength="30"></div><div class="field"><label for="s-em">Email</label><input class="input" id="s-em" name="email" type="email" maxlength="120"></div></div>
        <div class="field"><label for="s-ad">Alamat</label><input class="input" id="s-ad" name="address" maxlength="200"></div></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div></form></dialog>
@endsection
