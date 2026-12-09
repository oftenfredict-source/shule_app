<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HostelAttendance extends Model
{
    protected $table = 'hostel_attendances';
    protected $primaryKey = 'hostelAttendanceID';

    public const STATUSES = ['Present', 'Absent', 'Permission'];
    public const SESSIONS = ['Morning', 'Night'];

    protected $fillable = [
        'schoolID',
        'blockID',
        'studentID',
        'bedID',
        'attendance_date',
        'session',
        'status',
        'notes',
        'taken_by_type',
        'taken_by_id',
        'taken_by_name',
        'taken_at',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'taken_at' => 'datetime',
    ];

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
}
