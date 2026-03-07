<?php

namespace App\Models;

use App\Models\Document;
use App\Models\Dossier;
use App\Models\FormField;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TypeDocument extends Model
{
    protected $table = 't_type_documents';
     protected $fillable = ['r_libelle', 'r_description', 'r_duree_conservation', 'service_id'];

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

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    protected static function booted()
    {
        static::addGlobalScope('service', function (Builder $builder) {

        if (!auth()->check()) return;

            $user = auth()->user();

            // SuperAdmin voit tout
            if ($user->hasRole('SuperAdmin') || $user->hasRole('admin')) {
                return;
            }

            if (Auth::check()) {
                $builder->where('service_id', Auth::user()->service_id);
            }
        });
    }
}
