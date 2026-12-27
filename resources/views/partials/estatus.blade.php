@php $d = $b->daysLeft(); $st = $b->expiryStatus(); @endphp
@if ($st === 'tanpa-ed')<span class="badge plain">Tanpa ED</span>
@elseif ($st === 'kedaluwarsa')<span class="badge bad">Lewat {{ abs($d) }} hari</span>
@elseif ($st === 'segera')<span class="badge warn">{{ $d }} hari lagi</span>
@elseif ($st === 'waspada')<span class="badge info">{{ $d }} hari lagi</span>
@else<span class="badge ok">{{ $d }} hari lagi</span>@endif