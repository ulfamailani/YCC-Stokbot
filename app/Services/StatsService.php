<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;

/** Angka ringkasan untuk dashboard, ticker, dan lonceng notifikasi. */
class StatsService
{
    private ?array $memo = null;

    public function snapshot(): array
    {
        if ($this->memo !== null) {
            return $this->memo;
        }
        $products = Product::withStock()->with('supplier')->get();
        $by = $products->groupBy(fn ($p) => $p->status());
        $lamps = [
            'aman' => $by->get('aman', collect())->count(),
            'menipis' => $by->get('menipis', collect())->count(),
            'kritis' => $by->get('kritis', collect())->count() + $by->get('habis', collect())->count(),
        ];
        $expiry = ['expired' => 0, 'soon' => 0, 'warn' => 0];
        foreach (Batch::where('qty', '>', 0)->whereNotNull('expires_at')->get() as $b) {
            match ($b->expiryStatus()) {
                'kedaluwarsa' => $expiry['expired']++,
                'segera' => $expiry['soon']++,
                'waspada' => $expiry['warn']++,
                default => null,
            };
        }
        $today = StockMovement::whereDate('created_at', today());
        $in = (int) (clone $today)->where('type', 'masuk')->sum('qty');
        $out = (int) abs((clone $today)->where('type', 'keluar')->sum('qty'));
        $items = DB::table('stock_opname_items as i')->join('stock_opnames as o', 'o.id', '=', 'i.stock_opname_id')
            ->where('o.status', 'selesai')->whereNotNull('i.counted_qty')
            ->selectRaw('COUNT(*) as n, SUM(CASE WHEN i.counted_qty = i.system_qty THEN 1 ELSE 0 END) as ok')->first();
        $accuracy = $items && $items->n > 0 ? (int) round($items->ok / $items->n * 100) : null;
        $value = (int) Batch::where('qty', '>', 0)->sum(DB::raw('qty * cost'));

        return $this->memo = [
            'products' => $products->count(), 'lamps' => $lamps, 'expiry' => $expiry, 'in' => $in, 'out' => $out,
            'accuracy' => $accuracy, 'value' => $value, 'drafts' => PurchaseOrder::where('status', 'draft')->count(),
            'low' => $products->filter(fn ($p) => in_array($p->status(), ['habis', 'kritis', 'menipis']))->sortBy(fn ($p) => $p->stock())->values(),
        ];
    }

    public function bellCount(): int
    {
        $s = $this->snapshot();

        return $s['lamps']['kritis'] + $s['expiry']['expired'] + $s['expiry']['soon'];
    }

    public function ticker(): array
    {
        $s = $this->snapshot();
        $t = ['AMAN '.$s['lamps']['aman'].' PRODUK', 'MENIPIS '.$s['lamps']['menipis'], 'KRITIS '.$s['lamps']['kritis'],
            'KEDALUWARSA '.$s['expiry']['expired'].' BATCH', 'SEGERA ED '.$s['expiry']['soon'], 'PO DRAF '.$s['drafts'],
            'MASUK HARI INI '.$s['in'], 'KELUAR HARI INI '.$s['out']];
        if ($s['accuracy'] !== null) {
            $t[] = 'AKURASI OPNAME '.$s['accuracy'].'%';
        }

        return $t;
    }

    /** Antrean tugas bot (kolom kanan dashboard). */
    public function feed(): array
    {
        $s = $this->snapshot();
        $feed = [];
        foreach ($s['low']->take(3) as $p) {
            $tone = in_array($p->status(), ['habis', 'kritis']) ? 'bad' : 'warn';
            $feed[] = ['tone' => $tone, 'title' => ($tone === 'bad' ? 'Stok kritis: ' : 'Stok menipis: ').$p->name, 'sub' => $p->stock().' '.$p->unit.' (minimum '.$p->min_stock.')', 'url' => route('stok.show', $p)];
        }
        $exp = Batch::with('product')->where('qty', '>', 0)->whereNotNull('expires_at')->where('expires_at', '<=', today()->addDays(7))->orderBy('expires_at')->limit(2)->get();
        foreach ($exp as $b) {
            $d = $b->daysLeft();
            $feed[] = ['tone' => $d < 0 ? 'bad' : 'warn', 'title' => ($d < 0 ? 'Sudah kedaluwarsa: ' : 'Segera kedaluwarsa: ').$b->product->name, 'sub' => 'Batch '.$b->batch_code.' - '.$b->qty.' '.$b->product->unit.($d < 0 ? ' (lewat '.abs($d).' hari)' : ' ('.$d.' hari lagi)'), 'url' => route('kedaluwarsa.index')];
        }
        if ($s['drafts'] > 0) {
            $feed[] = ['tone' => 'info', 'title' => 'Draf PO menunggu', 'sub' => $s['drafts'].' draf perlu ditinjau', 'url' => route('po.index')];
        }
        $op = StockOpname::where('status', 'selesai')->latest('finished_at')->first();
        if ($op) {
            $feed[] = ['tone' => 'ok', 'title' => 'Opname terakhir '.$op->code, 'sub' => 'Selesai '.$op->finished_at->diffForHumans(), 'url' => route('opname.show', $op)];
        }

        return array_slice($feed, 0, 6);
    }
}
