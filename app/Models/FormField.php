<?php

namespace App\Models;

use App\Models\TypeDocument;
use App\Models\DocumentFieldValue;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
   protected $fillable = [
        'type_document_id',
        'label',
        'name',
        'type',
        'options',
    ];

    /**
     * Un champ appartient à un type de document.
     */
    public function documentType()
    {
        return $this->belongsTo(TypeDocument::class);
    }

    /**
     * Un champ peut avoir plusieurs valeurs saisies pour chaque document.
     */
    public function fieldValues()
    {
        return $this->hasMany(DocumentFieldValue::class);
    }
}
