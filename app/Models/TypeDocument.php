<?php

namespace App\Models;

use App\Models\Document;
use App\Models\Dossier;
use App\Models\FormField;
use Illuminate\Database\Eloquent\Model;

class TypeDocument extends Model
{
    protected $table = 't_type_documents';
     protected $fillable = ['r_libelle', 'r_description', 'r_duree_conservation'];

      /**
     * Un type de document a plusieurs champs dynamiques.
     */
    public function formFields()
    {
        return $this->hasMany(FormField::class);
    }

    /**
     * Un type de document peut être associé à plusieurs documents.
     */
    public function documents()
    {
        return $this->hasMany(Document::class, 'document_type_id');
    }

    public function dossier()
    {
        return $this->hasOne(Dossier::class);
    }
}
