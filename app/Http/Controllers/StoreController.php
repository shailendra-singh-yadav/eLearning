<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use App\Models\Pincode;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$stores = Store::orderBy('id','DESC')->paginate(10);
		return view('store.list', compact('stores'));      
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
	    $states = State::orderBy('name','ASC')->get();
		
        return view('store.create', compact('states'));     
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->ajax()){
			$rules = [];
            $messsages = [];
			$rules['store_number'] = 'required|unique:stores,store_number';
			$rules['store_name'] = 'required|string|max:255|regex:/^[\pL\s]+$/u|unique:stores,store_name';
			$rules['address'] = 'required|string|max:255';
			$rules['mobile_no'] = 'required|numeric|digits:10|unique:stores,mobile_no';
			$rules['image'] = 'required|mimes:jpg,jpeg,png,JPG,JPEG,PNG|max:2048';
			$rules['email'] = 'required|email|unique:stores,email';
			$rules['state'] = 'required';
			$rules['city'] = 'required';
			$rules['pincode'] = 'required|array|min:1';
			$validator = Validator::make($request->all(), $rules, $messsages);
			foreach ($validator->errors()->messages() as $key => $value) {
                $errors[$key] = is_array($value) ? implode(',', $value) : $value;
                
            }
			 if($validator->fails()){
                    return response()->json(['status' => '0','errors' => $errors]);
            } else {
				$store = new Store;
				$store->store_number    = $request->input('store_number');
				$store->store_name 		= $request->input('store_name');
				$store->address 		= $request->input('address');
				$store->mobile_no 		= $request->input('mobile_no');
				if ($request->file('image')){
					$store_image = $request->file('image');
					$original_name = str_replace(" ", "_", $store_image->getClientOriginalName());
					$filename = time().'_'.$original_name;
					$filePath = 'store_images/' .$filename;
					Storage::disk('s3')->put($filePath, file_get_contents($store_image));
					$store->image = $filename;
				}
				$store->state_id 		= $request->input('state');
				$store->city_id 		= $request->input('city');
				$store->pincode_id      = implode(',',$request->input('pincode'));
				$store->email 			= !empty($request->input('email')) ? $request->input('email') : '' ;
				$store->latitude 		= !empty($request->input('latitude')) ? $request->input('latitude') : '' ;
				$store->longitude 		= !empty($request->input('longitude')) ? $request->input('longitude') : '' ;
				$store->status 			= $request->input('status');
				$store->save();
				$request->session()->flash('success', 'Store Created Successfully!');
				return response()->json(['status' => '1','success' => 'success']);
			}
		}
		
		
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function show(Store $store)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function edit(Store $store)
    {
		$states     = State::orderBy('name','ASC')->get();
		$cities     = City::where(['status'=>'1','state_id'=>$store->state_id])->get();
		$pincodes   = Pincode::where(['status'=>'1','city_id'=>$store->city_id])->get();
		//echo '<pre>';print_r($cities->toArray());die;
		//dd($store);die;
        return view('store.edit', compact('store','states','cities','pincodes'));
                
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Store $store)
    {
       $request->validate([
            'store_number' => ['required', 'string', 'max:255','unique:stores,store_number'. ($store->id ? ",$store->id" : '')],
			'store_name' => ['required', 'string', 'max:255','regex:/^[\pL\s]+$/u','unique:stores,store_name'. ($store->id ? ",$store->id" : '')],
            'address' => ['required', 'string', 'max:255'],
			'mobile_no' => ['required', 'max:255', 'unique:stores,mobile_no'. ($store->id ? ",$store->id" : '')],
			'email' => ['nullable', 'email', 'unique:stores,email'. ($store->id ? ",$store->id" : '')],
        ]);
		
		if($request->ajax()){
			$rules = [];
            $messsages = [];
			$rules['store_number'] = 'required|unique:stores,store_number'.($store->id ? ",$store->id" : '');
			$rules['store_name'] = 'required|string|max:255|regex:/^[\pL\s]+$/u|unique:stores,store_name'.($store->id ? ",$store->id" : '');
			$rules['address'] = 'required|string|max:255';
			$rules['mobile_no'] = 'required|numeric|digits:10|unique:stores,mobile_no'.($store->id ? ",$store->id" : '');
			$rules['image'] = 'nullable|mimes:jpg,jpeg,png,JPG,JPEG,PNG|max:2048';
			$rules['email'] = 'required|email|unique:stores,email'.($store->id ? ",$store->id" : '');
			$rules['state'] = 'required';
			$rules['city'] = 'required';
			$rules['pincode'] = 'required|array|min:1';
			$validator = Validator::make($request->all(), $rules, $messsages);
			foreach ($validator->errors()->messages() as $key => $value) {
                $errors[$key] = is_array($value) ? implode(',', $value) : $value;
                
            }
			 if($validator->fails()){
                    return response()->json(['status' => '0','errors' => $errors]);
            } else {
				$store->store_number    = $request->input('store_number');
				$store->store_name 		= $request->input('store_name');
				$store->address 		= $request->input('address');
				$store->mobile_no 		= $request->input('mobile_no');
				if ($request->file('image')){
					$store_image = $request->file('image');
					$original_name = str_replace(" ", "_", $store_image->getClientOriginalName());
					$filename = time().'_'.$original_name;
					$filePath = 'store_images/' .$filename;
					Storage::disk('s3')->put($filePath, file_get_contents($store_image));
					$store->image = $filename;
				}
				$store->state_id 		= $request->input('state');
				$store->city_id 		= $request->input('city');
				$store->pincode_id      = implode(',',$request->input('pincode'));
				$store->email 			= !empty($request->input('email')) ? $request->input('email') : '' ;
				$store->latitude 		= !empty($request->input('latitude')) ? $request->input('latitude') : '' ;
				$store->longitude 		= !empty($request->input('longitude')) ? $request->input('longitude') : '' ;
				$store->status 			= $request->input('status');
				$store->save();
				$request->session()->flash('success', 'Store Updated Successfully');
				return response()->json(['status' => '1','success' => 'success']);
			}
		}
		
		
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store  $store
     * @return \Illuminate\Http\Response
     */
    public function destroy(Store $store)
    {
        $result=$store->destroy($store->id);
        if ($result) {
             return redirect()->route('stores.index')->with('success', 'Store Deleted Successfully!');
        }
    }
}
