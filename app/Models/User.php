<?php

namespace App\Models;

use App\Models\Application;
use App\Models\DeveloperProfile;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is an enterprise
     */
    public function isEnterprise(): bool
    {
        return $this->role === 'enterprise';
    }

    /**
     * Check if user is a freelancer
     */
    public function isFreelancer(): bool
    {
        return $this->role === 'freelancer';
    }

    /**
     * Get the enterprise associated with this user
     */
    public function enterprise()
    {
        return $this->hasOne(Enterprise::class);
    }

    /**
     * Get the developer profile for this user.
     */
    public function developerProfile()
    {
        return $this->hasOne(DeveloperProfile::class);
    }

    /**
     * Get the applications submitted by this developer.
     */
    public function applications()
    {
        return $this->hasManyThrough(Application::class, DeveloperProfile::class, 'user_id', 'developer_profile_id');
    }
}
