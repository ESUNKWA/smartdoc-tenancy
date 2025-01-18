<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Conteneur;

class EmplacementPhysique extends Model
{
    protected $table = 't_emplacements_physiques';
    protected $fillable = ['r_nom', 'r_type', 'r_localisation'];

    // Déclare une relation "one-to-many" avec les enfants
    public function conteneur()
    {
        return $this->hasMany(Conteneur::class, 'r_emplacement', 'id');
    }


    public function document()
    {
        return $this->hasMany(Document::class, 'r_emplacement', 'id');
    }
}
