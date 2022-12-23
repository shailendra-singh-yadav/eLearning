@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head mb-4">

					<h1 class="h4">Add Store</h1>					

				</header>
			<form method="post" action="{{ isset($store) ? route('stores.update', $store->id) : route('stores.store') }}" >
			  @if(isset($store))
			  @method('PATCH') 
			  @else
			  @method('POST')
			  @endif
			  @csrf
				<div class="bg-white rounded p-4">					

					<div class="row">

						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Number') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="store_number" name="store_number" value="{{ isset($store) ? $store->store_number : old('store_number') }}" placeholder="Enter Store Number">
							@error('store_number')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Name') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="store_name" name="store_name" value="{{ isset($store) ? $store->store_name : old('store_name') }}" placeholder="Enter Store Name">
							@error('store_name')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Address') }}<span class="text-red">*</span></label>
							<textarea name="address" cols="40" rows="2" class="form-control" id="address" placeholder="Enter Store Address">{{ isset($store) ? $store->address : old('address') }}</textarea>
							@error('address')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Mobile No.') }}<span class="text-red">*</span></label>

							<input type="text" class="form-control" id="mobile_no" name="mobile_no" value="{{ isset($store) ? $store->mobile_no : old('mobile_no') }}" placeholder="Enter Mobile No.">
							@error('mobile_no')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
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
								@if(isset($store) && $store->image!='')
									<img id="images" class="img-thumbnail" src="{{Storage::disk('s3')->url('resturants_images/' . $store->image)}}" style="width: 150px; max-height: 150px;">
								@else
                                <img id="images" class="img-thumbnail" src="#" style="width: 150px; max-height: 150px; display: none;">
								@endif
                            </div>
                        </div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('State') }}<span class="text-red">*</span></label>
							
							<select class="form-control selectpicker"  data-live-search="true"  title="Select Pincode">
								<option value="php">PHP</option>  
								<option value="javascript">JavaScript</option>  
								<option value="java">Java</option>  
								<option value="sql">SQL</option>  
								<option value="jquery">Jquery</option>  
								<option value=".net">.Net</option>  
							</select>  
							@error('status')
							   <p style="color:red;">{{ $message }}</p>
							@enderror
						</div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('City') }}<span class="text-red">*</span></label>
							
							<select class="form-control selectpicker" data-live-search="true" title="Select Pincode">
								<option value="php">PHP</option>  
								<option value="javascript">JavaScript</option>  
								<option value="java">Java</option>  
								<option value="sql">SQL</option>  
								<option value="jquery">Jquery</option>  
								<option value=".net">.Net</option>  
							</select>  
							@error('status')
							   <p style="color:red;">{{ $message }}</p>
							@enderror
						</div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('Pincode') }}<span class="text-red">*</span></label>
							
							<select class="form-control selectpicker" multiple data-live-search="true" data-actions-box="true" title="Select Pincode">
								<option value="php">PHP</option>  
								<option value="javascript">JavaScript</option>  
								<option value="java">Java</option>  
								<option value="sql">SQL</option>  
								<option value="jquery">Jquery</option>  
								<option value=".net">.Net</option>  
							</select>  
							@error('status')
							   <p style="color:red;">{{ $message }}</p>
							@enderror
						</div>
						
						<div class="col-md-6 form-group">

							<label for="">{{ __('Store Email') }}</label>

							<input type="text" class="form-control" id="email" name="email" value="{{ isset($store) ? $store->email : old('email') }}" placeholder="Enter Store Email">
							@error('email')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Latitude') }}</label>

							<input type="text" class="form-control" id="latitude" name="latitude" value="{{ isset($store) ? $store->latitude : old('latitude') }}" placeholder="Enter Latitude">
							@error('latitude')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">

							<label for="">{{ __('Longitude') }}</label>

							<input type="text" class="form-control" id="longitude" name="longitude" value="{{ isset($store) ? $store->longitude : old('longitude') }}" placeholder="Enter Longitude">
							@error('longitude')
							<p style="color:red;">{{ $message }}</p>
							@enderror

						</div>
						<div class="col-md-6 form-group">
                           <label for="">{{ __('Status') }}<span class="text-red">*</span></label>
							
							<select class="form-control" name="status" id="status" >
							  <option value="1"  >Active</option>
							  <option value="0" >Inactive</option>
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
		
	
@endsection