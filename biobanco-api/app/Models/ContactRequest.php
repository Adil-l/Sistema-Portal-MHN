<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactRequest extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_READ = 'read';
    public const STATUS_ANSWERED = 'answered';
    public const STATUS_ARCHIVED = 'archived';

    protected $table = 'contact_requests';

    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'preferred_date',
        'subject',
        'message',
        'is_read',
        'status',
        'answered_at',
        'answered_by',
        'archived_at',
        'archived_by',
        'source',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'preferred_date' => 'date',
        'answered_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function replies(): HasMany
    {
        return $this->hasMany(ContactRequestReply::class)->latest('created_at');
    }

    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }

    public function archivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    public static function availableStatuses(): array
    {
        return [
            self::STATUS_NEW,
            self::STATUS_READ,
            self::STATUS_ANSWERED,
            self::STATUS_ARCHIVED,
        ];
    }

    public function normalizedStatus(): string
    {
        if (in_array($this->status, self::availableStatuses(), true)) {
            return $this->status;
        }

        return $this->is_read ? self::STATUS_READ : self::STATUS_NEW;
    }

    public function statusLabel(): string
    {
        return match ($this->normalizedStatus()) {
            self::STATUS_READ => 'Lida',
            self::STATUS_ANSWERED => 'Respondida',
            self::STATUS_ARCHIVED => 'Arquivada',
            default => 'Nova',
        };
    }
}
