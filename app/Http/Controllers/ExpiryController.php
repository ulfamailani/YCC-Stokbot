<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Batch;
use App\Services\StockService;
use Illuminate\Http\Request;

class ExpiryController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->query('f', '30');
        $q = Batch::with('product')->where('qty', '>', 0)->whereNotNull('expires_at')->orderBy('expires_at');
        match ($f) {
            'lewat' => $q->where('expires_at', '<', today()),
            '7' => $q->where('expires_at', '<=', today()->addDays(7)),
            '30' => $q->where('expires_at', '<=', today()->addDays(30)),
            default => null,
        };
        $base = Batch::where('qty', '>', 0)->whereNotNull('expires_at');
        $count = [
            'lewat' => (clone $base)->where('expires_at', '<', today())->count(),
            '7' => (clone $base)->where('expires_at', '>=', today())->where('expires_at', '<=', today()->addDays(7))->count(),
            '30' => (clone $base)->where('expires_at', '>', today()->addDays(7))->where('expires_at', '<=', today()->addDays(30))->count(),
        ];

        return view('expiry.index', ['batches' => $q->paginate(20)->withQueryString(), 'f' => $f, 'count' => $count]);
    }

    public function dispose(Request $request, Batch $batch, StockService $stock)
    {
        $d = $request->validate(['qty' => 'nullable|integer|min:1', 'note' => 'nullable|string|max:150']);
        $qty = (int) ($d['qty'] ?? $batch->qty);
        try {
            $stock->dispose($batch, $qty, $request->user()->id, $d['note'] ?? 'Dibuang dari halaman kedaluwarsa');
        } catch (\DomainException $e) {
            return back()->with('err', $e->getMessage());
        }
        ActivityLog::record('Barang dibuang', "{$qty} {$batch->product->name} (batch {$batch->batch_code})");

        return back()->with('ok', "{$qty} unit {$batch->product->name} dicatat sebagai dibuang.");
    }
}
