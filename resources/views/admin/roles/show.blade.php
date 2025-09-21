@extends('layouts.app')

@section('content')
<div class="dashboard-content">

				<header class="title-head d-flex align-items-center mb-5">

					<h1 class="h4">Show Role</h1>

				</header>

				

				<div class="bg-white rounded p-4">
					
					<header class="title-head d-flex align-items-center mb-4">

						<h4 class="mb-0">Role Name : {{ $role->name }}</h4>
						
					</header>
					
					<div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <strong>Permissions:</strong>
                        @if(!empty($rolePermissions))
                            @foreach($rolePermissions as $v)
                                <label class="label label-success">{{ $v->name }},</label>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <strong>Role Routes:</strong>
                        @if(!empty($role_routes))
                            @foreach($role_routes as $v)
                                <label class="label label-success">{{ $v->route_name }},</label><br>
                            @endforeach
                        @endif
                    </div>
                </div>
					 
				</div>
			</div>

@endsection