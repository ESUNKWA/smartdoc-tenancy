<?php

namespace App\Http\Controllers\document;

use App\Http\Controllers\Controller;
use App\Models\Partage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ValidationDocController extends Controller
{
    public function validation(Request $request){

        try {

            $rules = [
                'statut' => 'required',
                'commentaire' => 'required|string',
                'signature' => 'required'
            ];

            $messages = [
                'statut.required' => 'Le champ statut est obligatoire.',
                'commentaire.required' => 'Le commentaire est obligatoire.',
                'signature.required' => 'Veuillez signer le document.'
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $partage = Partage::find(intval($request->id));

            // 📌 Traitement de la signature
            $image = $request->signature;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);

            $imageName = 'signature_'.time().'.png';

            Storage::disk('public')->put(
                'signatures/'.$imageName,
                base64_decode($image)
            );

            // 📌 Mise à jour
            $partage->update([
                'r_status' => $request->statut,
                'r_commentaire_destinataire' => $request->commentaire,
                'r_signature' => 'signatures/'.$imageName,
                'r_date_signature' => now()
            ]);

            return back()->with("success", "Document validé et signé avec succès");

        } catch (\Throwable $e) {

            Log::error($e->getMessage());

            return back()->withErrors([
                'error' => 'Une erreur est survenue lors de la validation'
            ]);
        }
    }
}
