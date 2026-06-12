<?php

namespace App\Models;

use App\Models\Enterprise;
use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_postings';

    protected $fillable = [
        'enterprise_id',
        'title',
        'speciality',
        'department',
        'location',
        'employment_type',
        'description',
        'requirements',
        'benefits',
        'salary_min',
        'salary_max',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
