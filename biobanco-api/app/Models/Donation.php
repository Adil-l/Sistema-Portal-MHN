<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    protected $fillable = [
        'donated_to',
        'donation_date',
        'description',
        'contact_name',
        'contact_email',
        'contact_phone',
        'file_path',
        'file_name',
        'file_mime',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'donation_date' => 'date:Y-m-d',
    ];

    protected $appends = ['has_file'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getHasFileAttribute(): bool
    {
        return !empty($this->file_path);
    }
}