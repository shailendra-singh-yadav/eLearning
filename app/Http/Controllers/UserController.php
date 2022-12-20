<?php
    
namespace App\Http\Controllers;
    
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;
    
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $users = User::select('users.*' ,'r.name as role_name')
                        ->leftjoin('roles as r','users.role', '=', 'r.id')
                        ->orderBy('id','DESC')
						->where([
								['r.id', '!=', '1'],
								['r.name', '!=', 'Admin'],
							])
                        ->paginate(10);
						
		 $roles = Role::where([
            ['id', '!=', '1'],
            ['name', '!=', 'Admin'],
        ])->orderBy('name','ASC')->get();
        return view('user.list',compact('users','roles'));
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::where([
            ['id', '!=', '1'],
            ['name', '!=', 'Admin'],
        ])->orderBy('name','ASC')->get();
		//echo '<pre>';print_r($roles);die;
        return view('user.create',compact('roles'));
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
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'mobile_no' => 'required|numeric|digits:10',
            'role' => 'required'
        ]);
		
		$user = new User;
		$user->name       =  $request->input('name');
		$user->email 	  =  $request->input('email');
		$user->mobile_no  =  $request->input('mobile_no');
		$user->role       =  $request->input('role');
		$user->password   =  Hash::make('User@123');
		$user->status     =  $request->input('status');
		$user->save();
		$user->assignRole($request->input('role'));
    
        return redirect()->route('user.index')->with('success','User created successfully');
    }
    
   
    
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::where([
            ['id', '!=', '1'],
            ['name', '!=', 'Admin'],
        ])->orderBy('name','ASC')->get();
        $userRole = $user->roles->pluck('name','name')->all();
    
        return view('user.create',compact('user','roles','userRole'));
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
            'email' => 'required|email|unique:users,email,'.$id,
            'mobile_no' => 'required|numeric|digits:10',
            'role' => 'required'
        ]);
    
    
        $user = User::find($id);
        $user->name       =  $request->input('name');
		$user->email 	  =  $request->input('email');
		$user->mobile_no  =  $request->input('mobile_no');
		$user->role       =  $request->input('role');
		$user->password   =  Hash::make('User@123');
		$user->status     =  $request->input('status');
		$user->save();
        DB::table('model_has_roles')->where('model_id',$id)->delete();
    
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('user.index')->with('success','User updated successfully');
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')->with('success','User deleted successfully');
    }
}