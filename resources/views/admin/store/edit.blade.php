@extends('layouts.app')

@section('content')
<div class="dashboard-content" id="main_store_form">

				<header class="title-head mb-4">

					<h1 class="h4">Edit Store</h1>					

				</header>
			<form method="post" action="{{ route('stores.update', $store->id)  }}" id="store_form" >
			   @method('PATCH') 
			   @csrf
				<div class="bg-white rounded p-4">					

					<div class="row">

						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Number') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="store_number" name="store_number" value="{{ isset($store) ? $store->store_number : old('store_number') }}" placeholder="Enter Store Number">
							<span id="f_store_number" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Name') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="store_name" name="store_name" value="{{ isset($store) ? $store->store_name : old('store_name') }}" placeholder="Enter Store Name">
							<span id="f_store_name" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Address') }}<span class="text-red">*</span></label>
							<textarea name="address" cols="40" rows="2" class="form-control" id="address" placeholder="Enter Store Address">{{ isset($store) ? $store->address : old('address') }}</textarea>
							<span id="f_address" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Mobile No.') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="mobile_no" name="mobile_no" value="{{ isset($store) ? $store->mobile_no : old('mobile_no') }}" placeholder="Enter Mobile No.">
							<span id="f_mobile_no" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">
						<div class="mb-3">
						  <label for="formFile" class="form-label">Upload Image<span class="text-red">*</span></label>
						  <input class="form-control" name="image" type="file" id="formFile" onchange="readURL(this);">
						  <span id="f_image" class="f_er"></span>
						  <span id="file_error"></span>
						</div>
						</div>
						<div class="col-md-6 col-lg-6">
                            <div class="form-group">
								@if(isset($store) && $store->image!='')
									<img id="store_image" class="img-thumbnail" src="{{Storage::disk('s3')->url('store_images/' . $store->image)}}" style="width: 150px; max-height: 150px;">
								@else
                                <img id="store_image" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;">
								@endif
                            </div>
                        </div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('State') }}<span class="text-red">*</span></label>
							
							<select name="state" id="state" class="form-control selectpicker"  data-live-search="true"  title="Select Pincode">
							@foreach($states as $state)
								<option value="{{ $state->id }}" {{ $store->state_id == $state->id ? 'selected' : ''}} >{{ $state->name }}</option>  
							@endforeach
								
							</select>  
							<span id="f_state" class="f_er"></span>
							
						</div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('City') }}<span class="text-red">*</span></label>
							
							<select name="city" id="city" class="form-control selectpicker" data-live-search="true" title="Select City">
								@foreach($cities as $city)
								<option value="{{ $city->id }}" {{ $store->city_id == $city->id ? 'selected' : ''}} >{{ $city->city_name }}</option>  
								@endforeach
							</select>  
							<span id="f_city" class="f_er"></span>
							<input type="hidden" name="old_city" id="old_city" value="{{ $store->city_id }}">
						</div>
						<div class="col-md-6 form-group">
							@php $selected_pincode = explode(',',$store->pincode_id) @endphp
                           <label for="">{{ __('Pincode') }}<span class="text-red">*</span></label>
							
							<select name="pincode[]" id="pincode" class="form-control selectpicker" multiple data-live-search="true" data-actions-box="true" title="Select Pincode">
								@foreach($pincodes as $pincode)
								<option value="{{ $pincode->id }}" @if(is_array($selected_pincode) && in_array($pincode->id, $selected_pincode)) selected @endif  >{{ $pincode->pincode }}</option>  
								@endforeach
							</select>  
							<span id="f_pincode" class="f_er"></span>
						</div>
						
						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Email') }}</label>

							<input type="text" class="form-control" id="email" name="email" value="{{ isset($store) ? $store->email : old('email') }}" placeholder="Enter Store Email">
							<span id="f_email" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Latitude') }}</label>

							<input type="text" class="form-control" id="latitude" name="latitude" value="{{ isset($store) ? $store->latitude : old('latitude') }}" placeholder="Enter Latitude">
							<span id="f_latitude" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Longitude') }}</label>

							<input type="text" class="form-control" id="longitude" name="longitude" value="{{ isset($store) ? $store->longitude : old('longitude') }}" placeholder="Enter Longitude">
							<span id="f_longitude" class="f_er"></span>

						</div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('Status') }}<span class="text-red">*</span></label>
							@php 
                                $active = ($store->status == '1')?'selected':''; 
                                $inactive = ($store->status == '0')?'selected':''; 
                           @endphp
							<select class="form-control" name="status" id="status" >
							  <option value="1" {{ $active }} >Active</option>
							  <option value="0" {{ $inactive }} >Inactive</option>
							</select>
							<span id="f_status" class="f_er"></span>
						</div>

					</div>

					<div class="row row-gap justify-content-center mt-5 mb-4">

						<div class="col-6 col-lg-2 col-md-3">

							<button type="button" onclick="location.href='{{ route('stores.index') }}';" class="btn btn-outline-primary btn-block">Cancel</button>

						</div>

						<div class="col-6 col-lg-2 col-md-3">

							<button type="submit" class="btn btn-primary btn-block" id="submit_btn">Submit</button>

						</div>

					</div>					
				</div>				
			</form>
		</div>
		
	<script>
	    $(document).ready(function(){
			// Get City By State 
		   $(document).on('change', '#state', function (event) {
              event.preventDefault();
			  var state_id = $(this).val();
			  if(state_id !=''){
				$.ajax({
					  type:'POST',
					  url:"{{ route('get-state-by-city') }}",
					  data: {state_id: state_id,"_token": "{{ csrf_token() }}"},
					  dataType: "json",
					  success:function(data) {
						$('#city').html(data.html);
						$('#pincode').html('');
						$('.selectpicker').selectpicker("refresh");
					  }
                });  
			  }
			});
			
			// Get Pincode  By City 
			
			$(document).on('change', '#city', function (event) {
              event.preventDefault();
			  var city_id = $(this).val();
			  if(city_id !=''){
				$.ajax({
					  type:'POST',
					  url:"{{ route('get-city-by-pincode') }}",
					  data: {city_id: city_id,"_token": "{{ csrf_token() }}"},
					  dataType: "json",
					  success:function(data) {
						$('#pincode').html(data.html);
						$('.selectpicker').selectpicker("refresh");
					  }
                });  
			  }
			});
			
			// Form Submit

        $(document).on('click', '#submit_btn', function (event) {
            event.preventDefault();
            $('#store_form').find('.f_er').html('');
           
            var formData = new FormData($("#store_form")[0]);

            $.ajax({
                url: "{{ route('stores.update', $store->id)  }}",
                type: 'POST',
                // headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                data: formData,
                dataType: 'json',
                async: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if (response.status == 0) {
                        $.each(response.errors, function (key, val) {
                            $('#store_form').find('#f_' + key).addClass(
                                'text-danger').html(val);

                        });
                        $('body, html').animate({
                            scrollTop: $('#main_store_form').offset().top
                        }, 'slow');

                    } else {
                        if (response.status == 1) {
                            $('#store_form')[0].reset();
							window.location.href="{{ route('stores.index') }}";
                           
                        }
                    }
                   
                }
            });

        });
	});
	
	 var fileTypes = ['jpg', 'jpeg', 'png'];  //acceptable file types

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
                   $('#store_image').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
                $("#store_image").css("display", "block");
                $("#file_error").css("display", "none");
            }
            else { //no
                //warning
                //alert('The interest image must be a file of type: jpeg, png, jpg');
                $("#file_error").css("display", "block");
                $('#file_error').text('The  image must be a file of type: jpeg, png, jpg').addClass('text-danger');
                $("#store_image").css("display", "none");
            }
        }
    }
	</script>
		
	
@endsection