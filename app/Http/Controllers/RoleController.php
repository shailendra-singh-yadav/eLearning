<?php
    
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;
use Illuminate\Support\Facades\Route;
use Auth;
use App\Models\RoleRouteRelation;
    
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        //$this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index','store']]);
        //$this->middleware('permission:role-create', ['only' => ['create','store']]);
        //$this->middleware('permission:role-edit', ['only' => ['edit','update']]);
        //$this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $roles = Role::orderBy('id','DESC')->paginate(10);
		
        return view('roles.list',compact('roles'));
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $permission = Permission::get();
        $routeCollection = Route::getRoutes();
                
        $routes = array();
        foreach ($routeCollection as $value) {
            if (strpos($value->uri(),'admin/') !== false) {
                if (!in_array($value->uri(), $routes))
                  {
                  $routes[] = $value->uri();
                  }
                 
            }           
        }
        
        return view('roles.create',compact('permission','routes'));
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255|unique:roles,name',
            'permission' => 'required',
        ]);
    
        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permission'));

        $rolename = $request->input('name');
        $route_names = $request->input('route_name');       
        $roles = DB::table("roles")->where("name",$rolename)
            ->pluck('id')->first();
            
        foreach ($route_names as $value) {
            $RoleRouteRelation = new RoleRouteRelation;
            $RoleRouteRelation->role_id = $roles;
            $RoleRouteRelation->role_name = $rolename;
            $RoleRouteRelation->route_name = $value;
            $RoleRouteRelation->save();
        }
        return redirect()->route('roles.index')->with('success','Role created successfully');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
            ->where("role_has_permissions.role_id",$id)
            ->get();
        $role_routes = RoleRouteRelation::where('role_id',$id)->get();
    
        return view('roles.show',compact('role','rolePermissions','role_routes'));
    }
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Role::find($id);
        $permission = Permission::get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();
        
        $role_routes = DB::table("role_route_relations")->where("role_id",$role->id)
            ->pluck('route_name')->toArray();
        /*echo "<pre>";
        print_r($role_routes);
        echo "</pre>";
        die("test");*/

        $routeCollection = Route::getRoutes();               
        $routes = array();
        foreach ($routeCollection as $value) {
            if (strpos($value->uri(),'admin/') !== false) {
                if (!in_array($value->uri(), $routes))
                  {
                  $routes[] = $value->uri();
                  }
                 
            }           
        }
        return view('roles.edit',compact('role','permission','rolePermissions','routes','role_routes'));
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
        ]);
    
        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();
    
        $role->syncPermissions($request->input('permission'));


        $rolename = $request->input('name');
        $route_names = $request->input('route_name');

        $roles = DB::table("roles")->where("name",$rolename)
            ->pluck('id')->first();

        $result=RoleRouteRelation::where('role_id', $id)->delete();
            
        foreach ($route_names as $value) {
            $RoleRouteRelation = new RoleRouteRelation;
            $RoleRouteRelation->role_id = $roles;
            $RoleRouteRelation->role_name = $rolename;
            $RoleRouteRelation->route_name = $value;
            $RoleRouteRelation->save();
        }
        

        return redirect()->route('roles.index')
                        ->with('success','Role updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("roles")->where('id',$id)->delete();
        return redirect()->route('roles.index')
                        ->with('success','Role deleted successfully');
    }
}