<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginFailedAttempt extends Model
{
    protected $table = 'login_failed_attempts';

    protected $fillable = [
        'schoolID',
        'user_id',
        'username',
        'user_type',
        'ip_address',
        'device_type',
        'browser',
        'os',
        'user_agent',
        'reason',
        'attempted_at',
    ];

    protected $casts = [
        'attempted_at' => 'datetime',
    ];

    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
