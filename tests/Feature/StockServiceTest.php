<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $over = []): Product
    {
        return Product::create($over + ['sku' => 'T-001', 'name' => 'Susu Uji', 'category' => 'Susu', 'unit' => 'pcs', 'min_stock' => 10, 'reorder_qty' => 24, 'buy_price' => 1000, 'sell_price' => 1500]);
    }

    public function test_barang_keluar_mengambil_batch_dengan_ed_terdekat_dulu(): void
    {
        $svc = app(StockService::class);
        $p = $this->product();
        $lama = $svc->receive($p, 5, today()->addDays(10)->toDateString());
        $baru = $svc->receive($p, 5, today()->addDays(60)->toDateString());

        $svc->issue($p, 7);

        $this->assertSame(0, $lama->fresh()->qty);
        $this->assertSame(3, $baru->fresh()->qty);
        $this->assertSame(3, $p->stock());
    }

    public function test_batch_kedaluwarsa_tidak_bisa_dikeluarkan_tetapi_bisa_dibuang(): void
    {
        $svc = app(StockService::class);
        $p = $this->product();
        $b = Batch::create(['product_id' => $p->id, 'batch_code' => 'OLD-1', 'qty' => 4, 'initial_qty' => 4, 'cost' => 1000, 'expires_at' => today()->subDay(), 'received_at' => now()->subDays(5)]);

        try {
            $svc->issue($p, 1, 'keluar');
            $this->fail('Seharusnya gagal karena batch sudah kedaluwarsa.');
        } catch (\DomainException $e) {
            $this->assertStringContainsString('tidak cukup', $e->getMessage());
        }

        $svc->issue($p, 4, 'buang');
        $this->assertSame(0, $b->fresh()->qty);
    }

    public function test_stok_tidak_cukup_tidak_mengubah_data(): void
    {
        $svc = app(StockService::class);
        $p = $this->product();
        $b = $svc->receive($p, 3);

        $this->expectException(\DomainException::class);
        try {
            $svc->issue($p, 10);
        } finally {
            $this->assertSame(3, $b->fresh()->qty);
        }
    }

    public function test_tanggal_ed_yang_sudah_lewat_ditolak_saat_barang_masuk(): void
    {
        $this->expectException(\DomainException::class);
        app(StockService::class)->receive($this->product(), 5, today()->subDay()->toDateString());
    }

    public function test_opname_menyesuaikan_stok_ke_hasil_hitung(): void
    {
        $svc = app(StockService::class);
        $p = $this->product();
        $svc->receive($p, 10, today()->addDays(30)->toDateString());

        $this->assertSame(-3, $svc->adjustTo($p, 7));
        $this->assertSame(7, $p->stock());
        $this->assertSame(5, $svc->adjustTo($p, 12));
        $this->assertSame(12, $p->stock());
    }

    public function test_status_stok(): void
    {
        $svc = app(StockService::class);
        $p = $this->product(['min_stock' => 10]);
        $this->assertSame('habis', $p->status());
        $svc->receive($p, 4);
        $this->assertSame('kritis', $p->fresh()->status());
        $svc->receive($p, 4);
        $this->assertSame('menipis', $p->fresh()->status());
        $svc->receive($p, 10);
        $this->assertSame('aman', $p->fresh()->status());
    }
}
