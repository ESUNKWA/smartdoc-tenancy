<?php

namespace App\Http\Controllers\configuration;

use App\Models\SousDossier;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Dossier;

class SousDossierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            //$dossiers = SousDossier::all();
            //$dossiers = Dossier::with('sous_dossiers')->get();
            $sousdossiers = SousDossier::with('dossier')->get();

            return view('pages.configuration.sous-dossier.sous-dossier', ['dossiers' => $sousdossiers]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function list(int $id_dossier, int $id_sous_dossier)
    {
        try {
            $dossiers = SousDossier::where('r_dossier', $id_dossier)->where('id', $id_sous_dossier)->get();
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
            $dossiers = (new DossierController)->list();

            return view('pages.configuration.sous-dossier.form-sous-dossier', [
                'dossiers' => $dossiers,
                'sousdossier' => null
            ]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            throw $e;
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
                'r_nom' => 'required|string|max:255|unique:t_sous_dossiers'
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

            $user = SousDossier::create([
                'r_dossier' => $request->dossier,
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
    public function show(SousDossier $sousDossier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SousDossier $id)
    {
        try {
            $dossiers = Dossier::all();
            $sousdossier = SousDossier::find($id);

            return view('pages.configuration.sous-dossier.form-sous-dossier', [
                'sousdossier' => $sousdossier[0],
                'dossiers' => $dossiers
            ]);
        } catch (\Throwable $e) {
            throw $e;
            Log::debug($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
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

            $dossier = SousDossier::find($id);
            $dossier->update([
                'r_dossier' => $request->dossier,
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
    public function destroy(SousDossier $sousDossier)
    {
        //
    }
}
