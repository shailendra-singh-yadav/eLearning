<!DOCTYPE html>

<!--[if IE 8]><html class="ie ie8" lang="en-US"><![endif]-->

<!--[if !(IE 8)]><!-->

<html lang="en-US">

	<!--<![endif]-->

	<head>

		<meta charset="utf-8">

		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

		<meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />

		<title>Panasonic | Dashboard</title>

		<link rel="icon" href="images/favicon.ico">

		<link rel="shortcut icon" href="images/favicon.ico" type="image/vnd.microsoft.icon"/>

		<link rel="preconnect" href="https://fonts.gstatic.com">

		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

		<link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">

		<link rel="stylesheet" href="css/bootstrap-select.min.css" type="text/css">

		<link rel="stylesheet" href="css/bootstrap-datepicker.min.css" type="text/css">	

		<link rel="stylesheet" href="css/style.css" type="text/css">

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

								<img src="images/bell.svg" alt="Notification icon">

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

								<img src="images/avtar.jpg" alt="Avtar" class="rounded avtar-img">

								<span class="avtar-title pl-2">Pankaj Sharma</span>

							</a>

							<div class="dropdown-menu dropdown-menu-right">

								<a href="#" class="dropdown-item">Profile</a>

								<a href="#" class="dropdown-item">Setting</a>

								<div class="dropdown-divider mb-0"></div>

								<a href="index.html" class="dropdown-item">Logout</a>								

							</div>

						</div>

				

				</div>

			</div>

		</header>

		<nav class="vertical-menu">

			<button class="nav-collapse-btn"><span></span></button>

			<div class="menu-logo">

				<a href="dashboard.html" class="navbar-brand-logo">

					<img src="images/logo.svg" alt="Panasonic">

					<span class="navbar-brand-title">QMS</span>

				 </a>

			</div>

			<div class="navbar-menu">				

				<ul class="nav flex-column" id="CollapseNav">

					<li class="nav-item"><a href="dashboard.html" class="nav-link">

						<span class="nav-icon"><img src="images/dashboard-nav.svg" alt="Dashboard Icon"></span>

						<span class="nav-title">Dashboard</span></a>

					</li>

					<li class="nav-item"><a href="javascript:void(0);" class="nav-link collapsed" data-toggle="collapse" data-target="#CollapseNavOne">

						<span class="nav-icon"><img src="images/group-nav.svg" alt="User Management"></span>

						<span class="nav-title">User Management</span></a>						

						<ul class="sub-menu collapse" id="CollapseNavOne" data-parent="#CollapseNav">

							<li class="nav-item"><a class="nav-link" href="users.html">Users</a></li>

							<li class="nav-item"><a class="nav-link" href="users-role.html">Role</a></li>

							<li class="nav-item"><a class="nav-link" href="users-permission.html">Permission</a></li>

						</ul>

					</li>

					<li class="nav-item"><a href="javascript:void(0);" class="nav-link collapsed" data-toggle="collapse" data-target="#CollapseNavTwo">

						<span class="nav-icon"><img src="images/branch-nav.svg" alt="Branch Management"></span>

						<span class="nav-title">Branch Management</span></a>

						<ul class="sub-menu collapse" id="CollapseNavTwo" data-parent="#CollapseNav">

							<li class="nav-item"><a class="nav-link" href="branches.html">Branches</a></li>

							<li class="nav-item"><a class="nav-link" href="add-branch.html">Add Branch</a></li>

						</ul>

					</li>

					<li class="nav-item active"><a href="javascript:void(0);" class="nav-link" data-toggle="collapse" data-target="#CollapseNavThree">

						<span class="nav-icon"><img src="images/report-nav.svg" alt="Reports"></span>

						<span class="nav-title">Reports</span></a>

						<ul class="sub-menu collapse show" id="CollapseNavThree" data-parent="#CollapseNav">

							<li class="nav-item"><a class="nav-link active" href="waiting-time.html">Waiting Time</a></li>

							<li class="nav-item"><a class="nav-link" href="feedback-report.html">Feedback Report</a></li>

							<li class="nav-item"><a class="nav-link" href="staff-performance.html">Staff Performance</a></li>

						</ul>

					</li>

				</ul>

			</div>

		</nav>

		<div class="dashboard">

			<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">

					<h1 class="h4">User Role</h1>

					<div class="ml-auto">

						<a href="add-user.html" class="btn btn-light icon-right">Add User <img src="images/add-user.svg" alt=""></a>

						<a href="javascript:void(0);" class="btn btn-light ml-2">Feb 10, 2021  : <span class="text-primary">Today</span>

						</a>						

					</div>

				</header>

				

				<div class="bg-white rounded p-4 mb-4">

					<header class="title-head mb-4">

						<h4 class="mb-0">Waiting Time</h4>								

					</header>

					<canvas id="LineGraph" height="70"></canvas>

				</div>



				

				<div class="bg-white rounded p-4">

					<header class="title-head d-flex align-items-center mb-4">

						<h4 class="mb-0">Waiting List</h4>						

						<div class="ml-auto d-flex">

							<select name="" id="" class="form-control w-auto mr-2">

								<option value="">Active</option>

								<option value="">Inactive</option>

							</select>

							<button type="button" class="btn btn-outline-primary d-flex align-items-center"><span class="icon-outline mr-1"><svg xmlns="http://www.w3.org/2000/svg" width="17.181" height="17.181" viewBox="0 0 17.181 17.181"><g transform="translate(-3.7 -3.7)"><path d="M20.081,22.5v3.462a1.731,1.731,0,0,1-1.731,1.731H6.231A1.731,1.731,0,0,1,4.5,25.962V22.5" transform="translate(0 -7.613)" fill="none" stroke="#17469e" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/><path d="M10.5,15l4.328,4.328L19.156,15" transform="translate(-2.538 -4.441)" fill="none" stroke="#17469e" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/><path d="M18,14.887V4.5" transform="translate(-5.709)" fill="none" stroke="#17469e" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"/></g></svg></span>Download CSV</button>

						</div>

						

					</header>

					<div class="table-responsive">

						<table class="table v-aligm-middle medium m-0">

							<thead>

								<tr>

									<th>Booking ID</th>

									<th>Service</th>																				

									<th>Customer Name</th>																				

									<th>Customer Number</th>	

									<th>Time Slot</th>	

									<th>Issues</th>	

									<th width="80">Action</th>											

								</tr>

							</thead>

							<tbody class="text-muted">

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								<tr>

									<td class="text-black">#RGD45214</td>

									<td>Service No 1</td>									

									<td>Ravneet Tajena</td>									

									<td>9822352523</td>									

									<td>02:00-03:00 PM</td>									

									<td>Phone not working properly and also...</td>									

									<td><button type="button" onclick="location.href='view-report.html';" class="btn btn-sm btn-light btn-icon pl-2 pr-2" title="View Report"><img src="images/view-icon.svg" alt="View Icon"></button></td>

								</tr>

								

								

								

							</tbody>

						</table>

					</div>

				</div>

				<div class="d-flex mt-5">

						<div class="list-number">Page 1 of 150</div>

					    <nav aria-label="Table navigation" class="w-100">

						  <ul class="pagination justify-content-center">							

							<li class="page-item"><a class="page-link active" href="#">1</a></li>

							<li class="page-item"><a class="page-link" href="#">2</a></li>

							<li class="page-item"><a class="page-link" href="#">3</a></li>

							<li class="page-item"><a class="page-link" href="#">4</a></li>

							<li class="page-item"><a class="page-link" href="#">5</a></li>

							<li class="page-item"><a class="page-link" href="#">6</a></li>

							<li class="page-item">

							  <a class="page-link next" href="#">Next</a>

							</li>

						  </ul>

						</nav>



					</div>

				

				

			</div>

		</div>

		

		<script src="js/bootstrap.bundle.min.js"></script>

		<script src="js/bootstrap-select.min.js"></script>

		<script src="js/chart.min.js"></script>

		<script src="js/waypoints.min.js"></script>

		<script src="js/jquery.counterup.min.js"></script>		

		<script src="js/bootstrap-datepicker.min.js"></script>

		<script src="js/script.js"></script>	

		<script>

	    // LineGraph

		var canvas = document.getElementById('LineGraph');

			  var chartData = {

			   type: 'line',



			   data: {

				  labels: ['10:00-11:00 AM', '11:00-11:59 AM', '12:00-01:00 PM', '01:00-02:00 PM', '02:00-03:00 PM', '03:00-04:00 PM'],

				  datasets: [{

					label: 'Waiting Time',			

							 borderColor: '#17469E',

							 borderWidth: 2,

							 pointBorderWidth: 4,

					  		 pointHoverBorderWidth: 10,

					  		 pointHoverBackgroundColor: '#17469E',						  

					  		 pointHitRadius: 10,					  

							 pointBackgroundColor: '#17469E',							

				  data: [12, 24, 32, 15, 18, 20],

							 fill: false

				  }]

			   },

			  options: {

				 responsive: true,

					plugins: {

						legend: false,

					},

				scales: {



					x: {

						display: true,

						grid: {

							display: false,

							offset: 10,

						},

						ticks: {

							font: {

								size: 11,

							}

						}



					  },

					y: {

						title: {

						display: true,

						text: 'Mins',

						align: 'center',

						color: '#000000'

					},

						max: 50,				

						min: 0,				

						ticks: {

							stepSize: 10,

							font: {

								size: 11,

							}

					  }

					}

				}

			}

			}

	  var myChart = new Chart(canvas, chartData);

		</script>

	</body>

</html>