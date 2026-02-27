<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
@section('title', 'Vendor Login')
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
									<img src="{{ $logo }}" style="max-width: 10em;"  >
								</a>
								<div>Sign in to your account with <span class="text-uppercase"><strong>Vendor</strong></span></div>
								<span><a href="{{ route('company.login') }}" class="text-uppercase"><u>switch to Employee mode</u></a></span>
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
								<form class="auth-login-form mt-2"  autocomplete="off" method="POST" action="">
									@csrf
									<div class="mb-1">
										<label for="login-email" class="form-label">Username</label>
										<input type="text" class="form-control @error('username') is-invalid @enderror"
											id="login-username" name="username" aria-describedby="login-username"
											tabindex="1" autofocus value="{{ old('username') }}" />
										@error('username')
											<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
										@enderror
									</div>
									<div class="mb-1">
										<div class="d-flex justify-content-between">
											<label class="form-label" for="login-password">Password</label>
										</div>
										<div class="input-group input-group-merge form-password-toggle">
											<input type="password" class="form-control @error('password') is-invalid @enderror form-control-merge" id="login-password" name="password" tabindex="2" aria-describedby="login-password" />
											<span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span>
											@error('password')
												<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
											@enderror
										</div>
										<div class="text-right">
											<a href="{{ route('vendor.forgot-password.request') }}"><small>Forgot Password?</small></a>
										</div>
									</div>
									<button type="submit" class="btn btn-primary w-100" tabindex="4">Sign in</button>
								</form>
								<div class="col-md-12">
									<div class="row text-center">
										<div class="col-md-4">&nbsp;</div>
										<div class="col-md-2" data-toggle="tooltip" title="Download BAMS From Apple Store" data-placement="bottom">
											<a href="{{IOS_URL}}" target="_blank" class="nav-link dropdown-toggle text-primary fa-2x">
												<span class="">
													<i class="fab fa-app-store" aria-hidden="true"></i>
												</span>
											</a>
										</div>
										<div class="col-md-2" data-toggle="tooltip" title="Download BAMS From Google Play Store" data-placement="bottom">
											<a href="{{ANDROID_URL}}" target="_blank" class="nav-link dropdown-toggle text-primary fa-2x">
												<span class="">
													<i class="fab fa-google-play" aria-hidden="true"></i>
												</span>
											</a>
										</div>
										<div class="col-md-4">&nbsp;</div>
									</div>
								</div>
								<div class="text-center mt-1">
									<a href="{{route('vendor.opt.login.view')}}">
										<small>Login Via <span class="text-uppercase text-primary">OTP</span></small>
									</a>
								</div>
								<p class="text-center mt-2">
									<span>Do not have an account? <a href="{{ route('vendor.register') }}" target="_blank">Register</a></span>
								</p>
							</div>
						</div>
						<!-- /Login basic -->
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- END: Content-->

	@section('page-js')
		<!-- BEGIN: Page JS-->
		<script src="{{ asset('assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/js/scripts/pages/auth-login.js') }}"></script>
		<!-- END: Page JS-->
	@endsection
	@include('admin::layouts.panels.scripts')

</body>
<!-- END: Body-->
</html>
