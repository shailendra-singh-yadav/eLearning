<?php
use App\Models\RoleRouteRelation;
use App\Models\User;

if(!function_exists('get_role_routes')){

	function get_role_routes($roles)
	{
		$role_routes = RoleRouteRelation::whereIn('role_id',$roles)->pluck('route_name')->toArray();

	    return $role_routes;
	}
}
if(!function_exists('GetUserDetails')){

	function GetUserDetails($mobile,$email)
	{
		$user = User::where('mobile_no',$mobile)->orWhere('email',$email)->first();

	    return $user;
	}
}