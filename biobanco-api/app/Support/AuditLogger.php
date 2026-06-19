<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    public static function log(
        User|int|null $user,
        string $event,
        string $description,
        ?Model $subject = null,
        array $metadata = []
    ): AuditLog {
        $userId = $user instanceof User ? $user->id : $user;

        return AuditLog::create([
            'user_id' => $userId,
            'event' => $event,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'metadata' => empty($metadata) ? null : $metadata,
        ]);
    }
}
