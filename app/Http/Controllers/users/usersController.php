<?php

namespace App\Http\Controllers\users;

use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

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
    public function store(Request $request)
    {

        try {

            // Définir les règles de validation
            $rules = [
                'username' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:4|confirmed',
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'username.required' => 'Le champ nom est obligatoire.',
                'email.required' => 'L\'adresse email est obligatoire.',
                'email.unique' => 'Cet email existe déjà.',
                'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

            $user = User::create([
                'name' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'firstname' => $request->firstname,
                'status' => 'enable'
            ]);

            return back()->with("success", "Enregistrement effectué avec succès");

        } catch (\Throwable $e) {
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
