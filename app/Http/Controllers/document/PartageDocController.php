<?php

namespace App\Http\Controllers\document;

use App\Http\Controllers\Controller;
use App\Models\Conteneur;
use App\Models\Document;
use App\Models\Partage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PartageDocController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('pages.documents.list-document-partager');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function documentPartages(Request $request)
    {
        try {
            $whereclause = $request->checkdoc == 'partager' ? 'r_envoyer_par' : 'r_destinataire';
            $title = $request->checkdoc == 'partager' ? 'Documents partagés par moi' : 'Documents partagés avec moi';
            $documents = Document::with([
                'partage.emetteur_partage',
                'partage.destinateur_partage',
                'files',
            ])
            ->whereHas('partage', fn($q) => $q->where($whereclause, auth()->id()))
            ->get();
           
            return view('pages.documents.list-document-partager', ['documents' => $documents, 'title' => $title, 'whereclause' => $whereclause]);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

   

    public function store(Request $request)
    {
        try {
            // 1️⃣ Validation des champs
            $rules = [
                'document_id' => 'required',
                'user' => 'required|array|min:1',
                'commentaire' => 'required|string|max:500',
            ];

            $messages = [
                'document_id.required' => 'Le document est obligatoire.',
                'user.required' => 'Veuillez sélectionner au moins un destinataire.',
                'commentaire.required' => 'Veuillez saisir l\'action à faire par le destinataire.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $emetteur = Auth::user()->name.' '.Auth::user()->firstname;
            $partagesCrees = 0; // compteur des partages créés
            $partagesExistants = []; // destinataires déjà partagés

            // 2️⃣ Parcourir tous les destinataires
            foreach ($request->user as $userId) {
                $destinataire = User::find($userId);
                if (!$destinataire) continue;

                // 3️⃣ Vérifier si le document a déjà été partagé avec cette personne
                $exists = Partage::where('r_document', $request->document_id)
                    ->where('r_destinataire', $destinataire->id)
                    ->exists();

                if ($exists) {
                    $partagesExistants[] = $destinataire->name . ' ' . $destinataire->firstname;
                    continue; // passer au destinataire suivant
                }

                // 4️⃣ Créer le partage en base
                Partage::create([
                    'r_envoyer_par' => Auth::id(),
                    'r_destinataire' => $destinataire->id,
                    'r_document' => $request->document_id,
                    'r_commentaire' => $request->commentaire
                ]);

                $partagesCrees++;
            }

            // 5️⃣ Préparer le message de retour
            $message = "{$partagesCrees} partage(s) créé(s) avec succès.";
            if (count($partagesExistants) > 0) {
                $message .= " Document déjà partagé avec : " . implode(', ', $partagesExistants);
            }

            return back()->with("success", $message);

        } catch (\Throwable $e) {
            Log::error($e->getMessage());
            return back()->withErrors(['error' => 'Une erreur est survenue lors du partage du document.']);
        }
    }

    public function store2(Request $request)
    {
        try {
            // 1️⃣ Validation des champs
            $rules = [
                'document_id' => 'required',
                'user' => 'required|array|min:1',
                'commentaire' => 'required|string|max:500',
            ];

            $messages = [
                'document_id.required' => 'Le document est obligatoire.',
                'user.required' => 'Veuillez sélectionner au moins un destinataire.',
                'commentaire.required' => 'Veuillez saisir l\'action à faire par le destinataire.',
            ];

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $emetteur = Auth::user()->name.' '.Auth::user()->firstname;

            // 2️⃣ Parcourir tous les destinataires
            foreach ($request->user as $userId) {
                $destinataire = User::find($userId);
                if(!$destinataire) continue;

                // 3️⃣ Créer le partage en base
                Partage::create([
                    'r_envoyer_par' => Auth::id(),
                    'r_destinataire' => $destinataire->id,
                    'r_document' => $request->document_id,
                    'r_commentaire' => $request->commentaire
                ]);

                // 4️⃣ Préparer le message
                $message = <<<EOT
                Bonjour {$destinataire->name},

                Vous avez reçu un nouveau document intitulé **{$request->document_libelle}** dans votre espace GED.

                📌 Détails :
                - Référence : {$request->document_libelle}
                - Type de document : {$request->document_type}
                - Envoyé par : {$emetteur}
                - Date de réception : {date('d/m/Y H:i')}

                ✅ Action requise : {$request->commentaire}

                ➡️ Accéder au document : [Lien vers le document]
                EOT;

                // 5️⃣ Envoyer la notification (exemple via HTTP API)
                Http::post('https://sendmail.ekwatech.com/api/send-mail', [ // Remplace 'url' par ton endpoint réel
                    'recipients' => [$destinataire->email],
                    'subject' => '🔔 Nouveau document à traiter dans votre GED',
                    'body' => $message,
                ]);
            }

            return back()->with("success", "Document partagé avec succès");

        } catch (\Throwable $e) {
            Log::error($e->getMessage());
            return back()->withErrors(['error' => 'Une erreur est survenue lors du partage du document.']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id_document)
    {
        try {
            $document = Document::with([
                'partage.emetteur_partage',
                'partage.destinateur_partage',
                'files',
                'conteneur',
                'emplacement',
            ])->where('id', $id_document)->first();
            // $conteneur = Conteneur::with(['document', 'emplacement_physqiue'])->where('id', $document->document->r_conteneur)->first();
            
            return view('pages.documents.traitement-document', [
                'document' => $document
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partage $partage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partage $partage)
    {
        //
    }
}
