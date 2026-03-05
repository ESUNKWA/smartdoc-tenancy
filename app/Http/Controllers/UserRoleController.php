<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        return view('pages.users.users', compact('users'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('pages.users.edit-role', compact('user','roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'array'
        ]);

        $user->syncRoles($request->roles);

        return redirect()->route('users.index')
            ->with('success','Rôles mis à jour');
    }
}