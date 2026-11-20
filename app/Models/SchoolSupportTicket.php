<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSupportTicket extends Model
{
    protected $table = 'school_support_tickets';

    protected $fillable = [
        'schoolID',
        'created_by_user_id',
        'created_by_name',
        'subject',
        'category',
        'priority',
        'status',
        'description',
        'closed_at',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
        'schoolID' => 'integer',
        'created_by_user_id' => 'integer',
    ];

    public const CATEGORIES = [
        'general' => 'General',
        'technical' => 'Technical',
        'billing' => 'Billing',
        'account' => 'Account / Access',
        'feature' => 'Feature Request',
        'other' => 'Other',
    ];

    public const PRIORITIES = [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];

    public const STATUSES = [
        'open' => 'Open',
        'in_progress' => 'In Progress',
        'waiting' => 'Waiting',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    public function replies()
    {
        return $this->hasMany(SchoolSupportTicketReply::class, 'ticket_id')->orderBy('id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'schoolID', 'schoolID');
    }
}
