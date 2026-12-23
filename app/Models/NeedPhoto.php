<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NeedPhoto extends Model
{
    use HasFactory;

    protected $fillable = ['need_id', 'uploaded_by', 'file_path', 'caption'];

    public function need(): BelongsTo
    {
        return $this->belongsTo(Need::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
