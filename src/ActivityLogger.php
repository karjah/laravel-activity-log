<?php

namespace Karjah\ActivityLog;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Karjah\ActivityLog\Models\ActivityLog as ActivityLogModel;

class  ActivityLogger
{
    protected string $description = '';
    protected string $logName = 'default';
    protected array $properties = [];
    protected ?int $causer_id = null;

     public function name(string $name): self {
        $this->logName = $name;
        return $this;
    }

    public function description(string $description): self {
        $this->description = $description;
        return $this;
    }

    public function withProperties(array $properties): self {
        $this->properties = $properties;
        return $this;
    }

    public function causedBy(int|object $user): self {
        $this->causer_id = is_object($user) ? $user->id : $user;
        return $this;
    }

    public static function clean(int $days = 30): int {
        return ActivityLogModel::where('created_at', '<', now()->subDays($days))->delete();
    }

    public function log(string $description = ''): void {
        if ($description !== '') {
            $this->description = $description;
        }

        ActivityLogModel::create([
            'log_name'    => $this->logName,
            'description' => $this->description,
            'properties'  => $this->properties,
            'user_id'     => $this->causer_id ?? Auth::id(),
            'url'         => Request::fullUrl(),
            'method'      => Request::method(),
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::header('user-agent'),
        ]);

        $this->description = '';
        $this->properties = [];
        $this->causer_id = null;
    }
}
