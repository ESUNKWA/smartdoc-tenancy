<?php

// app/Http/Controllers/TenantController.php
namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Stancl\Tenancy\Database\Models\Domain;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('domains')->get();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('tenants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|unique:tenants,id',
            'name' => 'required|string|max:255',
        ]);

        // Créer le tenant
        $tenant = Tenant::create([
            'id' => $request->id,
            'data' => ['name' => $request->name]
        ]);

        // Créer un domaine
        Domain::create([
            'domain' => $request->id . '.ged.local',
            'tenant_id' => $tenant->id,
        ]);

   
        // 3️⃣ Initialiser le tenant (connexion à sa DB)
        tenancy()->initialize($tenant);

        // 4️⃣ créer les rôles par défaut
        Role::insert([
            ['name' => 'SuperAdmin', 'guard_name' => 'web'],
            ['name' => 'admin', 'guard_name' => 'web'],
            ['name' => 'Manager', 'guard_name' => 'web'],
            ['name' => 'collaborateur', 'guard_name' => 'web'],
        ]);

        // 4️⃣ Créer l'utilisateur admin dans la DB du tenant
        $admin = User::create([
            'name' => "DEKI Moïse",
            'email' => "kouadiodeki@gmail.com",
            'password' => Hash::make('1234'),
        ]);

        // 6️⃣ associer le rôle admin
       // 6️⃣ assigner le rôle avec Spatie
        $admin->assignRole('SuperAdmin');

        // 5️⃣ Quitter le contexte tenant
        tenancy()->end();

        return redirect()->route('tenants.index')
            ->with('success', 'Tenant créé avec succès !');
    }
}