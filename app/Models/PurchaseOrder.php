<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = ['po_no', 'supplier_id', 'user_id', 'status', 'note', 'ordered_at', 'received_at'];

    protected function casts(): array
    {
        return ['ordered_at' => 'datetime', 'received_at' => 'datetime'];
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function total(): int
    {
        return (int) $this->items->sum(fn ($i) => $i->qty * $i->unit_cost);
    }

    public static function nextNumber(): string
    {
        $prefix = 'PO-'.now()->format('Ymd').'-';
        $last = static::where('po_no', 'like', $prefix.'%')->max('po_no');

        return $prefix.str_pad((string) ($last ? ((int) substr($last, -3)) + 1 : 1), 3, '0', STR_PAD_LEFT);
    }
}
