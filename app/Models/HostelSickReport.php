<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostelSickReport extends Model
{
    protected $table = 'hostel_sick_reports';
    protected $primaryKey = 'sickReportID';

    protected $fillable = [
        'schoolID',
        'blockID',
        'studentID',
        'bedID',
        'reported_by_type',
        'reported_by_id',
        'reported_by_name',
        'symptoms',
        'details',
        'severity',
        'action_taken',
        'status',
        'reported_at',
        'resolved_at',
        'resolved_by_name',
        'resolution_notes',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public const ACTIVE_STATUSES = ['Sick', 'Hospital'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }

    public function block()
    {
        return $this->belongsTo(Block::class, 'blockID', 'blockID');
    }

    public function bed()
    {
        return $this->belongsTo(Bed::class, 'bedID', 'bedID');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }
}
