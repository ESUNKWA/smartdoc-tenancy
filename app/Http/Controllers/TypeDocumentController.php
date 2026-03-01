<?php

namespace App\Http\Controllers;

use App\Http\Controllers\configuration\DossierController;
use App\Models\TypeDocument;
use App\Services\DossierService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TypeDocumentController extends Controller
{
    public function index() {
        $types = TypeDocument::all();
        return view('pages.configuration.type-document.type-document', compact('types'));
    }

    public function getAll()
    {
        try {

            $type_documents = TypeDocument::orderBy('r_libelle', 'asc')->with(['formFields'])->get();
            return $type_documents;

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function create() {
        return view('pages.configuration.type-document.form-type-document', ['type_document' => null, 'title' => 'Saisir un nouveau type de document']);
    }

    public function store(Request $request, DossierService $dossierService)
    {

        try {

            DB::beginTransaction();

            $request->validate([
                'r_libelle' => 'required|unique:t_type_documents,r_libelle'
            ]);

            $document = TypeDocument::create([
                'r_libelle' => $request->r_libelle,
                'r_duree_conservation' => $request->r_duree_conservation,
                'r_description'=> $request->r_description,
                'service_id' => Auth::user()->service_id
            ]);

            $dossierService->store($request, $document->id);

            DB::commit();

            return back()->with('success', 'Enregistrement effectué avec succès');

        } catch (\Throwable $e) {

            DB::rollBack();
            throw $e;
        }
    }

    public function edit(TypeDocument $type_document) {
        
        $title = 'Modifier le type de document ' .$type_document->r_libelle;
        return view('pages.configuration.type-document.form-type-document', compact('type_document', 'title'));
    }

    public function update(Request $request, TypeDocument $type_document, DossierService $dossierService) {

        try {

            DB::beginTransaction();

            $request->validate([
                'r_libelle' => 'required|unique:t_type_documents,r_libelle,' . $type_document->id
            ]);

            $type_document->update([
                'r_libelle' => $request->r_libelle,
                'r_duree_conservation' => $request->r_duree_conservation,
                'r_description'=> $request->r_description,
                'service_id' => Auth::user()->service_id
            ]);

            $dossierService->update($request, $type_document->id);

            DB::commit();

            return back()->with("success", "Modification effectués avec succès");
            
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        
    }

    public function destroy(TypeDocument $type_document) {
        $type->delete();
        return redirect()->route('types.index')->with('success', 'Type supprimé.');
    }
}
