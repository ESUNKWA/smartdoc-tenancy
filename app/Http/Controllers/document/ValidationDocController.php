<?php

namespace App\Http\Controllers\document;

use App\Http\Controllers\Controller;
use App\Models\Partage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ValidationDocController extends Controller
{
    public function validation(Request $request){
        try {

            // Définir les règles de validation
            $rules = [
                'statut' => 'required',
                'commentaire' => 'required|string',
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'statut.required' => 'Le champ statut est obligatoire.',
                'commentaire.required' => 'Le commentaire est obligatoire.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $partage = Partage::find(intval($request->id));
            
            $partage->update([
                'r_status' => $request->statut,
                'r_commentaire_destinataire' => $request->commentaire
            ]);

            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }
}
