<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Batch;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Asisten Stok: pembaca perintah berbasis aturan (tanpa AI). Perintah yang mengubah data
 * tidak langsung dijalankan; bot meminta konfirmasi dulu (disimpan di sesi, berlaku 10 menit).
 */
class BotService
{
    public const QUICK = ['cek', 'menipis', 'habis', 'terlaris', 'kedaluwarsa', 'laporan', 'bantuan'];

    public function __construct(private StockService $stock, private StatsService $stats)
    {
    }

    public function handle(User $user, string $text): array
    {
        $raw = trim(preg_replace('/\s+/', ' ', $text));
        if ($raw === '') {
            return $this->reply([$this->text('Ketik perintah, misalnya "cek susu". Ketik "bantuan" untuk daftar perintah.')]);
        }
        $tokens = explode(' ', mb_strtolower($raw));
        $cmd = array_shift($tokens);

        return match (true) {
            in_array($cmd, ['bantuan', 'help', '?', 'menu']) => $this->help(),
            in_array($cmd, ['cek', 'stok', 'cari']) => $this->cek(implode(' ', $tokens)),
            $cmd === 'menipis' => $this->low($user),
            in_array($cmd, ['kedaluwarsa', 'kadaluarsa', 'ed', 'expired', 'exp']) => $this->expiring(),
            in_array($cmd, ['masuk', 'terima', 'tambah']) => $this->move($user, 'masuk', $tokens),
            in_array($cmd, ['keluar', 'jual', 'ambil']) => $this->move($user, 'keluar', $tokens),
            $cmd === 'buang' => $this->move($user, 'buang', $tokens),
            $cmd === 'po' || ($cmd === 'buat' && ($tokens[0] ?? '') === 'po') => $this->po($user),
            in_array($cmd, ['laporan', 'ringkasan']) || ($cmd === 'hari' && ($tokens[0] ?? '') === 'ini') => $this->summary(),
            $cmd === 'opname' => $this->reply([['type' => 'link', 'text' => 'Opname dilakukan di halaman khusus agar hitungan fisik tercatat rapi.', 'url' => route('opname.index'), 'label' => 'Buka Opname']]),
            $cmd === 'habis' => $this->habis(),
            $cmd === 'terlaris' => $this->terlaris(),
            in_array($cmd, ['harga', 'price']) => $this->harga(implode(' ', $tokens)),
            in_array($cmd, ['rak', 'lokasi', 'letak']) => $this->rak(implode(' ', $tokens)),
            in_array($cmd, ['supplier', 'pemasok']) => $this->pemasok(implode(' ', $tokens)),
            in_array($cmd, ['riwayat', 'history']) => $this->riwayat(implode(' ', $tokens)),
            in_array($cmd, ['nilai', 'aset']) => $this->nilai(),
            default => $this->fallback($raw),
        };
    }

    public function confirm(User $user, string $id): array
    {
        $p = session()->pull('bot.pending.'.$id);
        if (! $p || $p['user'] !== $user->id || $p['exp'] < time()) {
            return $this->reply([$this->text('Permintaan konfirmasi sudah kedaluwarsa atau tidak ditemukan. Ulangi perintahnya ya.')]);
        }
        try {
            return $this->execute($user, $p);
        } catch (\DomainException $e) {
            return $this->reply([$this->text('Gagal: '.$e->getMessage())]);
        }
    }

    public function cancel(string $id): array
    {
        session()->forget('bot.pending.'.$id);

        return $this->reply([$this->text('Oke, dibatalkan. Tidak ada data yang berubah.')]);
    }

    public function greeting(): array
    {
        $s = $this->stats->snapshot();
        $crit = $s['lamps']['kritis'];
        $txt = $crit > 0 || $s['lamps']['menipis'] > 0
            ? "Halo! Ada {$crit} produk kritis dan {$s['lamps']['menipis']} yang menipis. Mau kulihat dulu?"
            : 'Halo! Semua stok dalam kondisi aman. Ada yang bisa kubantu?';

        return $this->reply([$this->text($txt)]);
    }

