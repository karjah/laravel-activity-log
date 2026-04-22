<?php

use Karjah\ActivityLog\ActivityLogger;

if (! function_exists('activity')) {
    /**
     * Helper to quickly access the activity logger.
     *
     * @param string|null $logName
     * @return ActivityLogger
     */
    function activity(?string $logName = null): ActivityLogger
    {
        $logger = app('activity-log');

        if ($logName) {
            return $logger->name($logName);
        }

        return $logger;
    }
}
