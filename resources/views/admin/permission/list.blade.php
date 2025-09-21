@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">

					<h1 class="h4">Permissions</h1>

				</header>

				

				<div class="bg-white rounded p-4">
					@if(session()->has('success'))
						<div class="alert alert-success">
						  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							{{ session()->get('success') }}
						  </div>
					@endif
					<header class="title-head d-flex align-items-center mb-4">
					   @if($permissionlist->count() > 0 )

						<h4 class="mb-0">Total Records : {{  $permissionlist->count() }}</h4>
						@endif
						<a href="{{ route('permissions.create') }}" class="btn btn-outline-primary ml-auto d-flex align-items-center"><span class="icon-fill mr-1"><svg  xmlns="http://www.w3.org/2000/svg" width="15.823" height="15.823" viewBox="0 0 15.823 15.823"><g transform="translate(-3.375 -3.375)"><path d="M18.616,15.345H15.345v3.271h-1.6V15.345H10.477v-1.6h3.271V10.477h1.6v3.271h3.271Z" transform="translate(-3.26 -3.26)" fill="#17469e"/><path d="M11.286,4.972A6.311,6.311,0,1,1,6.821,6.821a6.288,6.288,0,0,1,4.465-1.849m0-1.6A7.911,7.911,0,1,0,19.2,11.286a7.91,7.91,0,0,0-7.911-7.911Z" fill="#17469e"/></g></svg></span>Add New</a>

					</header>
					
					<div class="table-responsive">

						<table class="table v-aligm-middle medium m-0">

							<thead>

								<tr>
									<th >S.NO</th>
									<th>Name</th>
									<th>Guard Name</th>
									<th width="200">Action</th>											

								</tr>

							</thead>
							@if (!$permissionlist->isEmpty())
							<tbody class="text-muted">
							   @php $i = 1; @endphp
							   @foreach($permissionlist as $permission)

								<tr>
									<td>{{ $i++ }}</td>
									<td>{{$permission->name}}</td>
									<td>{{$permission->guard_name}}</td>

									<td>
									<button type="button" onclick="location.href='{{ route('permissions.edit',$permission->id) }}';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="Edit Role"><img src="{{ asset('assets/images/edit.svg') }}" alt="Edit Icon"></button></td>

								</tr>
								@endforeach
							</tbody>
							@endif
							</table>
							@if ($permissionlist->isEmpty())
								<p class="no-record mt-3 text-center"> No Record Found</p> 
							@endif
					</div>
					 
				</div>
				@if($permissionlist->count() > 0 )
				<div class="d-flex mt-5">
					<div class="list-number">Page {{ $permissionlist->currentPage() }} of {{ $permissionlist->total() }}</div>
						@if ($permissionlist->lastPage() > 1)
							<nav aria-label="Table navigation" class="w-100">
								<ul class="pagination justify-content-center">
									
									@for ($i = 1; $i <= $permissionlist->lastPage(); $i++)
										<li class="page-item">
											<a class=" page-link {{ ($permissionlist->currentPage() == $i) ? ' active' : '' }}" href="{{ $permissionlist->url($i) }}">{{ $i }}</a>
										</li>
									@endfor
									<li class="{{ ($permissionlist->currentPage() == $permissionlist->lastPage()) ? ' disabled' : '' }}  page-item">
									<a class="page-link next" href="{{ $permissionlist->url($permissionlist->currentPage()+1) }}">Next</a>
									</li>
								</ul>
							</nav>
						@endif
					</div>
				@endif
			</div>

@endsection