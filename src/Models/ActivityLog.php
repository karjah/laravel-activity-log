<?php

namespace Karjah\ActivityLog\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'log_name',
        'user_id',
        'description',
        'properties',
        'url',
        'method',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function logName($query, string $logName) {
        return $query->where('log_name', $logName);
    }
    public function whereUser($query, int $user_id) {
        return $query->where('user_id', $user_id);
    }
}
