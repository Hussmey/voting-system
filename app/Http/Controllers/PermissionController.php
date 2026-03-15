<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\PermissionRequest;

class PermissionController extends Controller
{

    public function __construct(){
        $this->middleware('can:تعديل صلاحية')->only('edit', 'update');
        $this->middleware('can:اضافة صلاحية')->only('create', 'store');
        $this->middleware('can:عرض صلاحية')->only('show');
        $this->middleware('can:حذف صلاحية')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $permissions = Permission::all();
       return view('permissions.index', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionRequest $request)
    {
       Permission::create($request->validated());
       return redirect()->route('permissions.index')->with('success', 'تمت اضافة الصلاحية بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        return view('permissions.show', compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PermissionRequest $request, Permission $permission)
    {
        $permission->update($request->validated());
        return redirect()->route('permissions.index')->with('success', 'تمت تعديل الصلاحية بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'تمت حذف الصلاحية بنجاح');
    }
}
