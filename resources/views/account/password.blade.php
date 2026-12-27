@extends('layouts.app')
@section('title', 'Ganti password')
@section('content')
<div class="head"><div><h1>Ganti password</h1></div></div>
<form class="card" method="post" action="{{ route('account.password') }}" style="max-width:480px">@csrf @method('PUT')
    <div class="field"><label for="cp">Password lama</label><input class="input" id="cp" name="current_password" type="password" autocomplete="current-password" required></div>
    <div class="field"><label for="np">Password baru (min. 8 karakter)</label><input class="input" id="np" name="password" type="password" autocomplete="new-password" minlength="8" required></div>
    <div class="field"><label for="np2">Ulangi password baru</label><input class="input" id="np2" name="password_confirmation" type="password" autocomplete="new-password" required></div>
    <button class="btn pri" type="submit">Simpan password</button>
</form>
@endsection
