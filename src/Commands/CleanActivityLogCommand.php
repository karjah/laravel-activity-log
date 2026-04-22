<?php

namespace Karjah\ActivityLog\Commands;

use Illuminate\Console\Command;
use Karjah\ActivityLog\ActivityLogger;

class CleanActivityLogCommand extends Command
{
    protected $signature = 'activitylog:clean {--days=30 : The number of days of logs to keep}';
    protected $description = 'Clean up old activity logs';

    public function handle()
    {
        $days = $this->option('days');
        $count = ActivityLogger::clean($days);

        $this->info("Deleted {$count} activity logs older than {$days} days.");
    }
}
