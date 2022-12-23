@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head mb-4">

					<h1 class="h4">{{ isset($permission) ? 'Edit' : 'Add'}} Permission</h1>					

				</header>
			<form method="post" action="{{ isset($permission) ? route('permissions.update', $permission->id) : route('permissions.store') }}" >
			  @if(isset($permission))
			  @method('PATCH') 
			  @else
			  @method('POST')
			  @endif
			  @csrf
				<div class="bg-white rounded p-4">					

					<div class="row">

						<div class="col-md-6 form-group">

							<label for="">{{ __('Permission Name') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="name" name="name" value="{{ isset($permission) ? $permission->name : old('name') }}" placeholder="Enter Permission Name">
							@error('name')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('Guard name') }}<span class="text-red">*</span></label>
							
							<select class="form-control" name="guard_name" id="guard_name" >
							  <option value="">Select Guard</option>
							  <option value="api" {{ isset($permission) && $permission->guard_name == 'api' ? 'selected' : old('guard_name') }} >Api</option>
							  <option value="web" {{ isset($permission) && $permission->guard_name == 'web' ? 'selected' : old('guard_name') }} >Web</option>
							</select>
							@error('guard_name')
							   <p style="color:red;">{{ $message }}</p>
							@enderror
						</div>

					</div>

					<div class="row row-gap justify-content-center mt-5 mb-4">

						<div class="col-6 col-lg-2 col-md-3">

							<button type="reset" class="btn btn-outline-primary btn-block">Reset</button>

						</div>

						<div class="col-6 col-lg-2 col-md-3">

							<button type="submit" class="btn btn-primary btn-block">Submit</button>

						</div>

					</div>					
				</div>				
			</form>
		</div>
	

@endsection