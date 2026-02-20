<?php

namespace App\Http\Controllers\configuration;

use App\Models\Dossier;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DossierController extends Controller
{


// Affiche les dossiers racine
    public function index2()
    {
        $dossiers = Dossier::whereNull('parent')->get();
       
        return view('pages.configuration.dossier.dossier', compact('dossiers'));
    }

    // Affiche les sous-dossiers d’un dossier
    public function show2(Dossier $folder)
    {
        $dossiers = $folder->children;
    
        return view('pages.configuration.dossier.dossier', [
            'dossiers' => $dossiers,
            'parent' => $folder
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

            $folders = Dossier::with('children')
            ->where('parent', null)
            ->where('service_id', Auth::user()->service_id)
            ->get();
     
            return view('pages.configuration.dossier.dossier', ['dossiers' => $folders]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list()
    {
        try {

            $where = [];
            $where['service_id'] = Auth::user()->service_id;

           $dossiers = Dossier::whereNull('parent')
                ->with(['childrenRecursive', 'childrenRecursive.documents'])
                //->where($where)
                ->get();
           
            // Ensuite, tu peux faire ça pour chaque dossier racine
            foreach ($dossiers as $dossier) {
                $dossier->all_docs = $dossier->allDocuments(); // documents + ceux des sous-dossiers
            }
            return $dossiers;

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list2($id_service, $id_dossier, $id_sous_dossier)
    {
        try {

            $where = [];
            $where['service_id'] = $id_service;

            if(isset($id_dossier) && $id_dossier !== '0'){
                $where['id'] = $id_dossier;
            }

           $dossiers = Dossier::whereNull('parent')
                ->with(['childrenRecursive', 'childrenRecursive.documents'])
                ->where($where)
                ->get();
           
            // Ensuite, tu peux faire ça pour chaque dossier racine
            foreach ($dossiers as $dossier) {
                $dossier->all_docs = ($dossier->est_archive) == false? $dossier->allDocuments(): null;
            }
            return $dossiers;

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create2()
    {
        try {
            $dossiers = Dossier::all();
            $services = Service::all();
            return view('pages.configuration.dossier.form-dossier', [
                'dossier' => null, 
                'folders' => $dossiers, 
                'services' => $services,
                'title' => 'Saisir un nouveau dossier '
            ]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            return $e->getMessage();
        }
    }

    // Page formulaire création
    public function create(Dossier $parent = null)
    {
        return view('pages.configuration.dossier.create', compact('parent'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store2(Request $request)
    {
        try {

            Log::info($request->all());

            /* // Définir les règles de validation
            $rules = [
                'r_libelle' => 'required|string|max:255|unique:t_dossiers',
                'parent' => 'nullable|exists:t_dossiers,id'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'nom.required' => 'Le champ nom est obligatoire.',
                'nom.unique' => 'Ce nom de dossier existe déjà.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            } */

            $user = Dossier::create([
                'r_nom' => $request->r_libelle,
                'parent' => $request->parent,
                'service_id' => $request->service_id,
                'r_description' => $request->description
            ]);

            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    // Sauvegarde nouveau dossier
    public function store(Request $request)
    {
        /* $request->validate([
            'nom' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:folders,id',
        ]); */

        Dossier::create([
            'r_nom' => $request->libelle,
            'parent' => $request->parent_id,
        ]);

        return redirect()->route($request->parent_id ? 'folders.show' : 'dossier.list', $request->parent_id)
                        ->with('success', 'Dossier créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dossier $dossier)
    {
        //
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

    /**
     * Update the specified resource in storage.
     */
    public function update2(Request $request, int $id)
    {
        try {

            if( $request->parent == $id ){
                 return back()->with("error", "Un dossier ne peut être parent de lui-même.");
            }

            // Définir les règles de validation
            $rules = [
                'r_nom' => 'required|string|max:255'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'nom.required' => 'Le champ nom est obligatoire.',
                'nom.unique' => 'Cet nom de dossier existe déjà.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $dossier = Dossier::find($id);

            $dossier->update([
                'r_nom' => $request->r_nom,
                'parent' => $request->parent,
                 'service_id' => $request->service_id,
                'r_description' => $request->description
            ]);

            return redirect()->to('config/dossier');

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    // Sauvegarde modification
    public function update(Request $request, Dossier $folder)
    {
        $request->validate([
            'r_nom' => 'required|string|max:255',
        ]);

        $folder->update([
            'r_nom' => $request->r_nom,
        ]);

        // Redirection vers le parent ou la racine
        return redirect()->route($folder->parent ? 'folders.show' : 'dossier.list', $folder->parent)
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
