<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\TypeDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Dashboard extends Controller
{
    public function dash(){

        try {

            $totalDocuments = Document::count();
            $totalDossiers  = Dossier::count();
            $totalUsers     = User::count();

            $documentsThisMonth = Document::whereMonth('created_at', Carbon::now()->month)
                ->count();

            $recentDocuments = Document::with('user')
                ->latest()
                ->take(5)
                ->get();

            $documentsByType = TypeDocument::withCount('documents')->get();

            $data = DB::select("select json_build_object(
                'in_service', (select count(id) from t_documents where r_status = 'in_service'),
                'archived', (select count(id) from t_documents where r_status = 'archived'),
                'expired', (select count(id) from t_documents where r_status = 'expired'),
                'daly', (select count(id) from t_documents where r_status = 'daly'),
                'active_user', (select count(id) from t_documents where r_status = 'active'),
                'inactive_user', (select count(id) from t_documents where r_status <> 'active')
            )");

            $result = $data[0]->json_build_object;
            $dash = json_decode($result);
            return view('pages.dash', compact(
                'dash',
                'totalDocuments',
                'totalDossiers',
                'totalUsers',
                'documentsThisMonth',
                'recentDocuments',
                'documentsByType'
            ));

            return view('pages.dash', ['dash' => json_decode($result)]);


        } catch (\Throwable $e) {
            return $e->getMessage();
        }


    }
}
