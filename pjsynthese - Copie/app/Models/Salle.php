<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Salle extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'capacite',
        'image',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'capacite' => 'integer',
    ];

    /**
     * Append image_url to model array/JSON representation.
     * This allows $salle->image_url to be auto-included.
     *
     * @var array<int, string>
     */
    protected $appends = ['image_url'];

/**
     * Get the full absolute URL for the salle's image.
     * 
     * Checks in order:
     * 1. Absolute URL (http/https) - returns directly (handles Unsplash URLs)
     * 2. Storage path via asset('storage/activities/' . $filename) - requires storage:link
     * 
     * Returns null if no image or file not found.
     *
     * @return string|null
     */
    public function getImageUrlAttribute(): ?string
    {
        // If no image path is stored, return null
        if (empty($this->image)) {
            return null;
        }

        // If already an absolute URL (http/https), return it directly
        // This handles Unsplash URLs and external image URLs from seeder
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Get the base filename
        $filename = basename($this->image);

// Return full URL using asset('images/salles/' . $filename)
        // Files are stored in public/images/salles/
        return asset('images/salles/' . $filename);
    }

    /**
     * Get the materials for this room.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    /**
     * Get the collective sessions in this room.
     */
    public function seanceCollectives(): HasMany
    {
        return $this->hasMany(SeanceCollective::class);
    }
}
