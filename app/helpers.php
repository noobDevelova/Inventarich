<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

if (!function_exists('logActivity')) {
    /**
     * Log an activity manually
     *
     * @param string $action The action being performed
     * @param string $description Human-readable description
     * @param mixed $subject Optional model instance the activity relates to
     * @param array $properties Additional data to store
     * @return ActivityLog
     */
    function logActivity($action, $description, $subject = null, $properties = [])
    {
        return ActivityLog::create([
            'user_id' => Auth::id(),
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject ? $subject->id : null,
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
        ]);
    }
}
