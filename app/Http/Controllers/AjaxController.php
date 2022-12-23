<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\Pincode;

class AjaxController extends Controller
{
    //
	public function GetCityByState(Request $request){
		$state_id = $request->state_id; 
		$cities   = City::where(['status'=>'1','state_id'=>$state_id])->get();
		$select='';
		if(!empty($cities)) {
			foreach ($cities as $city) {
				$select.='<option value="'.$city->id.'" >'.$city->city_name.'</option>'; 
			}
		}
		$res = array('html'=>$select);
        return response()->json($res);
		 
	 }
	 
	public function GetPincodeByCity(Request $request){
		 if($request->ajax()){
			 //echo '<pre>';print_r($request->all());die;
			$city_id = $request->city_id; 
			$pincodes   = Pincode::where(['status'=>'1','city_id'=>$city_id])->get();
			$select='';
			if(!empty($pincodes)) {
				foreach ($pincodes as $pincode) {
					$select.='<option value="'.$pincode->id.'" >'.$pincode->pincode.'</option>'; 
				}
			}
			$res = array('html'=>$select);
            return response()->json($res);
			 
		 }
	}
	
}
