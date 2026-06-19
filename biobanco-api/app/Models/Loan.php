<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Loan extends Model
{
    protected $fillable = [
        'title',
        'borrowed_to',
        'loan_date',
        'due_date',
        'notes',
        'contact_name',
        'contact_email',
        'contact_phone',
        'is_active',
        'has_publication',
        'dna_sequence',
        'returned_at',
        'return_notes',
        'file_path',
        'file_name',
        'file_mime',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'loan_date'       => 'date:Y-m-d',
        'due_date'        => 'date:Y-m-d',
        'returned_at'     => 'date:Y-m-d',
        'is_active'       => 'boolean',
        'has_publication' => 'boolean',
    ];

    protected $appends = ['sample_ids', 'has_file'];

    // ── Relationships ────────────────────────────────────────────────

    public function samples(): BelongsToMany
    {
        return $this->belongsToMany(Sample::class, 'loan_sample');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ── Appended attributes ──────────────────────────────────────────

    public function getSampleIdsAttribute(): array
    {
        if ($this->relationLoaded('samples')) {
            return $this->samples->pluck('id')->toArray();
        }
        return $this->samples()->pluck('samples.id')->toArray();
    }

    public function getHasFileAttribute(): bool
    {
        return !empty($this->file_path);
    }
}