    private function help(): array
    {
        return $this->reply([['type' => 'list', 'title' => 'Perintah yang kupahami', 'rows' => [
            ['a' => 'cek susu', 'b' => 'Lihat stok, rak, dan ED terdekat', 'tone' => 'plain'],
            ['a' => 'masuk 24 susu uht ed 2027-03-01', 'b' => 'Catat barang masuk (harga: tambah "harga 7000")', 'tone' => 'plain'],
            ['a' => 'keluar 3 minyak', 'b' => 'Barang keluar dengan aturan FEFO', 'tone' => 'plain'],
            ['a' => 'buang 2 yogurt', 'b' => 'Catat barang rusak atau dibuang', 'tone' => 'plain'],
            ['a' => 'menipis', 'b' => 'Produk di bawah stok minimum', 'tone' => 'plain'],
            ['a' => 'kedaluwarsa', 'b' => 'Batch yang hampir atau sudah kedaluwarsa', 'tone' => 'plain'],
            ['a' => 'buat po', 'b' => 'Draf pesanan otomatis (khusus admin)', 'tone' => 'plain'],
            ['a' => 'habis', 'b' => 'Produk yang stoknya sudah 0', 'tone' => 'plain'],
            ['a' => 'terlaris', 'b' => 'Barang paling banyak keluar 30 hari terakhir', 'tone' => 'plain'],
            ['a' => 'harga susu', 'b' => 'Harga beli, harga jual, dan margin', 'tone' => 'plain'],
            ['a' => 'rak gula', 'b' => 'Lokasi rak produk', 'tone' => 'plain'],
            ['a' => 'supplier minyak', 'b' => 'Pemasok dan kontaknya', 'tone' => 'plain'],
            ['a' => 'riwayat susu', 'b' => '5 pergerakan stok terakhir produk', 'tone' => 'plain'],
            ['a' => 'nilai', 'b' => 'Total nilai persediaan', 'tone' => 'plain'],
            ['a' => 'laporan', 'b' => 'Ringkasan hari ini', 'tone' => 'plain'],
            ['a' => 'opname', 'b' => 'Buka halaman opname', 'tone' => 'plain'],
        ]], $this->text('Perintah yang mengubah data akan kutanyakan dulu sebelum dijalankan.')]);
    }

    private function cek(string $q): array
    {
        if ($q === '') {
            return $this->reply([$this->text('Mau cek barang apa? Contoh: "cek susu".')]);
        }
        $items = $this->find($q, 5);
        if ($items->isEmpty()) {
            return $this->reply([$this->text("Tidak ada produk yang cocok dengan \"{$q}\".")]);
        }

        return $this->reply([['type' => 'stock', 'items' => $items->map(fn ($p) => $this->card($p))->values()->all()]]);
    }

    private function low(User $user): array
    {
        $low = $this->stats->snapshot()['low'];
        if ($low->isEmpty()) {
            return $this->reply([$this->text('Tidak ada produk yang menipis. Semua stok aman.')]);
        }
        $rows = $low->take(8)->map(fn ($p) => ['a' => $p->name, 'b' => $p->stock().' / min '.$p->min_stock.' '.$p->unit.' - '.($p->rack ?: 'tanpa rak'), 'tone' => in_array($p->status(), ['habis', 'kritis']) ? 'bad' : 'warn'])->values()->all();
        $msgs = [['type' => 'list', 'title' => $low->count().' produk perlu perhatian', 'rows' => $rows]];
        if ($user->isAdmin()) {
            $msgs[] = ['type' => 'choices', 'text' => 'Mau kubuatkan draf pesanan?', 'options' => [['label' => 'Buat PO', 'command' => 'buat po']]];
        }

        return $this->reply($msgs);
    }

