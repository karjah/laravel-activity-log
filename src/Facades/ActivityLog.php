<?php

namespace Karjah\ActivityLog\Facades;

use Illuminate\Support\Facades\Facade;

class ActivityLog extends Facade
{
    /**
     * Get the registered name of the component.
     * This string must match the binding in your Service Provider.
     */
    protected static function getFacadeAccessor()
    {
        return 'activity-log';
    }
}
