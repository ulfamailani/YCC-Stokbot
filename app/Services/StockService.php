<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh perubahan stok lewat kelas ini agar konsisten:
 * stok = jumlah seluruh batch; barang keluar memakai aturan FEFO (First Expired, First Out).
 */
class StockService
{
    public function receive(Product $p, int $qty, ?string $expires = null, ?int $cost = null, ?int $userId = null, ?string $ref = null, ?string $note = null, ?string $batchCode = null): Batch
    {
        if ($qty < 1) {
            throw new \DomainException('Jumlah harus lebih dari 0.');
        }
        if ($expires && Carbon::parse($expires)->lt(today())) {
            throw new \DomainException('Tanggal kedaluwarsa sudah lewat; barang tidak dapat diterima.');
        }

        return DB::transaction(function () use ($p, $qty, $expires, $cost, $userId, $ref, $note, $batchCode) {
            $code = $batchCode ?: $this->nextBatchCode($p);
            if (Batch::where('product_id', $p->id)->where('batch_code', $code)->exists()) {
                throw new \DomainException("Kode batch {$code} sudah ada untuk produk ini.");
            }
            $batch = Batch::create([
                'product_id' => $p->id, 'batch_code' => $code, 'qty' => $qty, 'initial_qty' => $qty,
                'cost' => $cost ?? $p->buy_price, 'expires_at' => $expires ?: null, 'received_at' => now(),
                'supplier_id' => $p->supplier_id, 'note' => $note,
            ]);
            StockMovement::create([
                'product_id' => $p->id, 'batch_id' => $batch->id, 'user_id' => $userId, 'type' => 'masuk',
                'qty' => $qty, 'value' => $qty * $batch->cost, 'reference' => $ref, 'note' => $note,
            ]);

            return $batch;
        });
    }

    public function nextBatchCode(Product $p): string
    {
        $base = 'B'.now()->format('ymd');
        $n = Batch::where('product_id', $p->id)->where('batch_code', 'like', $base.'-%')->count() + 1;
        while (Batch::where('product_id', $p->id)->where('batch_code', $base.'-'.str_pad((string) $n, 2, '0', STR_PAD_LEFT))->exists()) {
            $n++;
        }

        return $base.'-'.str_pad((string) $n, 2, '0', STR_PAD_LEFT);
    }

    /** Rencana FEFO tanpa mengubah data. @return array<int,array{batch:Batch,qty:int}> */
    public function plan(Product $p, int $qty, bool $sellableOnly = true): array
    {
        $batches = $this->batchesFefo($p, $sellableOnly, false);
        $plan = $this->allocate($batches, $qty);
        if ($plan === null) {
            throw new \DomainException($this->shortage($p, (int) $batches->sum('qty'), $sellableOnly));
        }

        return $plan;
    }

    /** Barang keluar/buang dari beberapa batch sesuai FEFO. @return array<int,array{batch:Batch,qty:int}> */
    public function issue(Product $p, int $qty, string $type = 'keluar', ?int $userId = null, ?string $ref = null, ?string $note = null): array
    {
        if ($qty < 1) {
            throw new \DomainException('Jumlah harus lebih dari 0.');
        }
        $sellableOnly = $type === 'keluar';

        return DB::transaction(function () use ($p, $qty, $type, $userId, $ref, $note, $sellableOnly) {
            $batches = $this->batchesFefo($p, $sellableOnly, true);
            $plan = $this->allocate($batches, $qty);
            if ($plan === null) {
                throw new \DomainException($this->shortage($p, (int) $batches->sum('qty'), $sellableOnly));
            }
            foreach ($plan as $row) {
                $this->take($row['batch'], $row['qty'], $type, $userId, $ref, $note);
            }

            return $plan;
        });
    }

    /** Membuang sebagian/seluruh isi satu batch (mis. barang kedaluwarsa atau rusak). */
    public function dispose(Batch $batch, int $qty, ?int $userId = null, ?string $note = null): StockMovement
    {
        return DB::transaction(function () use ($batch, $qty, $userId, $note) {
            $b = Batch::whereKey($batch->id)->lockForUpdate()->firstOrFail();
            if ($qty < 1 || $qty > $b->qty) {
                throw new \DomainException("Jumlah buang harus 1 sampai {$b->qty}.");
            }

            return $this->take($b, $qty, 'buang', $userId, null, $note);
        });
    }

    /** Menyetel stok produk menjadi jumlah hitung fisik. @return int selisih (hitung - sistem) */
    public function adjustTo(Product $p, int $counted, ?int $userId = null, ?string $ref = null): int
    {
        if ($counted < 0) {
            throw new \DomainException('Jumlah hitung tidak boleh negatif.');
        }

        return DB::transaction(function () use ($p, $counted, $userId, $ref) {
            $batches = $this->batchesFefo($p, false, true);
            $diff = $counted - (int) $batches->sum('qty');
            if ($diff > 0) {
                $code = 'KOR-'.now()->format('ymdHis').'-'.$p->id;
                $batch = Batch::create([
                    'product_id' => $p->id, 'batch_code' => $code, 'qty' => $diff, 'initial_qty' => $diff, 'cost' => $p->buy_price,
                    'expires_at' => null, 'received_at' => now(), 'supplier_id' => $p->supplier_id, 'note' => 'Koreksi hasil opname',
                ]);
                StockMovement::create(['product_id' => $p->id, 'batch_id' => $batch->id, 'user_id' => $userId, 'type' => 'koreksi', 'qty' => $diff, 'value' => $diff * $batch->cost, 'reference' => $ref, 'note' => 'Koreksi hasil opname']);
            } elseif ($diff < 0) {
                foreach ($this->allocate($batches, -$diff) as $row) {
                    $this->take($row['batch'], $row['qty'], 'koreksi', $userId, $ref, 'Koreksi hasil opname');
                }
            }

            return $diff;
        });
    }

    private function shortage(Product $p, int $avail, bool $sellableOnly): string
    {
        return "Stok layak jual {$p->name} tidak cukup (tersedia {$avail})."
            .($sellableOnly ? ' Batch kedaluwarsa tidak dapat dikeluarkan; catat sebagai buang.' : '');
    }

    private function batchesFefo(Product $p, bool $sellableOnly, bool $lock)
    {
        $q = Batch::where('product_id', $p->id)->where('qty', '>', 0)
            ->orderByRaw('expires_at IS NULL')->orderBy('expires_at')->orderBy('received_at')->orderBy('id');
        if ($sellableOnly) {
            $q->where(fn ($w) => $w->whereNull('expires_at')->orWhere('expires_at', '>=', today()->toDateString()));
        }
        if ($lock) {
            $q->lockForUpdate();
        }

        return $q->get();
    }

    /** @return array<int,array{batch:Batch,qty:int}>|null null bila stok tidak cukup */
    private function allocate($batches, int $qty): ?array
    {
        $plan = [];
        $need = $qty;
        foreach ($batches as $b) {
            if ($need <= 0) {
                break;
            }
            $take = min($need, $b->qty);
            $plan[] = ['batch' => $b, 'qty' => $take];
            $need -= $take;
        }

        return $need > 0 ? null : $plan;
    }

    private function take(Batch $b, int $qty, string $type, ?int $userId, ?string $ref, ?string $note): StockMovement
    {
        $b->decrement('qty', $qty);

        return StockMovement::create([
            'product_id' => $b->product_id, 'batch_id' => $b->id, 'user_id' => $userId, 'type' => $type,
            'qty' => -$qty, 'value' => $qty * $b->cost, 'reference' => $ref, 'note' => $note,
        ]);
    }
}
