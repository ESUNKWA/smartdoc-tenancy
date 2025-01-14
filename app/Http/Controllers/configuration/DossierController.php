<?php

namespace App\Http\Controllers\configuration;

use App\Models\Dossier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class DossierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $dossiers = Dossier::with('sous_dossiers')->get();

            return view('pages.configuration.dossier.dossier', ['dossiers' => $dossiers]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list()
    {
        try {
            $dossiers = Dossier::with('sous_dossiers')->get();

            return $dossiers;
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
            return view('pages.configuration.dossier.form-dossier', ['dossier' => null]);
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
                'r_nom' => 'required|string|max:255|unique:t_dossiers'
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
            }

            $user = Dossier::create([
                'r_nom' => $request->r_nom,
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
    public function show(Dossier $dossier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dossier $id)
    {
        try {
            $dossier = Dossier::find($id);
            return view('pages.configuration.dossier.form-dossier', ['dossier' => $dossier[0]]);
        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dossier $id)
    {
        try {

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
            $dossier[0]->update([
                'r_nom' => $request->r_nom,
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
    public function destroy(Dossier $dossier)
    {
        //
    }
}
