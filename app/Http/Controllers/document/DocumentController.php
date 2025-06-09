<?php

namespace App\Http\Controllers\document;

use App\Models\Document;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\configuration\DossierController;
use App\Http\Controllers\configuration\DroitAccesController;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NumDocController;
use App\Models\User;
use App\Models\DroitAcces;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\configuration\SousDossierController;
use App\Http\Controllers\users\usersController;
use App\Http\Controllers\configuration\EmplacementPhysiqueController;
use App\Models\Conteneur;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $dossiers = (new DossierController)->list();
            return view('pages.documents.document', ['dossiers' => $dossiers, 'documents' => null, 'selectedDossier' => null]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list_docs_by_dossier(Request $request)
    {
        try {

            if ($request->dossier == "0" || $request->sousdossiers == "0") {
                return redirect()->back()
                        ->withErrors("Veuillez selectionner le dossier et le sous-dossier") // Retourne les erreurs
                        ->withInput();
            }

            //$id_dossier = intval($request->dossier);
            $id_dossier =  isset(json_decode($request->dossier)->id)? json_decode($request->dossier)->id : $request->dossier;
            $dossiers = (new DossierController)->list();
            $sous_dossiers = (new SousDossierController)->list($id_dossier, $request->sousdossiers);


            /* $documents = Document::select('id','r_nom_fichier', 'r_dossier', 'r_sous_dossier')
            ->where('r_dossier', $id_dossier)
            ->orWhere('r_utilisateur', Auth::user()->id)
            ->orWhere('r_accessibilite', 'public')
            ->get(); */

            $documents = Document::select('id','r_nom_fichier', 'r_dossier', 'r_sous_dossier')
            ->where('r_dossier', $id_dossier)
            //->orWhere('r_utilisateur', Auth::user()->id)
            ->get();


            return view('pages.documents.document', [
                'documents' => $documents,
                'dossiers' => $dossiers,
                'sous_dossiers' => $sous_dossiers,
                'current_file' => null,
                'curent_file_acces' => null,
                'user' => null,
                'selectedDossier' => $id_dossier

            ]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list_docs_by_dossier2($id_dossier, $id_sous_dossier, $id_document)
    {
        try {

            $tab = [];

            $id_dossier = intval($id_dossier);

            $users = (new usersController)->list(Auth::user()->id);

            $dossiers   = (new DossierController)->list();
            $sous_dossiers = (new SousDossierController)->list($id_dossier, $id_sous_dossier);

            //$documents  = Document::where('r_dossier', $id_dossier)->where('r_utilisateur', Auth::user()->id)->get();
            $documents  = Document::where('r_dossier', $id_dossier)->get();

            $tab = [
                'documents' => $documents,
                'dossiers' => $dossiers,
                'sous_dossiers' => $sous_dossiers,
                'selectedDossier' => $id_dossier,
            ];



            if(  count($documents) !== 0 ){
                $filteredElement = $documents->firstWhere('id', $id_document);
                $user = User::find($filteredElement->r_utilisateur);

                $conteneur = Conteneur::with(['document', 'emplacement_physqiue'])->where('id', $filteredElement->r_conteneur)->first();

                //Récupération des droits d'accès du fichier courant
                $curent_file_acces = explode(',', $filteredElement->r_droit_acces);
                // Nettoyer les ID dans $curent_file_acces
                $curent_file_acces = array_map('trim', $curent_file_acces);

                $droits = DroitAcces::select('id', 'r_type_droit as droit', 'r_color')->get();
                $droits = $droits->toArray();

                // Parcourir le tableau des droits pour ajouter une clé `match`
                $droits = array_map(function ($droits) use ($curent_file_acces) {
                    $droits['authorize'] = in_array($droits['id'], $curent_file_acces) ? true : false;
                    return $droits;
                }, $droits);

                $tab['curent_file_acces'] = $droits;
                $tab['user_create_file'] = $user;
                $tab['users'] = $users;
                $tab['current_file'] = $filteredElement;
                $tab['conteneur'] = $conteneur;
            }

            return view('pages.documents.document', $tab);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {

            $dossiers = ( new DossierController )->list();
            $droits   = ( new DroitAccesController )->list();
            $emplacements = (new EmplacementPhysiqueController)->list();
            return view('pages.documents.add-document', [
                'dossiers' => $dossiers,
                'droits' => $droits,
                'emplacements' => $emplacements,

            ]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            dd($e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Définir les règles de validation
            $rules = [
                'libelle' => 'required|string|max:255',
                'dossier' => 'required',
                'fichier' => 'required',
                'emplacement' => 'required',
                'conteneur' => 'required',
                //'droit-acces' => 'required'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'libelle.required' => 'Le champ libellé est obligatoire.',
                'libelle.max' => 'Le libellé doit avoit 255 carractères maximum.',
                'dossier.required' => 'Veuillez selectionner le dossier de stockage',
                'fichier.required' => 'Veuillez selectionner le document à archiver',
                'emplacement.required' => 'Veuillez selectionner l\'emplacement physique',
                'conteneur.required' => 'Veuillez selectionner le conteneur du document',
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $folder = json_decode($request->dossier)->id;
            $checkboxValues = $request->input('droit_acces', []);

            // Stockage du fichier
            if ($request->hasFile('fichier')) {
                $file = $request->file('fichier');
                $fileName = $file->getClientOriginalName(); // Nom original
                $filePath = $file->store('uploads/'.$folder.'/'.$request->sousdossiers, 'public');
                //$path = $request->file('fichier')->store('uploads/'.$request->dossier); // Sauvegarde dans storage/app/uploads
            }

            $doc = new NumDocController;
            $seqence = $doc->generate_sequence_doc(intval($request->dossier));
            $numero = $doc->generate_num_doc(intval(json_decode($request->dossier)->id)).'-'.$seqence;

            $user = Document::create([
                'r_libelle' => $request->libelle,
                'r_chemin' => $filePath,
                'r_version' => $seqence,
                'r_dossier' => json_decode($request->dossier)->id,
                'r_sous_dossier' => $request->sousdossiers,
                'r_num_doc' => $numero,
                'r_description' => $request->description,
                'r_droit_acces' => implode(",",$checkboxValues),
                'r_nom_fichier' => $fileName,
                'r_accessibilite' => $request->accessibilite,
                'r_utilisateur' => Auth::user()->id,
                'r_emplacement' => json_decode($request->emplacement)->id,
                'r_conteneur' => $request->conteneur,
            ]);

            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
            throw $e->getMessage();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        try {

            $dossiers = ( new DossierController )->list();
            $droits   = ( new DroitAccesController )->list();
            $emplacements = (new EmplacementPhysiqueController)->list();
            $curent_droit = explode(',', trim($document->r_droit_acces));

            return view('pages.documents.update-document', [
                'dossiers' => $dossiers,
                'droits' => $droits,
                'emplacements' => $emplacements,
                'document' => $document,
                'curent_droit' => $curent_droit,
            ]);

        } catch (\Throwable $e) {
            throw $e->getMessage();
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $document)
    {
        try {

            // Définir les règles de validation
            $rules = [
                'libelle' => 'required|string|max:255',
                'dossier' => 'required',
                'fichier' => 'required',
                'emplacement' => 'required',
                'conteneur' => 'required',
                //'droit-acces' => 'required'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'libelle.required' => 'Le champ libellé est obligatoire.',
                'libelle.max' => 'Le libellé doit avoit 255 carractères maximum.',
                'dossier.required' => 'Veuillez selectionner le dossier de stockage',
                'fichier.required' => 'Veuillez selectionner le document à archiver',
                'emplacement.required' => 'Veuillez selectionner l\'emplacement physique',
                'conteneur.required' => 'Veuillez selectionner le conteneur du document',
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $folder = json_decode($request->dossier)->id;
            $checkboxValues = $request->input('droit_acces', []);

            // Stockage du fichier
            if ($request->hasFile('fichier')) {
                $file = $request->file('fichier');
                $fileName = $file->getClientOriginalName(); // Nom original
                $filePath = $file->store('uploads/'.$folder.'/'.$request->sousdossiers, 'public');
                //$path = $request->file('fichier')->store('uploads/'.$request->dossier); // Sauvegarde dans storage/app/uploads
            }

            $doc = new NumDocController;
            $seqence = $doc->generate_sequence_doc(intval($request->dossier));
            $numero = $doc->generate_num_doc(intval(json_decode($request->dossier)->id)).'-'.$seqence;

            $upd_doc = Document::find($document);
            $upd_doc->update([
                'r_libelle' => $request->libelle,
                'r_chemin' => $filePath,
                'r_version' => $seqence,
                'r_dossier' => json_decode($request->dossier)->id,
                'r_sous_dossier' => $request->sousdossiers,
                'r_num_doc' => $numero,
                'r_description' => $request->description,
                'r_droit_acces' => implode(",",$checkboxValues),
                'r_nom_fichier' => $fileName,
                'r_accessibilite' => $request->accessibilite,
                'r_utilisateur' => Auth::user()->id,
                'r_emplacement' => json_decode($request->emplacement)->id,
                'r_conteneur' => $request->conteneur,
            ]);

            return redirect()->to('/document');

        } catch (\Throwable $e) {
            throw $e->getMessage();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        try {

            $upddoc = Document::findOrFail($document->id);
            $upddoc->update(['r_status' => 'deleted']);

            $params = new Request([
                'dossier' => $document->r_dossier,
                'sousdossiers' => $document->r_sous_dossier,
            ]);
            $doc = Document::findOrFail($document->id);
            $doc->delete(); // soft delete : la ligne reste en base avec deleted_at non nul
            return $params;

        } catch (\Throwable $e) {
            return $e->getMessage();
        }

    }

    public function archive(Document $document){
        try {
            $upddoc = Document::findOrFail($document->id);
            $upddoc->update(['r_status' => 'archive']);
        } catch (\Throwable $e) {
            Log::info($e->getMessage());
        }
    }
}
