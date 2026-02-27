<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
@section('title', 'OTP')
<!-- BEGIN: Head-->
<!-- END: Head-->

@section('page-style')
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/authentication.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-validation.css') }}">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
	<link rel="icon" type="image/x-icon" href="{{ asset('images/BAMS.ico') }}">
@endsection

@include('admin::layouts.panels.header')

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static   menu-collapsed"
	data-open="click" data-menu="vertical-menu-modern" data-col="blank-page">
	<!-- BEGIN: Content-->
	<div class="app-content content ">
		<div class="content-overlay"></div>
		<div class="header-navbar-shadow"></div>
		<div class="content-wrapper">
			<div class="content-header row">
			</div>
			<div class="content-body">
				<div class="auth-wrapper auth-basic px-2">
					<div class="auth-inner my-2">
						<!-- Login basic -->
						<div class="card mb-0">
							<div class="card-body">
								<a href="#" class="brand-logo">
									<img src="{{asset(MAIN_LOGO) }}" class="img img-responsive" width="100px" alt="BAMS" />
								</a>
								<div>{{trans('message.OTP_CONFIRMATION_MESSAGE')}} <span class="text-uppercase"></span></div>
								@if ($errors->any())
									@error('message')
										<div class="demo-spacing-0">
											<div class="alert alert-danger mt-1 alert-validation-msg" role="alert">
												<div class="alert-body d-flex align-items-center">
													<span>{{ $message }}</span>
												</div>
											</div>
										</div>
									@enderror
								@endif
								<form class="auth-login-form mt-2" action="{{ route('company.otplogin') }}" autocomplete="off" method="POST">
									@csrf
									<div class="mb-1">
										<input type="hidden" name="companyuserid" value="{{$data['companyuserid']}}">
										<input type="hidden" name="mobile" value="{{$data['mobile']}}">
										<input type="hidden" name="username" value="{{$data['username']}}">
										<input type="hidden" name="password" value="{{$data['password']}}">
										@error('otp')
											<span class="invalid-feedback" role="alert">
												<strong>{{ $message }}</strong>
											</span>
										@enderror
									</div>
									<div class="row">
										<div class="col-12 text-center">
											<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" id="regVendor" name="submit" value="submit">Yes</button>
											<a type="button" href="{{ route('company') }}" class="btn btn-outline-danger btn-cancle waves-effect">No</a>
										</div>
									</div>
								</form>
							</div>
						</div>
						<!-- /Login basic -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- END: Content-->
	@push('page-js')
		<!-- BEGIN: Page JS-->
		
	    <!-- END: Page JS-->
	@endpush
	@include('admin::layouts.panels.scripts')
</body>
<!-- END: Body-->
</html>