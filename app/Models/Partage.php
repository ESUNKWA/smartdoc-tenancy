<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partage extends Model
{
    protected $table = 't_partages';
    protected $fillable = [
        'r_envoyer_par', 'r_destinataire', 'r_document', 'r_commentaire', 
        'r_commentaire_destinataire', 'r_status', 'r_signature', 'r_date_signature'
    ];

    // Déclare une relation "belongsTo" avec le parent
    public function document()
    {
        return $this->belongsTo(Document::class, 'r_document', 'id');
    }

    public function emetteur_partage()
    {
        return $this->belongsTo(User::class, 'r_envoyer_par', 'id');
    }

    public function destinateur_partage()
    {
        return $this->belongsTo(User::class, 'r_destinataire', 'id');
    }

    
}
