@extends('layouts.app')
@section('content')

<div class="dashboard-content">

    <header class="title-head d-flex align-items-center mb-5">
        <h1 class="h4">Sub Category List</h1>
    </header>

    <div class="bg-white rounded p-4 mb-4">
        @if(session()->has('success'))
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            {{ session()->get('success') }}
        </div>
        @endif

        <header class="title-head  mb-4">
            <h4 class="mb-0">Search Sub Course Category</h4>
        </header>
        <form method="GET" action="" name="search_list_form">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="">Sub Category Name</label>
                    <input type="text" class="form-control" name="name" id="name"
                        value="{{ Request::get('banner_name') }}" placeholder="Enter category name here">
                </div>

                <div class="col-md-4 form-group">
                    <label for="">Sub Category Slug</label>
                    <input type="text" class="form-control" name="slug" id="slug"
                        value="{{ Request::get('slug') }}" placeholder="Enter slug here">
                </div>
                
            </div>

            <div class="row row-gap justify-content-center">
                <div class="col-6 col-lg-2 col-md-3">
                    <button type="reset" onclick="location.href='{{ route('category.index') }}';"
                        class="btn btn-outline-primary btn-block">Reset</button>
                </div>
                <div class="col-6 col-lg-2 col-md-3">
                    <button type="submit" class="btn btn-primary btn-block">Search</button>
                </div>
            </div>
        </form>
    </div>
    

    <div class="bg-white rounded p-4">
        <header class="title-head d-flex align-items-center mb-4">
            @if($subcategory->total() > 0 )
            <h4 class="mb-0">Total Records : {{ $subcategory->total() }}</h4>
            @endif
            <a href="{{ route('subcategory.create') }}" class="btn btn-outline-primary ml-auto d-flex align-items-center">
                <span class="icon-fill mr-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15.823" height="15.823" viewBox="0 0 15.823 15.823">
                        <g transform="translate(-3.375 -3.375)">
                            <path d="M18.616,15.345H15.345v3.271h-1.6V15.345H10.477v-1.6h3.271V10.477h1.6v3.271h3.271Z" transform="translate(-3.26 -3.26)" fill="#17469e" />
                            <path d="M11.286,4.972A6.311,6.311,0,1,1,6.821,6.821a6.288,6.288,0,0,1,4.465-1.849m0-1.6A7.911,7.911,0,1,0,19.2,11.286a7.91,7.91,0,0,0-7.911-7.911Z" fill="#17469e" />
                        </g>
                    </svg>
                </span>
                Add New Sub Category
            </a>
        </header>
        <div class="table-responsive">
            <table class="table v-aligm-middle medium">
                <thead>
                    <tr>
                        <th>S.no</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Sequence</th>
                        <th>Images</th>
                        <th>Description</th>
                        <th width="140">Action</th>
                    </tr>
                </thead>
                @if (!$subcategory->isEmpty())
                <tbody class="text-muted">
                    @php  
                    $sn = ($subcategory->currentpage()-1)* $subcategory->perpage() + 1; 
                    @endphp 
                    @foreach($subcategory as $subcategories)
                    <tr>
                        <td>{{ $sn++; }}</td>
                        <td>{{ $subcategories->subcategory_name }}</td>
                        <td>{{ $subcategories->subcategory_slug }}</td>
                        <td>{{ $subcategories->sequence}}</td>
                        <td>
                            <img src="{{ url('/images/category_images/' .$subcategories->image) }}"width="50" height="50">
                        </td>
                        
                        <td>{{ $subcategories->description }}</td>
                        <td>
                       
						<form class="delete-subcategory" action="{{route('subcategory.destroy',$subcategories->id) }}" method="POST">
    						@csrf
    						@method('DELETE')
                           <button type="submit" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete">
                                <img src="{{ asset('assets/images/delete.svg') }}" alt="Delete Icon" />
                            </button>
						</form>

                        <button type="button" onclick="location.href='{{ route('subcategory.edit',$subcategories->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit">
                            <img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon" />
                        </button>
                            
                    </tr>
                    @endforeach
                </tbody>
                @endif
            </table>


            @if ($subcategory->isEmpty())
            <p class="no-record mt-3 text-center">No Record Found</p>
            @endif
        </div>

        <div class="d-flex mt-5">
            <div class="list-number">Page {{ $subcategory->currentPage() }} of {{ $subcategory->total() }}</div>
            {{ $subcategory->links('vendor.pagination.custom') }}
        </div>
        
    </div>
	


</div>


@endsection