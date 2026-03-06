<?php

namespace App\Models;

use App\Models\Conteneur;
use App\Models\DocumentFieldValue;
use App\Models\DocumentFile;
use App\Models\Dossier;
use App\Models\EmplacementPhysique;
use App\Models\Partage;
use App\Models\Service;
use App\Models\TypeDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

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
        'r_conteneur',
        'document_type_id',
        'date_conservation_fin',
        'est_archive',
        'service_id',
        'r_type_archivage',
        'visibility'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($document) {
            $type = TypeDocument::find($document->document_type_id);
   
            if ($type && $type->r_duree_conservation) {
                $document->date_conservation_fin = Carbon::now()->addMonths($type->r_duree_conservation);
            }
        });
    }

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

    public function dossier()
    {
        return $this->belongsTo(Dossier::class, 'r_dossier', 'id');
    }


    /**
     * Un document appartient à un type de document.
     */
    public function documentType()
    {
        return $this->belongsTo(TypeDocument::class, 'document_type_id');
    }

    /**
     * Un document possède plusieurs valeurs de champs.
     */
    public function fieldValues()
    {
        return $this->hasMany(DocumentFieldValue::class);
    }

    public function fields()
    {
        return $this->belongsToMany(DocumentFieldValue::class, 
        'document_field_values', 
        'document_id',
        'form_field_id')->withPivot('value')->withTimestamps();
    }

    /**
     * (Optionnel) Le propriétaire du document
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'r_utilisateur', 'id');
    }

    public function files()
    {
        return $this->hasMany(DocumentFile::class, 'document_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /* protected static function booted()
    {
        static::addGlobalScope('service', function (Builder $builder) {

            if (Auth::check() && Auth::user()->role !== 'admin') {
                $builder->where('service_id', Auth::user()->service_id);
            }

        });
    } */

    protected static function booted()
    {
        static::addGlobalScope('visibility', function ($query) {

            if (!auth()->check()) return;

            $user = auth()->user();

            // SuperAdmin voit tout
            if ($user->hasRole('SuperAdmin')) {
                return;
            }

            $query->where(function ($q) use ($user) {

                // Document public
                $q->where('visibility', 'public')

                // Document service
                ->orWhere(function ($sub) use ($user) {
                    $sub->where('visibility', 'service')
                        ->where('service_id', $user->service_id);
                })

                // Document privé (propriétaire uniquement)
                ->orWhere(function ($sub) use ($user) {
                    $sub->where('visibility', 'private')
                        ->where('r_utilisateur', $user->id);
                });
            });
        });
    }

    

}
