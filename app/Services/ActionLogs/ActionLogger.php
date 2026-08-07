<?php

namespace App\Services\ActionLogs;

use App\Models\ActionLogs\ActionLog;
use Illuminate\Database\Eloquent\Model;

class ActionLogger
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public static function log(string $action, ?Model $subject = null, array $properties = []): ActionLog
    {
        return ActionLog::create([
            'actor_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->id,
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
