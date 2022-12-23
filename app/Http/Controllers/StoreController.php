<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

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
       return view('store.create');     
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'store_number' => ['required','unique:stores,store_number', 'string', 'max:255'],
			'store_name' => ['required','unique:stores,store_name', 'string', 'max:255','regex:/^[\pL\s]+$/u'],
            'address' => ['required', 'string', 'max:255'],
			'mobile_no' => ['required', 'unique:stores,mobile_no', 'max:255'],
			'email' => ['nullable', 'unique:stores,email', 'email'],
        ]);
		
		$store = new Store;
		$store->store_number    = $request->input('store_number');
		$store->store_name 		= $request->input('store_name');
		$store->address 		= $request->input('address');
		$store->mobile_no 		= $request->input('mobile_no');
		$store->email 			= !empty($request->input('email')) ? $request->input('email') : '' ;
		$store->latitude 		= !empty($request->input('latitude')) ? $request->input('latitude') : '' ;
		$store->longitude 		= !empty($request->input('longitude')) ? $request->input('longitude') : '' ;
		$store->status 			= $request->input('status');
		$store->save();
        return redirect()->route('stores.index')->with('success', 'Store Created Successfully!');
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
        return view('store.create', compact('store'));
                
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
		
		//$store = new Store;
		$store->store_number    = $request->input('store_number');
		$store->store_name 		= $request->input('store_name');
		$store->address 		= $request->input('address');
		$store->mobile_no 		= $request->input('mobile_no');
		$store->email 			= !empty($request->input('email')) ? $request->input('email') : '' ;
		$store->latitude 		= !empty($request->input('latitude')) ? $request->input('latitude') : '' ;
		$store->longitude 		= !empty($request->input('longitude')) ? $request->input('longitude') : '' ;
		$store->status 			= $request->input('status');
		$store->save();
        return redirect()->route('stores.index')->with('success', 'Store Updated Successfully!');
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
