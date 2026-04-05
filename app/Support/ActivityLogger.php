<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log(string $module, string $action, string $description, array $metadata = [], $userId = null): void
    {
        $resolvedUserId = $userId ?? Auth::id();

        // fallback (IMPORTANT)
        if (!$resolvedUserId && auth()->check()) {
            $resolvedUserId = auth()->user()->id;
        }

        ActivityLog::create([
            'user_id' => $resolvedUserId,
            'module' => $module,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
            'ip_address' => Request::ip(),
        ]);
    }
}