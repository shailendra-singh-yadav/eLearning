@extends('layouts.app')

@section('content')
<div class="dashboard-content">
	<header class="title-head mb-4"><h1 class="h4">{{ isset($subcategoryRow)?'Edit':'Add'}} Course Sub Category</h1></header>
		<form method="post" action="{{ isset($subcategoryRow) ? route('subcategory.update', $subcategoryRow->id) : route('subcategory.store') }}" enctype="multipart/form-data" id="subcategory_form">
			@if(isset($subcategoryRow))
			@method('PATCH') 
			@else
			@method('POST')
			@endif
			@csrf
			<div class="bg-white rounded p-4">	
				<div class="row">
					<div class="col-md-6 form-group">
						<label for="">Category Name<span class="text-red">*</span></label>
						<select class="form-control" id="category_id" name="category_id">
							<option value="">Select</option>
							@foreach($categoryList as $key => $val)
							<option value="{{ $val->id }}">{{ $val->category_name }}</option>
							@endforeach
						</select>
						
						@error('category_id')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>
					<div class="col-md-6 form-group">
						<label for="">Sub Category Name<span class="text-red">*</span></label>
						<input type="text" class="form-control" id="subcategory_name" name="subcategory_name" value="{{ isset($subcategoryRow) ? $subcategoryRow->subcategory_name : old('subcategory_name') }}" placeholder="Enter name here">
						@error('subcategory_name')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>
					<div class="col-md-6 form-group">
						<label for="">Sub Category Slug<span class="text-red">*</span></label>
						<input type="text" class="form-control" id="subcategory_slug" name="subcategory_slug" value="{{ isset($subcategoryRow) ? $subcategoryRow->subcategory_slug : old('subcategory_slug') }}" placeholder="Enter slug here">
						@error('subcategory_slug')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>

					<div class="col-md-6 form-group">
						<label for="">Sequnce<span class="text-red">*</span></label>
						<input type="number" class="form-control" id="sequnce" name="sequence" value="{{ isset($subcategoryRow) ? $subcategoryRow->sequence : old('sequence') }}" placeholder="Enter sequence here">
						@error('sequence')
						<p style="color:red;">{{ $message }}</p>
						@enderror
					</div>
											
				</div>

				<div class="row">
				    <div class="col-md-12 form-group">
				        <div class="mb-3">
				            <label for="formFile" class="form-label">Upload Banner Image<span class="text-red">*</span>
				            </label><input class="form-control" type="file" name="image" id="image" value="{{ old('image') }}" onchange="readURL(this)" />
				        </div>
				        @error('image')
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
				            @if(isset($subcategoryRow) && $subcategoryRow->image!='')
				            <img id="images" class="img-thumbnail" src="{{asset('images/category_images/'.$subcategoryRow->image)}}" style="width: 150px; max-height: 150px;" /> 
				            @else
				            <img id="images" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;" /> 
				            @endif
				        </div>
				    </div>

				</div>

				<div class="row">
					<div class="col-md-12 form-group">
					    <label for="">Description<span class="text-red">*</span></label>
					    
					    <textarea id="description" class="form-control" name="description" id="editor"  rows="4" required>
					    	{{ isset($subcategoryRow) && !empty($subcategoryRow) ? $subcategoryRow->description : old('description')}}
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

   
</script>

@endsection