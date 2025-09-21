<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Illuminate\Validation\Rule;
use App\Models\User;

class PermissionController extends Controller
{
    public function __construct()
    {
        //$this->middleware('permission:permission-list|permission-create|permission-edit|permission-delete', ['only' => ['index','show','search']]);
        //$this->middleware('permission:permission-create', ['only' => ['create','store']]);
        //$this->middleware('permission:permission-edit', ['only' => ['edit','update']]);
        //$this->middleware('permission:permission-delete', ['only' => ['destroy']]);

    }
    public function index()
    {
        $permissionlist = Permission::orderBy('id','DESC')->paginate(10);
        return view('permission.list', compact('permissionlist'));        
    }
    public function create()
    {
        return view('permission.create');
    }

  

    public function store(Request $request)
    {
       
        $request->validate([
            'name' => ['required','unique:permissions', 'string', 'max:255','regex:/^[A-Za-z.\-_]+$/'],
            'guard_name' => ['required', 'string', 'max:255'],
        ]);

        $permission = new Permission;        
        $permission->name = $request->input('name');
        $permission->guard_name = $request->input('guard_name');
        $permission->save();
        return redirect()->route('permissions.index')->with('success', 'Permission created!');
    }
    public function edit($id)
    {
        $permission = Permission::find($id);
                
        return view('permission.create', compact('permission'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => ['required',Rule::unique('permissions')->ignore($id), 'string', 'max:255'],
            'guard_name' => ['required', 'string', 'max:255'],
        ]);
        
        $permission = Permission::find($id);
                
        $permission->name = $request->input('name');
        $permission->guard_name = $request->input('guard_name');
        $permission->save();       
        return redirect()->route('permissions.index')->with('success', 'Permission updated!');
    }

    
    
}
