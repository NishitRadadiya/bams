<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
@section('title', 'Vendor Login')
<!-- BEGIN: Head-->
<!-- END: Head-->

@section('page-style')
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/authentication.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-validation.css') }}">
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
								<div>Sign in to your account with <span class="text-uppercase"><strong>vendor</strong></span></div>
								<span><a href="{{ route('company.login') }}" class="text-uppercase"><u>switch to user mode</u></a></span>
								<div class="demo-spacing-0" style="display:none" id="ErrMsg">
									<div class="alert alert-danger mt-1 alert-validation-msg" role="alert">
										<div class="alert-body d-flex align-items-center">
											<span id="spanErrMsg"></span>
										</div>
									</div>
								</div>
								<div class="demo-spacing-0" style="display:none" id="SucessMsg">
									<div class="alert alert-success mt-1 alert-validation-msg" role="alert">
										<div class="alert-body d-flex align-items-center">
											<span id="SpanSucessMsg"></span>
										</div>
									</div>
								</div>
								<form class="auth-login-form mt-2"  autocomplete="off" method="POST" >
									@csrf
									<div class="mb-1">
										<label for="otp" class="form-label">OTP.</label>
										<input type="number" class="form-control @error('otp') is-invalid @enderror"
											id="otp" name="otp" aria-describedby="login-username"
											tabindex="1" autofocus value="{{ old('otp') }}" />
										@error('otp')
											<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
										@enderror
									</div>
									<button type="button" onClick="VerifyOTP()" class="btn btn-primary w-100" tabindex="4">Verfiy OTP</button>
								</form>
								<div class="text-center mt-1">
									<a href="#">
										<small>Login Via <span class="text-uppercase text-primary">Username</span></small>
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
<script>
	function VerifyOTP(){
		$.ajax({
			type: "POST",
			url: "{{ route('vendor.web.verify.otp') }}",
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			data: {otp: $("#otp").val()},
			success: function(result) {
				if(result)
				{
					console.log(result);
					console.log(result.status);
					if(result.code == 200){
						
						$("#SpanSucessMsg").html(result.msg);
						$("#SucessMsg").css("display","block");
						// window.location("")
						setTimeout(function() { window.location = `{{route('vendor')}}` }, 7000);
					}else{
						$("#spanErrMsg").html(result.msg);
						$("#ErrMsg").css("display","block");
					}
					
				}
			},
			error: function(jqXhr){
				
			}
		});
	}
	
</script>
</body>
<!-- END: Body-->
</html>
