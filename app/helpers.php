<?php
use App\Models\RoleRouteRelation;

if(!function_exists('get_role_routes')){

	function get_role_routes($roles)
	{
		$role_routes = RoleRouteRelation::whereIn('role_id',$roles)->pluck('route_name')->toArray();

	    return $role_routes;
	}
}