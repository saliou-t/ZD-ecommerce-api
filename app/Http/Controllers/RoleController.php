<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        return $this->customJsonResponse("Listes des roles récupérés : ", $roles);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = Role::create($request->all());
        return $this->customJsonResponse("Role créé : ", $role);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $role = Role::find($id);
        $role->update($request->all());
        return $this->customJsonResponse("Role mis a jour : ", $role);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $role = Role::find($id);

        $protectedRoles = ['Client', 'Admin', 'Livreur'];

        if (in_array($role->name, $protectedRoles)) {
            return $this->customJsonResponse("Ce role ne peut pas être supprimé", null);
        }

        $role->delete();
        return $this->customJsonResponse("Role supprimé : ", $role);
    }

    public function assignPermission(Request $request, $id)
    {
        $validatedData = Validator::make($request->all(), [
            'permissionId' => 'required | integer | exists:permissions,id',
        ]);

        if ($validatedData->fails()) {
            return $this->customJsonResponse("Veuillez selectionner une permission", null);
        }

        $permissionId = $validatedData->validated()['permissionId'];

        try {
            $role = Role::find($id);
            $role->permissions()->syncWithoutDetaching($permissionId);

            return $this->customJsonResponse("Permission affectée : ", $role);
        } catch (\Exception $e) {
            return $this->customJsonResponse("Veuillez selectionner une permission", null);
        }
    }
}
