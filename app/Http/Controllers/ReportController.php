<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);
        $range = [$from->copy()->startOfDay(), $to->copy()->endOfDay()];
        $byType = StockMovement::whereBetween('created_at', $range)->selectRaw('type, SUM(ABS(qty)) as qty, SUM(value) as value, COUNT(*) as n')->groupBy('type')->get()->keyBy('type');

        $top = StockMovement::join('products', 'products.id', '=', 'stock_movements.product_id')
            ->where('stock_movements.type', 'keluar')->whereBetween('stock_movements.created_at', $range)
            ->groupBy('products.id', 'products.sku', 'products.name')
            ->selectRaw('products.sku, products.name, SUM(ABS(stock_movements.qty)) as qty, SUM(stock_movements.value) as value')
            ->orderByDesc('value')->get();
        $total = max(1, (int) $top->sum('value'));
        $cum = 0;
        $abc = $top->map(function ($r) use ($total, &$cum) {
            $cum += $r->value;
            $r->share = round($r->value / $total * 100, 1);
            $r->grade = $cum / $total <= 0.7 || $cum === (int) $r->value ? 'A' : ($cum / $total <= 0.9 ? 'B' : 'C');

            return $r;
        });

        $perCategory = Batch::join('products', 'products.id', '=', 'batches.product_id')->where('batches.qty', '>', 0)
            ->groupBy('products.category')->selectRaw('products.category, SUM(batches.qty) as qty, SUM(batches.qty * batches.cost) as value')->orderByDesc('value')->get();
        $dead = DB::table('products')->whereNotExists(fn ($q) => $q->selectRaw('1')->from('stock_movements')->whereColumn('stock_movements.product_id', 'products.id')->where('stock_movements.type', 'keluar')->where('stock_movements.created_at', '>=', now()->subDays(30)))
            ->whereRaw('(select coalesce(sum(qty),0) from batches where batches.product_id = products.id) > 0')->orderBy('name')->limit(8)->get(['sku', 'name']);

        return view('report.index', ['from' => $from, 'to' => $to, 'byType' => $byType, 'abc' => $abc->take(10), 'perCategory' => $perCategory, 'valuation' => (int) $perCategory->sum('value'), 'dead' => $dead]);
    }

    public function csv(Request $request)
    {
        [$from, $to] = $this->range($request);
        $rows = StockMovement::with('product:id,sku,name', 'user:id,name')->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])->orderBy('created_at')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Waktu', 'SKU', 'Produk', 'Jenis', 'Jumlah', 'Nilai (Rp)', 'Referensi', 'Petugas', 'Catatan']);
            foreach ($rows as $m) {
                fputcsv($out, [$m->created_at->format('Y-m-d H:i'), $m->product?->sku, $m->product?->name, $m->type, $m->qty, $m->value, $m->reference, $m->user?->name, $m->note]);
            }
            fclose($out);
        }, 'pergerakan-stok-'.$from->toDateString().'_'.$to->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function range(Request $request): array
    {
        $from = $request->filled('from') ? Carbon::parse($request->query('from')) : now()->subDays(29);
        $to = $request->filled('to') ? Carbon::parse($request->query('to')) : now();

        return $to->lt($from) ? [$to, $from] : [$from, $to];
    }
}
