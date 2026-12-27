<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = ['product_id', 'batch_code', 'qty', 'initial_qty', 'cost', 'expires_at', 'received_at', 'supplier_id', 'note'];

    protected function casts(): array
    {
        return ['expires_at' => 'date', 'received_at' => 'datetime'];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /** Sisa hari sampai kedaluwarsa (negatif = sudah lewat); null bila tanpa ED. */
    public function daysLeft(): ?int
    {
        return $this->expires_at ? (int) today()->diffInDays($this->expires_at, false) : null;
    }

    /** tanpa-ed | kedaluwarsa | segera (<=7 hari) | waspada (<=30 hari) | aman */
    public function expiryStatus(): string
    {
        $d = $this->daysLeft();
        if ($d === null) {
            return 'tanpa-ed';
        }

        return $d < 0 ? 'kedaluwarsa' : ($d <= 7 ? 'segera' : ($d <= 30 ? 'waspada' : 'aman'));
    }
}
