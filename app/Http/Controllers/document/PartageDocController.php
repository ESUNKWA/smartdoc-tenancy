<?php

namespace App\Http\Controllers\document;

use App\Models\User;
use App\Models\Partage;
use App\Models\Document;
use App\Models\Conteneur;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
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
            $whereclause = $request->checkdoc == 'partager'? 'r_envoyer_par' : 'r_destinataire';
            $title = $request->checkdoc == 'partager' ? 'Liste des documents que j\'ai paratgés' : 'Liste des documents reçus';
            $documents = Partage::with([
                'document', 'emetteur_partage', 'destinateur_partage'
                ])->where($whereclause, Auth::user()->id)->get();

            return view('pages.documents.list-document-partager', ['documents' => $documents, 'title' => $title, 'whereclause' => $whereclause]);
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $destinataire = User::find($request->user);
        $emetteur = Auth::user()->name.' '.Auth::user()->firstname;
        $message = <<<EOT
        Bonjour ,

        Vous avez reçu un nouveau document intitulé **{$request->document_libelle}** dans votre espace GED pour action.

        📌 Détails :
        - Référence : {$request->document_libelle}
        - Type de document : {$request->document_type}
        - Envoyé par : {$emetteur}
        - Date de réception :

        ✅ Action requise : {$request->commentaire}

        ➡️ Vous pouvez y accéder directement via le lien ci-dessous :

        EOT;

        try {
            // Définir les règles de validation
            $rules = [
                'document_id' => 'required',
                'user' => 'required',
                'commentaire' => 'required',
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'document_id.required' => 'Le document est obligatoire.',
                'user.required' => 'Le destinataire est obligatoire',
                'commentaire.required' => 'Veuillez Saisir l\'action à faire par le destinataire'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $newPartage = Partage::create([
                'r_envoyer_par' => Auth::user()->id,
                'r_destinataire' => $request->user,
                'r_document' => $request->document_id,
                'r_commentaire' => $request->commentaire
            ]);

            


            $response = Http::post('https://sendmail.ekwatech.com/api/send-mail', [ // Remplace par l'URL de l'API réelle
                'recipients' => [$destinataire->email],
                'subject' => '🔔 Nouveau document à traiter dans votre espace GED',
                'body' => $message,
            ]);

            return back()->with("success", "Document partagé avec succès");

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id_document)
    {
        try {
            $document = Partage::with(['document', 'emetteur_partage', 'destinateur_partage'])->where('id', $id_document)->first();
            $conteneur = Conteneur::with(['document', 'emplacement_physqiue'])->where('id', $document->document->r_conteneur)->first();

            return view('pages.documents.traitement-document', [
                'document' => $document,
                'conteneur' => $conteneur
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
