<?php

namespace App\Http\Controllers\document;

use App\Http\Controllers\configuration\DossierController;
use App\Http\Controllers\configuration\DroitAccesController;
use App\Http\Controllers\configuration\EmplacementPhysiqueController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\users\usersController;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\DroitAcces;
use App\Models\RechercheAvancee;
use App\Models\User;
use App\Services\ServiceService;
use App\Services\TypeDocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RechercheAvanceeController extends Controller
{

    public function rechercheDocument(Request $request)
    {

        $query = Document::with([
            'dossier.service',
            'user',
            'documentType',
            'documentType.formFields.fieldValues',
        ]);
     
        // Filtre par service
        if ($request->service_id) {
            $query->whereHas('dossier', function ($q) use ($request) {
                $q->where('service_id', $request->service_id);
            });
        }

        // Filtre par type
        if ($request->type_id) {
            $query->where('document_type_id', $request->type_id);
        }

        // Filtre par auteur
        if ($request->user_id) {
            $query->where('r_utilisateur', $request->user_id);
        }

        // Filtre par date
        if ($request->date_from && $request->date_to) {
            $query->whereBetween('created_at', [
                $request->date_from,
                $request->date_to
            ]);
        }

        $documents = $query->get();

        $documentsByDossier = $documents->groupBy(function ($doc) {
            return $doc->dossier->id;
        });
       
       return redirect()->back()->with([
            'documentsByDossier' => $documentsByDossier,
            'filters' => $request->all()
        ]);

        //$documents = $query->latest()->paginate(20);
        
        //return view('documents.index', compact('documents'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ServiceService $serviceService, TypeDocumentService $typedocs)
    {
        $services = $serviceService->getAllServices();
        $typedocs = $typedocs->getAll();
        $droits   = ( new DroitAccesController )->list();
        $emplacements = (new EmplacementPhysiqueController)->list();
        $users = (new usersController)->list(Auth::user()->id);
        $documents = null; // 👈 Par défaut aucun document

        // Vérifie si au moins un filtre est présent
        if (
            $request->filled('search') ||
            $request->filled('service_id') ||
            $request->filled('type_id') ||
            $request->filled('user_id') ||
            ($request->filled('date_from') && $request->filled('date_to'))
        ) {

            $query = Document::with([
                'dossier.parents', // important pour le chemin dynamique
                'user',
                'documentType.formFields',
                'fieldValues',
                'emplacement',
                'conteneur'
            ]);

            // 🔹 Filtre par service
            if ($request->search) {

                $query->where(function ($q) use ($request) {
                    $search = $request->search;

                    $q->where('r_libelle', 'LIKE', '%' . $search . '%')
                    ->orWhere('r_num_doc', 'LIKE', '%' . $search . '%')
                    ->orWhere('r_description', 'LIKE', '%' . $search . '%');

                    // 🔹 Recherche dans les champs dynamiques
                    $q->orWhereHas('fieldValues', function ($qf) use ($search) {
                        $qf->where('value', 'LIKE', "%{$search}%");
                    });
                });
            }

            // 🏢 Filtre par service + sous dossiers
            if ($request->filled('service_id')) {

                $dossiers = Dossier::where('service_id', $request->service_id)->get();
                $allIds = [];

                foreach ($dossiers as $dossier) {
                    $allIds[] = $dossier->id;
                    $allIds = array_merge($allIds, $dossier->getAllChildrenIds());
                }
              
                $query->whereIn('r_dossier', $allIds);
            }

            // 🔹 Filtre par service
            if ($request->service_id) {
                $query->whereHas('dossier', function ($q) use ($request) {
                    $q->where('service_id', $request->service_id);
                });
            }

            // 🔹 Filtre par type
            if ($request->type_id) {
                $query->where('document_type_id', $request->type_id);
            }

            // 🔹 Filtre par auteur
            if ($request->user_id) {
                $query->where('r_utilisateur', $request->user_id);
            }

            // 🔹 Filtre par période
            if ($request->date_from && $request->date_to) {
                $query->whereBetween('created_at', [
                    $request->date_from,
                    $request->date_to
                ]);
            }

            $documents = $query->latest()->get();
        }
      
        return view('pages.documents.recherche-document', compact(
            'services',
            'typedocs',
            'droits',
            'emplacements',
            'documents',
            'users'
        ));
    }


    public function index2(ServiceService $serviceService, TypeDocumentService $typedocs)
    {
        try {

            $services = $serviceService->getAllServices();
            $typedocs = $typedocs->getAll();
            

            $droits   = ( new DroitAccesController )->list();
            $emplacements = (new EmplacementPhysiqueController)->list();
            return view('pages.documents.recherche-document', compact('droits', 'emplacements', 'services', 'typedocs'));
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            dd($e->getMessage());
        }
    }


    public function search_documents(Request $request, ServiceService $serviceService){
        try {

            $searchTerm = $request->libelle;

            $documents = Document::with(['emplacement', 'conteneur', 'documentType'])
                ->whereRaw("search_vector @@ plainto_tsquery('french', ?)", [$searchTerm])
                ->orWhereHas('fieldValues', function ($query) use ($searchTerm) {
                     $query->where('value', 'ILIKE', "%$searchTerm%");
                })
                ->orWhereHas('documentType', function ($query) use ($searchTerm) {
                    $query->where('r_libelle', 'ILIKE', "%$searchTerm%");
                })
                ->get();


           /* $documents = DB::select("
                SELECT DISTINCT d.*
                FROM t_documents d
                JOIN t_type_documents dt ON d.document_type_id = dt.id
                JOIN document_field_values dfv ON dfv.document_id = d.id
                WHERE 
                    d.search_vector @@ plainto_tsquery('french', ?) OR
                    dt.r_libelle ILIKE ? OR
                    dfv.value ILIKE ?
            ", [
                $searchTerm, 
                "%$searchTerm%", 
                "%$searchTerm%"
            ]); */




            return view('pages.documents.recherche-document', [
                'documents' => $documents,
                'libelle' => $searchTerm
            ]);

        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }

    public function show_document($id_document, $searchTerm)
    {
        try {

            $documents = Document::with('emplacement', 'conteneur')
            ->where(DB::raw('LOWER(r_libelle)'), 'LIKE', '%' . strtolower($searchTerm) . '%') // LIKE insensible à la casse
            ->whereBetween('created_at', ['2024-01-01', '2025-12-31']) // Filtrage entre deux dates
            ->get();

            $tab = [];

            $current_file = Document::with('emplacement', 'conteneur')
            ->where('id',intval($id_document))
            ->first();

            //$users = (new usersController)->list(Auth::user()->id);

            //$dossiers   = (new DossierController)->list();
            //$sous_dossiers = (new SousDossierController)->list($id_dossier, $id_sous_dossier);

            //$documents  = Document::where('r_dossier', $id_dossier)->where('r_utilisateur', Auth::user()->id)->get();


            if( isset($current_file) ){

                /*$filteredElement = $documents->firstWhere('id', $id_document); */
                $user = User::find($current_file->r_utilisateur);

                //$conteneur = Conteneur::with(['document', 'emplacement_physqiue'])->where('id', $filteredElement->r_conteneur)->first();

                //Récupération des droits d'accès du fichier courant
                $curent_file_acces = explode(',', $current_file->r_droit_acces);

                // Nettoyer les ID dans $curent_file_acces
                $curent_file_acces = array_map('trim', $curent_file_acces);

                $droits = DroitAcces::select('id', 'r_type_droit as droit', 'r_color')->get();
                $droits = $droits->toArray();

                // Parcourir le tableau des droits pour ajouter une clé `match`
                $droits = array_map(function ($droits) use ($curent_file_acces) {
                    $droits['authorize'] = in_array($droits['id'], $curent_file_acces) ? true : false;
                    return $droits;
                }, $droits);

                $tab['curent_file_acces'] = $droits;
                $tab['user_create_file'] = $user;
                //$tab['users'] = $users;
                $tab['current_file'] = $current_file;
                $tab['documents'] = $documents;
                //$tab['libelle'] = null;
                $tab['libelle'] = $searchTerm;

                return view('pages.documents.recherche-document', $tab);
            }

        } catch (\Throwable $th) {
            return $th;
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RechercheAvancee $rechercheAvancee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RechercheAvancee $rechercheAvancee)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RechercheAvancee $rechercheAvancee)
    {
        //
    }
}
