<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    public function index(){

        $archives = Document::with(['documentType', 'dossier', 'emplacement', 'conteneur'])->where('est_archive', true)->get();
       
        return view('pages.documents.archives', compact('archives'));
    }

    public function fin_de_conservation(){
        $documents = Document::with(['documentType', 'dossier', 'emplacement', 'conteneur'])
        ->where([
            'r_status' => 'expired',
            'est_archive' => false
        ])
        ->get();
        $idsDocs = $documents->pluck('id');

        return view('pages.documents.archives', compact('documents', 'idsDocs'));

    }

    public function archive(Request $request){
        $id_docs = json_decode($request->id_docs);
        Document::whereIn('id', $id_docs)->update(['est_archive' => true]);
        return back()->with("success", "Archivage effectué avec succès");

    }
}
