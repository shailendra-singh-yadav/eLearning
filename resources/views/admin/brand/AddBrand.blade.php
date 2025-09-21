@extends('layouts.app')
@section('content')
<div class="dashboard-content">

				<header class="title-head mb-4">
					<h1 class="h4">Add Brand</h1>					
				</header>

			<form method="post" action="{{ isset($brand) ? route('brand.update', $brand->id) : route('brand.store') }}" enctype="multipart/form-data" id="brand_form">
			  @if(isset($brand))
			    @method('PATCH') 
			  @else
			    @method('POST')
			  @endif
			  @csrf
				<div class="bg-white rounded p-4">					

					<div class="row">
						<div class="col-md-6 form-group">
							<label for="">Brand Name<span class="text-red">*</span></label>
							<input type="text" class="form-control" id="brand_name" name="brand_name" value="{{ isset($brand) ? $brand->brand_name : old('brand_name') }}" placeholder="Enter brand name here">
							@error('brand_name')
							<p style="color:red;">{{ $message }}</p>
							@enderror
						</div>
					</div>


					<div class="row">
					  <div class="col-md-6 form-group">
						<div class="mb-3">
						  <label for="formFile" class="form-label">Upload Image<span class="text-red">*</span></label>
						  <input class="form-control" type="file" name="image" id="image" onchange="readURL(this);">
						</div>
						</div>

						<div class="col-md-6 col-lg-6">
                            <div class="form-group">
                                <img id="image" class="img-thumbnail" src="{{old('image')}}" style="width: 150px; max-height: 150px; display: none;">
                            </div>

                        </div>


                        <div class="col-md-6 col-lg-6">
                            <div class="form-group">
                            @if(isset($brand) && $brand->image!='')
                                <img id="image" class="img-thumbnail" src="{{Storage::disk('s3')->url('brand_images/'.$brand->image)}}" style="width: 150px; max-height: 150px;">
                                @else 
                                <img id="image" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;">
                            @endif
                            @error('image')
					        <p style="color:red;">{{ $message }}</p>
						    @enderror
                            </div>

                        </div>


					</div>

					<div class="row">						
     					<div class="col-md-6 form-group">
							<label for="">Status<span class="text-red">*</span></label>
							@php
								$active = '';
								$inactive = ''; 
								if(isset($brand) && $brand->status == '1')
								  $active = 'selected'; 
								elseif(old('status') == '1')
								  $active = 'selected'; 

								if(isset($brand) && $brand->status == '0')
								  $inactive = 'selected'; 
								elseif(old('status') == '0')
								  $inactive = 'selected'; 

								 
							@endphp
							<select name="status" id="status" class="form-control" data-size="8" title="Select Status">
								<option value="1" {{ $active }} >Active</option>
								<option value="0" {{ $inactive }}>Inactive</option>
							</select>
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
		
	<script>
    
    var fileTypes = ['jpg','png'];  //acceptable file types
    function readURL(input) {
        if (input.files && input.files[0]) {
            // Getting filename
            var fileName = input.files[0].name;
            $('.custom-file-label').html(fileName);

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