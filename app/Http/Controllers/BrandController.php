<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManagerStatic as Image;
use DB;
use Hash;
use Illuminate\Support\Arr;

class BrandController extends Controller
{

    public function index()
    {
        $brands = Brand::get();
        return view('brand/list',compact('brands'));
    }

    public function create()
    {
        return view('brand/AddBrand');
    }

    public function store(Request $request)
    {
        //print_r($request->all());die;
        $request->validate([
            'brand_name'=>'required|unique:brands|string|max:255',
            'status' => 'required|',
            'image' => 'required',
        ]);
		
		$brand = new Brand;
        $brand->brand_name  =  $request->input('brand_name');
        $brand->brand_slug = !empty($request->brand_name) ? Str::slug($request->brand_name) :'';
        $files=$request->file('image');
        if($request->hasfile('image')) {
           $file = $request->file('image');
           $img_name = str_replace(" ", "_", $file->getClientOriginalName());
           $filename = time().'_'.$img_name;
           $filePath = 'brand_images/' . $filename;
           Storage::disk('s3')->put($filePath, file_get_contents($file));
        }
        $brand->image = $filename;
        $brand->status = $request->status;
        $brand->save();
        return redirect()->route('brand.index')->with('success','Brand created successfully');
    }

    public function edit($id)
    {
        $brand=Brand::find($id);
        $brandlist=Brand::select('id','brand_name')->where('status',1)->get();
        return view('brand.AddBrand',compact('brandlist','brand'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'brand_name'=>'required|string|max:255',
            'status' => 'required|',
            'image' => 'required',
        ]);
		
		$brand = new Brand;
        $brand->brand_name  =  $request->input('brand_name');
        $brand->brand_slug = !empty($request->brand_name) ? Str::slug($request->brand_name) :'';
        $files=$request->file('image');
        if($request->hasfile('image')) {
           $file = $request->file('image');
           $img_name = str_replace(" ", "_", $file->getClientOriginalName());
           $filename = time().'_'.$img_name;
           $filePath = 'brand_images/' . $filename;
           Storage::disk('s3')->put($filePath, file_get_contents($file));
           if(Storage::disk('s3')->has('brand_images/'.$brand->image)){
            Storage::disk('s3')->delete('brand_images/'.$brand->image);
            }
        }

        $brand->image = $filename;
        $brand->status = $request->status;
        $brand->save();
        return redirect()->route('brand.index')->with('success','Brand Update successfully');
    }

    /*public function destroy($id)
    {
        $brand = Brand::find($id);
        $brand->delete();
        return redirect()->route('brand.index')->with('success','Brand deleted successfully');
    }*/
    public function show($id)
    {

    }

    public function destroy($id)
    {
        //die('shailu'); 
        
        $category = Brand::find($id);
        $result=$category->destroy($id);
        return redirect()->route('brand.index')->with('success','Brand deleted successfully');
    }

}
