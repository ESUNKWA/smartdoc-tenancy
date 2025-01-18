<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EmplacementPhysique;

class Conteneur extends Model
{
    protected $table = 't_conteneurs';
    protected $fillable = ['r_nom', 'r_description', 'r_emplacement'];

    // Déclare une relation "belongsTo" avec le parent
    public function emplacement_physqiue()
    {
        return $this->belongsTo(EmplacementPhysique::class, 'r_emplacement', 'id');
    }

    public function document()
    {
        return $this->hasMany(Document::class, 'r_conteneur', 'id');
    }
}