    private function expiring(): array
    {
        $b = Batch::with('product')->where('qty', '>', 0)->whereNotNull('expires_at')->where('expires_at', '<=', today()->addDays(30))->orderBy('expires_at')->limit(8)->get();
        if ($b->isEmpty()) {
            return $this->reply([$this->text('Tidak ada batch yang kedaluwarsa dalam 30 hari ke depan.')]);
        }
        $rows = $b->map(function ($x) {
            $d = $x->daysLeft();

            return ['a' => $x->product->name.' ('.$x->batch_code.')', 'b' => $x->qty.' '.$x->product->unit.' - '.($d < 0 ? 'lewat '.abs($d).' hari' : $d.' hari lagi'), 'tone' => $d < 0 ? 'bad' : ($d <= 7 ? 'warn' : 'plain')];
        })->all();

        return $this->reply([['type' => 'list', 'title' => 'Batch dengan ED terdekat', 'rows' => $rows], ['type' => 'link', 'text' => 'Barang kedaluwarsa dibuang lewat halaman Kedaluwarsa.', 'url' => route('kedaluwarsa.index'), 'label' => 'Buka Kedaluwarsa']]);
    }

    private function move(User $user, string $type, array $tokens): array
    {
        $str = implode(' ', $tokens);
        $ed = $cost = null;
        if (preg_match('/\b(?:ed|exp)\s+(\d{4}-\d{2}-\d{2})\b/', $str, $m)) {
            $ed = $m[1];
            $str = str_replace($m[0], '', $str);
        }
        if (preg_match('/\bharga\s+(\d+)\b/', $str, $m)) {
            $cost = (int) $m[1];
            $str = str_replace($m[0], '', $str);
        }
        $tok = array_values(array_filter(explode(' ', trim($str)), fn ($x) => $x !== ''));
        $qty = null;
        if ($tok && ctype_digit($tok[0])) {
            $qty = (int) array_shift($tok);
        } elseif (count($tok) > 1 && ctype_digit(end($tok))) {
            $qty = (int) array_pop($tok);
        }
        if (! $qty || $qty < 1) {
            return $this->reply([$this->text("Jumlahnya berapa? Contoh: \"{$type} 12 susu uht\".")]);
        }
        $query = trim(implode(' ', $tok));
        if ($query === '') {
            return $this->reply([$this->text("Barangnya apa? Contoh: \"{$type} {$qty} susu uht\".")]);
        }
        $found = $this->find($query, 6);
        if ($found->isEmpty()) {
            return $this->reply([$this->text("Tidak ada produk yang cocok dengan \"{$query}\".")]);
        }
        $exact = $found->first(fn ($p) => mb_strtolower($p->sku) === mb_strtolower($query) || mb_strtolower($p->name) === mb_strtolower($query));
        if ($found->count() > 1 && ! $exact) {
            return $this->reply([['type' => 'choices', 'text' => 'Maksudnya yang mana?', 'options' => $found->map(fn ($p) => ['label' => $p->name, 'command' => "{$type} {$qty} ".$p->sku.($ed ? " ed {$ed}" : '').($cost ? " harga {$cost}" : '')])->values()->all()]]);
        }
        $p = $exact ?: $found->first();
        $lines = [['Produk', $p->name.' ('.$p->sku.')'], ['Jumlah', $qty.' '.$p->unit]];
        try {
            if ($type === 'masuk') {
                if ($ed && Carbon::parse($ed)->lt(today())) {
                    throw new \DomainException('Tanggal ED sudah lewat.');
                }
                $lines[] = ['ED', $ed ?: 'tanpa ED'];
                $lines[] = ['Harga beli', 'Rp '.number_format($cost ?? $p->buy_price, 0, ',', '.')];
            } else {
                foreach ($this->stock->plan($p, $qty, $type === 'keluar') as $r) {
                    $lines[] = ['Ambil dari '.$r['batch']->batch_code, $r['qty'].' '.$p->unit.($r['batch']->expires_at ? ' (ED '.$r['batch']->expires_at->format('d/m/Y').')' : '')];
                }
            }
        } catch (\DomainException $e) {
            return $this->reply([$this->text($e->getMessage())]);
        } catch (\Throwable $e) {
            return $this->reply([$this->text('Format tanggal tidak dikenali. Pakai YYYY-MM-DD.')]);
        }
        $title = ['masuk' => 'Catat barang masuk?', 'keluar' => 'Catat barang keluar?', 'buang' => 'Catat barang dibuang?'][$type];

        return $this->reply([$this->pending($user, ['action' => 'move', 'type' => $type, 'product_id' => $p->id, 'qty' => $qty, 'ed' => $ed, 'cost' => $cost], $title, $lines, $type === 'masuk' ? 'Ya, catat' : 'Ya, proses')]);
    }

