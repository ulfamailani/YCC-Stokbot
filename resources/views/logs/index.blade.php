@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<div class="head"><div><h1>Log aktivitas</h1><p>Jejak tindakan penting di sistem.</p></div></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th></tr></thead><tbody>
@forelse ($logs as $l)<tr><td class="small nowrap">{{ $l->created_at->format('d/m/Y H:i') }}</td><td>{{ $l->user?->name ?? '-' }}</td><td><span class="badge plain">{{ $l->action }}</span></td><td class="small">{{ $l->description }}</td></tr>
@empty<tr><td colspan="4" class="empty">Belum ada aktivitas.</td></tr>@endforelse
</tbody></table></div>
{{ $logs->links() }}
@endsection
