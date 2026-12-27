<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::withStock()->with('supplier')->search($request->query('q'))->status($request->query('status'))->orderBy('name');
        if ($request->filled('category')) {
            $q->where('category', $request->query('category'));
        }
        if ($request->filled('rack')) {
            $q->where('rack', $request->query('rack'));
        }

        return view('stok.index', [
            'products' => $q->paginate(15)->withQueryString(),
            'categories' => Product::distinct()->orderBy('category')->pluck('category'),
            'racks' => Product::whereNotNull('rack')->distinct()->orderBy('rack')->pluck('rack'),
            'suppliers' => Supplier::orderBy('name')->get(),
            'allProducts' => Product::orderBy('name')->get(['id', 'sku', 'name']),
        ]);
    }

    public function show(Product $product)
    {
        $product = Product::withStock()->with('supplier')->findOrFail($product->id);

        return view('stok.show', [
            'product' => $product,
            'batches' => $product->batches()->where('qty', '>', 0)->orderByRaw('expires_at IS NULL')->orderBy('expires_at')->get(),
            'moves' => $product->movements()->with('user:id,name', 'batch:id,batch_code')->latest()->limit(15)->get(),
        ]);
    }

    public function store(Request $request, StockService $stock)
    {
        $data = $this->validated($request);
        $init = $request->validate(['initial_qty' => 'nullable|integer|min:0|max:1000000', 'initial_expires_at' => 'nullable|date|after_or_equal:today']);
        $product = Product::create($data);
        if (! empty($init['initial_qty'])) {
            $stock->receive($product, (int) $init['initial_qty'], $init['initial_expires_at'] ?? null, null, $request->user()->id, 'stok-awal', 'Stok awal');
        }
        ActivityLog::record('Tambah produk', "{$product->sku} {$product->name}");

        return redirect()->route('stok.show', $product)->with('ok', 'Produk ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));
        ActivityLog::record('Ubah produk', "{$product->sku} {$product->name}");

        return back()->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $label = "{$product->sku} {$product->name}";
        $product->delete();
        ActivityLog::record('Hapus produk', $label);

        return redirect()->route('stok.index')->with('ok', "Produk {$label} dihapus beserta batch dan riwayatnya.");
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $d = $request->validate([
            'sku' => ['required', 'string', 'max:40', Rule::unique('products', 'sku')->ignore($product?->id)],
            'name' => 'required|string|max:120', 'category' => 'required|string|max:60', 'unit' => 'required|string|max:20',
            'min_stock' => 'required|integer|min:0|max:1000000', 'reorder_qty' => 'required|integer|min:1|max:1000000',
            'buy_price' => 'required|integer|min:0', 'sell_price' => 'required|integer|min:0',
            'rack' => 'nullable|string|max:20', 'supplier_id' => 'nullable|exists:suppliers,id',
        ]);
        $d['track_expiry'] = $request->boolean('track_expiry');
        $d['sku'] = strtoupper(trim($d['sku']));

        return $d;
    }
}
