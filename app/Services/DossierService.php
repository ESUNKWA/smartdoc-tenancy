<?php

namespace App\Services;

use App\Models\Dossier;
use Illuminate\Support\Facades\Auth;

class DossierService
{
    public function store($request, $document)
    {
        return Dossier::create([
            'r_nom' => $request->r_libelle,
            'parent_id' => $request->parent_id ?? null,
            'type_document_id' => $document,
            'service_id' => Auth::user()->service_id
        ]);
    }

    public function update($request, $idTypeDocument)
    {
        $dossier = Dossier::where('type_document_id', $idTypeDocument)->first();

        $dossier->update([
            'r_nom'     => $request->r_libelle,
            //'type_document_id' => $request->parent_id ?? null,
            //'parent_id' => $request->parent_id ?? null,
        ]);

        return $dossier;
    }
}