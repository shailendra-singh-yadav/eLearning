@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-4">

					<h1 class="h4">Dashboard</h1>

					<div class="ml-auto">

						<a href="#" class="btn btn-light ml-2">Feb 10, 2021  : <span class="text-primary">Today</span></a>

						<select name="" id="" class="form-control w-auto border-0 ml-2" title="Select Branch" data-size="8">

							<option value="">Noida</option>

							<option value="">Delhi</option>

							<option value="">Faridabad</option>

							<option value="">Ghaziabad</option>

							<option value="">Haryana</option>

						</select>

					</div>

				</header>

				

				<div class="row">

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-1 dark text-white p-4 border-0">

							<div class="dropdown">

								<a href="#" class="dropdown-dots" data-toggle="dropdown">...</a>

							  <div class="dropdown-menu dropdown-menu-right">

								<a href="#" class="dropdown-item">Link 1</a>

								<a href="#" class="dropdown-item">Link 2</a>

								<a href="#" class="dropdown-item">Link 3</a>

								<a href="#" class="dropdown-item">Link 4</a>

							  </div>

							</div>

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">5341</h3>

								</div>

							</div>

							<h5 class="m-0">No. of Appointments</h5>							

						</div>

					</div>

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-2 dark text-white p-4 border-0">

							<div class="dropdown">

								<a href="#" class="dropdown-dots" data-toggle="dropdown">...</a>

							  <div class="dropdown-menu dropdown-menu-right">

								<a href="#" class="dropdown-item">Link 1</a>

								<a href="#" class="dropdown-item">Link 2</a>

								<a href="#" class="dropdown-item">Link 3</a>

								<a href="#" class="dropdown-item">Link 4</a>

							  </div>

							</div>

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">4722</h3>

								</div>

							</div>

							<h5 class="m-0">No. of Check in</h5>							

						</div>

					</div>

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-3 dark text-white p-4 border-0">

							<div class="dropdown">

								<a href="#" class="dropdown-dots" data-toggle="dropdown">...</a>

							  <div class="dropdown-menu dropdown-menu-right">

								<a href="#" class="dropdown-item">Link 1</a>

								<a href="#" class="dropdown-item">Link 2</a>

								<a href="#" class="dropdown-item">Link 3</a>

								<a href="#" class="dropdown-item">Link 4</a>

							  </div>

							</div>

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">1052</h3>

								</div>

							</div>

							<h5 class="m-0">No. of Dropouts</h5>							

						</div>

					</div>

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-4 dark text-white p-4 border-0">

							<div class="dropdown">

								<a href="#" class="dropdown-dots" data-toggle="dropdown">...</a>

							  <div class="dropdown-menu dropdown-menu-right">

								<a href="#" class="dropdown-item">Link 1</a>

								<a href="#" class="dropdown-item">Link 2</a>

								<a href="#" class="dropdown-item">Link 3</a>

								<a href="#" class="dropdown-item">Link 4</a>

							  </div>

							</div>

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">4755</h3>

								</div>

							</div>

							<h5 class="m-0">No. of Feedback</h5>							

						</div>

					</div>

				</div>

				

				<div class="row">

					<div class="col-md-8 mb-4">

						<div class="bg-white rounded p-4 h-100">

							<header class="title-head row align-items-center mb-4">								

								<h4 class="mb-0 col-md-3">Queue Data</h4>

								<div class="col-md-6">

									<ul class="nav nav-pills nav-sm justify-content-center" id="branchTab" role="tablist">

										<li class="nav-item"><a href="#BranchActive" class="nav-link active" data-toggle="tab"  role="tab">Active</a></li>

										<li class="nav-item"><a href="#BranchClosed" class="nav-link" data-toggle="tab"  role="tab">Closed</a></li>

										<li class="nav-item"><a href="#BranchWaiting" class="nav-link" data-toggle="tab"  role="tab">Waiting</a></li>

									</ul>

								</div>

								<div class="col-md-3 text-sm-right">

									<a href="branches.html" class="btn btn-sm btn-outline-primary">View All</a>

								</div>								

							</header>

							

							<div class="tab-content">

							  <div class="tab-pane fade show active" id="BranchActive" role="tabpanel">

								  <div class="table-responsive">

									<table class="table v-aligm-middle medium">

										<thead>

											<tr>

												<th>Branch Name</th>

												<th>Service</th>

												<th>Executive</th>

												<th>Booking ID</th>

												<th>Time Slot</th>											

											</tr>

										</thead>

										<tbody>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Nidhi Chauhan</td>

												<td class="text-muted">FGH253525</td>

												<td class="text-muted">03:00-04:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 5</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 3</td>

												<td class="text-muted">Chauhan Singh</td>

												<td class="text-muted">FGH253558</td>

												<td class="text-muted">04:30-05:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Nidhi Chauhan</td>

												<td class="text-muted">FGH253525</td>

												<td class="text-muted">03:00-04:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 5</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 5</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>

										</tbody>

									</table>

								</div>

							  </div>

							  <div class="tab-pane fade" id="BranchClosed" role="tabpanel">

								  <div class="table-responsive">

									<table class="table v-aligm-middle medium">

										<thead>

											<tr>

												<th>Branch Name</th>

												<th>Service</th>

												<th>Executive</th>

												<th>Booking ID</th>

												<th>Time Slot</th>											

											</tr>

										</thead>

										<tbody>											

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Nidhi Chauhan</td>

												<td class="text-muted">FGH253525</td>

												<td class="text-muted">03:00-04:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 5</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 3</td>

												<td class="text-muted">Chauhan Singh</td>

												<td class="text-muted">FGH253558</td>

												<td class="text-muted">04:30-05:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Nidhi Chauhan</td>

												<td class="text-muted">FGH253525</td>

												<td class="text-muted">03:00-04:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 5</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>





										</tbody>

									</table>

								</div>

							  </div>

							  <div class="tab-pane fade" id="BranchWaiting" role="tabpanel">

								  <div class="table-responsive">

									<table class="table v-aligm-middle medium">

										<thead>

											<tr>

												<th>Branch Name</th>

												<th>Service</th>

												<th>Executive</th>

												<th>Booking ID</th>

												<th>Time Slot</th>											

											</tr>

										</thead>

										<tbody>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>											

											<tr>

												<td>Panasonic Branch 2</td>

												<td class="text-muted">Service No. 1</td>

												<td class="text-muted">Nidhi Chauhan</td>

												<td class="text-muted">FGH253525</td>

												<td class="text-muted">03:00-04:00 PM</td>

											</tr>

											<tr>

												<td>Panasonic Branch 3</td>

												<td class="text-muted">Service No. 5</td>

												<td class="text-muted">Ravneet Tajena</td>

												<td class="text-muted">DFC025132</td>

												<td class="text-muted">02:00-03:00 PM</td>

											</tr>





										</tbody>

									</table>

								</div>

							  </div>

							</div>

						</div>

					</div>

					<div class="col-md-4 mb-4">

						<div class="bg-white rounded p-4 h-100">

							<header class="title-head d-flex align-items-center mb-4">

								<div class="mr-auto">

									<h4 class="mb-0">Serving Time</h4>

									<span class="text-muted">34 Services</span>

								</div>								

								<a href="waiting-time.html" class="btn btn-sm btn-outline-primary ml-auto">View All</a>

							</header>

							<div class="table-responsive">

								<table class="table medium">

									<thead>

										<tr>

											<th width="55%">Service Center</th>

											<th>Average Time Taken</th>

										</tr>

									</thead>

									<tbody>

										<tr>

											<td>

												<div class="d-flex">

													<div class="pr-2">

														<span class="status bg-success"></span>

													</div>

													<div class="flex-fill">

														<span class="d-block">Service center 1</span>

														<div class="d-flex align-items-center">

															<span class="text-muted small">15 mins <span class="text-black">AT</span></span> 

															<a href="#" class="btn btn-sm btn-icon btn-icon-sm p-1"><img src="images/view-icon.svg" alt="View" width="16"></a>

														</div>

													</div>

												</div>												

											</td>

											<td class="text-muted">21 mins</td>											

										</tr>

										<tr>

											<td>

												<div class="d-flex">

													<div class="pr-2">

														<span class="status bg-danger"></span>

													</div>

													<div class="flex-fill">

														<span class="d-block">Service center 4</span>

														<div class="d-flex align-items-center">

															<span class="text-muted small">30 mins <span class="text-black">AT</span></span> 

															<a href="#" class="btn btn-sm btn-icon btn-icon-sm p-1"><img src="images/view-icon.svg" alt="View" width="16"></a>

														</div>

													</div>

												</div>												

											</td>

											<td class="text-muted">21 mins</td>											

										</tr>

										<tr>

											<td>

												<div class="d-flex">

													<div class="pr-2">

														<span class="status bg-danger"></span>

													</div>

													<div class="flex-fill">

														<span class="d-block">Service center 2</span>

														<div class="d-flex align-items-center">

															<span class="text-muted small">10 mins <span class="text-black">AT</span></span> 

															<a href="#" class="btn btn-sm btn-icon btn-icon-sm p-1"><img src="images/view-icon.svg" alt="View" width="16"></a>

														</div>

													</div>

												</div>												

											</td>

											<td class="text-muted">35 mins</td>											

										</tr>

										<tr>

											<td>

												<div class="d-flex">

													<div class="pr-2">

														<span class="status bg-success"></span>

													</div>

													<div class="flex-fill">

														<span class="d-block">Service center 2</span>

														<div class="d-flex align-items-center">

															<span class="text-muted small">45 mins <span class="text-black">AT</span></span> 

															<a href="#" class="btn btn-sm btn-icon btn-icon-sm p-1"><img src="images/view-icon.svg" alt="View" width="16"></a>

														</div>

													</div>

												</div>												

											</td>

											<td class="text-muted">50 mins</td>											

										</tr>

									</tbody>

								</table>

							</div>

						</div>

					</div>

				</div>

				

				<div class="row">

					<div class="col-md-7 mb-4">

						<div class="bg-white rounded p-4 h-100">

							<header class="title-head mb-4">

								<h4 class="mb-0">Waiting Time</h4>								

							</header>

							<canvas id="LineGraph" height="130"></canvas>

						</div>

					</div>

					<div class="col-md-5 mb-4">

						<div class="bg-white branch-donut rounded p-4 h-100">

							<header class="title-head d-flex align-items-center mb-5">

								<h4 class="mb-0">Branch Performance</h4>

								<div class="ml-auto d-flex align-items-center">

									<button type="button" class="btn btn-sm btn-icon btn-outline-primary mr-1"><svg xmlns="http://www.w3.org/2000/svg" width="9.102" height="16.203" viewBox="0 0 9.102 16.203"><path d="M9,13.5l6.688,6.687L22.375,13.5" transform="translate(21.188 -7.586) rotate(90)" fill="none" stroke="#17469e" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg></button>

									<button type="button" class="btn btn-sm btn-icon btn-outline-primary"><svg xmlns="http://www.w3.org/2000/svg" width="9.102" height="16.203" viewBox="0 0 9.102 16.203"><path d="M9,13.5l6.688,6.687L22.375,13.5" transform="translate(-12.086 23.789) rotate(-90)" fill="none" stroke="#17469e" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg></button>

								</div>

							</header>

							<div class="col-sm-5 p-0 m-auto">

								<div class="doughnut relative">

									<canvas id="DoughnutGraph"></canvas>

									<h3 class="count-title">88%</h3>

								</div>								

							</div>

							

							<div class="pt-4 text-center">

								<h5 class="text-success">Positive Feedback</h5>

								<h4 class="text-uppercase bold text-black m-0">New Delhi Branch</h4>

							</div>

							

						</div>

					</div>

				</div>				

			</div>

@endsection