    private function po(User $user): array
    {
        if (! $user->isAdmin()) {
            return $this->reply([$this->text('Hanya admin yang dapat membuat draf PO.')]);
        }
        $groups = $this->suggestions();
        if (empty($groups)) {
            return $this->reply([$this->text('Semua stok masih aman, belum perlu membuat PO.')]);
        }
        $lines = [];
        foreach ($groups as $g) {
            $lines[] = [$g['supplier'], collect($g['items'])->map(fn ($i) => $i['name'].' x'.$i['qty'])->implode(', ')];
        }

        return $this->reply([$this->pending($user, ['action' => 'po'], 'Buat draf PO?', $lines, 'Ya, buat draf')]);
    }

    /** Saran restok: produk yang menipis dikelompokkan per supplier. */
    public function suggestions(): array
    {
        $groups = [];
        foreach ($this->stats->snapshot()['low'] as $p) {
            $qty = max($p->reorder_qty, $p->min_stock * 2 - $p->stock());
            $key = $p->supplier_id ?: 0;
            $groups[$key]['supplier_id'] = $p->supplier_id;
            $groups[$key]['supplier'] = $p->supplier?->name ?: 'Tanpa supplier';
            $groups[$key]['items'][] = ['product_id' => $p->id, 'name' => $p->name, 'qty' => $qty, 'cost' => $p->buy_price];
        }

        return array_values($groups);
    }

    public function createDrafts(User $user): array
    {
        $made = [];
        DB::transaction(function () use ($user, &$made) {
            foreach ($this->suggestions() as $g) {
                $po = PurchaseOrder::create(['po_no' => PurchaseOrder::nextNumber(), 'supplier_id' => $g['supplier_id'], 'user_id' => $user->id, 'status' => 'draft', 'note' => 'Dibuat dari saran stok menipis']);
                foreach ($g['items'] as $i) {
                    PurchaseOrderItem::create(['purchase_order_id' => $po->id, 'product_id' => $i['product_id'], 'qty' => $i['qty'], 'unit_cost' => $i['cost']]);
                }
                $made[] = $po;
            }
        });
        if ($made) {
            ActivityLog::record('Buat PO', count($made).' draf PO dari saran stok', $user->id);
        }

        return $made;
    }

    private function habis(): array
    {
        $out = Product::withStock()->orderBy('name')->get()->filter(fn ($p) => $p->stock() <= 0)->values();
        if ($out->isEmpty()) {
            return $this->reply([$this->text('Tidak ada produk yang habis. Semua masih ada stok.')]);
        }
        $rows = $out->take(10)->map(fn ($p) => ['a' => $p->name, 'b' => 'stok 0 - '.($p->rack ?: 'tanpa rak'), 'tone' => 'bad'])->all();

        return $this->reply([['type' => 'list', 'title' => $out->count().' produk habis', 'rows' => $rows]]);
    }

    private function terlaris(): array
    {
        $top = StockMovement::where('type', 'keluar')->where('created_at', '>=', now()->subDays(30))
            ->select('product_id', DB::raw('SUM(ABS(qty)) as total'))->groupBy('product_id')->orderByDesc('total')->limit(5)->get();
        if ($top->isEmpty()) {
            return $this->reply([$this->text('Belum ada barang keluar dalam 30 hari terakhir.')]);
        }
        $names = Product::whereIn('id', $top->pluck('product_id'))->get()->keyBy('id');
        $rows = $top->map(fn ($r) => ['a' => $names[$r->product_id]->name ?? 'Produk #'.$r->product_id, 'b' => (int) $r->total.' '.($names[$r->product_id]->unit ?? ''), 'tone' => 'plain'])->all();

        return $this->reply([['type' => 'list', 'title' => 'Barang paling laku (30 hari)', 'rows' => $rows]]);
    }

