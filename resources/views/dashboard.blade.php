@extends('layouts.app')
@section('title', 'Asisten')
@section('ticker')
<div class="ticker" aria-label="Ringkasan berjalan"><div>@foreach (array_merge($ticker, $ticker) as $t)<span>{{ $t }}</span>@endforeach</div></div>
@endsection
@section('content')
<div class="ctrl">
    <div class="col">
        <span class="lb">Lampu rak</span>
        <a class="card lamp" href="{{ route('stok.index', ['status' => 'aman']) }}"><div><div class="n" data-count="{{ $s['lamps']['aman'] }}">{{ $s['lamps']['aman'] }}</div><div class="t"><i></i>Aman</div></div></a>
        <a class="card lamp warn" href="{{ route('stok.index', ['status' => 'menipis']) }}" style="animation-delay:.08s"><div><div class="n" data-count="{{ $s['lamps']['menipis'] }}">{{ $s['lamps']['menipis'] }}</div><div class="t"><i></i>Menipis</div></div></a>
        <a class="card lamp bad" href="{{ route('stok.index', ['status' => 'rendah']) }}" style="animation-delay:.16s"><div><div class="n" data-count="{{ $s['lamps']['kritis'] }}">{{ $s['lamps']['kritis'] }}</div><div class="t"><i></i>Kritis / habis</div></div></a>
        <div class="card flat">
            <div class="small muted">Akurasi opname</div>
            <div class="mono" style="font-size:24px;font-weight:700;margin:4px 0 8px">{{ $s['accuracy'] !== null ? $s['accuracy'].'%' : '-' }}</div>
            <div class="bar acc"><i style="width:{{ $s['accuracy'] ?? 0 }}%"></i></div>
        </div>
        <a class="card flat" href="{{ route('kedaluwarsa.index') }}" style="color:inherit;text-decoration:none">
            <div class="small muted">Kedaluwarsa</div>
            <div style="display:flex;gap:10px;margin-top:8px;font-size:14px;flex-wrap:wrap"><span class="badge bad">{{ $s['expiry']['expired'] }} lewat</span><span class="badge warn">{{ $s['expiry']['soon'] }} &le; 7 hari</span></div>
        </a>
    </div>

    <section class="card chatcard" aria-label="Asisten Stok">
        @include('partials.mascot', ['size' => 112])
        <div class="chat-hd"><b>Asisten Stok</b><span class="on"><i></i>ONLINE</span></div>
        <div class="chat-log" id="chat-log" role="log" aria-live="polite"></div>
        <div class="chat-ft">
            <div class="chips" id="chat-quick"></div>
            <form class="chat-form" id="chat-form" autocomplete="off">
                <input class="input" id="chat-input" type="text" maxlength="200" placeholder="> ketik perintah, mis. cek susu" aria-label="Perintah untuk asisten stok">
                <button class="btn pri" type="submit">Kirim</button>
            </form>
        </div>
    </section>

    <aside class="col feed">
        <span class="lb">Tugas bot</span>
        @forelse ($feed as $i => $f)
            <a class="card fcard {{ $f['tone'] }}" href="{{ $f['url'] }}" style="animation-delay:{{ .15 + $i * .08 }}s"><b>{{ $f['title'] }}</b><span>{{ $f['sub'] }}</span></a>
        @empty
            <div class="card fcard ok"><b>Semua beres</b><span>Belum ada tugas yang perlu perhatian.</span></div>
        @endforelse
        <div class="card flat"><div class="small muted">Nilai persediaan</div><div class="mono" style="font-size:20px;font-weight:700;margin-top:4px">Rp {{ number_format($s['value'], 0, ',', '.') }}</div></div>
    </aside>
</div>
@endsection
@push('scripts')
<script>window.STOKBOT = {ask: @json(route('bot.ask')), confirm: @json(route('bot.confirm')), cancel: @json(route('bot.cancel')), greeting: @json($greeting)};</script>
<script src="{{ asset('js/chat.js') }}" defer></script>
@endpush
