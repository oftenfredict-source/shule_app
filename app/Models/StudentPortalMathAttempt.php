<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPortalMathAttempt extends Model
{
    protected $table = 'student_portal_math_attempts';

    protected $fillable = [
        'schoolID',
        'studentID',
        'topic',
        'question_text',
        'question_latex',
        'status',
        'wolfram_success',
        'wolfram_error',
        'result_summary',
        'steps_text',
        'pods_json',
        'response_ms',
    ];

    protected $casts = [
        'pods_json' => 'array',
        'response_ms' => 'integer',
        'schoolID' => 'integer',
        'studentID' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }
}
