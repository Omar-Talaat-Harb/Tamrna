<?php

namespace App\Http\Controllers\Api\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\CreateRoleRequest;
use App\Http\Requests\Api\Admin\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        return response()->json([
            'roles'=>$roles,
            'permissions'=> $permissions
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRoleRequest $request)
    {
        $newRole = Role::create($request->validated());
        return response()->json([
            'status'=> 'success',
            'message'=>'role created successfully',
            'role'=> $newRole
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $role->update($request->validated());
        $role->permissions()->sync($request->permissions);
        return response()->json([
            'status'=> 'success',
            'message'=>'role updated successfully',
            'role'=> $role
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();
    }
}
