<?php

namespace App\Http\Controllers;

use App\Models\TypeDocument;
use Illuminate\Http\Request;

class TypeDocumentController extends Controller
{
    public function index() {
        $types = TypeDocument::all();
        return view('pages.configuration.type-document.type-document', compact('types'));
    }

    public function create() {
        return view('pages.configuration.type-document.form-type-document', ['type_document' => null]);
    }

    public function store(Request $request) {
        $request->validate(['r_libelle' => 'required|unique:t_type_documents']);
        TypeDocument::create($request->all());
        return back()->with("success", "Enregistrement effectué avec succès");
    }

    public function edit(TypeDocument $type_document) {
   
        return view('pages.configuration.type-document.form-type-document', compact('type_document'));
    }

    public function update(Request $request, TypeDocument $type_document) {
        $request->validate(['r_libelle' => 'required|unique:t_type_documents,r_libelle,' . $type_document->id]);
        $type_document->update($request->all());
        return back()->with("success", "Modification effectués avec succès");
    }

    public function destroy(TypeDocument $type_document) {
        $type->delete();
        return redirect()->route('types.index')->with('success', 'Type supprimé.');
    }
}
