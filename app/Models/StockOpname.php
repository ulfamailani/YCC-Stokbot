<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $fillable = ['code', 'user_id', 'scope', 'status', 'note', 'finished_at'];

    protected function casts(): array
    {
        return ['finished_at' => 'datetime'];
    }

    public function items()
    {
        return $this->hasMany(StockOpnameItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
