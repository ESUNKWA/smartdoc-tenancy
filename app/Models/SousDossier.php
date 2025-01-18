<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SousDossier extends Model
{
    protected $table = 't_sous_dossiers';
    protected $fillable = ['r_nom', 'r_dossier', 'r_description'];

    // Déclare une relation "belongsTo" avec le parent
    public function dossier()
    {
        return $this->belongsTo(Dossier::class, 'r_dossier', 'id');
    }
}
