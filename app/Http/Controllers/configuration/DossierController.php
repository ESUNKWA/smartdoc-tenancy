<?php

namespace App\Http\Controllers\configuration;

use App\Http\Controllers\Controller;
use App\Http\Controllers\users\usersController;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\FormField;
use App\Models\Service;
use App\Models\TypeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DossierController extends Controller
{

    public function tree()
    {
        $dossiers = Dossier::whereNull('parent')
        ->where('service_id', Auth::user()->service_id)
        ->with(['documents', 'childrenRecursive'])
        ->get();

        $documentNotAffetedFolder = Document::whereNull('r_dossier')->with(['files','documentType.formFields.fieldValues'])->get();
        //dd($documentNotAffetedFolder);
        
        return view('pages.configuration.dossier.tree', compact('dossiers', 'documentNotAffetedFolder'));
    }

   public function removeDocuments(Request $request)
    {

        $ids = explode(',', $request->docs_ids);

        // Mettre le dossier à null
        Document::whereIn('id', $ids)->update(['r_dossier' => null]);

        return redirect()->back()->with('success', 'Documents retirés du dossier avec succès !');
    }

// Affiche les dossiers racine
    public function index()
    {
        $dossiers = Dossier::whereNull('parent')->where('service_id', Auth::user()->service_id)->get();
        return view('pages.configuration.dossier.dossier', compact('dossiers'));
    }

    // Page formulaire création
    public function create(Dossier $parent = null)
    {
        return view('pages.configuration.dossier.create', compact('parent'));
    }


    // Sauvegarde nouveau dossier
    public function store(Request $request)
    {
        $rules = [
            'r_nom' => 'required|string|max:255|unique:t_dossiers',
            'parent' => 'nullable|exists:t_dossiers,id'
        ];

        // Personnaliser les messages d'erreurs (optionnel)
        $messages = [
            'r_nom.required' => 'Le champ nom est obligatoire.',
            'r_nom.unique' => 'Ce nom de dossier existe déjà.'
        ];

        // Créer une instance de Validator
        $validator = Validator::make($request->all(), $rules, $messages);

        // Vérifier si la validation échoue
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator) // Retourne les erreurs
                ->withInput(); // Garde les anciennes valeurs
        }
        
        Dossier::create([
            'r_nom' => $request->r_nom,
            'parent' => $request->parent_id,
            'service_id' => Auth::user()->service_id
        ]);

        return redirect()->route($request->parent_id ? 'folders.show' : 'folders.list', $request->parent_id)
                        ->with('success', 'Dossier créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dossier $folder)
    {
       
        $current_dossier = Dossier::with('parents')->find($folder->id);
        $type_doc = TypeDocument::where('r_libelle', $current_dossier->r_nom)->with(['formFields'])->first();
        
        // 🔥 IMPORTANT : charger les champs dynamiques
        if (isset($type_doc->formFields)) {
           $fields = $type_doc->formFields;
        }
        

        $dossiers = $folder->children;
        $documents = $folder->documents()->with([
            'files', 
            'user', 
            'dossier.service', 
            'documentType.formFields', 
            'fieldValues',
            'emplacement',
            'conteneur'
            ])->get();

        $emplacements = (new EmplacementPhysiqueController)->list();
        $users = (new usersController)->list(Auth::user()->id);

        return view('pages.configuration.dossier.dossier', [
            'dossiers' => $dossiers,
            'documents' => $documents,
            'parent' => $folder,
            'emplacements' => $emplacements,
            //'fields' => isset($fields) ? $fields : null,
            'type_id' => isset($type_doc) ? $type_doc->id : null,
            'users' => $users
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit2(Dossier $id)
    {
        try {
            $dossiers = Dossier::all();
            $services = Service::all();
            return view('pages.configuration.dossier.form-dossier', [
                'dossier' => $id, 
                'folders' => $dossiers, 
                'services' => $services,
                'title' => 'Modification du dossier '.$id->r_nom,
            ]);
        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    // Page formulaire modification
    public function edit(Dossier $folder)
    {
        return view('pages.configuration.dossier.edit', compact('folder'));
    }

 
    // Sauvegarde modification
    public function update(Request $request, Dossier $folder)
    {
        

        $request->validate([
            'r_nom' => 'required|string|max:255',
        ]);
       
        $folder->update([
            'r_nom' => $request->r_nom,
            'service_id' => Auth::user()->service_id
        ]);

        // Redirection vers le parent ou la racine
        return redirect()->route($folder->parent ? 'folders.show' : 'folders.list', $folder->parent)
                        ->with('success', 'Dossier modifié avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dossier $dossier)
    {
        //
    }
}
