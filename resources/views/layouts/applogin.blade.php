<!DOCTYPE html>

<!--[if IE 8]><html class="ie ie8" lang="en-US"><![endif]-->

<!--[if !(IE 8)]><!-->

<html lang="en-US">

	<!--<![endif]-->

	<head>

		<meta charset="utf-8">

		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

		<meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />

		<title>E-learing | Login</title>

		<link rel="icon" href="{{ asset('images/favicon.ico') }}">

		<link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" type="image/vnd.microsoft.icon"/>

		<link rel="preconnect" href="https://fonts.gstatic.com">

		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

		<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">

		

	</head>

	<body>

		<div class="d-flex h-100 login-wrapper">

			<div class="col-sm-6 d-flex h-100 align-items-center p-0 bg-dark text-white text-center">

					<div class="w-100 p-3">

						<h4 class="mb-5">WELCOME TO</h4>
						<h1 class="m-3">E-learing Point</h1>

					</div>

			

			</div>

			<div class="col-sm-6 d-flex align-items-center bg-white">

				@yield('content')

			</div>

		</div>	

		

	</body>

</html>