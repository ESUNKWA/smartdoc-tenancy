<?php

namespace App\Models;

use App\Models\Document;
use App\Models\FormField;
use Illuminate\Database\Eloquent\Model;

class DocumentFieldValue extends Model
{
    protected $fillable = [
        'document_id',
        'form_field_id',
        'value',
    ];

    /**
     * Une valeur est liée à un champ (form field).
     */
    public function formField()
    {
        return $this->belongsTo(FormField::class);
    }

    /**
     * Une valeur est liée à un document.
     */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
