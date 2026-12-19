<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * A minimal, local fluent activity logger, written to stand in for the
 * spatie/laravel-activitylog API (`activity()->causedBy($x)->performedOn($y)
 * ->log($description)`) that several master controllers already call but
 * that package was never actually installed - every one of those calls was
 * a fatal "Call to undefined function activity()" error.
 */
class ActivityLogger
{
    protected ?Model $causer = null;

    protected ?Model $subject = null;

    public function causedBy(?Model $causer): static
    {
        $this->causer = $causer;

        return $this;
    }

    public function performedOn(?Model $subject): static
    {
        $this->subject = $subject;

        return $this;
    }

    public function log(string $description): ActivityLog
    {
        return ActivityLog::create([
            'causer_type' => $this->causer?->getMorphClass(),
            'causer_id' => $this->causer?->getKey(),
            'subject_type' => $this->subject?->getMorphClass(),
            'subject_id' => $this->subject?->getKey(),
            'description' => $description,
        ]);
    }
}
