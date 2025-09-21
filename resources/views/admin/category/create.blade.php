@extends('layouts.app')

@section('content')
<div class="dashboard-content">
	<header class="title-head mb-4"><h1 class="h4">{{ isset($categoryRow)?'Edit':'Add'}} Course Category</h1></header>
		<form method="post" action="{{ isset($categoryRow) ? route('category.update', $categoryRow->id) : route('category.store') }}" enctype="multipart/form-data" id="category_form">
			@if(isset($categoryRow))
			@method('PATCH') 
			@else
			@method('POST')
			@endif
			@csrf
			<div class="bg-white rounded p-4">	
				<div class="row">
					<div class="col-md-4 form-group">
						<label for="">Category Name<span class="text-red">*</span></label>
						<input type="text" class="form-control" id="category_name" name="category_name" value="{{ isset($categoryRow) ? $categoryRow->category_name : old('category_name') }}" placeholder="Enter name here">
						@error('category_name')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>
					<div class="col-md-4 form-group">
						<label for="">Category Slug<span class="text-red">*</span></label>
						<input type="text" class="form-control" id="category_slug" name="category_slug" value="{{ isset($categoryRow) ? $categoryRow->category_slug : old('category_slug') }}" placeholder="Enter category slug here">
						@error('category_slug')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>

					<div class="col-md-4 form-group">
						<label for="">Sequnce<span class="text-red">*</span></label>
						<input type="number" class="form-control" id="sequnce" name="sequence" value="{{ isset($categoryRow) ? $categoryRow->sequence : old('sequence') }}" placeholder="Enter sequence here">
						@error('sequence')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>
											
				</div>

				<div class="row">
				    <div class="col-md-6 form-group">
				        <div class="mb-3">
				            <label for="formFile" class="form-label">Upload Banner Image<span class="text-red">*</span>
				            </label><input class="form-control" type="file" name="image" id="image" value="{{ old('image') }}" onchange="readURL(this)" />
				        </div>
				        @error('image')
				        <p style="color: red;">{{ $message }}</p>
				        @enderror
				    </div>

				    <div class="col-md-6 form-group">
				        <div class="mb-3">
				            <label for="formFile" class="form-label">Upload Thumbnail Image<span class="text-red">*</span>
				            </label><input class="form-control" type="file" name="thumbnail" id="thumbnail" value="{{ old('thumbnail') }}" onchange="readURL2(this)" />
				        </div>
				        @error('thumbnail')
				        <p style="color: red;">{{ $message }}</p>
				        @enderror
				    </div>


				    <div class="col-md-6 col-lg-6">
				        <div class="form-group">
				        	<img id="image" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;" />
				        </div>
				    </div>

				    <div class="col-md-6 col-lg-6">
				        <div class="form-group">
				        	<img id="image2" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;" />
				        </div>
				    </div>

				    <div class="col-md-6 col-lg-6">
				        <div class="form-group">
				            @if(isset($categoryRow) && $categoryRow->image!='')
				            <img id="images" class="img-thumbnail" src="{{asset('images/category_images/'.$categoryRow->image)}}" style="width: 150px; max-height: 150px;" /> 
				            @else
				            <img id="images" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;" /> 
				            @endif
				        </div>
				    </div>

				    <div class="col-md-6 col-lg-6">
				        <div class="form-group">
				            @if(isset($categoryRow) && $categoryRow->thumbnail !='')
				            <img id="images2" class="img-thumbnail" src="{{ url('images/category_images/'.$categoryRow->thumbnail) }}" style="width: 150px; max-height: 150px;" /> 
				            @else
				            <img id="images2" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;" /> 
				            @endif
				        </div>
				    </div>
				   
				</div>

				<div class="row">
					<div class="col-md-12 form-group">
					    <label for="">Description<span class="text-red">*</span></label>
					    
					    <textarea id="description" class="form-control" name="description" rows="4" required>
					    	{{ isset($categoryRow) && !empty($categoryRow) ? $categoryRow->description : old('description')}}
					    </textarea>
					   
					    @error('description')
					    <p style="color: red;">{{ $message }}</p>
					    @enderror
					</div>
				</div>

				<div class="row row-gap justify-content-center mt-5 mb-4">
				    <div class="col-6 col-lg-2 col-md-3">
				        <button type="reset" onclick="location.href='{{ route('category.index') }}';"  class="btn btn-outline-primary btn-block">Cancel</button>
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
            //$('.form-label').html(fileName);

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

    
    function readURL2(input) {
        if (input.files && input.files[0]) {
            // Getting filename
            var fileName = input.files[0].name;
            //$('.form-label').html(fileName);

            // Getting file extension
            var extension = input.files[0].name.split('.').pop().toLowerCase(),  //file extension from input file
                
                isSuccess = fileTypes.indexOf(extension) > -1;  //is extension in acceptable types
             
            if (isSuccess) { //yes
                var reader = new FileReader();
                reader.onload = function (e) {
                   $('#images2').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
                $("#images2").css("display", "block");
                $("#file_error").css("display", "none");
            }
            else { //no
                //warning
                //alert('The interest image must be a file of type: jpeg, png, jpg');
                $("#file_error").css("display", "block");
                $('#file_error').text('The  image must be a file of type: png').addClass('text-danger');
                $("#images2").css("display", "none");
            }
        }
    }

   
</script>

@endsection