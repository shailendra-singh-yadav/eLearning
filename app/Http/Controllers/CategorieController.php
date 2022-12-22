<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManagerStatic as Image;
use DB;
use Hash;
use Illuminate\Support\Arr;

class CategorieController extends Controller
{
    public function index()
    {
        echo 'cate';
        return view('categorie/list');
    }


    public function create()
    {
        return view('brand/create');
    }

    public function store(Request $request)
    {

		
    }

}
