@extends('layouts.app')
@section('title', 'Opname')
@section('content')
<div class="head"><div><h1>Stock opname</h1><p>Cocokkan stok di sistem dengan hitungan fisik. Selisih dikoreksi saat opname diselesaikan admin.</p></div><button class="btn pri" data-open="#d-op">Mulai opname</button></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Kode</th><th>Cakupan</th><th>Petugas</th><th class="num">Item</th><th>Status</th><th>Tanggal</th><th></th></tr></thead><tbody>
@forelse ($opnames as $o)
    <tr><td class="mono name">{{ $o->code }}</td><td>{{ $o->scope }}</td><td class="small">{{ $o->user?->name ?? '-' }}</td><td class="num">{{ $o->items_count }}</td>
        <td><span class="badge {{ $o->status === 'selesai' ? 'ok' : 'warn' }}">{{ $o->status === 'selesai' ? 'Selesai' : 'Draf' }}</span></td><td class="small">{{ ($o->finished_at ?? $o->created_at)->format('d/m/Y H:i') }}</td>
        <td class="act"><a class="btn sm ghost" href="{{ route('opname.show', $o) }}">{{ $o->status === 'draft' ? 'Lanjutkan' : 'Lihat' }}</a></td></tr>
@empty<tr><td colspan="7" class="empty">Belum ada opname. Mulai satu untuk mengecek akurasi stok.</td></tr>@endforelse
</tbody></table></div>
{{ $opnames->links() }}
<dialog class="dlg" id="d-op" aria-labelledby="d-op-t"><form method="post" action="{{ route('opname.store') }}">@csrf
    <div class="hd"><h2 id="d-op-t">Mulai opname</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="op-scope">Cakupan</label><select class="select" id="op-scope" name="scope"><option value="semua">Semua produk</option>
        @foreach ($racks as $r)<option value="rak:{{ $r }}">Rak {{ $r }}</option>@endforeach
        @foreach ($categories as $c)<option value="kategori:{{ $c }}">Kategori {{ $c }}</option>@endforeach</select></div>
        <div class="field"><label for="op-note">Catatan (opsional)</label><input class="input" id="op-note" name="note" maxlength="150"></div>
        <p class="small muted" style="margin:0">Stok sistem saat ini dicatat sebagai pembanding. Isi hitungan fisik di halaman berikutnya.</p></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Mulai</button></div></form></dialog>
@endsection
