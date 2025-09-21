<?php
namespace App\Http\Controllers\Admin;
use DB;
use Hash;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Category;
use Illuminate\Http\Request;

use Illuminate\Support\Arr;

class CategoryController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = $this->dataListQuery($request);
        $category = $data->paginate(5);
        return view('admin.category.list',compact('category')) ;
                //->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function dataListQuery(Request $request)
    {   
        //Filter Search
        $categoryName = $request->name; 
        $categorySlug = $request->slug; 

        $category = Category::orderBy('id','desc');
        if(!empty($categoryName)) 
        {
            $category = $category->where('category_name', 'like', '%'.$categoryName.'%');
        }
        if(!empty($categorySlug)) 
        {
            $category = $category->where('category_slug', 'like', '%'.$categorySlug.'%');
        }
        return $category;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.category.create');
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
                'category_name' => 'required|string|min:2|unique:categories,category_name',
                'category_slug' => 'required|string|min:2|unique:categories,category_slug',
                'sequence' => 'required|integer|min:1',
                'thumbnail' => 'required|mimes:png,jpg,jpeg|max:2048',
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
            
           /* Storage::disk('s3')->put('images/category/', file_get_contents($image));

            $request->image->move(public_path('images/category_images/'), $image_name);
            $path = $request->file('image')->store('category_images');  // loc:Stoarge/ make folder itself
            $path = Storage::putFile('category_images', $request->file('image')); // loc:Stoarge/ make folder itself
            $path = $request->file('image')->storeAs('category_images', $request->image->getClientOriginalName()); 
            //loc:Stoarge/ make folder itself with file original names
            */
            $request->image->move(public_path('images/category_images/'), $image_name);
            $input['image'] = $image_name;
        }
        if($request->hasfile('thumbnail')) 
        {
            $rules = [
                'thumbnail' => ['mimes:jpg,jpeg,png,JPG,JPEG,PNG','max:2048'],
            ];

            $customMessages = [
                'thumbnail.mimes' => 'The user thumbnail image must be a file of type: jpeg, png, jpg',
                'thumbnail.max' => 'The user thumbnail image maximum size must not be greater than 2MB.',
            ];
            $this->validate($request, $rules, $customMessages);

            $thumbnail_image = $request->file('thumbnail');
            $thumbnail_image_name = time().'_'.str_replace(" ", "_", $thumbnail_image->getClientOriginalName());
            $request->thumbnail->move(public_path('images/category_images'), $thumbnail_image_name);
            $input['thumbnail'] = $thumbnail_image_name;
        }

        $input['created_by'] = Auth::user()->id;
        $category = Category::create($input);
        return redirect()->route('category.index')->withSuccess('Category created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function show(Banner $banner)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request,$id)
    {
        $categoryRow = Category::find($id);
        return view('admin.category.create',compact('categoryRow'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $request->validate([
                'category_name'=>'required|string|max:255|unique:categories,category_name',
                'category_slug' => 'required|string|min:2|unique:categories,category_slug',
                'sequence' => 'required|integer|min:1',
                'thumbnail' => 'nullable|required_with:thumbnail|mimes:jpg,png|max:2048',
                'image' => 'nullable|required_with:image|mimes:jpg,png|max:2048',
                'description' => 'required|min:2',
            ]
        );

        $input = $request->all();
        $category = Category::find($id)->first();
        //dd($category);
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
        if($request->hasfile('thumbnail')) 
        {
            $rules = [
                'thumbnail' => ['mimes:jpg,jpeg,png,JPG,JPEG,PNG','max:2048'],
            ];
            $customMessages = [
                'thumbnail.mimes' => 'The user thumbnail image must be a file of type: jpeg, png, jpg',
                'thumbnail.max' => 'The user thumbnail image maximum size must not be greater than 2MB.',
            ];
            $this->validate($request, $rules, $customMessages);

            $thumbnail_image = $request->file('thumbnail');
            $thumbnail_image_name = time().'_'.str_replace(" ", "_", $thumbnail_image->getClientOriginalName());
            $request->thumbnail->move(public_path('images/category_images'), $thumbnail_image_name);
            $input['thumbnail'] = $thumbnail_image_name;
        }

        $category = $category->update($input);
        return redirect()->route('category.index')->withSuccess('Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Banner  $banner
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        // echo $id;die;
        Category::find($id)->delete();
        return redirect()->back()->withSuccess('Category deleted successfully.');
    }


}
