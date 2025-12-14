<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Boot the trait
     */
    protected static function bootLogsActivity()
    {
        // Log when model is created
        static::created(function ($model) {
            $modelName = static::getModelNameInIndonesian($model);
            static::logModelActivity($model, 'created', "membuat {$modelName} baru");
        });

        // Log when model is updated
        static::updated(function ($model) {
            $changes = $model->getChanges();
            unset($changes['updated_at']); // Remove updated_at from changes
            
            if (!empty($changes)) {
                $modelName = static::getModelNameInIndonesian($model);
                $identifier = $model->name ?? $model->id;
                static::logModelActivity(
                    $model, 
                    'updated', 
                    "memperbarui {$modelName}: {$identifier}",
                    ['changes' => $changes, 'old' => $model->getOriginal()]
                );
            }
        });

        // Log when model is deleted
        static::deleted(function ($model) {
            $modelName = static::getModelNameInIndonesian($model);
            $identifier = $model->name ?? $model->id;
            static::logModelActivity($model, 'deleted', "menghapus {$modelName}: {$identifier}");
        });
    }

    /**
     * Log activity for the model
     */
    protected static function logModelActivity($model, $action, $description, $properties = [])
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'subject_type' => get_class($model),
            'subject_id' => $model->id,
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
        ]);
    }

    /**
     * Get model name in Indonesian
     */
    protected static function getModelNameInIndonesian($model)
    {
        $modelNames = [
            'Item' => 'barang',
            'Category' => 'kategori',
            'User' => 'pengguna',
            'ItemConditionPhoto' => 'foto kondisi barang',
        ];

        $baseName = class_basename($model);
        return $modelNames[$baseName] ?? strtolower($baseName);
    }
}
