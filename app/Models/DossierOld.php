<?php

namespace App\Models;

use App\Models\Service;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    protected $table = 't_dossiers';
    protected $fillable = ['r_nom', 'parent', 'service_id', 'r_description'];

    
    // Déclare une relation "one-to-many" avec les enfants
    public function sous_dossiers()
    {
        return $this->hasMany(SousDossier::class, 'r_dossier', 'id');
    }

    // Dossier parent
    public function parents()
    {
        return $this->belongsTo(Dossier::class, 'parent');
    }

    // Sous-dossiers
    public function children()
    {
        return $this->hasMany(Dossier::class, 'parent', 'id')
                    ->where('service_id', Auth::user()->service_id);
                    //->where('id', 15);
    }
    

    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }
    

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    // Sous-dossiers
    public function documents()
    {
        return $this->hasMany(Document::class, 'r_dossier', 'id');
    }

    public function allDocuments()
    {
        $documents = $this->documents;

        foreach ($this->children as $child) {
            $documents = $documents->merge($child->allDocuments());
        }

        return $documents;
    }


    public function service()
    {
        return $this->belongsTo(Service::class);
    }



}
