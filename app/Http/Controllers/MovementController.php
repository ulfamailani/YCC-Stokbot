<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class MovementController extends Controller
{
    public function index(Request $request)
    {
        $q = StockMovement::with('product:id,sku,name,unit', 'user:id,name', 'batch:id,batch_code')->latest();
        if ($request->filled('type')) {
            $q->where('type', $request->query('type'));
        }
        if ($request->filled('q')) {
            $term = $request->query('q');
            $q->whereHas('product', fn ($p) => $p->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%"));
        }
        if ($request->filled('from')) {
            $q->whereDate('created_at', '>=', $request->query('from'));
        }
        if ($request->filled('to')) {
            $q->whereDate('created_at', '<=', $request->query('to'));
        }

        return view('movements.index', [
            'moves' => $q->paginate(20)->withQueryString(),
            'products' => Product::orderBy('name')->get(['id', 'sku', 'name', 'unit']),
        ]);
    }

    public function store(Request $request, StockService $stock)
    {
        $d = $request->validate([
            'type' => 'required|in:masuk,keluar,buang', 'product_id' => 'required|exists:products,id', 'qty' => 'required|integer|min:1|max:1000000',
            'expires_at' => 'nullable|date', 'cost' => 'nullable|integer|min:0', 'note' => 'nullable|string|max:150',
        ]);
        $p = Product::findOrFail($d['product_id']);
        try {
            if ($d['type'] === 'masuk') {
                $b = $stock->receive($p, (int) $d['qty'], $d['expires_at'] ?? null, isset($d['cost']) ? (int) $d['cost'] : null, $request->user()->id, null, $d['note'] ?? null);
                ActivityLog::record('Barang masuk', "{$d['qty']} {$p->name} (batch {$b->batch_code})");
            } else {
                $stock->issue($p, (int) $d['qty'], $d['type'], $request->user()->id, null, $d['note'] ?? null);
                ActivityLog::record($d['type'] === 'buang' ? 'Barang dibuang' : 'Barang keluar', "{$d['qty']} {$p->name}");
            }
        } catch (\DomainException $e) {
            return back()->withInput()->with('err', $e->getMessage());
        }

        return back()->with('ok', 'Pergerakan stok tercatat.');
    }
}
