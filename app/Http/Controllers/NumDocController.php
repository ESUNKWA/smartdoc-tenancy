<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Document;
use App\Models\Dossier;

class NumDocController extends Controller
{
    //Génration du la version du document ssh
    public function generate_sequence_doc(int $dossier){
        try {
            $total = Document::select('id')->where('r_dossier', $dossier)->count();
            $total = $total == 0? 1 : $total;
            $sequence  = str_pad($total, 3, '0', STR_PAD_LEFT);
            return $sequence;
        } catch (\Throwable $th) {
            Log::debug($th->getMessage());
           return $th->getMessage();
        }

    }

    //Génration du numéro du document
    public function generate_num_doc(int $id_dossier){
        try {

            $date = now()->format('Ymd'); // Format YYYYMMDD
            $dossier = Dossier::select('r_nom')->where('id', $id_dossier)->first();
            $type_doc = strtoupper(substr($dossier->r_nom, 0, 3));
            return "$type_doc-$date";
        } catch (\Throwable $th) {
            Log::debug($th->getMessage());
            return $th->getMessage();
        }
    }
}
