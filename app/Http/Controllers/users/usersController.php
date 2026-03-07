<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
use App\Services\EmailService;
use App\Services\ServiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class usersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            
            $users = User::with('service')->get();
            return view('pages.users.users', ['users' => $users]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
            return $e->getMessage();
        }
    }

    public function list($id_user)
    {
        try {
            $users = User::whereNotIn('id', [$id_user])->get();
            return $users;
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
            $services = Service::all();
            return view('pages.users.create-users', ['services' => $services]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, EmailService $emailService, ServiceService $serviceService)
    {
        

        try {

            $serviceName = $serviceService->findOneService($request->service_id)->r_nom;
            $app_url = env('APP_URL');
            $password = Str::random(6);
            $date = date('d/m/Y H:i');
            // Définir les règles de validation
            $rules = [
                'username' => 'required|string|max:255',
                //'email' => 'required|email|unique:users,email',
                //'password' => 'required|min:4|confirmed',
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'username.required' => 'Le champ nom est obligatoire.',
                'email.required' => 'L\'adresse email est obligatoire.',
                //'email.unique' => 'Cet email existe déjà.',
                //'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            /* $user = User::create([
                'name' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'firstname' => $request->firstname,
                'status' => 'enable',
                'service_id' => $request->service_id
            ]); */

            $message = <<<EOT
            Bonjour {$request->username} {$request->firstname},

            Bienvenue sur votre espace GED

            Votre compte vient d'être créé avec succès.

            📌 Informations de votre compte :
            - Nom : {$request->username}
            - Email(Identifiant) : {$request->email}
            - Mot de passe : {$password}
            - Service : {$serviceName}
            - Date de création : {$date}

            🔐 Vous pouvez maintenant accéder à votre espace pour :
            - Consulter vos documents
            - Déposer des fichiers
            - Suivre vos validations

            ➡️ Accéder à la plateforme : {$app_url}

            Si vous n'êtes pas à l'origine de cette inscription, merci de contacter l'administrateur.

            Cordialement,  
            L'équipe GED
            EOT;

            $emailService->send(
                $request->email,
                '🔔 Votre compte GED a été créé avec succès',
                $message
            );
            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
            return $e->getMessage();
            Log::debug($e->getMessage());
        }
    }

    public function storeapi(Request $request)
    {

        try {

            $user = User::create([
                'name' => "DEKI",
                'email' => "kouadiodeki@gmail.com",
                'password' => Hash::make(1234),
                'firstname' => "Kouadio E Moïse",
                'status' => 'enable'
            ]);

            return "Enregistrement effectué avec succès";

        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        try {
         
            $services = Service::all();
            return view('pages.users.edit-users', ['user' => $user, 'services' => $services]);
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $user)
    {
        try {

            // Définir les règles de validation
            $rules = [
                'username' => 'required|string|max:255'
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'username.required' => 'Le champ nom est obligatoire.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }
            $user = User::find($user);
            
            $user->update([
                'name' => $request->username,
                'firstname' => $request->firstname,
                'service_id' => $request->service_id
            ]);
            $user->assignRole('admin');
            return redirect()->to('users');
            return back()->with("success", "Modification effectuée avec succès");

        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
