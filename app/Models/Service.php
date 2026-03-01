<?php

namespace App\Models;

use App\Models\Dossier;
use App\Models\TypeDocument;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['r_nom', 'r_description'];

    public function utilisateur()
    {
        return $this->hasOne(User::class);
    }

    public function dossiers()
    {
        return $this->hasMany(Dossier::class);
    }

    public function typeDocuments()
    {
        return $this->hasMany(TypeDocument::class, 'service_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'service_id');
    }


}