    private function harga(string $q): array
    {
        if ($q === '') {
            return $this->reply([$this->text('Harga produk apa? Contoh: "harga susu".')]);
        }
        $items = $this->find($q, 6);
        if ($items->isEmpty()) {
            return $this->reply([$this->text("Tidak ada produk yang cocok dengan \"{$q}\".")]);
        }
        $rows = $items->map(function ($p) {
            $margin = $p->sell_price > 0 ? round(($p->sell_price - $p->buy_price) / $p->sell_price * 100) : 0;

            return ['a' => $p->name, 'b' => 'jual Rp '.number_format($p->sell_price, 0, ',', '.').' | beli Rp '.number_format($p->buy_price, 0, ',', '.').' | margin '.$margin.'%', 'tone' => 'plain'];
        })->all();

        return $this->reply([['type' => 'list', 'title' => 'Harga produk', 'rows' => $rows]]);
    }

    private function rak(string $q): array
    {
        if ($q === '') {
            return $this->reply([$this->text('Rak produk apa? Contoh: "rak gula".')]);
        }
        $items = $this->find($q, 6);
        if ($items->isEmpty()) {
            return $this->reply([$this->text("Tidak ada produk yang cocok dengan \"{$q}\".")]);
        }
        $rows = $items->map(fn ($p) => ['a' => $p->name, 'b' => $p->rack ?: 'belum diberi rak', 'tone' => 'plain'])->all();

        return $this->reply([['type' => 'list', 'title' => 'Lokasi rak', 'rows' => $rows]]);
    }

    private function pemasok(string $q): array
    {
        if ($q === '') {
            return $this->reply([$this->text('Pemasok produk apa? Contoh: "supplier minyak".')]);
        }
        $items = $this->find($q, 6);
        if ($items->isEmpty()) {
            return $this->reply([$this->text("Tidak ada produk yang cocok dengan \"{$q}\".")]);
        }
        $rows = $items->map(fn ($p) => ['a' => $p->name, 'b' => $p->supplier ? $p->supplier->name.($p->supplier->phone ? ' - '.$p->supplier->phone : '') : 'belum ada supplier', 'tone' => 'plain'])->all();

        return $this->reply([['type' => 'list', 'title' => 'Pemasok', 'rows' => $rows]]);
    }

    private function riwayat(string $q): array
    {
        if ($q === '') {
            return $this->reply([$this->text('Riwayat produk apa? Contoh: "riwayat susu".')]);
        }
        $p = $this->find($q, 1)->first();
        if (! $p) {
            return $this->reply([$this->text("Tidak ada produk yang cocok dengan \"{$q}\".")]);
        }
        $mv = StockMovement::where('product_id', $p->id)->latest()->limit(5)->get();
        if ($mv->isEmpty()) {
            return $this->reply([$this->text("Belum ada pergerakan untuk {$p->name}.")]);
        }
        $rows = $mv->map(fn ($m) => ['a' => ucfirst($m->type).' '.abs($m->qty).' '.$p->unit, 'b' => $m->created_at->format('d/m/Y H:i'), 'tone' => $m->type === 'buang' ? 'warn' : 'plain'])->all();

        return $this->reply([['type' => 'list', 'title' => 'Riwayat '.$p->name, 'rows' => $rows]]);
    }

    private function nilai(): array
    {
        $v = $this->stats->snapshot()['value'];

        return $this->reply([$this->text('Total nilai persediaan saat ini: Rp '.number_format($v, 0, ',', '.').' (dihitung dari stok sisa dikali harga beli batch).')]);
    }

    private function summary(): array
    {
        $s = $this->stats->snapshot();

        return $this->reply([['type' => 'list', 'title' => 'Ringkasan hari ini', 'rows' => [
            ['a' => 'Barang masuk', 'b' => $s['in'].' unit', 'tone' => 'plain'],
            ['a' => 'Barang keluar', 'b' => $s['out'].' unit', 'tone' => 'plain'],
            ['a' => 'Nilai persediaan', 'b' => 'Rp '.number_format($s['value'], 0, ',', '.'), 'tone' => 'plain'],
            ['a' => 'Menipis / kritis', 'b' => $s['lamps']['menipis'].' / '.$s['lamps']['kritis'], 'tone' => $s['lamps']['kritis'] ? 'bad' : 'plain'],
            ['a' => 'Batch kedaluwarsa / segera ED', 'b' => $s['expiry']['expired'].' / '.$s['expiry']['soon'], 'tone' => $s['expiry']['expired'] ? 'bad' : 'plain'],
        ]]]);
    }

