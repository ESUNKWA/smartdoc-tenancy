<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    protected $table = 't_dossiers';
    protected $fillable = ['r_nom', 'r_description'];

    // Déclare une relation "one-to-many" avec les enfants
    public function sous_dossiers()
    {
        return $this->hasMany(SousDossier::class, 'r_dossier', 'id');
    }
}
