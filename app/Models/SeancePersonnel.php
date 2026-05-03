<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeancePersonnel extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'date_heure',
        'statut',
        'coach_id',
        'client_id',
        'places_max',
        'places_restantes',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    // Constants
    const STATUS_EN_ATTENTE = 'EnAttente';
    const STATUS_CONFIRMEE = 'Confirmee';
    const STATUS_ANNULEE = 'Annulee';
    const STATUS_TERMINEE = 'Terminee';

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coach_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function canReserver(): bool
    {
        return $this->statut === self::STATUS_CONFIRMEE && $this->places_restantes > 0;
    }

    public function reserver(): bool
    {
        if (!$this->canReserver()) return false;
        $this->places_restantes--;
        return $this->save();
    }

    public function annuler(): bool
    {
        if ($this->statut === self::STATUS_ANNULEE) return false;
        $this->statut = self::STATUS_ANNULEE;
        $this->places_restantes = $this->places_max;
        return $this->save();
    }
}
