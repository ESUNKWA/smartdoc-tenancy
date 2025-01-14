<?php

namespace App\Http\Controllers\configuration;

use App\Models\Categorie;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DroitAcces;
use Illuminate\Support\Facades\Validator;

class DroitAccesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $droits = DroitAcces::all();
            return view('pages.configuration.droit-acces.droit-acces', ['droits' => $droits]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list()
    {
        try {
            $droits = DroitAcces::orderBy('id', 'asc')->get();
            return $droits;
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
            return view('pages.configuration.droit-acces.form-droit-acces', ['droit' => null]);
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
                'r_type_droit' => 'required|string|max:255|unique:t_droit_acess'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'r_type_droit.required' => 'Le champ Type de droit est obligatoire.',
                'r_type_droit.unique' => 'Le type type de droit ['.$request->r_type_droit.'] existe déjà.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $user = DroitAcces::create([
                'r_type_droit' => $request->r_type_droit,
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
    public function show(Categorie $categorie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        try {
            $droit = DroitAcces::find($id);
            return view('pages.configuration.droit-acces.form-droit-acces',
            ['droit' => $droit, 'titre' => 'Modification d\'accès [ '.$droit->r_type_droit.' ]']);
        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        try {

            // Définir les règles de validation
            $rules = [
                'r_type_droit' => 'required|string|max:255'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'r_type_droit.required' => 'Le champ Type de droit est obligatoire.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $dossier = DroitAcces::find($id);
            $dossier->update([
                'r_type_droit' => $request->r_type_droit,
                'r_description' => $request->description
            ]);

            return back()->with("success", "Modifiation effectué avec succès");

        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie)
    {
        //
    }
}
