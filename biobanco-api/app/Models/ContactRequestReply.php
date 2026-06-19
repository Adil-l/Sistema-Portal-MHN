<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactRequestReply extends Model
{
    public const DELIVERY_PENDING = 'pending';
    public const DELIVERY_SENT = 'sent';
    public const DELIVERY_LOGGED = 'logged';
    public const DELIVERY_FAILED = 'failed';

    protected $table = 'contact_request_replies';

    protected $fillable = [
        'contact_request_id',
        'user_id',
        'subject',
        'message',
        'sent_to',
        'delivery_status',
        'mailed_at',
    ];

    protected $casts = [
        'mailed_at' => 'datetime',
    ];

    public function contactRequest(): BelongsTo
    {
        return $this->belongsTo(ContactRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
