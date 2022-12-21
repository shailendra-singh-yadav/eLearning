@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">

					<h1 class="h4">Dashboard</h1>

					<div class="ml-auto">

						<a href="add-client.html" class="btn btn-light icon-right">Referesh <img src="images/refresh-icon.svg" width="18" height="18" alt=""></a>

						<a href="add-client.html" class="btn btn-light icon-right ml-2">Add Client <img src="images/add-user.svg" alt=""></a>

						<a href="#" class="btn btn-light ml-2">Feb 10, 2021  : <span class="text-primary">Today</span></a>

					</div>

				</header>

				

				<div class="row">

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-1 dark text-white p-4 border-0">

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">1091</h3>

								</div>

							</div>

							<h5 class="m-0">Active Clients</h5>							

						</div>

					</div>

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-2 dark text-white p-4 border-0">

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">48</h3>

								</div>

							</div>

							<h5 class="m-0">Inactive Clients</h5>							

						</div>

					</div>

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-3 dark text-white p-4 border-0">

						

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">132</h3>

								</div>

							</div>

							<h5 class="m-0">Due Renewal</h5>							

						</div>

					</div>

					<div class="col-md-3 mb-4">

						<div class="card dash-card bg-dark dash-card-4 dark text-white p-4 border-0">

							

							<div class="media align-items-center mb-3">

								<img src="images/calendar-tick.svg" alt="" class="media-img mr-3">

								<div class="media-body">

									<h3 class="m-0 counter">52</h3>

								</div>

							</div>

							<h5 class="m-0">Expired Subscription</h5>							

						</div>

					</div>

				</div>

				

				<div class="row">

					<div class="col-md-8 mb-4">

						<div class="bg-white rounded p-4 h-100">

							<header class="title-head d-flex align-items-center mb-4">

								<h4 class="mb-0">Subscription</h4>

								<div class="ml-auto d-flex align-items-center">

									<div class="d-flex align-items-center medium mr-5">

										<span class="lagend-tile mr-2" style="background-color: #f6a61d;"></span>

										<span class="flex-fill">Customers</span>							

									</div>

									<div class="d-flex align-items-center medium">

										<span class="lagend-tile mr-2" style="background-color: #3fb65f;"></span>

										<span class="flex-fill">Licenses</span>							

									</div>

								</div>

							</header>

							<canvas id="LineGraph" height="120"></canvas>

						</div>

					</div>

					<div class="col-md-4 mb-4">

						<div class="bg-white rounded p-4 h-100">

							<header class="title-head mb-5">

								<h4 class="mb-0">Customer Report</h4>								

							</header>

							<div class="col-sm-6 p-0 m-auto">

								<div class="doughnut relative">

									<canvas id="DoughnutGraph"></canvas>									

								</div>								

							</div>



							<div class="mt-4">

								<div class="d-flex align-items-center medium mb-3">

									<span class="lagend-tile mr-2" style="background-color: #f6a61d;"></span>

									<span class="flex-fill">Basic Customers</span>							

									<span class="ml-auto">3,211</span>							

								</div>

								<div class="d-flex align-items-center medium mb-3">

									<span class="lagend-tile mr-2" style="background-color: #3fb65f;"></span>

									<span class="flex-fill">Advanced Customers</span>							

									<span class="ml-auto">2,145</span>							

								</div>

								<div class="d-flex align-items-center medium">

									<span class="lagend-tile mr-2" style="background-color: #5c4e8e;"></span>

									<span class="flex-fill">Priority Customers</span>							

									<span class="ml-auto">1,114</span>							

								</div>

							</div>							

						</div>

					</div>

				</div>

				

				

				<div class="bg-white rounded p-4">

					<header class="title-head d-flex align-items-center mb-4">

						<h4 class="mb-0">Clients</h4>

						<div class="ml-5">

							<a href="#" class="btn btn-sm bg-gray text-muted">Due Renewal</a>

							<a href="#" class="btn btn-sm bg-gray text-muted ml-2">Expired</a>

						</div>

						<div class="ml-auto">

							<select class="selectpicker" data-width="150" data-style="btn-outline-primary">

								<option>Subscription</option>

							</select>

						<a href="client-manegement.html" class="btn btn-outline-primary ml-2">View All</a>

					</div>

					</header>

					<div class="table-responsive">

						<table class="table v-aligm-middle medium">

							<thead>

								<tr>

									<th>Organisation Name</th>

									<th>Domain</th>

									<th>Subscription</th>

									<th>Contact Person</th>

									<th>Contact Number</th>

									<th>Licences</th>

									<th>End Date</th>

									<th>Status</th>

									<th>Action</th>

								</tr>

							</thead>

							<tbody>

								<tr>

									<td>Organisation Name 1</td>

									<td class="text-muted">Health</td>

									<td class="text-muted">Basic</td>

									<td class="text-muted">Ravneet Tajena</td>

									<td class="text-muted">9891253526</td>

									<td class="text-muted">4</td>

									<td class="text-muted">Feb, 09th 2021</td>

									<td class="text-muted"><span class="status is-active green">Active</span></td>

									<td class="text-muted"><a href="view-client.html" class="btn btn-icon" title="View"><img src="images/view-icon.svg" alt="View"></a></td>

								</tr>

								<tr>

									<td>Organisation Name 1</td>

									<td class="text-muted">Health</td>

									<td class="text-muted">Priority</td>

									<td class="text-muted">Ravneet Tajena</td>

									<td class="text-muted">9891253526</td>

									<td class="text-muted">4</td>

									<td class="text-muted">Feb, 09th 2021</td>

									<td class="text-muted"><span class="status is-inactive red">Inactive</span></td>

									<td class="text-muted"><a href="view-client.html" class="btn btn-icon" title="View"><img src="images/view-icon.svg" alt="View"></a></td>

								</tr>

								<tr>

									<td>Organisation Name 1</td>

									<td class="text-muted">Health</td>

									<td class="text-muted">Advanced</td>

									<td class="text-muted">Ravneet Tajena</td>

									<td class="text-muted">9891253526</td>

									<td class="text-muted">8</td>

									<td class="text-muted">Feb, 09th 2021</td>

									<td class="text-muted"><span class="status is-active green">Active</span></td>

									<td class="text-muted"><a href="view-client.html" class="btn btn-icon" title="View"><img src="images/view-icon.svg" alt="View"></a></td>

								</tr>

								<tr>

									<td>Organisation Name 1</td>

									<td class="text-muted">Health</td>

									<td class="text-muted">Basic</td>

									<td class="text-muted">Ravneet Tajena</td>

									<td class="text-muted">9891253526</td>

									<td class="text-muted">3</td>

									<td class="text-muted">Feb, 09th 2021</td>

									<td class="text-muted"><span class="status is-active green">Active</span></td>

									<td class="text-muted"><a href="view-client.html" class="btn btn-icon" title="View"><img src="images/view-icon.svg" alt="View"></a></td>

								</tr>

								<tr>

									<td>Organisation Name 1</td>

									<td class="text-muted">Travel</td>

									<td class="text-muted">Basic</td>

									<td class="text-muted">Nidhi Verma</td>

									<td class="text-muted">9891253526</td>

									<td class="text-muted">4</td>

									<td class="text-muted">Feb, 09th 2021</td>

									<td class="text-muted"><span class="status is-inactive red">Inactive</span></td>

									<td class="text-muted"><a href="view-client.html" class="btn btn-icon" title="View"><img src="images/view-icon.svg" alt="View"></a></td>

								</tr>

								<tr>

									<td>Organisation Name 1</td>

									<td class="text-muted">Health</td>

									<td class="text-muted">Advanced</td>

									<td class="text-muted">Ravneet Tajena</td>

									<td class="text-muted">9891253526</td>

									<td class="text-muted">3</td>

									<td class="text-muted">Feb, 09th 2021</td>

									<td class="text-muted"><span class="status is-active green">Active</span></td>

									<td class="text-muted"><a href="view-client.html" class="btn btn-icon" title="View"><img src="images/view-icon.svg" alt="View"></a></td>

								</tr>

								

							</tbody>

						</table>

					</div>

					

				</div>

				

				

			</div>

@endsection
