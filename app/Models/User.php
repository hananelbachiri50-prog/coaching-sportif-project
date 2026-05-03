<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',
        'specialty',
        'access_code',
        'access_code_used',
        'photo',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'access_code_used' => 'boolean',
    ];

    // Relationships
    public function seanceCollectives(): HasMany
    {
        return $this->hasMany(SeanceCollective::class, 'coach_id');
    }

    public function participations(): BelongsToMany
    {
        return $this->belongsToMany(SeanceCollective::class, 'participants')
                    ->withPivot('created_at', 'updated_at', 'attended')
                    ->withTimestamps();
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function seancePersonnels(): HasMany
    {
        return $this->hasMany(SeancePersonnel::class, 'client_id');
    }

    public function seancePersonnelsAsCoach(): HasMany
    {
        return $this->hasMany(SeancePersonnel::class, 'coach_id');
    }

    public function coach(): HasOne
    {
        return $this->hasOne(Coach::class);
    }

    // Role helpers
    public function isManager(): bool { return $this->role === 'manager'; }
    public function isCoach(): bool { return $this->role === 'coach'; }
    public function isClient(): bool { return $this->role === 'client'; }
}

