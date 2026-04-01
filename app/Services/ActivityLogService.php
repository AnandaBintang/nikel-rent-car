<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActivityLogService
{
    public static function log(string $action, ?Model $model = null, array $properties = []): ActivityLog
    {
        $logData = [
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model?->getKey(),
            'properties' => !empty($properties) ? $properties : null,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ];

        // Also write to Laravel log channel
        Log::info("Activity: {$action}", [
            'user_id' => $logData['user_id'],
            'model' => $logData['model_type'],
            'model_id' => $logData['model_id'],
            'ip' => $logData['ip_address'],
            'properties' => $properties,
        ]);

        return ActivityLog::create($logData);
    }
}
