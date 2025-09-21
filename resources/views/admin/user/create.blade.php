@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head mb-4">

					<h1 class="h4">{{ isset($user) ? 'Edit' : 'Add' }}  User</h1>					

				</header>
			<form method="post" action="{{ isset($user) ? route('user.update', $user->id) : route('user.store') }}" enctype="multipart/form-data" id="user_form">
			  @if(isset($user))
			    @method('PATCH') 
			  @else
			    @method('POST')
			  @endif
			  @csrf
				<div class="bg-white rounded p-4">					

					<div class="row">

						<div class="col-md-6 form-group">

							<label for="">Name<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="name" name="name" value="{{ isset($user) ? $user->name : old('name') }}" placeholder="Enter name here">
							@error('name')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>

						<div class="col-md-6 form-group">

							<label for="">Email<span class="text-red">*</span></label>

							<input type="text" id="email" name="email" value="{{ isset($user) ? $user->email : old('email') }}" class="form-control" placeholder="Enter email here">
							@error('email')
							<p style="color:red;">{{ $message }}</p>
							@enderror	
						</div>

					</div>

					<div class="row">

						<div class="col-md-6 form-group">

							<label for="">Mobile Number<span class="text-red">*</span></label>

							<input type="tel" id="mobile_no" name="mobile_no" value="{{ isset($user) ? $user->mobile_no : old('mobile_no') }}" class="form-control" placeholder="Enter Mobile number here">	
							@error('mobile_no')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						
						<div class="col-md-6 form-group">

							<label for="">Role<span class="text-red">*</span></label>

							<select name="role" id="role" class="form-control" data-size="8" title="Select Role">
							    <option value="">Select Role</option>
								@foreach($roles as $role)
								   <option value="{{$role->id}}" {{ (old('role') == $role->id || isset($user) && $user->role==$role->id) ? 'selected' : ''}}>{{strtoupper($role->name)}}</option>
								@endforeach
							</select>
							@error('role')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>

					</div>
					<div class="row">
					  <div class="col-md-6 form-group">
						<div class="mb-3">
						  <label for="formFile" class="form-label">Upload Image<span class="text-red">*</span></label>
						  <input class="form-control" name="user_image" type="file" id="formFile" onchange="readURL(this);">
						  @error('user_image')
							<p style="color:red;">{{ $message }}</p>
						@enderror
						</div>
						</div>
						<div class="col-md-6 col-lg-6">
                            <div class="form-group">
								@if(isset($user) && $user->user_image!='')
									<img id="images" class="img-thumbnail" src="{{Storage::disk('s3')->url('user_images/' . $user->user_image)}}" style="width: 150px; max-height: 150px;">
								@else
                                <img id="images" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;">
								@endif
                            </div>
                        </div>
					</div>

					<div class="row">						

							

						<div class="col-md-6 form-group">

							<label for="">Status<span class="text-red">*</span></label>
							@php
								$active = '';
								$inactive = ''; 
								if(isset($user) && $user->status == '1')
								  $active = 'selected'; 
								elseif(old('status') == '1')
								  $active = 'selected'; 

								if(isset($user) && $user->status == '0')
								  $inactive = 'selected'; 
								elseif(old('status') == '0')
								  $inactive = 'selected'; 

								 
							@endphp

							<select name="status" id="status" class="form-control" data-size="8" title="Select Status">

								<option value="1" {{ $active }}>Active</option>

								<option value="0" {{ $inactive }}>Inactive</option>

							</select>

						</div>

					</div>

					

					<div class="row row-gap justify-content-center mt-5 mb-4">

						<div class="col-6 col-lg-2 col-md-3">

							<button type="button" onclick="location.href='{{ route('user.index') }}';" class="btn btn-outline-primary btn-block">Cancel</button>

						</div>

						<div class="col-6 col-lg-2 col-md-3">

							<button type="submit" class="btn btn-primary btn-block">Submit</button>

						</div>

					</div>					
				</div>				
			</form>
		</div>
		
	<script>
    
    var fileTypes = ['jpg','png'];  //acceptable file types

    function readURL(input) {
        if (input.files && input.files[0]) {
            // Getting filename
            var fileName = input.files[0].name;
           // $('.custom-file-label').html(fileName);

            // Getting file extension
            var extension = input.files[0].name.split('.').pop().toLowerCase(),  //file extension from input file
                
                isSuccess = fileTypes.indexOf(extension) > -1;  //is extension in acceptable types
             
            if (isSuccess) { //yes
                var reader = new FileReader();
                reader.onload = function (e) {
                   $('#images').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
                $("#images").css("display", "block");
                $("#file_error").css("display", "none");
            }
            else { //no
                //warning
                //alert('The interest image must be a file of type: jpeg, png, jpg');
                $("#file_error").css("display", "block");
                $('#file_error').text('The  image must be a file of type: png').addClass('text-danger');
                $("#images").css("display", "none");
            }
        }
    }
</script>

@endsection