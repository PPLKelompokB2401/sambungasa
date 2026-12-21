<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BastDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'pledge_id',
        'evidence_file_id',
        'bast_number',
        'handover_date',
        'handover_location',
        'donor_representative',
        'donor_organization',
        'school_representative',
        'school_representative_role',
        'item_summary',
        'condition_notes',
        'verification_code',
        'generated_by',
        'generated_at',
    ];

    protected $casts = [
        'handover_date' => 'date',
        'generated_at' => 'datetime',
    ];

    public function pledge(): BelongsTo
    {
        return $this->belongsTo(Pledge::class);
    }

    public function evidenceFile(): BelongsTo
    {
        return $this->belongsTo(EvidenceFile::class);
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
