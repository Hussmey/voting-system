<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function __construct(){
        $this->middleware('can:تعديل مستخدم')->only('edit', 'update');
        $this->middleware('can:اضافة مستخدم')->only('create', 'store');
        $this->middleware('can:عرض مستخدم')->only('show');
        $this->middleware('can:حذف مستخدم')->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        $roles = Role::all(); // Retrieve roles here
        return view('users.index', compact('users', 'roles')); // Pass both users and roles to the view
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateUserRequest $request)
    {
        $validatedData = $request->validated();
        
        try {
            $user = User::create([
                "name" => $validatedData["name"],
                "email" => $validatedData["email"],
                "password" => bcrypt($validatedData["password"]),
            ]);
            
            $roles = Role::whereIn("name", $validatedData["roles"])->get(["id"])->pluck("id");
            $user->assignRole($roles);
            
            return redirect()->route('users.index')->with('success', 'تمت اضافة المستخدم بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'حدث خطأ أثناء إضافة المستخدم. يرجى المحاولة مرة أخرى.']);
        }
    }
    

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $roles = $user->roles()->with('permissions')->get(); // Assuming roles have a permissions relationship
        return view('users.show', compact('user', 'roles'));
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validatedData = $request->validated();
    
        Log::info('Validated Data: ' . json_encode($validatedData)); // Log the validated data
    
        try {
            $user->update([
                "name" => $validatedData["name"],
                "email" => $validatedData["email"],
                "password" => $validatedData["password"] ? bcrypt($validatedData["password"]) : $user->password,
            ]);
    
            $roles = Role::whereIn("name", $validatedData["roles"])->pluck("id")->toArray();
            Log::info('Roles IDs: ' . json_encode($roles)); // Log the roles IDs
    
            $user->syncRoles($roles);
    
            return redirect()->route('users.index', $user->id)->with('success', 'تمت تعديل المستخدم بنجاح');
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage()); // Log the error
            return redirect()->back()->withErrors(['error' => 'حدث خطأ أثناء تعديل المستخدم. يرجى المحاولة مرة أخرى.']);
        }
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('users.index')->with('success', 'تمت حذف المستخدم بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'حدث خطأ أثناء حذف المستخدم. يرجى المحاولة مرة أخرى.']);
        }
    }
    
}
