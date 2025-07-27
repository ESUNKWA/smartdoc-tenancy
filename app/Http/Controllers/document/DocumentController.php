<?php

namespace App\Http\Controllers\document;

use App\Models\User;
use App\Models\Dossier;
use App\Models\Service;
use App\Models\Document;
use App\Models\Conteneur;
use App\Models\FormField;
use App\Models\DroitAcces;
use App\Models\TypeDocument;
use Illuminate\Http\Request;
use App\Models\DocumentFieldValue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\NumDocController;
use App\Http\Controllers\users\usersController;
use App\Http\Controllers\configuration\DossierController;
use App\Http\Controllers\configuration\DroitAccesController;
use App\Http\Controllers\configuration\SousDossierController;
use App\Http\Controllers\configuration\EmplacementPhysiqueController;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
          
            $dossiers = (new DossierController)->list2(Auth::user()->service_id, null,null);
            $allDossiers = (new DossierController)->list();
            $services = Service::all();
            
            return view('pages.documents.document', [
                'dossiers' => $dossiers, 
                'allDossiers' => $allDossiers, 
                'documents' => null, 
                'selectedDossier' => null,
                'services' => $services
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list_docs_by_dossier(Request $request)
    {
        try {

            /* if ($request->dossier == "0") {
                return redirect()->back()
                        ->withErrors("Veuillez selectionner le dossier et le sous-dossier") // Retourne les erreurs
                        ->withInput();
            } */

            //$id_dossier = intval($request->dossier);
            $id_dossier =  isset(json_decode($request->dossier)->id)? json_decode($request->dossier)->id : $request->dossier;
            $allDossiers = (new DossierController)->list();
            $dossiersByService = (new DossierController)->list2($request->service_id,$id_dossier,2);
            
            $documents = Document::select('id','r_nom_fichier', 'r_dossier', 'r_sous_dossier')
            ->where('r_dossier', $id_dossier)
            //->orWhere('r_utilisateur', Auth::user()->id)
            ->get();

            $services = Service::all();

            return view('pages.documents.document', [
                'documents' => $documents,
                'dossiers' => $dossiersByService,
                'allDossiers' => $allDossiers,
                'current_file' => null,
                'curent_file_acces' => null,
                'user' => null,
                'selectedDossier' => $id_dossier,
                'services' => $services

            ]);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list_docs_by_dossier2($id_dossier, $id_sousdossier, $id_document)
    {
        try {

            //dd($id_dossier, $id_sousdossier, $id_document);
            $tab = [];
            $id_dossier = intval($id_dossier);
            
            $users = (new usersController)->list(Auth::user()->id);
            
            $dossiersByService = (new DossierController)->list2(Auth::user()->service_id, $id_dossier,$id_sousdossier);
            $allDossiers = (new DossierController)->list();
            
            //$documents  = Document::where('r_dossier', isset($id_sousdossier)? $id_sousdossier : $id_dossier)->get();
            $documents  = Document::with('documentType')->where('r_dossier', isset($id_sousdossier)? $id_sousdossier : $id_dossier)->get();
           
            $tab = [
                'documents' => $documents,
                'dossiers' => $dossiersByService,
                'allDossiers' => $allDossiers,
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

                $services = Service::all();
                
                $tab['curent_file_acces'] = $droits;
                $tab['user_create_file'] = $user;
                $tab['users'] = $users;
                $tab['current_file'] = $filteredElement;
                $tab['conteneur'] = $conteneur;
                $tab['services'] = $services;
            }

            return view('pages.documents.document', $tab);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create_step1(Request $request)
    {
        try {

           $uri = Route::current()->uri();

            $dossiers = ( new DossierController )->list();

            return view('pages.documents.add-document-step-1', compact('dossiers'));

        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            dd($e->getMessage());
        }
    }

    public function create(Request $request, Dossier $dossier)
    {
        try {

            $current_dossier = Dossier::with('parents')->find($dossier->id);
            $type_doc = TypeDocument::where('r_libelle', $current_dossier->r_nom)->first();
            
            //$types = TypeDocument::all();
            $fields = null;
            $type_id = $request->type_id;

            $fields = FormField::where('type_document_id', $type_doc->id)->get();

            //return view('pages.documents.create', compact('types', 'fields'));
         
            $dossiers = ( new DossierController )->list();
            $droits   = ( new DroitAccesController )->list();
            $emplacements = (new EmplacementPhysiqueController)->list();
           
            return   view('pages.documents.add-document', compact('fields','dossiers', 'droits', 'emplacements', 'type_id', 'current_dossier'));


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

            DB::beginTransaction();

            // Définir les règles de validation
            $rules = [
                'libelle' => 'required|string|max:255',
                'fichiers.*' => 'required|mimes:pdf|max:5120',
                'emplacement' => 'required',
                'conteneur' => 'required',
                //'droit-acces' => 'required'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'libelle.required' => 'Le champ libellé est obligatoire.',
                'libelle.max' => 'Le libellé doit avoit 255 carractères maximum.',
                'fichiers.required' => 'Veuillez selectionner le document à archiver',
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

            $folder = json_decode($request->dossier);

            
            $folder_id = $folder->id;
            
            $storage_dir = $folder->parents == null? $folder_id : $folder->parents->id.'/'. $folder_id;

            //$folder_name = json_decode($request->dossier)->r_nom;
            $checkboxValues = $request->input('droit_acces', []);

            // Stockage du fichier
            /* if ($request->hasFile('fichier')) {
                $file = $request->file('fichier');
                $fileName = $file->getClientOriginalName(); // Nom original
                //$filePath = $file->store('uploads/'.$folder.'/'.$request->sousdossiers, 'public');
                $filePath = $file->store('uploads/'.$storage_dir, 'public');
                //$path = $request->file('fichier')->store('uploads/'.$request->dossier); // Sauvegarde dans storage/app/uploads
            } */

            if ($request->hasFile('fichiers')) {
                foreach ($request->file('fichiers') as $file) {
                    if ($file->isValid()) {
                        $fileName = $file->getClientOriginalName();
                        $filePath = $file->store('uploads/'.$storage_dir, 'public');
                       
                        $doc = new NumDocController;
                        $seqence = $doc->generate_sequence_doc(intval($folder_id));
                        $numero = $doc->generate_num_doc($folder_id).'-'.$seqence;

                        $document = Document::create([
                            'document_type_id' => intval($request->type_id),
                            'r_libelle' => $request->libelle,
                            'r_chemin' => $filePath,
                            'r_version' => $seqence,
                            'r_dossier' =>   $folder_id,
                            'r_num_doc' => intval($numero) + 1,
                            'r_description' => $request->description,
                            'r_droit_acces' => implode(",",$checkboxValues),
                            'r_nom_fichier' => $fileName,
                            'r_accessibilite' => $request->accessibilite,
                            'r_utilisateur' => Auth::user()->id,
                            'r_emplacement' => json_decode($request->emplacement)->id,
                            'r_conteneur' => $request->conteneur,
                        ]);
                    }
                }
            }

            
            /* $doc = new NumDocController;
            $seqence = $doc->generate_sequence_doc(intval($folder_id));
            $numero = $doc->generate_num_doc($folder_id).'-'.$seqence;

            $document = Document::create([
                'document_type_id' => intval($request->type_id),
                'r_libelle' => $request->libelle,
                'r_chemin' => $filePath,
                'r_version' => $seqence,
                'r_dossier' =>   $folder_id,
                'r_num_doc' => $numero,
                'r_description' => $request->description,
                'r_droit_acces' => implode(",",$checkboxValues),
                'r_nom_fichier' => $fileName,
                'r_accessibilite' => $request->accessibilite,
                'r_utilisateur' => Auth::user()->id,
                'r_emplacement' => json_decode($request->emplacement)->id,
                'r_conteneur' => $request->conteneur,
            ]);

            if($request->fields) {

                foreach ($request->fields as $field_id => $value) {
                        DocumentFieldValue::create([
                            'document_id' => $document->id,
                            'form_field_id' => $field_id,
                            'value' => $value,
                        ]);
                }
            } */
            

            DB::select("
            UPDATE t_documents SET search_vector = 
            setweight(to_tsvector('french', coalesce(r_libelle, '')), 'A') ||
            setweight(to_tsvector('french', coalesce(r_nom_fichier, '')), 'B') ||
            setweight(to_tsvector('french', coalesce(date_conservation_fin::text, '')), 'B') ||
            setweight(to_tsvector('french', coalesce(r_description, '')), 'B');");

            DB::commit();

            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
            DB::rollback();
            dd($e->getMessage());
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
