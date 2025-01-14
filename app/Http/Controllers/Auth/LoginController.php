<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{

    public function index(){
        try {
            return view('pages.login.login');
        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
        }
    }

    public function store(Request $request){

        try {
            // Définir les règles de validation
            $rules = [
                'email' => 'required|email',
                'password' => 'required',
            ];

            // Personnaliser les messages d'erreurs (optionnel)
            $messages = [
                'email.required' => 'Le champ nom est obligatoire.',
                'password.required' => 'Le mot de passe ne correspond pas.'
            ];

            // Créer une instance de Validator
            $validator = Validator::make($request->all(), $rules, $messages);

            // Vérifier si la validation échoue
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator) // Retourne les erreurs
                    ->withInput(); // Garde les anciennes valeurs
            }

             // Tentative d'authentification
            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {

                if( Auth::user()->status == 'disabled' ){
                    return redirect()->back()
                    ->withErrors(['email' => 'Votre compte est désactivé'])
                    ->withInput($request->except('password'));
                }
                // Redirection si l'authentification réussit
                return redirect('/dashboard');
            }

            // Retour en cas d'échec
            return redirect()->back()
                ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
                ->withInput($request->except('password'));

        } catch (\Throwable $e) {
            Log::debug($e->getMessage());
        }
    }

    // Déconnecter l'utilisateur
    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Déconnexion réussie.');
    }
}
