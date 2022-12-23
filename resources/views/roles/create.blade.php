@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head mb-4">

					<h1 class="h4">Add Role</h1>					

				</header>
			<form method="post" action="{{ route('roles.store') }}" autocomplete="off" >
			    @method('POST')
				@csrf
				<div class="bg-white rounded p-4">					

					<div class="row">
						<div class="col-md-6 form-group">
							<label for="">{{ __('Name') }}<span class="text-red">*</span></label>
								
							<input type="text" class="form-control" id="name" name="name" value="{{ old('name') }} " placeholder="Enter Permission Name">
							@error('name')
							<p style="color:red;">{{ $message }}</p>
							@enderror
						</div>
						

					</div>
					<div class="row">
					    @if(!$permission->isEmpty())
						<div class="col-md-6 form-group">
							<label for="">{{ __('Permission:') }}</label>
							@foreach($permission as $value)
							<br><br><div class="btn-checkbox d-inline-block">
							    <input type="checkbox" name="permission[]" value="{{$value->id}}" @if(old('permission') && in_array($value->id, old('permission'))) checked="checked" @endif  id="CheckDefine_{{ $value->id }}">
								<label for="CheckDefine_{{ $value->id }}">&nbsp;{{ $value->name }}&nbsp;</label>
							</div>
							@endforeach
							@error('permission')
							<p style="color:red;">{{ $message }}</p>
							@enderror
						</div>
						@endif
						
						<div class="col-md-6 form-group">
							<label for="">{{ __('Routes:') }}</label>
							@foreach($routes as $key=>$value)
							@if($key < 6)
							@continue
							@endif 
							<br><br><div class="btn-checkbox d-inline-block">
							    <input type="checkbox" name="route_name[]" value="{{$value}}" @if(old('route_name') && in_array($value, old('route_name'))) checked="checked" @endif  id="CheckDefine_route_{{ $value }}">
								<label for="CheckDefine_route_{{ $value }}">&nbsp;{{ $value }}&nbsp;</label>
							</div>
							@endforeach
							@error('route_name')
							<p style="color:red;">{{ $message }}</p>
							@enderror
						</div>

					</div>

					<div class="row row-gap justify-content-center mt-5 mb-4">

						<div class="col-6 col-lg-2 col-md-3">

							<button type="button"  onclick="location.href='{{ route('roles.index') }}';" class="btn btn-outline-primary btn-block">Cancel</button>

						</div>

						<div class="col-6 col-lg-2 col-md-3">

							<button type="submit" class="btn btn-primary btn-block">Submit</button>

						</div>

					</div>					
				</div>				
			</form>
		</div>
	

@endsection