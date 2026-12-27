<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Batch;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42);
        $admin = User::create(['name' => 'Admin Gudang', 'email' => 'admin@stokbot.test', 'password' => 'password', 'role' => 'admin', 'active' => true]);
        $staf = User::create(['name' => 'Petugas Gudang', 'email' => 'staf@stokbot.test', 'password' => 'password', 'role' => 'staf', 'active' => true]);

        $sup = collect([
            ['PT Sumber Pangan Jaya', '021-5550101', 'order@sumberpangan.test', 'Jl. Industri No. 12, Jakarta'],
            ['CV Dairy Nusantara', '021-5550202', 'sales@dairynusantara.test', 'Jl. Peternakan No. 5, Bogor'],
            ['UD Berkah Grosir', '0812-5550303', 'berkah@grosir.test', 'Pasar Induk Blok C, Bekasi'],
            ['PT Bersih Sejahtera', '021-5550404', 'cs@bersihsejahtera.test', 'Jl. Kawasan Niaga 8, Tangerang'],
        ])->map(fn ($s) => Supplier::create(['name' => $s[0], 'phone' => $s[1], 'email' => $s[2], 'address' => $s[3]]));

        // [sku, nama, kategori, satuan, min, reorder, beli, jual, rak, idx supplier, lacak ED, batch: [sisa, hari ke ED|null, diterima n hari lalu]]
        $rows = [
            ['SUS-001', 'Susu UHT Cokelat 200ml', 'Susu & Olahan', 'pcs', 24, 48, 4500, 6000, 'B1', 1, true, [[18, 40, 20], [14, 120, 5]]],
            ['SUS-002', 'Susu UHT Full Cream 1L', 'Susu & Olahan', 'pcs', 12, 24, 17500, 21000, 'B2', 1, true, [[5, 3, 25], [4, 60, 6]]],
            ['SUS-003', 'Yogurt Plain 100g', 'Susu & Olahan', 'pcs', 12, 24, 5500, 7500, 'B3', 1, true, [[3, -2, 30], [4, 5, 12]]],
            ['SUS-004', 'Keju Slice 150g', 'Susu & Olahan', 'pcs', 8, 16, 17000, 22000, 'B4', 1, true, [[10, 90, 15]]],
            ['SUS-005', 'Mentega 200g', 'Susu & Olahan', 'pcs', 8, 12, 14000, 18000, 'B5', 1, true, [[2, 150, 10]]],
            ['MKN-001', 'Mi Instan Goreng', 'Makanan', 'pcs', 60, 120, 2800, 3500, 'A1', 0, true, [[80, 200, 30], [60, 250, 4]]],
            ['MKN-002', 'Roti Tawar Gandum', 'Makanan', 'pcs', 10, 20, 12000, 16000, 'A2', 0, true, [[8, 2, 4]]],
            ['MKN-003', 'Biskuit Kelapa 300g', 'Makanan', 'pcs', 24, 48, 8000, 11000, 'A3', 0, true, [[40, 150, 20]]],
            ['MKN-004', 'Sarden Kaleng 155g', 'Makanan', 'pcs', 24, 48, 9500, 13000, 'A4', 0, true, [[30, 400, 40]]],
            ['MKN-005', 'Kecap Manis 600ml', 'Makanan', 'btl', 12, 24, 13500, 17500, 'A5', 0, true, [[9, 300, 30]]],
            ['MKN-006', 'Saus Sambal 340ml', 'Makanan', 'btl', 12, 24, 9000, 12500, 'A6', 0, true, [[20, 280, 30]]],
            ['MNM-001', 'Air Mineral 600ml', 'Minuman', 'btl', 96, 192, 2200, 3500, 'C1', 2, false, [[150, null, 10]]],
            ['MNM-002', 'Teh Kotak 300ml', 'Minuman', 'pcs', 48, 96, 3200, 4500, 'C2', 2, true, [[30, 80, 15], [36, 150, 3]]],
            ['MNM-003', 'Kopi Sachet (isi 10)', 'Minuman', 'pak', 24, 48, 11000, 15000, 'C3', 2, true, []],
            ['MNM-004', 'Jus Jeruk 250ml', 'Minuman', 'pcs', 24, 48, 4800, 7000, 'C4', 2, true, [[20, 25, 14]]],
            ['MNM-005', 'Minuman Isotonik 500ml', 'Minuman', 'btl', 24, 48, 5200, 7500, 'C5', 2, true, [[60, 180, 8]]],
            ['SMB-001', 'Beras Premium 5kg', 'Sembako', 'sak', 10, 20, 68000, 76000, 'D1', 2, false, [[14, null, 12]]],
            ['SMB-002', 'Minyak Goreng 1L', 'Sembako', 'btl', 24, 48, 16500, 19500, 'D2', 2, true, [[30, 330, 20], [20, 350, 3]]],
            ['SMB-003', 'Gula Pasir 1kg', 'Sembako', 'kg', 24, 48, 15000, 17500, 'D3', 2, true, [[22, 500, 15]]],
            ['SMB-004', 'Tepung Terigu 1kg', 'Sembako', 'kg', 12, 24, 10500, 13000, 'D4', 2, true, [[18, 180, 15]]],
            ['SMB-005', 'Telur Ayam 1kg', 'Sembako', 'kg', 10, 20, 26000, 30000, 'D5', 2, true, [[4, 6, 3]]],
            ['KBR-001', 'Sabun Mandi Batang', 'Kebersihan', 'pcs', 24, 48, 3000, 4500, 'E1', 3, false, [[60, null, 30]]],
            ['KBR-002', 'Detergen Bubuk 800g', 'Kebersihan', 'pak', 12, 24, 19000, 24000, 'E2', 3, true, [[8, 600, 30]]],
            ['KBR-003', 'Sampo Sachet', 'Kebersihan', 'sch', 48, 96, 900, 1500, 'E3', 3, true, [[120, 500, 20]]],
            ['KBR-004', 'Pasta Gigi 120g', 'Kebersihan', 'pcs', 12, 24, 11000, 15000, 'E4', 3, true, [[15, 600, 25]]],
            ['KBR-005', 'Pembersih Lantai 800ml', 'Kebersihan', 'btl', 12, 24, 14500, 19000, 'E5', 3, true, [[14, 700, 25]]],
        ];
        $products = [];
        foreach ($rows as $r) {
            $p = Product::create(['sku' => $r[0], 'name' => $r[1], 'category' => $r[2], 'unit' => $r[3], 'min_stock' => $r[4], 'reorder_qty' => $r[5], 'buy_price' => $r[6], 'sell_price' => $r[7], 'rack' => $r[8], 'supplier_id' => $sup[$r[9]]->id, 'track_expiry' => $r[10]]);
            $products[$r[0]] = $p;
            foreach ($r[11] as $i => [$left, $ed, $ago]) {
                $outs = (int) round($left * mt_rand(40, 130) / 100);
                $batch = Batch::create(['product_id' => $p->id, 'batch_code' => 'B'.now()->subDays($ago)->format('ymd').'-0'.($i + 1), 'qty' => $left, 'initial_qty' => $left + $outs, 'cost' => $p->buy_price,
                    'expires_at' => $ed === null ? null : now()->addDays($ed)->toDateString(), 'received_at' => now()->subDays($ago)->setTime(8, 30), 'supplier_id' => $p->supplier_id]);
                $this->move($p, $batch, 'masuk', $left + $outs, $ago, $admin->id, 'Penerimaan awal');
                $remaining = $outs;
                for ($k = 0; $k < 4 && $remaining > 0; $k++) {
                    $q = $k === 3 ? $remaining : min($remaining, max(1, (int) round($outs / 4)));
                    $this->move($p, $batch, 'keluar', -$q, mt_rand(1, max(1, $ago)), mt_rand(0, 1) ? $staf->id : $admin->id, 'Penjualan toko');
                    $remaining -= $q;
                }
            }
        }
        // hari ini: beberapa pergerakan agar dashboard terlihat hidup
        $b = Batch::where('product_id', $products['MKN-001']->id)->first();
        $this->move($products['MKN-001'], $b, 'keluar', -6, 0, $staf->id, 'Penjualan toko');
        $b->decrement('qty', 6);
        $b2 = Batch::where('product_id', $products['SUS-001']->id)->orderByDesc('id')->first();
        $this->move($products['SUS-001'], $b2, 'masuk', 12, 0, $admin->id, 'Tambahan stok');
        $b2->increment('qty', 12);
        $b2->increment('initial_qty', 12);
        $exp = Batch::where('product_id', $products['SUS-003']->id)->where('expires_at', '<', today())->first();
        $this->move($products['SUS-003'], $exp, 'buang', -2, 4, $admin->id, 'Rusak / kedaluwarsa');

        // opname selesai 6 hari lalu (rak A)
        $op = StockOpname::create(['code' => 'OPN-'.now()->subDays(6)->format('Ymd').'-01', 'user_id' => $admin->id, 'scope' => 'Rak A1-A6', 'status' => 'selesai', 'finished_at' => now()->subDays(6)->setTime(16, 0)]);
        foreach (['MKN-001' => 0, 'MKN-002' => 0, 'MKN-003' => -1, 'MKN-004' => 0, 'MKN-005' => 0, 'MKN-006' => 0] as $sku => $diff) {
            $sys = $products[$sku]->batches()->sum('qty');
            StockOpnameItem::create(['stock_opname_id' => $op->id, 'product_id' => $products[$sku]->id, 'system_qty' => $sys, 'counted_qty' => $sys + $diff]);
        }

        $po1 = PurchaseOrder::create(['po_no' => 'PO-'.now()->format('Ymd').'-001', 'supplier_id' => $sup[1]->id, 'user_id' => $admin->id, 'status' => 'draft', 'note' => 'Dibuat dari saran stok menipis']);
        foreach (['SUS-002' => 24, 'SUS-005' => 12] as $sku => $q) {
            PurchaseOrderItem::create(['purchase_order_id' => $po1->id, 'product_id' => $products[$sku]->id, 'qty' => $q, 'unit_cost' => $products[$sku]->buy_price]);
        }
        $po0 = PurchaseOrder::create(['po_no' => 'PO-'.now()->subDays(10)->format('Ymd').'-001', 'supplier_id' => $sup[0]->id, 'user_id' => $admin->id, 'status' => 'diterima', 'ordered_at' => now()->subDays(10), 'received_at' => now()->subDays(8)]);
        PurchaseOrderItem::create(['purchase_order_id' => $po0->id, 'product_id' => $products['MKN-001']->id, 'qty' => 120, 'unit_cost' => 2800]);

        foreach ([['Login', 'Masuk ke sistem', $admin], ['Barang masuk', '12 Susu UHT Cokelat 200ml', $admin], ['Barang keluar', '6 Mi Instan Goreng', $staf], ['Buat PO', $po1->po_no, $admin]] as $l) {
            ActivityLog::create(['user_id' => $l[2]->id, 'action' => $l[0], 'description' => $l[1]]);
        }
    }

    private function move(Product $p, Batch $b, string $type, int $qty, int $daysAgo, int $userId, string $note): void
    {
        $at = now()->subDays($daysAgo)->setTime(mt_rand(8, 20), mt_rand(0, 59));
        $m = StockMovement::create(['product_id' => $p->id, 'batch_id' => $b->id, 'user_id' => $userId, 'type' => $type, 'qty' => $qty, 'value' => abs($qty) * $b->cost, 'note' => $note]);
        $m->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
    }
}
