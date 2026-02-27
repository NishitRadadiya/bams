@extends('admin.layouts.adminlayout')
@section('content')
    <!-- Breadcrumbs-->
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="{{ADMINURL}}">Dashboard</a>
      </li>
      <li class="breadcrumb-item">
        <a href="{{route('view-customers')}}">Customers List</a>
      </li>
      <li class="breadcrumb-item active"> User Error</li>
    </ol>
	<div class="row">
		<div class="col-12">
			<div class="alert alert-danger alert-custom">OOPS !!! {{ session()->get('errormessage') }}</div>
		</div>
	</div>
@endsection