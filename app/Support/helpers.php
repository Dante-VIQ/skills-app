<?php

use App\Support\ActivityLogger;

if (! function_exists('activity')) {
    /**
     * Start a fluent activity-log entry: activity()->causedBy($user)
     * ->performedOn($model)->log($description).
     */
    function activity(): ActivityLogger
    {
        return new ActivityLogger;
    }
}
