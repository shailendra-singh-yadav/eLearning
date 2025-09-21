@extends('layouts.app')
@section('content')

<div class="dashboard-content">

    <header class="title-head d-flex align-items-center mb-5">
        <h1 class="h4">Category List</h1>
    </header>

    <div class="bg-white rounded p-4 mb-4">
        @if(session()->has('success'))
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            {{ session()->get('success') }}
        </div>
        @endif

        <header class="title-head  mb-4">
            <h4 class="mb-0">Search Course Category</h4>
        </header>
        <form method="GET" action="" name="search_list_form">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="">Category Name</label>
                    <input type="text" class="form-control" name="name" id="name"
                        value="{{ Request::get('banner_name') }}" placeholder="Enter category name here">
                </div>

                <div class="col-md-4 form-group">
                    <label for="">Category Slug</label>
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
            @if($category->total() > 0 )
            <h4 class="mb-0">Total Records : {{ $category->total() }}</h4>
            @endif
            <a href="{{ route('category.create') }}" class="btn btn-outline-primary ml-auto d-flex align-items-center">
                <span class="icon-fill mr-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15.823" height="15.823" viewBox="0 0 15.823 15.823">
                        <g transform="translate(-3.375 -3.375)">
                            <path d="M18.616,15.345H15.345v3.271h-1.6V15.345H10.477v-1.6h3.271V10.477h1.6v3.271h3.271Z" transform="translate(-3.26 -3.26)" fill="#17469e" />
                            <path d="M11.286,4.972A6.311,6.311,0,1,1,6.821,6.821a6.288,6.288,0,0,1,4.465-1.849m0-1.6A7.911,7.911,0,1,0,19.2,11.286a7.91,7.91,0,0,0-7.911-7.911Z" fill="#17469e" />
                        </g>
                    </svg>
                </span>
                Add New Category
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
                        <th>Thumbnail</th>
                        <th>Description</th>
                        
                        <th width="140">Action</th>
                    </tr>
                </thead>
                @if (!$category->isEmpty())
                <tbody class="text-muted">
                    @php  
                    $sn = ($category->currentpage()-1)* $category->perpage() + 1; 
                    @endphp 
                    @foreach($category as $categories)
                    <tr>
                        <td>{{ $sn++; }}</td>
                        <td>{{ $categories->category_name }}</td>
                        <td>{{ $categories->category_slug }}</td>
                        <td>{{ $categories->sequence}}</td>
                        <td>
                            <img src="{{ url('/images/category_images/' .$categories->image) }}"width="50" height="50">
                        </td>
                        <td>
                            <img src="{{asset('images/category_images/'.$categories->thumbnail)}}" height="50" width="50">
                        </td>
                        <td>{{ $categories->description }}</td>
                        <td>
                       
						<form class="delete-category" action="{{route('category.destroy',$categories->id) }}" method="POST">
    						@csrf
    						@method('DELETE')
                           <button type="submit" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete">
                                <img src="{{ asset('assets/images/delete.svg') }}" alt="Delete Icon" />
                            </button>
						</form>

                        <button type="button" onclick="location.href='{{ route('category.edit',$categories->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit">
                            <img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon" />
                        </button>
                            
                    </tr>
                    @endforeach
                </tbody>
                @endif
            </table>


            @if ($category->isEmpty())
            <p class="no-record mt-3 text-center">No Record Found</p>
            @endif
        </div>

        <div class="d-flex mt-5">
            <div class="list-number">Page {{ $category->currentPage() }} of {{ $category->total() }}</div>
            {{ $category->links('vendor.pagination.custom') }}
        </div>
        <!-- <div class="d-flex mt-5">
            <div class="list-number">Page {{ $category->currentPage() }} of {{ $category->total() }}</div>
            {{ $category->links('pagination::bootstrap-4') }}
        </div> -->

        <!-- <div>
            <div>{{ $category->links('pagination::bootstrap-4') }}</div> 
            <div>Showing rows from 
                {{ $category->firstItem() }} to {{ $category->lastItem() }} out of {{ $category->total() }} 
            </div> 
        </div> --> 
      
    </div>
	


</div>


@endsection