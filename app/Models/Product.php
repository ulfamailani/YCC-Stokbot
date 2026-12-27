<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['sku', 'name', 'category', 'unit', 'min_stock', 'reorder_qty', 'buy_price', 'sell_price', 'rack', 'supplier_id', 'track_expiry'];

    protected function casts(): array
    {
        return ['track_expiry' => 'boolean'];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /** Menambahkan kolom stock_qty (jumlah seluruh batch) dan next_expiry (ED terdekat yang masih ada stok). */
    public function scopeWithStock(Builder $q): Builder
    {
        return $q->withSum('batches as stock_qty', 'qty')
            ->addSelect(['next_expiry' => Batch::query()->selectRaw('MIN(expires_at)')
                ->whereColumn('product_id', 'products.id')->where('qty', '>', 0)->whereNotNull('expires_at')]);
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term) {
            return $q;
        }

        return $q->where(function ($w) use ($term) {
            $w->where('name', 'like', "%{$term}%")->orWhere('sku', 'like', "%{$term}%")->orWhere('category', 'like', "%{$term}%");
        });
    }

    /** Filter status stok di tingkat SQL: habis | kritis | menipis | aman | rendah (menipis atau lebih buruk). */
    public function scopeStatus(Builder $q, ?string $status): Builder
    {
        $s = '(select coalesce(sum(qty),0) from batches where batches.product_id = products.id)';

        return match ($status) {
            'habis' => $q->whereRaw("$s <= 0"),
            'kritis' => $q->whereRaw("$s > 0 and $s * 2 <= products.min_stock"),
            'menipis' => $q->whereRaw("$s * 2 > products.min_stock and $s <= products.min_stock"),
            'aman' => $q->whereRaw("$s > products.min_stock"),
            'rendah' => $q->whereRaw("$s <= products.min_stock"),
            default => $q,
        };
    }

    public function stock(): int
    {
        return (int) ($this->stock_qty ?? $this->batches()->sum('qty'));
    }

    /** habis | kritis | menipis | aman */
    public function status(): string
    {
        $s = $this->stock();
        if ($s <= 0) {
            return 'habis';
        }
        if ($s * 2 <= $this->min_stock) {
            return 'kritis';
        }

        return $s <= $this->min_stock ? 'menipis' : 'aman';
    }

    public static function statusLabel(string $status): string
    {
        return ['habis' => 'Habis', 'kritis' => 'Kritis', 'menipis' => 'Menipis', 'aman' => 'Aman'][$status] ?? $status;
    }
}
