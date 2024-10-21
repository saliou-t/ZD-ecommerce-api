<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->get();
        return $this->customJsonResponse('Liste des utilisateurs', $users);
    }

    public function show($id)
    {
        $user = User::with('roles')->find($id);

        if (!$user) {
            return $this->customJsonResponse('Utilisateur non trouvé', null, 404);
        }

        return $this->customJsonResponse('Utilisateur', $user);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return $this->customJsonResponse('Utilisateur supprimé avec succes', $user);
    }

    // change user's role
    public function assignRole (Request $request, $id)
    {
        $user = User::find($id);
        $user->assignRole($request->role);
        return $this->customJsonResponse('Role assigné avec succes', $user);
    }
}
