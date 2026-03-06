<?php

namespace App\Http\Controllers\document;

use App\Http\Controllers\configuration\DossierController;
use App\Http\Controllers\configuration\EmplacementPhysiqueController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\NumDocController;
use App\Http\Controllers\TypeDocumentController;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\Service;
use App\Services\TypeDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DocumentController extends Controller
{

 // DocumentController.php
    public function assignToFolder(Request $request)
    {
        $request->validate([
            'documents' => 'required|array',
            'folder_id' => 'required|exists:t_dossiers,id',
        ]);

        $folderId = $request->folder_id;
        foreach($request->documents as $docId) {
            $document = Document::find($docId);
            if($document) {
                $document->r_dossier = $folderId;
                $document->save();
            }
        }

        return redirect()->back()
                 ->with('success', 'Document ajouté avec succès !')
                 ->with('current_folder_id', $request->dossier); // mémoriser le dossier
    }
    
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


    public function create(Dossier $dossier)
    {
        try {
            
            $emplacements = (new EmplacementPhysiqueController)->list();
            $typedocuments = (new TypeDocumentController)->getAll();
           
            return   view('pages.documents.create', compact('emplacements', 'typedocuments'));

        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            dd($e->getMessage());
        }
    }

    public function store(Request $request, TypeDocumentService $typeDocumentService)
    {   
        $type_doc = $typeDocumentService->findOne($request->type_document);

        $request->validate(
        [
            'type_document' => 'required|string',
            'libelle' => 'required|string|max:255',
            'fichiers.*' => 'required|mimes:pdf|max:5120',
            'type_archivage' => 'required|in:courante,definitive',
            'emplacement' => 'required_if:type_archivage,definitive',
            'conteneur' => 'required_if:type_archivage,definitive',
        ],

        [
            'type_document.required' => 'Veuillez sélectionner un type de document.',
            'libelle.required' => 'Le libellé du document est obligatoire.',
            'libelle.max' => 'Le libellé ne doit pas dépasser 255 caractères.',

            'fichiers.*.required' => 'Veuillez ajouter un fichier.',
            'fichiers.*.mimes' => 'Le fichier doit être au format PDF.',
            'fichiers.*.max' => 'Le fichier ne doit pas dépasser 5 Mo.',

            'type_archivage.required' => 'Veuillez choisir un type d\'archivage.',
            'type_archivage.in' => 'Le type d\'archivage sélectionné est invalide.',

            'emplacement.required_if' => 'Veuillez sélectionner un rayon pour l\'archivage définitif.',
            'conteneur.required_if' => 'Veuillez sélectionner une boîte d\'archive pour l\'archivage définitif.',
        ],

        [
            'type_document' => 'type de document',
            'libelle' => 'libellé',
            'fichiers' => 'fichier',
            'type_archivage' => 'type d\'archivage',
            'emplacement' => 'rayon',
            'conteneur' => 'boîte d\'archive'
        ]
        );

        // ✅ 1️⃣ Création du document (UNE SEULE FOIS)
        $document = Document::create([
            'r_num_doc'       => $request->code,
            'r_libelle'       => $request->libelle,
            'r_dossier'       => $request->dossier ?? null,
            'r_description'   => $request->description,
            'r_accessibilite' => $request->accessibilite,
            'r_utilisateur'   => Auth::id(),
            'visibility' => $request->visibility,
            'r_type_archivage' => $request->type_archivage ?? null,
            'r_emplacement'   => json_decode($request->emplacement)->id ?? null,
            'r_conteneur'     => $request->conteneur,
            'date_conservation_fin'     => now()->addYears(5),
            'document_type_id'=> $request->type_document ?? null,
            'service_id' => Auth::user()->service_id
        ]);

        // ✅ 2️⃣ Enregistrer les fichiers dans document_files
        if ($request->hasFile('fichiers')) {

            $version = 1;

            foreach ($request->file('fichiers') as $file) {

                if ($file->isValid()) {

                    $fileName = $file->getClientOriginalName();
                    $filePath = $file->store('documents', 'public');

                    $document->files()->create([
                        'r_nom_fichier' => $fileName,
                        'r_chemin'      => $filePath,
                        'r_version'     => $version++
                    ]);
                }
            }
        }

        // ✅ 3️⃣ Enregistrer champs dynamiques
        if ($request->has('fields')) {

            foreach ($request->fields as $fieldId => $value) {

                $document->fields()->attach($fieldId, [
                    'value' => $value
                ]);
            }
        }

        return redirect()->back()
                        ->with('success', 'Document ajouté avec succès !');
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

            $emplacements = (new EmplacementPhysiqueController)->list();
            $typedocuments = (new TypeDocumentController)->getAll();

            $document->load([
                'dossier.service',
                'user',
                'files',
                'fieldValues',
                'documentType.formFields'
            ]);

            return view('pages.documents.edit', compact('document', 'typedocuments', 'emplacements'));

            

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
                'visibility' => $request->visibility,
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
