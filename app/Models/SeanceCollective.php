<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class SeanceCollective extends Model
{
    use HasFactory;
    protected $fillable = [
        'titre',
        'date_heure',
        'statut',
        'coach_id',
        'salle_id',
        'capacite', // NEW: optional override
        'coach_tip', // NEW: coaching advice/tips
    ];
    protected $casts = [
        'date_heure' => 'datetime',
        'capacite' => 'integer',
    ];
    const STATUS_EN_ATTENTE = 'EnAttente';
    const STATUS_CONFIRMEE = 'Confirmee';
    const STATUS_REFUSEE = 'Refusee';
    const STATUS_ANNULEE = 'Annulee';
    const STATUS_TERMINEE = 'Terminee';

    // NEW: Accessor for available places
    public function getPlacesRestantesAttribute(): int
    {
        $maxPlaces = $this->capacite ?? $this->salle?->capacite ?? 0;
        $inscrits = $this->participants()->count();
        return max(0, $maxPlaces - $inscrits);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'participants')
                    ->withPivot('created_at', 'updated_at', 'attended')
                    ->withTimestamps();
    }
    public function confirmer(): bool
    {
        if ($this->statut !== self::STATUS_EN_ATTENTE) return false;
        $this->statut = self::STATUS_CONFIRMEE;
        return $this->save();
    }
    public function rejeter(): bool
    {
        if ($this->statut !== self::STATUS_EN_ATTENTE) return false;
        $this->statut = self::STATUS_REFUSEE;
        return $this->save();
    }
    public function annuler(): bool
    {
        if ($this->statut !== self::STATUS_CONFIRMEE) return false;
        $this->statut = self::STATUS_ANNULEE;
        return $this->save();
    }
    public function terminer(): bool
    {
        if ($this->statut !== self::STATUS_CONFIRMEE) return false;
        $this->statut = self::STATUS_TERMINEE;
        return $this->save();
    }
    public function canConfirmer(): bool { return $this->statut === self::STATUS_EN_ATTENTE; }
    public function canRejeter(): bool { return $this->statut === self::STATUS_EN_ATTENTE; }
    public function canAnnuler(): bool { return $this->statut === self::STATUS_CONFIRMEE; }
    public function canTerminer(): bool { return $this->statut === self::STATUS_CONFIRMEE; }
}
