@extends('layouts.app')
@section('content')

<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">
					<h1 class="h4">Category</h1>
     			</header>

				<div class="bg-white rounded p-4 mb-4">
					@if(session()->has('success'))
						<div class="alert alert-success">
						  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							{{ session()->get('success') }}
						  </div>
						@endif

					<header class="title-head  mb-4">
						<h4 class="mb-0">Search Category</h4>
					</header>
					<form method="GET" action="{{ route('category.search') }}" id="search_category_form" name="search_category_form">
					<div class="row">
						<div class="col-md-4 form-group">
							<label for="">Category Name</label>
							<input type="text" class="form-control" name="category_name" id="category_name" value="{{ Request::get('category_name') }}" placeholder="Enter name here">
						</div>

						<div class="col-md-4 form-group">
							<label for="">Category Slug</label>
							<input type="text" class="form-control" name="category_slug" id="category_slug" value="{{ Request::get('category_slug') }}" placeholder="Enter slug here">
						</div>
						<div class="col-md-4 form-group">
							<label for="Brand">Brand</label>
							<select name="brand" id="brand" class="form-control" data-size="8" title="Select Brand">
								<option value="">Select Brand</option>
								@foreach($brands as $brand)
								<option value="{{ $brand->id }}" @if( Request::get('brand') == $brand->id) selected="selected" @endif >{{ $brand->brand_name }}</option>
								@endforeach
							</select>

						</div>
					</div>

					<div class="row row-gap justify-content-center">
						<div class="col-6 col-lg-2 col-md-3">
							<button type="reset" onclick="location.href='{{ route('category.index') }}';" class="btn btn-outline-primary btn-block">Reset</button>
						</div>
						<div class="col-6 col-lg-2 col-md-3">
							<button type="submit" class="btn btn-primary btn-block">Search</button>
						</div>
					</div>
				</div>
				</form>

				<div class="bg-white rounded p-4">
					<header class="title-head d-flex align-items-center mb-4">
					@if($categories->count() > 0 )
							<h4 class="mb-0">Total Records : {{  $categories->count() }}</h4>
						@endif	
										
							<a href="{{route('category.create')}}" class="btn btn-outline-primary ml-auto d-flex align-items-center"><span class="icon-fill mr-1"><svg  xmlns="http://www.w3.org/2000/svg" width="15.823" height="15.823" viewBox="0 0 15.823 15.823"><g transform="translate(-3.375 -3.375)"><path d="M18.616,15.345H15.345v3.271h-1.6V15.345H10.477v-1.6h3.271V10.477h1.6v3.271h3.271Z" transform="translate(-3.26 -3.26)" fill="#17469e"/><path d="M11.286,4.972A6.311,6.311,0,1,1,6.821,6.821a6.288,6.288,0,0,1,4.465-1.849m0-1.6A7.911,7.911,0,1,0,19.2,11.286a7.91,7.91,0,0,0-7.911-7.911Z" fill="#17469e"/></g></svg></span>Add New Category</a>
					</header>
					<div class="table-responsive">
						<table class="table v-aligm-middle medium">
							<thead>
								<tr>
								    <th>S.no</th>
									<th>Category Name</th>
									<th>Category Slug</th>
									<th>Category Images</th>
									<th>Description</th>
									<th>Status</th>
									<th width="140">Action</th>											

								</tr>
							</thead>
							@if (!$categories->isEmpty())
							<tbody class="text-muted">
							@php $sn=1; @endphp
							@foreach($categories as $category)
								<tr>
									<td>{{ $sn++; }}</td>
								    <td> {{ $category->categories_name}}</td>
									<td> {{ $category->categories_slug}}</td>
									<td> {{ $category->categories_image}}</td>
									<td> {{ $category->cate_des}}</td>
									<td> 
										@if($category->status=='1')
										<span class="status is-active green">Active</span>
										@elseif($category->status=='0')
										<span class="status is-inactive red">Inactive</span>
										@endif  
									</td>
									<td>
									<a href="{{ route('category.destroy',$category->id)}}"   onclick="confirm_delete('delete-category'); return false;" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete"><img src="{{ asset('assets/images/delete.svg') }}" alt="Trash Icon"></a>
										<form id="delete-category" action="{{ route('category.destroy',$category->id) }}"  method="POST" style="display: none;">
											 @csrf
											 @method('DELETE')
										</form>
									<button type="button" onclick="location.href='{{ route('category.edit',$category->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit"><img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon"></button>
									
         								
                                    </td>
								</tr>
							@endforeach
							</tbody>
							@endif
						</table>

						
							@if ($categories->isEmpty())
								<p class="no-record mt-3 text-center"> No Record Found</p> 
							@endif
						
					</div>

				</div>
				 @if($categories->count() > 0 )
				<div class="d-flex mt-5">

					<div class="list-number">Page {{ $categories->currentPage() }} of {{ $categories->total() }}</div>
						@if ($categories->lastPage() > 1)
							<nav aria-label="Table navigation" class="w-100">
								<ul class="pagination justify-content-center">
									
									@for ($i = 1; $i <= $categories->lastPage(); $i++)
										<li class="page-item">
											<a class=" page-link {{ ($categories->currentPage() == $i) ? ' active' : '' }}" href="{{ $categories->url($i) }}">{{ $i }}</a>
										</li>
									@endfor
									<li class="{{ ($categories->currentPage() == $categories->lastPage()) ? ' disabled' : '' }}  page-item">
									<a class="page-link next" href="{{ $categories->url($categories->currentPage()+1) }}">Next</a>

						<div class="list-number">Page of 150</div>
						
							<nav aria-label="Table navigation" class="w-100">
								<ul class="pagination justify-content-center">							
									<li class="page-item"><a class="page-link active" href="#">1</a></li>
									<li class="page-item">
									<a class="page-link next" href="#">Next</a>

									</li>
								</ul>
							</nav>
						@endif
					</div>
				@endif
				

				

			</div>


@endsection