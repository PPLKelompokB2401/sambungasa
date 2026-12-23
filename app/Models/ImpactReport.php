<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactReport extends Model
{
    use HasFactory;

    protected $fillable = ['pledge_id', 'user_id', 'title', 'summary', 'participants_count', 'activity_date'];

    protected $casts = [
        'participants_count' => 'integer',
        'activity_date' => 'date',
    ];

    public function pledge(): BelongsTo
    {
        return $this->belongsTo(Pledge::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
