<?php

namespace App\Http\Controllers\configuration;

use App\Models\EmplacementPhysique;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmplacementPhysiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $emplacementPhysique = EmplacementPhysique::with('conteneur')->get();

            return view('pages.configuration.emplacement-physique.emplacement-physique', ['emplacementPhysique' => $emplacementPhysique]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list()
    {
        try {

            $emplacementPhysique = EmplacementPhysique::with('conteneur')->get();
            return $emplacementPhysique;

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
            $title = 'Saisie un nouveau emplacement physique';
            return view('pages.configuration.emplacement-physique.form-emplacement-physique', [
                'emplacement' => null,
                'title' => $title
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
                'r_nom' => 'required|string|max:35|unique:t_emplacements_physiques'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'r_nom.required' => 'Le champ nom est obligatoire.',
                'r_nom.unique' => 'Ce nom existe déjà.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $user = EmplacementPhysique::create([
                'r_nom' => $request->r_nom,
                'r_type' => $request->type,
                'r_localisation' => $request->localisation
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
    public function show(EmplacementPhysique $emplacementPhysique)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        try {
            $title = 'Modification de l\'emplacement physique ';
            $emplacement = EmplacementPhysique::find($id);
            return view('pages.configuration.emplacement-physique.form-emplacement-physique', [
                'emplacement' => $emplacement,
                'title' => $title
            ]);
        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmplacementPhysique $id)
    {
        try {

            // Définir les règles de validation
            $rules = [
                'r_nom' => 'required|string|max:35'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'r_nom.required' => 'Le champ nom est obligatoire.',
                'r_nom.unique' => 'Ce nom existe déjà.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $emplacement = EmplacementPhysique::find($id);

            $emplacement[0]->update([
                'r_nom' => $request->r_nom,
                'r_type' => $request->type,
                'r_localisation' => $request->localisation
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
    public function destroy(EmplacementPhysique $emplacementPhysique)
    {
        //
    }
}
