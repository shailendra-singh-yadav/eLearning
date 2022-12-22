<?php
    
namespace App\Http\Controllers;
    
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Auth;
    
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        /*$users = User::select('users.*' ,'r.name as role_name')
                        ->leftjoin('roles as r','users.role', '=', 'r.id')
                        ->orderBy('id','DESC')
						->where([
								['r.id', '!=', '1'],
								['r.name', '!=', 'Admin'],
							])->paginate(1);*/
		$users = User::select('users.*' ,'r.name as role_name')
                        ->leftjoin('roles as r','users.role', '=', 'r.id')
                        ->orderBy('id','DESC')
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
            'role' => 'required',
			'user_image'=>'required|mimes:jpg,jpeg,png,JPG,JPEG,PNG|max:2048'
        ]);
		
		//echo '<pre>';print_r($request->all());die;
		
		$user = new User;
		$user->name       =  $request->input('name');
		$user->email 	  =  $request->input('email');
		$user->mobile_no  =  $request->input('mobile_no');
		$user->role       =  $request->input('role');
		$user->password   =  Hash::make('User@123');
		$user->status     =  $request->input('status');
		if ($request->file('user_image')){
			$user_image = $request->file('user_image');
			$original_name = str_replace(" ", "_", $user_image->getClientOriginalName());
			$filename = time().'_'.$original_name;
			$filePath = 'user_images/' .$filename;
			Storage::disk('s3')->put($filePath, file_get_contents($user_image));
			$user->user_image = $filename;
		}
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
            'role' => 'required',
			'user_image'=>'nullable|mimes:jpg,jpeg,png,JPG,JPEG,PNG|max:2048'
        ]);
    
    
        $user = User::find($id);
        $user->name       =  $request->input('name');
		$user->email 	  =  $request->input('email');
		$user->mobile_no  =  $request->input('mobile_no');
		$user->role       =  $request->input('role');
		$user->password   =  Hash::make('User@123');
		$user->status     =  $request->input('status');
		if ($request->file('user_image')){
			$user_image = $request->file('user_image');
			$original_name = str_replace(" ", "_", $user_image->getClientOriginalName());
			$filename = time().'_'.$original_name;
			$filePath = 'user_images/' .$filename;
			Storage::disk('s3')->put($filePath, file_get_contents($user_image));
			$user->user_image = $filename;
		}
		$user->save();
        DB::table('model_has_roles')->where('model_id',$id)->delete();
    
        $user->assignRole($request->input('roles'));
    
        return redirect()->route('user.index')->with('success','User updated successfully');
    }
	
	
	
	public function search(Request $request) {
		
		$users = User::select('users.*' ,'r.name as role_name')
                        ->leftjoin('roles as r','users.role', '=', 'r.id')
                        ->orderBy('id','DESC')
						->where([
								['r.id', '!=', '1'],
								['r.name', '!=', 'Admin'],
							]);
                        
			$search_array   = [];
			$conditions     = [];
			$paginationArr  = [];
			if ($request->has('user_name') && $request->get('user_name')!='') {
				$user_name = $request->get('user_name');
				$users= $users->where('users.name', 'LIKE', "%{$user_name}%");
				
			}
			if ($request->has('user_email') && $request->get('user_email')!='') {
				$user_email = $request->get('user_email');
				$users= $users->where('users.email', 'LIKE', "%{$user_email}%");
				
			}
			if ($request->has('role') && $request->get('role')!='') {
				$role = $request->get('role');
				$users= $users->where('users.role', $role);
			}
			
			   
			//echo $request->get('page');die;
		   
		   $users = $users->paginate(10)->withQueryString();
		   $pagination = $users->appends($search_array);
			 
			$roles = Role::where([
				['id', '!=', '1'],
				['name', '!=', 'Admin'],
			])->orderBy('name','ASC')->get();
			
			return view('user.list',compact('users','roles'));
			//echo '<pre>';print_r($search_array);die;
		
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