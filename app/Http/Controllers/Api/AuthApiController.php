<?php
   
namespace App\Http\Controllers\API;
   
use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController as BaseController;
use Illuminate\Support\Facades\Auth;
use Validator;
use App\Models\User;
use Hash;
use App\Models\OauthAccessToken;


   
class AuthApiController extends BaseController
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
   
        if($validator->fails()){
            return $this->sendError('Error validation', $validator->errors());       
        }

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $authUser = Auth::user(); 
            $success['token'] =  $authUser->createToken('HappyHours')->plainTextToken; 
            $success['name'] =  $authUser->name;
   
            return $this->sendResponse($success, 'User signed in');
        } 
        else{ 
            return $this->sendError('Unauthorised.', ['error'=>'Unauthorised']);
        } 
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'mobile_no' => 'required|numeric|digits:10',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
            'role' => 'required|numeric|max:3|min:1',   //1=admin,2=restaurent owner,3=consumer
        ]);
   
        if($validator->fails()){
            return $this->sendError('Error validation', $validator->errors());       
        }
   
        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        //$input['password'] = Hash::make($request->input('password'));  
        $user = User::create($input);
        $success['token'] =  $user->createToken('HappyHours')->plainTextToken;
        $success['name'] =  $user->name;
   
        return $this->sendResponse($success, 'User created successfully.');
    }
    public function user_list(Request $request)
    {
        $blogs = User::all();
        //print_r($blogs);
        return $this->sendResponse($blogs, 'Posts fetched.');
    }
    public function ageVerification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'age' => 'required|min:0|max:1',
        ]);
   
        if($validator->fails()){
            return $this->sendError('Error validation', $validator->errors());       
        }
   
    }
    
   
}