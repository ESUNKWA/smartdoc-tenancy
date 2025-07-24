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
}
