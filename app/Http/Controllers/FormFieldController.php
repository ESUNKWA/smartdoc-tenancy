<?php

namespace App\Http\Controllers;

use App\Models\FormField;
use App\Models\TypeDocument;
use Illuminate\Http\Request;

class FormFieldController extends Controller
{
    private $typeFields = [
            'text','textarea','date','number','select', 'boolean', 'checkbox', 'radio'
        ];
    // Affiche la liste des champs pour un type de document
    public function index(int $documentTypeId)
    {
        $documentType = TypeDocument::with('formFields')->findOrFail($documentTypeId);
        $typeFields = $this->typeFields;
        $formfield = null;
        return view('pages.dynamique_forms.form_fields', compact('documentType', 'typeFields', 'formfield'));
    }

    // Formulaire de création d’un champ
    public function create($documentTypeId)
    {
        $documentType = TypeDocument::findOrFail($documentTypeId);
        return view('form_fields.create', compact('documentType'));
    }

    // Enregistrement d’un champ
    public function store(Request $request, $documentTypeId)
    {

        $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,textarea,date,number,select',
            'options' => 'nullable|string'
        ]);

        FormField::create([
            'type_document_id' => $documentTypeId,
            'label' => $request->label,
            'name' => $request->name,
            'type' => $request->type,
            'options' => $request->type === 'select' ? json_encode(explode(',', $request->options)) : null,
        ]);

        return redirect()->route('form-fields.index', $documentTypeId)->with('success', 'Champ ajouté avec succès.');
    }

    // Formulaire d'édition d’un champ
    public function edit($documentTypeId, $fieldId)
    {
        $documentType = TypeDocument::findOrFail($documentTypeId);
        $formfield = FormField::findOrFail($fieldId);
        $typeFields = $this->typeFields;
     
        return view('pages.dynamique_forms.form_fields', compact('documentType', 'formfield', 'typeFields'));
    }

    // Mise à jour d’un champ
    public function update(Request $request, $documentTypeId, $fieldId)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'type' => 'required|in:text,textarea,date,number,select',
            'options' => 'nullable|string'
        ]);

        $field = FormField::findOrFail($fieldId);
       
        $field->update([
            'label' => $request->label,
            'name' => $request->name,
            'type' => $request->type,
            'options' => $request->type === 'select' ? json_encode(explode(',', $request->options)) : null,
        ]);

        return redirect()->route('form-fields.index', $documentTypeId)->with('success', 'Champ mis à jour avec succès.');
    }

    // Suppression d’un champ
    public function destroy($documentTypeId, $fieldId)
    {
        $field = FormField::findOrFail($fieldId);
        $field->delete();

        return redirect()->route('form-fields.index', $documentTypeId)->with('success', 'Champ supprimé avec succès.');
    }
}