<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'auteur',
        'isbn',
        'categorie_id',
        'resume',
        'date_publication',
        'pages',
        'disponible'
    ];

    protected $casts = [
        'date_publication' => 'date',
        'disponible' => 'boolean'
    ];


    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function scopeDisponible($query)
    {
        return $query->where('disponible', true);
    }

    // Optionnel : scopes et accesseur
    public function scopeParCategorie($query, $categorieNom)
    {
        return $query->where('categorie', $categorieNom);
    }

    public function scopeParCategorieSlug($query, $categorieSlug)
    {
        return $query->whereHas('categorie', function ($q) use ($categorieSlug) {
            $q->where('slug', $categorieSlug);
        });
    }

    public function getUrlAttribute()
    {
        return route('livre.show', $this->id);
    
    }
}
