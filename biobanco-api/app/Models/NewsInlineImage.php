<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsInlineImage extends Model
{
    protected $table = 'news_inline_images';

    protected $fillable = [
        'news_id',
        'image',
        'alt',
        'caption',
        'insert_after',
        'display_order',
    ];

    protected $casts = [
        'insert_after' => 'integer',
        'display_order' => 'integer',
    ];

    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class);
    }
}
