<?php

namespace App\Http\Controllers\configuration;

use App\Models\Conteneur;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\configuration\EmplacementPhysiqueController;
use Illuminate\Support\Facades\Validator;

class ConteneurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $conteneurs = Conteneur::with('emplacement_physqiue')->get();

            return view('pages.configuration.conteneur.conteneur', [
                'conteneurs' => $conteneurs
            ]);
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
            $title = 'Saisie un nouveau conteneur';
            $emplacementPhysique = (new EmplacementPhysiqueController)->list();
            return view('pages.configuration.conteneur.form-conteneur', [
                'conteneur' => null,
                'title' => $title,
                'emplacementPhysique' => $emplacementPhysique
            ]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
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
                'r_nom' => 'required|string|max:35|unique:t_conteneurs',
                'r_emplacement' => 'required'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'r_nom.required' => 'Le champ nom est obligatoire.',
                'r_nom.unique' => 'Ce nom existe déjà.',
                'r_emplacement.unique' => 'L\'emplacement physique est obligatoire',
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $user = Conteneur::create([
                'r_nom' => $request->r_nom,
                'r_emplacement' => $request->r_emplacement,
                'r_description' => $request->description
            ]);

            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Conteneur $conteneur)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conteneur $id)
    {
        try {
            $title = 'Modification du conteneur '.$id->r_nom;
            $conteneur = $id; //Conteneur::find($id)->first();
            $emplacementPhysique = (new EmplacementPhysiqueController)->list();
            return view('pages.configuration.conteneur.form-conteneur', [
                'conteneur' => $conteneur,
                'title' => $title,
                'emplacementPhysique' => $emplacementPhysique
            ]);
        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Conteneur $id)
    {
        try {

            // Définir les règles de validation
            $rules = [
                'r_nom' => 'required|string|max:35',
                'r_emplacement' => 'required'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'r_nom.required' => 'Le champ nom est obligatoire.',
                'r_nom.unique' => 'Ce nom existe déjà.',
                'r_emplacement.unique' => 'L\'emplacement physique est obligatoire',
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $emplacement = Conteneur::find($id)->first();

            $emplacement->update([
                'r_nom' => $request->r_nom,
                'r_emplacement' => $request->r_emplacement,
                'r_description' => $request->description
            ]);

            return back()->with("success", "Modification effectuée avec succès");

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conteneur $conteneur)
    {
        //
    }
}
