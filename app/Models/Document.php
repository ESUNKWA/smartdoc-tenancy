<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EmplacementPhysique;
use App\Models\Conteneur;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $table = 't_documents';
    protected $fillable = [
        'r_libelle',
        'r_description',
        'r_chemin',
        'r_version',
        'r_dossier',
        'r_sous_dossier',
        'r_num_doc',
        'r_droit_acces',
        'r_nom_fichier',
        'r_utilisateur',
        'r_accessibilite',
        'r_status',
        'r_emplacement',
        'r_conteneur'
    ];

    // Déclare une relation "one-to-many" avec les enfants
    public function partage()
    {
        return $this->hasMany(Partage::class, 'r_document', 'id');
    }

    public function emplacement()
    {
        return $this->belongsTo(EmplacementPhysique::class, 'r_emplacement', 'id');
    }

    public function conteneur()
    {
        return $this->belongsTo(Conteneur::class, 'r_conteneur', 'id');
    }
}