    private function fallback(string $raw): array
    {
        $items = $this->find($raw, 5);
        if ($items->isNotEmpty()) {
            return $this->reply([['type' => 'stock', 'items' => $items->map(fn ($p) => $this->card($p))->values()->all()]]);
        }

        return $this->reply([$this->text('Maaf, aku belum paham "'.Str::limit($raw, 40).'". Coba "cek susu", "menipis", atau ketik "bantuan".')]);
    }

    private function execute(User $user, array $p): array
    {
        if ($p['action'] === 'po') {
            if (! $user->isAdmin()) {
                throw new \DomainException('Hanya admin yang dapat membuat draf PO.');
            }
            $made = $this->createDrafts($user);

            return $this->reply([$this->text(count($made).' draf PO dibuat: '.collect($made)->pluck('po_no')->implode(', ').'.'), ['type' => 'link', 'text' => 'Tinjau draf lalu tandai dipesan.', 'url' => route('po.index'), 'label' => 'Buka PO']]);
        }
        $prod = Product::withStock()->findOrFail($p['product_id']);
        $name = $prod->name;
        if ($p['type'] === 'masuk') {
            $b = $this->stock->receive($prod, $p['qty'], $p['ed'], $p['cost'], $user->id, 'bot', 'Lewat Asisten Stok');
            ActivityLog::record('Barang masuk', "{$p['qty']} {$name} (batch {$b->batch_code})", $user->id);
            $msg = "Tercatat: {$p['qty']} {$prod->unit} {$name} masuk (batch {$b->batch_code}).";
        } else {
            $plan = $this->stock->issue($prod, $p['qty'], $p['type'], $user->id, 'bot', 'Lewat Asisten Stok');
            ActivityLog::record($p['type'] === 'buang' ? 'Barang dibuang' : 'Barang keluar', "{$p['qty']} {$name}", $user->id);
            $msg = 'Tercatat: '.$p['qty'].' '.$prod->unit.' '.$name.($p['type'] === 'buang' ? ' dibuang' : ' keluar').' dari '.count($plan).' batch.';
        }

        return $this->reply([$this->text($msg), ['type' => 'stock', 'items' => [$this->card(Product::withStock()->find($prod->id))]]]);
    }

    private function find(string $q, int $limit)
    {
        $words = array_values(array_filter(explode(' ', mb_strtolower($q))));
        if (! $words) {
            return collect();
        }
        $query = Product::withStock()->with('supplier');
        foreach ($words as $w) {
            $query->where(fn ($x) => $x->where('name', 'like', "%{$w}%")->orWhere('sku', 'like', "%{$w}%")->orWhere('category', 'like', "%{$w}%"));
        }

        return $query->orderBy('name')->limit($limit)->get();
    }

    private function card(Product $p): array
    {
        $b = Batch::where('product_id', $p->id)->where('qty', '>', 0)->whereNotNull('expires_at')->orderBy('expires_at')->first();

        return [
            'id' => $p->id, 'name' => $p->name, 'sku' => $p->sku, 'rack' => $p->rack, 'unit' => $p->unit,
            'stock' => $p->stock(), 'min' => $p->min_stock, 'status' => $p->status(), 'status_label' => Product::statusLabel($p->status()),
            'expiry' => $b ? $b->expires_at->format('d/m/Y') : null, 'days' => $b?->daysLeft(), 'url' => route('stok.show', $p),
        ];
    }

    private function pending(User $user, array $payload, string $title, array $lines, string $ok): array
    {
        $id = Str::random(10);
        $all = collect(session('bot.pending', []))->filter(fn ($x) => $x['exp'] > time())->all();
        $all[$id] = $payload + ['user' => $user->id, 'exp' => time() + 600];
        session()->put('bot.pending', array_slice($all, -10, 10, true));

        return ['type' => 'confirm', 'id' => $id, 'title' => $title, 'lines' => $lines, 'ok' => $ok];
    }

    private function text(string $t): array
    {
        return ['type' => 'text', 'text' => $t];
    }

    private function reply(array $messages): array
    {
        return ['messages' => $messages, 'quick' => self::QUICK];
    }
}