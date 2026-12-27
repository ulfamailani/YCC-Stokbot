<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Services\BotService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        return view('po.index', ['orders' => PurchaseOrder::with('supplier', 'items')->latest()->paginate(12), 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $d = $request->validate(['supplier_id' => 'nullable|exists:suppliers,id', 'note' => 'nullable|string|max:150']);
        $po = PurchaseOrder::create(['po_no' => PurchaseOrder::nextNumber(), 'user_id' => $request->user()->id, 'status' => 'draft'] + $d);
        ActivityLog::record('Buat PO', $po->po_no);

        return redirect()->route('po.show', $po)->with('ok', 'Draf PO dibuat. Tambahkan item.');
    }

    public function suggest(Request $request, BotService $bot)
    {
        $made = $bot->createDrafts($request->user());

        return back()->with($made ? 'ok' : 'err', $made ? count($made).' draf PO dibuat dari saran stok menipis.' : 'Semua stok aman, tidak ada yang perlu dipesan.');
    }

    public function show(PurchaseOrder $po)
    {
        return view('po.show', ['po' => $po->load('items.product', 'supplier', 'user'), 'products' => Product::orderBy('name')->get(['id', 'sku', 'name', 'unit', 'buy_price'])]);
    }

    public function addItem(Request $request, PurchaseOrder $po)
    {
        abort_if($po->status !== 'draft', 403, 'Hanya draf yang dapat diubah.');
        $d = $request->validate(['product_id' => 'required|exists:products,id', 'qty' => 'required|integer|min:1|max:1000000', 'unit_cost' => 'nullable|integer|min:0']);
        $p = Product::findOrFail($d['product_id']);
        $item = PurchaseOrderItem::firstOrNew(['purchase_order_id' => $po->id, 'product_id' => $p->id]);
        $item->qty = ($item->exists ? $item->qty : 0) + $d['qty'];
        $item->unit_cost = $d['unit_cost'] ?? $p->buy_price;
        $item->save();

        return back()->with('ok', 'Item ditambahkan.');
    }

    public function removeItem(PurchaseOrder $po, PurchaseOrderItem $item)
    {
        abort_if($po->status !== 'draft' || $item->purchase_order_id !== $po->id, 403, 'Hanya draf yang dapat diubah.');
        $item->delete();

        return back()->with('ok', 'Item dihapus.');
    }

    public function status(Request $request, PurchaseOrder $po)
    {
        $d = $request->validate(['to' => 'required|in:dipesan,batal']);
        if ($d['to'] === 'dipesan') {
            abort_if($po->status !== 'draft' || $po->items()->count() === 0, 403, 'PO harus berstatus draf dan memiliki item.');
            $po->update(['status' => 'dipesan', 'ordered_at' => now()]);
        } else {
            abort_if(! in_array($po->status, ['draft', 'dipesan']), 403, 'PO ini tidak dapat dibatalkan.');
            $po->update(['status' => 'batal']);
        }
        ActivityLog::record('Ubah PO', "{$po->po_no} -> {$po->status}");

        return back()->with('ok', "Status PO menjadi {$po->status}.");
    }

    public function receive(Request $request, PurchaseOrder $po, StockService $stock)
    {
        abort_if($po->status !== 'dipesan', 403, 'Hanya PO berstatus dipesan yang dapat diterima.');
        $d = $request->validate(['received' => 'required|array', 'received.*' => 'nullable|integer|min:0|max:1000000', 'expires' => 'nullable|array', 'expires.*' => 'nullable|date']);
        try {
            DB::transaction(function () use ($po, $d, $stock, $request) {
                foreach ($po->items()->with('product')->get() as $item) {
                    $qty = (int) ($d['received'][$item->id] ?? 0);
                    if ($qty > 0) {
                        $stock->receive($item->product, $qty, $d['expires'][$item->id] ?? null, $item->unit_cost, $request->user()->id, $po->po_no, 'Penerimaan '.$po->po_no);
                    }
                }
                $po->update(['status' => 'diterima', 'received_at' => now()]);
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('err', $e->getMessage());
        }
        ActivityLog::record('Terima PO', $po->po_no);

        return back()->with('ok', 'Barang diterima dan stok bertambah sebagai batch baru.');
    }
}
