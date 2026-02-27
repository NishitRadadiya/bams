<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

@include('company::layouts.panels.header')
<!-- BEGIN: Body-->

<body class="horizontal-layout horizontal-menu  navbar-floating footer-static  " data-open="hover"
	data-menu="horizontal-menu" data-col="">
	<!-- BEGIN: Header-->
	@include('company::layouts.panels.navbar')
	<!-- END: Header-->

	<!-- BEGIN: Main Menu-->
	@include('company::layouts.panels.menubar')
	<!-- END: Main Menu-->

	<!-- BEGIN: Content-->
	<div class="app-content content ">
		@yield('breadcrumbs')
		<div class="content-overlay"></div>
		<div class="header-navbar-shadow"></div>
		<div class="content-wrapper container-fluid-xxl p-0">
			<div class="content-body">
				@if ($errors->any() || session()->has('message'))
				<div class="row">
					<div class="col-md-12">
						@if ($errors->any())
						<div class="alert alert-danger">
							<div class="alert-body">
								<ul>
									@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						</div>
						@endif
						@if (session()->has('message'))
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							<div class="alert-body">
								{{ session()->get('message') }}
							</div>
							<button type="button" class="btn-close" data-bs-dismiss="alert"
								aria-label="Close"></button>
						</div>
						@endif
					</div>
				</div>
				@endif
				@yield('content')
			</div>
		</div>
	</div>
	<!-- END: Content-->

	<div class="sidenav-overlay"></div>
	<div class="drag-target"></div>

	<!-- BEGIN: Footer-->
	@include('company::layouts.panels.footer')
	<!-- END: Footer-->
	<div id="loader">
		<img src="{{ asset('assets/images/loader/loader.gif') }}">
	</div>
	<div class="toast-container">
		<div id="custom_toast" class="toast basic-toast position-fixed top-0 end-0 m-2" role="alert" aria-live="assertive" aria-atomic="true">
			<div class="toast-header">
				<i id="failed_toast_icon" data-feather='x-circle' class="text-danger font-large-1 d-none"></i>
				<i id="success_toast_icon" data-feather='check-circle' class="text-success font-large-1 d-none"></i>
				<strong class="me-auto ms-2" id="custom_toast_title"></strong>
				<button type="button" class="ms-1 btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
			</div>
			<div class="toast-body" id="custom_toast_message"></div>
		</div>
	</div>

	@include('company::layouts.panels.scripts')
</body>
<!-- END: Body-->

</html>