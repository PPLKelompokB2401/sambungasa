<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NeedDiscussion extends Model
{
    use HasFactory;

    protected $fillable = ['need_id', 'user_id', 'parent_id', 'message'];

    public function need(): BelongsTo
    {
        return $this->belongsTo(Need::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(NeedDiscussion::class, 'parent_id')->orderBy('created_at', 'asc');
    }
}
