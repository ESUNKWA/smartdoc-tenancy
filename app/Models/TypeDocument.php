<?php

namespace App\Models;

use App\Models\Document;
use App\Models\FormField;
use Illuminate\Database\Eloquent\Model;

class TypeDocument extends Model
{
     protected $fillable = ['r_libelle', 'r_description'];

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
        return $this->hasMany(Document::class);
    }
}
