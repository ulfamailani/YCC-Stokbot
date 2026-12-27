<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $description, ?int $userId = null): void
    {
        static::create(['user_id' => $userId ?? Auth::id(), 'action' => $action, 'description' => mb_substr($description, 0, 200)]);
    }
}
