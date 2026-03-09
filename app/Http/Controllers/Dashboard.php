<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\TypeDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Dashboard extends Controller
{
    public function dash(){

        try {
            

            // KPI principaux
            $totalDocuments = Document::count();
            $totalDossiers  = Dossier::count();
            $totalUsers     = User::count();

            $documentsPublic  = Document::where('r_accessibilite', 'public')->count();
            $documentsPrive   = Document::where('r_accessibilite', 'prive')->count();
           
            // Croissance mensuelle
            $lastMonth = Document::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();
            $thisMonth = Document::whereMonth('created_at', Carbon::now()->month)->count();
             
            $growthRate = $lastMonth > 0
                ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1)
                : 100;
            
            // Evolution 12 mois
            $monthlyStats = DB::select("
                SELECT m.month,
                    COALESCE(COUNT(d.id), 0) as total
                FROM generate_series(1,12) as m(month)
                LEFT JOIN t_documents d
                    ON EXTRACT(MONTH FROM d.created_at) = m.month
                    AND EXTRACT(YEAR FROM d.created_at) = ?
                    AND d.deleted_at IS NULL
                GROUP BY m.month
                ORDER BY m.month
            ", [now()->year]);

            $labels = array_map(function ($item) {
                return Carbon::create()
                    ->month($item->month)
                    ->translatedFormat('F'); // Janvier, Février...
            }, $monthlyStats);

            $totals = array_map(function ($item) {
                return $item->total;
            }, $monthlyStats);

            // Par type
            $documentsByType = TypeDocument::withCount('documents')->get();
        //dd($documentsByType);
            // Top utilisateur
            $topUser = User::withCount('documents')
                ->orderByDesc('documents_count')
                ->first();

            // Activité récente
            $recentDocuments = Document::with('user')
                ->latest()
                ->take(5)
                ->get();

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
                'documentsPublic',
                'documentsPrive',
                'growthRate',
                'monthlyStats',
                'documentsByType',
                'topUser',
                'recentDocuments',
                'labels', 'totals'
            ));

            return view('pages.dash', ['dash' => json_decode($result)]);


        } catch (\Throwable $e) {
            return $e->getMessage();
        }


    }
}
