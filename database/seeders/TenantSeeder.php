<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use KitLoong\MigrationsGenerator\Setting;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // vider cache permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1️⃣ permissions
        Permission::create(['name' => 'view documents']);
        Permission::create(['name' => 'create documents']);
        Permission::create(['name' => 'edit documents']);
        Permission::create(['name' => 'delete documents']);

        // 2️⃣ rôles
        $adminRole = Role::create(['name' => 'Admin']);
        $managerRole = Role::create(['name' => 'Manager']);
        $userRole = Role::create(['name' => 'User']);

        // 3️⃣ assigner permissions
        $adminRole->givePermissionTo(Permission::all());

        $managerRole->givePermissionTo([
            'view documents',
            'create documents',
            'edit documents'
        ]);

        $userRole->givePermissionTo([
            'view documents'
        ]);

        // 4️⃣ créer admin
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@tenant.com',
            'password' => Hash::make('password'),
        ]);

        $admin->assignRole('Admin');

        // 5️⃣ paramètres par défaut
        Setting::create([
            'company_name' => 'Nouvelle entreprise',
            'timezone' => 'Africa/Abidjan',
            'language' => 'fr'
        ]);
    }
}
