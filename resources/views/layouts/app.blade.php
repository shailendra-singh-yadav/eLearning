<!DOCTYPE html>

<!--[if IE 8]><html class="ie ie8" lang="en-US"><![endif]-->

<!--[if !(IE 8)]><!-->

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

	<!--<![endif]-->

	<head>

		<meta charset="utf-8">

		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

		<meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
		<!-- CSRF Token -->
			<meta name="csrf-token" content="{{ csrf_token() }}">

		<title>Happy Hours | Dashboard</title>

		<link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">

		<link rel="shortcut icon" href="images/favicon.ico" type="image/vnd.microsoft.icon"/>

		<link rel="preconnect" href="https://fonts.gstatic.com">

		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

		<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">

		<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-select.min.css') }}" type="text/css">

		<link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}" type="text/css">	

		<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">

		<!--[if lt IE 9]>

		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>

		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

		<![endif]-->

		<script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>		

	</head>

	<body>

		<header class="page-topbar">

			<div class="d-flex h-100">

				<div class="topbar-search col-sm-6 p-0">

					<input type="text" class="form-control" placeholder="Search">

				</div>

				<div class="col-sm-6 p-0 d-flex justify-content-end">					

						<div class="header-notify dropdown">

							<a href="javascript:void(0);" class="nav-link" data-toggle="dropdown">

								<img src="{{ asset('assets/images/bell.svg') }}" alt="Notification icon">

								<span class="badge">3</span>

							</a>

							<div class="dropdown-menu dropdown-menu-right dropdown-lg">

								<h6 class="dropdown-item-text font-15 m-0 py-3 border-bottom d-flex justify-content-between align-items-center">

                                    Notifications <span class="badge badge-primary badge-pill">2</span>

                                </h6>

								<div class="notification-menu">

									<a href="#" class="dropdown-item py-3">

                                        <small class="float-right text-muted pl-2">2 min ago</small>

                                        <div class="media">                                            

                                            <div class="media-body align-self-center ml-2 text-truncate">

                                                <h6 class="my-0 font-weight-normal text-dark">Your order is placed</h6>

                                                <small class="text-muted mb-0">Dummy text of the printing and industry.</small>

                                            </div>

                                        </div>

                                    </a>

								</div>

							</div>

						</div>

						<div class="header-avtar dropdown">

							<a href="javascript:void(0);" class="nav-link" data-toggle="dropdown">

								<img src="{{ asset('assets/images/avtar.jpg') }}" alt="Avtar" class="rounded avtar-img">

								<span class="avtar-title pl-2">{{ auth()->user()->name }}</span>

							</a>

							<div class="dropdown-menu dropdown-menu-right">

								<a href="#" class="dropdown-item">Profile</a>

								<a href="#" class="dropdown-item">Setting</a>

								<div class="dropdown-divider mb-0"></div>
								<a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
									<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>

															

							</div>

						</div>

				

				</div>

			</div>

		</header>

		<nav class="vertical-menu">
		@php
			$role_route_array = get_role_routes(Auth::user()->roles()->pluck('id')->toArray());
								
		@endphp

			<button class="nav-collapse-btn"><span></span></button>

			<div class="menu-logo">

				<a href="{{ route('home') }}" class="navbar-brand-logo">

					<!---<img src="{{ asset('assets/images/logo.svg') }}" alt="Panasonic">--->

					<span class="navbar-brand-title">Happy Hours</span>

				 </a>

			</div>
			<!-- Start menu items -->
			<div class="navbar-menu">				

				<ul class="nav flex-column" id="CollapseNav">
					<li class="nav-item active"><a href="{{ route('home') }}" class="nav-link">
						<span class="nav-icon"><img src="{{ asset('assets/images/dashboard-nav.svg') }}" alt="Dashboard Icon"></span>
						<span class="nav-title">Dashboard</span></a>
					</li>

					<li class="nav-item"><a href="javascript:void(0);" class="nav-link collapsed" data-toggle="collapse" data-target="#CollapseNavOne">
						<span class="nav-icon"><img src="{{ asset('assets/images/group-nav.svg') }}" alt="User Management"></span>

						<span class="nav-title">User Management</span></a>						
  						<ul class="sub-menu collapse {{ (request()->is('admin/user*') || request()->is('admin/roles*') || request()->is('admin/permissions*') ) ?'show' : '' }}" id="CollapseNavOne" data-parent="#CollapseNav">
							  <li class="nav-item"><a class="nav-link {{ (request()->is('admin/user*') ) ?'active' : '' }}" href="{{ route('user.index') }}">Users</a></li>
							  <li class="nav-item"><a class="nav-link {{ (request()->is('admin/roles*') ) ?'active' : '' }}" href="{{ route('roles.index') }}">Role</a></li>
    						  <li class="nav-item"><a class="nav-link {{ (request()->is('admin/permissions*') ) ?'active' : '' }}" href="{{ route('permissions.index') }}">Permission</a></li>

						<span class="nav-title">User Management</span></a>		
						<ul class="sub-menu collapse {{ (request()->is('admin/user*') || request()->is('admin/roles*') || request()->is('admin/permissions*') ) ?'show' : '' }}" id="CollapseNavOne" data-parent="#CollapseNav">
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/user*') ) ?'active' : '' }}" href="{{ route('user.index') }}">Users</a></li>
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/roles*') ) ?'active' : '' }}" href="{{ route('roles.index') }}">Role</a></li>
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/permissions*') ) ?'active' : '' }}" href="{{ route('permissions.index') }}">Permission</a></li>

						</ul>
					</li>

					  <!--  <ul>
							  <li class="nav-item"><a class="nav-link {{ (request()->is('admin/user*') ) ?'active' : '' }}" href="{{ route('user.index') }}">Users</a></li>
							  <li class="nav-item"><a class="nav-link {{ (request()->is('admin/roles*') ) ?'active' : '' }}" href="{{ route('roles.index') }}">Role</a></li>
							  <li class="nav-item"><a class="nav-link {{ (request()->is('admin/permissions*') ) ?'active' : '' }}" href="{{ route('permissions.index') }}">Permission</a></li>
						</ul>-->

					</li>



					<li class="nav-item"><a href="javascript:void(0);" class="nav-link collapsed" data-toggle="collapse" data-target="#CollapseNavTwo">
						<span class="nav-icon"><img src="{{ asset('assets/images/branch-nav.svg') }}" alt="Branch Management"></span>
						<span class="nav-title">Brand Management</span></a>
						<ul class="sub-menu collapse {{ (request()->is('admin/brand*')|| request()->is('admin/brand*')) ? 'show' : '' }}" id="CollapseNavTwo" data-parent="#CollapseNav">
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/brand*') ) ?'active' : '' }}" href="{{route('brand.index') }}">Brand  List</a></li>
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/brand*') ) ?'active' : '' }}" href="{{route('brand.create') }}">Add Brand</a></li>
						</ul>
					</li>
			

					<li class="nav-item"><a href="javascript:void(0);" class="nav-link collapsed" data-toggle="collapse" data-target="#CollapseNavthiree">
						<span class="nav-icon"><img src="{{ asset('assets/images/branch-nav.svg') }}" alt="Branch Management"></span>
						<span class="nav-title">Categorie Management</span></a>
						<ul class="sub-menu collapse {{ (request()->is('admin/categorie*')|| request()->is('admin/categorie*')) ? 'show' : '' }}" id="CollapseNavthiree" data-parent="#CollapseNav">
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/categorie*') ) ?'active' : '' }}" href="{{ route('categorie.index')}}">Categorie List</a></li>
							<li class="nav-item"><a class="nav-link {{ (request()->is('admin/categorie*') ) ?'active' : '' }}" href="{{route('categorie.create')}}>Add Categorie</a></li>
						</ul>
					</li>

					<li class="nav-item"><a href="javascript:void(0);" class="nav-link collapsed" data-toggle="collapse" data-target="#CollapseNavThree">
						<span class="nav-icon"><img src="{{ asset('assets/images/report-nav.svg') }}" alt="Reports"></span>
						<span class="nav-title">Reports</span></a>
						<ul class="sub-menu collapse" id="CollapseNavThree" data-parent="#CollapseNav">
							<li class="nav-item"><a class="nav-link" href="waiting-time.html">Waiting Time</a></li>
							<li class="nav-item"><a class="nav-link" href="feedback-report.html">Feedback Report</a></li>
							<li class="nav-item"><a class="nav-link" href="staff-performance.html">Staff Performance</a></li>
						</ul>
					</li>


				</ul>
			</div>
		</nav>
		<!-- End menu items -->
		<div class="dashboard">
			@yield('content')
		</div>

		<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('assets/js/bootstrap-select.min.js') }}"></script>

	</body>
</html>