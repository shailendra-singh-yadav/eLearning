<?php

namespace App\Http\Controllers\Admin;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;

class SubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = $this->dataListQuery($request);
        $subcategory = $data->paginate(5);
        return view('admin.subcategory.index',compact('subcategory'));
    }
    public function dataListQuery(Request $request)
    {   
        //Filter Search
        $subCategoryName = $request->subcategory_name; 
        $subCategorySlug = $request->subcategory_slug; 

        $subCategory = SubCategory::orderBy('id','desc');
        if(!empty($subCategoryName)) 
        {
            $subCategory = $subCategory->where('category_name', 'like', '%'.$subCategoryName.'%');
        }
        if(!empty($categorySlug)) 
        {
            $subCategory = $subCategory->where('category_slug', 'like', '%'.$subCategorySlug.'%');
        }
        return $subCategory;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categoryList = Category::select('id','category_name')->orderBy('category_name','asc')->get(); 
        $category = Category::select('id','category_name','category_slug')->orderBy('id','desc')->get();
        return view('admin.subcategory.create',compact('category','categoryList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
                'category_id' => 'required|integer',
                'subcategory_name' => 'required|string|min:2|unique:sub_categories,subcategory_name',
                'subcategory_slug' => 'required|string|min:2|unique:sub_categories,subcategory_slug',
                'sequence' => 'required|integer|min:1',
                'image' => 'required|mimes:png,jpg,jpeg|max:2048',
                'description' => 'required|min:2',
            ]
        );

        $input = $request->all();
        if($request->hasfile('image')) 
        {
            $rules = [
                'image' => ['mimes:jpg,jpeg,png,JPG,JPEG,PNG','max:2048'],
            ];
            $customMessages = [
                'image.mimes' => 'The user image must be a file of type: jpeg, png, jpg',
                'image.max' => 'The user image maximum size must not be greater than 2MB.',
            ];
            $this->validate($request, $rules, $customMessages);

            $image = $request->file('image');
            $image_name = time().'_'.str_replace(" ", "_", $image->getClientOriginalName());
            $request->image->move(public_path('images/category_images/'), $image_name);
            $input['image'] = $image_name;
        }
        
        $input['created_by'] = Auth::user()->id;
        $subcategory = SubCategory::create($input);
        return redirect()->route('subcategory.index')->withSuccess('Sub Category created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Will return a ModelNotFoundException if no user with that id
        try
        {
            $subcategoryRow = SubCategory::findOrfail($id);
            $categoryList = Category::select('id','category_name')
                                    ->orderBy('category_name','asc')
                                    ->get();
            return view('admin.subcategory.create',compact('categoryList','subcategoryRow'));
        }
        // catch(Exception $e) catch any exception
        catch(ModelNotFoundException $e)
        {
            dd(get_class_methods($e));  // lists all available methods for exception object
            dd($e);
        }
        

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
        // dd($request->all());
        $request->validate([
                'category_id' => 'required|integer',
                'subcategory_name' => 'required|string|min:2|unique:sub_categories,subcategory_name',
                'subcategory_slug' => 'required|string|min:2|unique:sub_categories,subcategory_slug',
                'sequence' => 'required|integer|min:1',
                'image' => 'required|mimes:png,jpg,jpeg|max:2048',
                'description' => 'required|min:2',
            ]
        );

        $input = $request->all();

        $subCategory = SubCategory::findOrfail($id);
        if($request->hasfile('image')) 
        {
            $rules = [
                'image' => ['mimes:jpg,jpeg,png,JPG,JPEG,PNG','max:2048'],
            ];
            $customMessages = [
                'image.mimes' => 'The user image must be a file of type: jpeg, png, jpg',
                'image.max' => 'The user image maximum size must not be greater than 2MB.',
            ];
            $this->validate($request, $rules, $customMessages);

            $image = $request->file('image');
            $image_name = time().'_'.str_replace(" ", "_", $image->getClientOriginalName());
            $request->image->move(public_path('images/category_images/'), $image_name);
            $input['image'] = $image_name;
        }
        
        $input['created_by'] = Auth::user()->id;
        $subcategory = SubCategory::create($input);
        return redirect()->route('subcategory.index')->withSuccess('Sub Category created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
