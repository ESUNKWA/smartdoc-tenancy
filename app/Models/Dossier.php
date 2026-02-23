<?php

namespace App\Models;

use App\Models\Document;
use App\Models\Service;
use App\Models\TypeDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Dossier extends Model
{
    protected $table = 't_dossiers';
    protected $fillable = ['r_nom', 'parent', 'service_id', 'type_document_id'];

    // Pour le fil d’Ariane
    public function getBreadcrumb()
    {
        $breadcrumb = collect();
        $folder = $this;

        while ($folder) {
            $breadcrumb->prepend($folder);

            // évite tout problème de lazy loading
            $folder = $folder->parents()->first();
        }

        return $breadcrumb;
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
         return $this->children()
                ->with(['documents', 'childrenRecursive']);
        //return $this->children()->with('childrenRecursive');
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


     public function typeDocument()
    {
        return $this->belongsTo(TypeDocument::class);
    }

    

}
