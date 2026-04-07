<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressCheck extends Model
{
    protected $fillable = [
        'user_id', 'post_id', 'check_date', 'weight_kg',
        'body_fat_percentage', 'measurements', 'notes',
    ];

    protected $casts = [
        'measurements' => 'array',
        'check_date' => 'date',
        'weight_kg' => 'float',
        'body_fat_percentage' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
