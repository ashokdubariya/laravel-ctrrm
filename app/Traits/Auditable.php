<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

/**
 * Trait Auditable
 * 
 * Automatically logs changes to models for compliance and debugging.
 * CODECANYON REQUIREMENT: Essential for SaaS audit trails.
 */
trait Auditable
{
    /**
     * Boot the trait.
     */
    protected static function bootAuditable(): void
    {
        static::created(function ($model) {
            ActivityLog::log('created', $model, null, $model->getAttributes());
        });

        static::updated(function ($model) {
            ActivityLog::log('updated', $model, $model->getOriginal(), $model->getChanges());
        });

        static::deleted(function ($model) {
            ActivityLog::log('deleted', $model, $model->getAttributes(), null);
        });
    }
}

