<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\RoleRequest;

class RoleController extends Controller
{
    public function __construct(){

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all(); // Add this line
        return view('roles.index', compact('roles', 'permissions')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request)
    {
        $validatedData = $request->validated();
        $role = Role::create(['name' => $validatedData['name']]);
        $permissions = Permission::whereIn('id', $validatedData['permissions'])->get(['id'])->pluck('id');
        $role->syncPermissions($permissions);
        return redirect()->route('roles.index')->with('success', 'تمت اضافة الدور بنجاح');

    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRequest $request, Role $role)
    {
        $validatedData = $request->validated();
        $role->update(['name' => $validatedData['name']]);
        $permissions = Permission::whereIn('id', $validatedData['permissions'])->get(['id'])->pluck('id');
        $role->syncPermissions($permissions);
        return redirect()->route('roles.index')->with('success', 'تمت تعديل الدور بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'تمت حذف الدور بنجاح');
    }
}
