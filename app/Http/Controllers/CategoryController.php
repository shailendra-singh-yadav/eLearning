<?php

namespace App\Http\Controllers;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use Illuminate\Http\Request;
use DB;
use Hash;
use Illuminate\Support\Arr;

class CategoryController extends Controller
{

    public function index()
    {
        
        $brands = Brand::where('status','=','1')->get();
		$categories = Category::orderBy('id','DESC')->where('status','=','1')->get();
        return view('categories.list',compact('brands','categories'));

        $categories = Category::where('status','=','1')->paginate(10);
        return view('categories/list',compact('brands','categories'));

    }

    public function create()
    {
       $brands = Brand::where('status','=','1')->get();
       return view('categories/create',compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categories_name'=>'required|unique:categories,categories_name|string|max:255',
            'brand'=>'required|integer',
            'image' => 'required',
            'cate_des' => 'required',
            'status' => 'required',
        ]);

        $categories = new Category;
        $categories->categories_name  =  $request->input('categories_name');
        $categories->categories_slug = !empty($request->categories_name) ? Str::slug($request->categories_name) :'';
        $categories->brand_id = !empty($request->brand) ? $request->brand : '';
        $categories->cate_des  =  $request->input('cate_des');
        $files=$request->file('image');
        if($request->hasfile('image')) {
           $file = $request->file('image');
           $cat_name = str_replace(" ", "_", $file->getClientOriginalName());
           $filename = time().'_'.$cat_name;
           $filePath = 'cat_images/' . $filename;
           Storage::disk('s3')->put($filePath, file_get_contents($file));
           $categories->categories_image = $filename;
        }

        $categories->status = $request->status;
        $categories->save();
        return redirect()->route('category.index')->with('success','Categorie created successfully');
    }



    public function edit($id)
    {
        $brands = Brand::where('status','=','1')->get();
        $categories = Category::find($id);
        //dd($categories );
        return view('categories.create',compact('categories','brands'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'categories_name'=>'required|string|max:255',
            'brand'=>'required|integer',
            'image' => 'required',
            'cate_des' => 'required',
            'status' => 'required',
        ]);

        $categories = Category::find($id);
        $categories->categories_name  =  $request->input('categories_name');
        $categories->categories_slug = !empty($request->categories_name) ? Str::slug($request->categories_name) :'';
        $categories->brand_id = !empty($request->brand) ? $request->brand : '';
        $categories->cate_des  =  $request->input('cate_des');
        $files=$request->file('image');
        if($request->hasfile('image')) {
           $file = $request->file('image');
           $cat_name = str_replace(" ", "_", $file->getClientOriginalName());
           $filename = time().'_'.$cat_name;
           $filePath = 'cat_images/' . $filename;
           Storage::disk('s3')->put($filePath, file_get_contents($file));
           $categories->categories_image = $filename;
        }

        $categories->status = $request->status;
        $categories->save();
        return redirect()->route('category.index')->with('success','Categorie update successfully');
    }


    public function search(Request $request) {

        $categories = Category::select('categories.*','b.brand_name')
        ->leftjoin('brands as b','categories.brand_id','=','b.id')
        ->orderBy('id','DESC');
        $search_array   = [];
        $conditions     = [];
        $paginationArr  = [];
        if ($request->has('category_name') && $request->get('category_name')!='') {
            $category_name = $request->get('category_name');
            $categories = $categories->where('categories.categories_name', 'LIKE', "%{$category_name}%");
            
        }
        if ($request->has('category_slug') && $request->get('category_slug')!='') {
            $category_slug = $request->get('category_slug');
            $categories = $categories->where('categories.categories_slug', 'LIKE', "%{$category_slug}%");
            
        }
        if ($request->has('brand') && $request->get('brand')!='') {
            $brand = $request->get('brand');
            $categories= $categories->where('b.brand_name', $brand);
        }
        //dd($categories); die;
      
        $categories = $categories->paginate(10)->withQueryString();
        $pagination = $categories->appends($search_array);
        $brands = Brand::where('status','=','1')->get();
        return view('categories/list',compact('categories','brands'));
        
    }

    public function destroy($id)
    {
        $categories = Category::find($id);
        $result=$categories->destroy($id);
        return redirect()->route('category.index')->with('success','deleted update successfully');
    }



}
