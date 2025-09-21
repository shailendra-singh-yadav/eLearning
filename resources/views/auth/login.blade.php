@extends('layouts.applogin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
<div class="login-form p-0 col-7 m-auto">
	<form method="POST" action="{{ route('login') }}" autocomplete="off">
		@csrf
			<h4 class="text-primary text-uppercase mb-5">GET Started</h4>				

			<div class="form-group mb-4 input-user">
			  <input id="email" type="email" placeholder="Enter Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
				@error('email')
					<span class="invalid-feedback" role="alert">
						<strong>{{ $message }}</strong>
					</span>
				@enderror
			</div>

			<div class="form-group input-pass mb-4">

				<input id="password" type="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

				@error('password')
					<span class="invalid-feedback" role="alert">
						<strong>{{ $message }}</strong>
					</span>
				@enderror

			</div>

			<div class="d-flex align-items-center">

				<a href="#" class="text-muted medium fgt-pass">Forgot Password ?</a>						

				<input type="submit" value="Sign in" class="btn btn-primary ml-auto" >

			</div>

		</div>
		</form>
	</div>

		</div>

@endsection
