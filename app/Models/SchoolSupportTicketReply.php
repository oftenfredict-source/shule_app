<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSupportTicketReply extends Model
{
    protected $table = 'school_support_ticket_replies';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'user_name',
        'user_type',
        'message',
        'is_internal',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
        'ticket_id' => 'integer',
        'user_id' => 'integer',
    ];

    public function ticket()
    {
        return $this->belongsTo(SchoolSupportTicket::class, 'ticket_id');
    }
}
