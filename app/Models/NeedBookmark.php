<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NeedBookmark extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'need_id', 'notify_updates'];

    protected $casts = [
        'notify_updates' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function need(): BelongsTo
    {
        return $this->belongsTo(Need::class);
    }
}
