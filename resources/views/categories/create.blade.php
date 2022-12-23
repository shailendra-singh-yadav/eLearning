@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head mb-4">
					<h1 class="h4">Add Category</h1>					
				</header>
			<form method="post" action="{{ isset($categories) ? route('category.update', $categories->id) : route('category.store') }}" enctype="multipart/form-data" id="categories_form">
			  @if(isset($categories))
			    @method('PATCH') 
			  @else
			    @method('POST')
			  @endif
			  @csrf
				<div class="bg-white rounded p-4">					

					<div class="row">

						<div class="col-md-6 form-group">
							<label for="">Category Name<span class="text-red">*</span></label>
							<input type="text" class="form-control" id="categories_name" name="categories_name" value="{{ isset($categories) ? $categories->categories_name : old('categories_name') }}" placeholder="Enter Category name here">
							@error('categories_name')
							<p style="color:red;">{{ $message }}</p>
							@enderror
						</div>

						<div class="col-md-6 form-group">

							<label for="">Brand<span class="text-red">*</span></label>
     						<select name="brand" id="brand" class="form-control" data-size="8" title="Select brand">
							    <option value="">Select Brand</option>
								@foreach($brands as $brand)
								<option value="{{$brand->id }}" {{ (old('brand') == $brand->id || isset($categories) && $categories->id == $brand->id) ? 'selected' : ''}}>{{($brand->brand_name)}}</option>
								@endforeach
							</select>

							@error('brand')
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
                            @if(isset($categories) && $categories->categories_image!='')
                                <img id="image" class="img-thumbnail" src="{{Storage::disk('s3')->url('cat_images/'.$categories->image)}}" style="width: 150px; max-height: 150px; ">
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
							<label for="">Description<span class="text-red">*</span></label>
								@isset($categories)
								<textarea id="cate_des" class="form-control" name="cate_des" 
								rows="4" required>{{$categories->cate_des}}</textarea>
								@else
								<textarea id="cate_des" class="form-control" name="cate_des" rows="4"></textarea>
								@endIf
								@error('cate_des')
							<p style="color:red;">{{ $message }}</p>
							@enderror
						</div>

						<div class="col-md-6 form-group">
    						<label for="">Status<span class="text-red">*</span></label>
							@php
								$active = '';
								$inactive = ''; 
								if(isset($categorie) && $categorie->status == '1')
								  $active = 'selected'; 
								elseif(old('status') == '1')
								  $active = 'selected'; 

								if(isset($categorie) && $categorie->status == '0')
								  $inactive = 'selected'; 
								elseif(old('status') == '0')
								  $inactive = 'selected'; 

								 
							@endphp

							<select name="status" id="status" class="form-control" data-size="8" title="Select Status">
								<option value="1" {{ $active }}>Active</option>
								<option value="0" {{ $inactive }}>Inactive</option>
							</select>
							@error('status')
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
                   $('#image').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
                $("#image").css("display", "block");
                $("#file_error").css("display", "none");
            }
            else { //no
                //warning
                //alert('The interest image must be a file of type: jpeg, png, jpg');
                $("#file_error").css("display", "block");
                $('#file_error').text('The  image must be a file of type: png').addClass('text-danger');
                $("#image").css("display", "none");
            }
        }
    }
</script>

@endsection