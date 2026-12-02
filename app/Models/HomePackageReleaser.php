<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePackageReleaser extends Model
{
    protected $table = 'home_package_releasers';
    protected $primaryKey = 'releaserID';

    protected $fillable = [
        'schoolID',
        'teacherID',
        'is_active',
        'assigned_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacherID', 'id');
    }
}
