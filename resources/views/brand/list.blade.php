@extends('layouts.app')
@section('content')

<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">
					<h1 class="h4">Brand</h1>
     			</header>

				<div class="bg-white rounded p-4 mb-4">
					@if(session()->has('success'))
						<div class="alert alert-success">
						  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							{{ session()->get('success') }}
						  </div>
						@endif

					<header class="title-head  mb-4">
						<h4 class="mb-0">Search Brand</h4>
					</header>
					<form method="GET" action="{{ route('brand.search') }}" id="search_brand_form" name="search_brand_form">
					
					<div class="row">
						<div class="col-md-4 form-group">
							<label for="">Name</label>
							<input type="text" class="form-control" name="brand_name" id="brand_name" placeholder="Enter brand here">
						</div>

						<div class="col-md-4 form-group">
							<label for="">Email</label>
							<input type="text" class="form-control" name="brand_slug" id="brand_slug" placeholder="Enter slug here">
						</div>

						<div class="col-md-4 form-group">
							<label for="status">Status</label>
							<select name="status" id="status" class="form-control" data-size="8" title="Select status">
								<option value="">Select Role</option>
								<option value="1">Active</option>
								<option value="0">Inactive</option>
							</select>
						</div>
					</div>

					<div class="row row-gap justify-content-center">
						<div class="col-6 col-lg-2 col-md-3">
							<button type="reset" class="btn btn-outline-primary btn-block">Reset</button>
						</div>
						<div class="col-6 col-lg-2 col-md-3">
							<button type="submit" class="btn btn-primary btn-block">Search</button>
						</div>
					</div>
				</div>
             </form>
				

				

				<div class="bg-white rounded p-4">
					<header class="title-head d-flex align-items-center mb-4">
						<h4 class="mb-0">Brand List</h4>						
							<a href="{{ route('brand.create') }}" class="btn btn-outline-primary ml-auto d-flex align-items-center"><span class="icon-fill mr-1"><svg  xmlns="http://www.w3.org/2000/svg" width="15.823" height="15.823" viewBox="0 0 15.823 15.823"><g transform="translate(-3.375 -3.375)"><path d="M18.616,15.345H15.345v3.271h-1.6V15.345H10.477v-1.6h3.271V10.477h1.6v3.271h3.271Z" transform="translate(-3.26 -3.26)" fill="#17469e"/><path d="M11.286,4.972A6.311,6.311,0,1,1,6.821,6.821a6.288,6.288,0,0,1,4.465-1.849m0-1.6A7.911,7.911,0,1,0,19.2,11.286a7.91,7.91,0,0,0-7.911-7.911Z" fill="#17469e"/></g></svg></span>Add New Brand</a>
					</header>
					<div class="table-responsive">
						<table class="table v-aligm-middle medium">
							<thead>
								<tr>
								    <th>S.no</th>
									<th>Brand Name</th>
									<th>Brand Slug</th>
									<th>Brand Images</th>
									<th>Status</th>
									<th width="140">Action</th>											

								</tr>
							</thead>
							<tbody class="text-muted">
							@php $sn=1; @endphp
							@foreach($brands as $brand)
								<tr>
								    <td>{{ $sn++; }}  </td>
									<td>{{ $brand->brand_name }}</td>
									<td>{{ $brand->brand_slug }}</td>
									<td> <img src="{{ Storage::disk('s3')->url('brand_images/'.$brand->image)}}" height="50" width="50"></td>
     								<td> 
										@if($brand->status=='1')

											<span class="status is-active green">Active</span>
										@elseif($brand->status=='0')
											<span class="status is-inactive red">Inactive</span>
										@endif  
									</td>
									<td>
									<a href="{{ route('brand.destroy',$brand->id)}}"   onclick="confirm_delete('delete-brand'); return false;" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete"><img src="{{ asset('assets/images/delete.svg') }}" alt="Trash Icon"></a>
										<form id="delete-brand" action="{{ route('brand.destroy',$brand->id) }}"  method="POST" style="display: none;">
											 @csrf
											 @method('DELETE')
										</form>
										<!--<button type="button" onclick="location.href='{{ route('brand.destroy',$brand->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete"><img src="{{ asset('assets/images/delete.svg') }}" alt="Trash Icon"></button>-->
										<button type="button" onclick="location.href='{{ route('brand.edit',$brand->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit"><img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon"></button>
								    

										<span class="status is-active green">Active</span>
										@elseif($brand->status=='0')
										<span class="status is-inactive red">Inactive</span>
										@endif  
									</td>
									<td>
									
									<form action="{{ route('brand.destroy', $brand->id) }}" method="POST">
										@method('DELETE')
										@csrf
										<button class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete"><img src="{{ asset('assets/images/delete.svg') }}" alt="Trash Icon"></button>
										<button type="button" onclick="location.href='{{ route('brand.edit',$brand->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit"><img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon"></button>
								    </form>


								</td>

								</tr>
							@endforeach
							</tbody>
					
						</table>
						
							@if ($brands->isEmpty())
								<p class="no-record mt-3 text-center"> No Record Found</p> 
							@endif 
							
					</div>

				</div>
				 @if($brands->count() > 0 )
				<div class="d-flex mt-5">
					<div class="list-number">Page {{ $brands->currentPage() }} of {{ $brands->total() }}</div>
						@if ($brands->lastPage() > 1)
							<nav aria-label="Table navigation" class="w-100">
								<ul class="pagination justify-content-center">
									
									@for ($i = 1; $i <= $brands->lastPage(); $i++)
										<li class="page-item">
											<a class=" page-link {{ ($brands->currentPage() == $i) ? ' active' : '' }}" href="{{ $brands->url($i) }}">{{ $i }}</a>
										</li>
									@endfor
									<li class="{{ ($brands->currentPage() == $brands->lastPage()) ? ' disabled' : '' }}  page-item">
									<a class="page-link next" href="{{ $brands->url($brands->currentPage()+1) }}">Next</a>
									</li>
								</ul>
							</nav>
						@endif
					</div>
				@endif
				
			</div>


@endsection