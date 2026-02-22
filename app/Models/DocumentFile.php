<?php

namespace App\Models;

use App\Models\Document;
use Illuminate\Database\Eloquent\Model;

class DocumentFile extends Model
{
    protected $fillable = [
        'document_id',
        'r_nom_fichier',
        'r_chemin',
        'r_version'
    ];

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
