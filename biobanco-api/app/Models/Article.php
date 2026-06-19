<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Support\MediaUrl;

class Article extends Model
{
    protected $table = 'articles';

    protected $fillable = [
        'title',
        'authors',
        'year',
        'description',
        'excerpt',
        'pdf',
        'image',
        'status',
        'published_at',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $appends = ['pdf_url', 'image_url'];

    public function scopePortalPublic(Builder $query): Builder
    {
        return $query->where(function (Builder $inner) {
            $inner->where('status', 'public')
                ->orWhere(function (Builder $legacy) {
                    $legacy->whereNull('status')->where('is_public', true);
                });
        });
    }

    public function getPdfUrlAttribute(): ?string
    {
        return MediaUrl::storage($this->pdf, $this->updated_at);
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaUrl::storage($this->image, $this->updated_at);
    }
}
