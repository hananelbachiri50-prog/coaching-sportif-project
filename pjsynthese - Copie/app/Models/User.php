<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',
        'photo', // NEW
        'bio',   // NEW
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relationships
    public function seanceCollectives()
    {
        return $this->hasMany(SeanceCollective::class, 'coach_id');
    }
    public function participations()
    {
        return $this->belongsToMany(SeanceCollective::class, 'participants')
                    ->withPivot('created_at', 'updated_at')
                    ->withTimestamps();
    }
    // NEW: Messages relationships
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
    public function seancePersonnels()
    {
        return $this->hasMany(SeancePersonnel::class, 'client_id');
    }
    public function seancePersonnelsAsCoach()
    {
        return $this->hasMany(SeancePersonnel::class, 'coach_id');
    }
    // Role helpers
    public function isManager(): bool { return $this->role === 'manager'; }
    public function isCoach(): bool { return $this->role === 'coach'; }
    public function isClient(): bool { return $this->role === 'client'; }
}
