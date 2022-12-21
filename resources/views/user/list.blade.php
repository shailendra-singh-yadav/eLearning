@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">

					<h1 class="h4">User</h1>

					

				</header>

				<div class="bg-white rounded p-4 mb-4">
					@if(session()->has('success'))
						<div class="alert alert-success">
						  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							{{ session()->get('success') }}
						  </div>
						@endif

					<header class="title-head  mb-4">

						<h4 class="mb-0">Search User</h4>

					</header>
					<form method="GET" action="{{ route('user.search') }}" id="search_user_form" name="search_user_form">
					

					<div class="row">

						<div class="col-md-4 form-group">

							<label for="">Name</label>

							<input type="text" name="user_name" id="user_name" value="{{ Request::get('user_name') }}" class="form-control" placeholder="Enter name here">

						</div>

						<div class="col-md-4 form-group">

							<label for="">Email</label>

							<input type="text" name="user_email" id="user_email" value="{{ Request::get('user_email') }}" class="form-control" placeholder="Enter email here">

						</div>

						<div class="col-md-4 form-group">

							<label for="role">Role</label>

							<select name="role" id="role" class="form-control" data-size="8" title="Select Role">

								<option value="">Select Role</option>
								@foreach($roles as $role)
								<option value="{{ $role->id }}" @if( Request::get('role') == $role->id) selected="selected" @endif >{{ $role->name }}</option>
								@endforeach
							</select>

						</div>

					</div>

					<div class="row row-gap justify-content-center">

						<div class="col-6 col-lg-2 col-md-3">

							<button type="button"  onclick="location.href='{{ route('user.index') }}';" class="btn btn-outline-primary btn-block">Reset</button>

						</div>

						<div class="col-6 col-lg-2 col-md-3">

							<button type="submit" class="btn btn-primary btn-block" >Search</button>

						</div>

					</div>
				</form>
					

					

				</div>

				
				<div class="bg-white rounded p-4">

					<header class="title-head d-flex align-items-center mb-4">

						@if($users->count() > 0 )
							<h4 class="mb-0">Total Records : {{  $users->count() }}</h4>
						@endif				
							<a href="{{ route('user.create') }}" class="btn btn-outline-primary ml-auto d-flex align-items-center"><span class="icon-fill mr-1"><svg  xmlns="http://www.w3.org/2000/svg" width="15.823" height="15.823" viewBox="0 0 15.823 15.823"><g transform="translate(-3.375 -3.375)"><path d="M18.616,15.345H15.345v3.271h-1.6V15.345H10.477v-1.6h3.271V10.477h1.6v3.271h3.271Z" transform="translate(-3.26 -3.26)" fill="#17469e"/><path d="M11.286,4.972A6.311,6.311,0,1,1,6.821,6.821a6.288,6.288,0,0,1,4.465-1.849m0-1.6A7.911,7.911,0,1,0,19.2,11.286a7.91,7.91,0,0,0-7.911-7.911Z" fill="#17469e"/></g></svg></span>Add New User</a>
					</header>

					<div class="table-responsive">

						<table class="table v-aligm-middle medium">

							<thead>

								<tr>
									<th>Role</th>
									<th>Name</th>
									<th>Email</th>
									<th>Phone No.</th>
									<th>User Image</th>
									<th>Status</th>
									@can('user-edit')
									    <th width="140">Action</th>	
									@endcan		

								</tr>

							</thead>
							@if (!$users->isEmpty())
							<tbody class="text-muted">
								@php $i = 1; @endphp
							     @foreach ($users as $key => $user)
								<tr>
								    <td>{{ $user->role_name }}</td>

									<td>{{ $user->name }}</td>

									<td>{{ $user->email }}</td>

									<td>{{ $user->mobile_no }}</td>

									<td><img src="{{Storage::disk('s3')->url('user_images/' . $user->user_image)}}" height="50"></td>
									<td>
									@if($user->status=='1')
									<span class="status is-active green">Active</span>
									@else
									<span class="status is-inactive red">Inactive</span>	
									@endif
									
									</td>
								@can('user-edit')
									<td>
									<!---<button type="button" onclick="{{ route('user.edit',$user->id)}}" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Delete"><img src="{{ asset('assets/images/delete.svg') }}" alt="Trash Icon"></button>--->

									<button type="button" onclick="location.href='{{ route('user.edit',$user->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit"><img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon"></button></td>
								@endcan	
								</tr>
								@endforeach
							</tbody>
						@endif
						</table>
						@if ($users->isEmpty())
								<p class="no-record mt-3 text-center"> No Record Found</p> 
							@endif
					</div>

				</div>
				
			    @if($users->count() > 0 )
				<div class="d-flex mt-5">
					<div class="list-number">Page {{ $users->currentPage() }} of {{ $users->total() }}</div>
						@if ($users->lastPage() > 1)
							<nav aria-label="Table navigation" class="w-100">
								<ul class="pagination justify-content-center">
									
									@for ($i = 1; $i <= $users->lastPage(); $i++)
										<li class="page-item">
											<a class=" page-link {{ ($users->currentPage() == $i) ? ' active' : '' }}" href="{{ $users->url($i) }}">{{ $i }}</a>
										</li>
									@endfor
									<li class="{{ ($users->currentPage() == $users->lastPage()) ? ' disabled' : '' }}  page-item">
									<a class="page-link next" href="{{ $users->url($users->currentPage()+1) }}">Next</a>
									</li>
								</ul>
							</nav>
						@endif
					</div>
				@endif
				
			</div>


@endsection