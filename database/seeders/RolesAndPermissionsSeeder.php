<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = ['creer document','modifier document','supprimer document','voir document','gerer utilisateurs'];

        foreach($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Rôles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $responsable = Role::firstOrCreate(['name' => 'responsable']);
        $collaborateur = Role::firstOrCreate(['name' => 'collaborateur']);

        // Assignation des permissions
        $admin->syncPermissions(Permission::all());
        $responsable->syncPermissions(['creer document','modifier document','voir document']);
        $collaborateur->syncPermissions(['voir document']);

        // Création d’un utilisateur admin par défaut
        $user = User::firstOrCreate(
            ['email' => 'admin@ged.test'],
            ['name' => 'Admin GED', 'password' => bcrypt('password')]
        );
        $user->assignRole('admin');
    }
}
