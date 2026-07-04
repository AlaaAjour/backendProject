<?php

namespace App\Models;

use App\Models\Project\Donation;
use App\Models\Project\Project;
use App\Models\Project\ProjectRequest;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];
    //hidden
    protected $hidden = [
        'password',
        'remember_token',
    ];
    //casts
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    //relationships
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function projectRequests(): HasMany
    {
        return $this->hasMany(ProjectRequest::class);
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }
        public function user()
{
    return $this->belongsTo(User::class);
}
public function workRequests()
{
    return $this->hasMany(workerRequest::class, 'worker_id');
}
}
