<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'description'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeDailyRandom($query, $seed)
    {
        return $query
            ->orderByRaw("md5(id::text || ?)", [$seed])
            ->limit(5);
    }

    public function scopeDailyRandomOrdered($query, $seed)
    {
        $sub = self::query()
            ->orderByRaw("md5(id::text || ?)", [$seed])
            ->limit(5);

        return $query
            ->fromSub($sub, 'daily_events')
            ->orderBy('date', 'asc');
    }
}
