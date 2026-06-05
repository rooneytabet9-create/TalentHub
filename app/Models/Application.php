<?php

namespace App\Models;

use App\Models\Job;
use App\Models\DeveloperProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'developer_profile_id',
        'status',
        'cover_letter',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function developerProfile()
    {
        return $this->belongsTo(DeveloperProfile::class);
    }
}
