@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="head"><div><h1>Pengguna</h1><p>Admin mengelola semua fitur. Petugas gudang mencatat stok dan opname.</p></div><button class="btn pri" data-open="#d-usr">+ Pengguna</button></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead><tbody>
@foreach ($users as $u)
    <tr><td class="name">{{ $u->name }}@if ($u->id === auth()->id()) <span class="badge plain info">Anda</span>@endif</td><td class="mono small">{{ $u->email }}</td><td><span class="badge plain {{ $u->role === 'admin' ? 'info' : '' }}">{{ $u->role === 'admin' ? 'Admin' : 'Petugas gudang' }}</span></td>
        <td><span class="badge {{ $u->active ? 'ok' : 'bad' }}">{{ $u->active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td class="act"><button class="btn sm ghost" type="button" data-open="#d-usr-e" data-action="{{ route('pengguna.update', $u) }}" data-method="PUT" data-fill="{{ json_encode(['name' => $u->name, 'email' => $u->email, 'role' => $u->role, 'password' => '']) }}">Ubah</button>
        @if ($u->id !== auth()->id())<form method="post" action="{{ route('pengguna.toggle', $u) }}" style="display:inline">@csrf @method('PATCH')<button class="btn sm ghost" type="submit">{{ $u->active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>@endif</td></tr>
@endforeach
</tbody></table></div>
<dialog class="dlg" id="d-usr" aria-labelledby="d-usr-t"><form method="post" action="{{ route('pengguna.store') }}">@csrf
    <div class="hd"><h2 id="d-usr-t">Tambah pengguna</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="u-n">Nama</label><input class="input" id="u-n" name="name" required maxlength="100"></div><div class="field"><label for="u-e">Email</label><input class="input" id="u-e" name="email" type="email" required></div>
        <div class="row"><div class="field"><label for="u-p">Password (min. 8 karakter)</label><input class="input" id="u-p" name="password" type="password" minlength="8" required></div><div class="field"><label for="u-r">Peran</label><select class="select" id="u-r" name="role"><option value="staf">Petugas gudang</option><option value="admin">Admin</option></select></div></div></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div></form></dialog>
<dialog class="dlg" id="d-usr-e" aria-labelledby="d-usr-et"><form method="post" action="#">@csrf<input type="hidden" name="_method" value="PUT">
    <div class="hd"><h2 id="d-usr-et">Ubah pengguna</h2><button type="button" class="x" data-close aria-label="Tutup">&times;</button></div>
    <div class="bd"><div class="field"><label for="ue-n">Nama</label><input class="input" id="ue-n" name="name" required maxlength="100"></div><div class="field"><label for="ue-e">Email</label><input class="input" id="ue-e" name="email" type="email" required></div>
        <div class="row"><div class="field"><label for="ue-p">Password baru (kosongkan jika tidak diganti)</label><input class="input" id="ue-p" name="password" type="password" minlength="8" autocomplete="new-password"></div><div class="field"><label for="ue-r">Peran</label><select class="select" id="ue-r" name="role"><option value="staf">Petugas gudang</option><option value="admin">Admin</option></select></div></div></div>
    <div class="ft"><button type="button" class="btn ghost" data-close>Batal</button><button class="btn pri" type="submit">Simpan</button></div></form></dialog>
@endsection
