<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpnameController extends Controller
{
    public function index()
    {
        return view('opname.index', [
            'opnames' => StockOpname::with('user:id,name')->withCount('items')->latest()->paginate(10),
            'racks' => Product::whereNotNull('rack')->distinct()->orderBy('rack')->pluck('rack'),
            'categories' => Product::distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate(['scope' => 'required|string|max:80', 'note' => 'nullable|string|max:150']);
        $q = Product::withStock()->orderBy('name');
        $label = 'Semua produk';
        if (str_starts_with($d['scope'], 'rak:')) {
            $q->where('rack', substr($d['scope'], 4));
            $label = 'Rak '.substr($d['scope'], 4);
        } elseif (str_starts_with($d['scope'], 'kategori:')) {
            $q->where('category', substr($d['scope'], 9));
            $label = 'Kategori '.substr($d['scope'], 9);
        }
        $products = $q->get();
        if ($products->isEmpty()) {
            return back()->with('err', 'Tidak ada produk pada cakupan tersebut.');
        }
        $opname = DB::transaction(function () use ($request, $products, $label, $d) {
            $prefix = 'OPN-'.now()->format('Ymd').'-';
            $last = StockOpname::where('code', 'like', $prefix.'%')->max('code');
            $o = StockOpname::create(['code' => $prefix.str_pad((string) ($last ? ((int) substr($last, -2)) + 1 : 1), 2, '0', STR_PAD_LEFT), 'user_id' => $request->user()->id, 'scope' => $label, 'status' => 'draft', 'note' => $d['note'] ?? null]);
            foreach ($products as $p) {
                StockOpnameItem::create(['stock_opname_id' => $o->id, 'product_id' => $p->id, 'system_qty' => $p->stock()]);
            }

            return $o;
        });
        ActivityLog::record('Mulai opname', "{$opname->code} ({$label})");

        return redirect()->route('opname.show', $opname)->with('ok', 'Opname dimulai. Isi jumlah hitung fisik tiap produk.');
    }

    public function show(StockOpname $opname)
    {
        $items = $opname->items()->with('product')->get()->sortBy(fn ($i) => $i->product->name)->values();

        return view('opname.show', ['opname' => $opname, 'items' => $items]);
    }

    public function update(Request $request, StockOpname $opname)
    {
        abort_if($opname->status !== 'draft', 403, 'Opname sudah selesai.');
        $d = $request->validate(['counts' => 'required|array', 'counts.*' => 'nullable|integer|min:0|max:1000000']);
        foreach ($d['counts'] as $id => $val) {
            StockOpnameItem::where('stock_opname_id', $opname->id)->whereKey($id)->update(['counted_qty' => $val === null || $val === '' ? null : (int) $val]);
        }

        return back()->with('ok', 'Hitungan disimpan.');
    }

    public function finish(Request $request, StockOpname $opname, StockService $stock)
    {
        abort_if($opname->status !== 'draft', 403, 'Opname sudah selesai.');
        $changes = 0;
        DB::transaction(function () use ($opname, $stock, $request, &$changes) {
            foreach ($opname->items()->with('product')->whereNotNull('counted_qty')->get() as $item) {
                if ($stock->adjustTo($item->product, $item->counted_qty, $request->user()->id, $opname->code) !== 0) {
                    $changes++;
                }
            }
            $opname->update(['status' => 'selesai', 'finished_at' => now()]);
        });
        ActivityLog::record('Selesai opname', "{$opname->code}: {$changes} produk dikoreksi");

        return redirect()->route('opname.show', $opname)->with('ok', "Opname selesai. {$changes} produk dikoreksi sesuai hitungan fisik.");
    }
}
