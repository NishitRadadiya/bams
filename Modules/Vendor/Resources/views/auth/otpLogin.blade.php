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
								<div>Sign in to your account with <span class="text-uppercase"><strong>Vendor</strong></span></div>
								<span><a href="{{ route('company.login') }}" class="text-uppercase"><u>switch to EMPLOYEEE mode</u></a></span>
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
								<div id="div-sendotp">
									<form class="auth-login-form mt-2"  autocomplete="off" method="POST" >
										@csrf
										<div class="mb-1">
											<label for="mobile" class="form-label">Mobile No.</label>
											<input type="number" class="form-control"
												id="mobile" name="mobile" aria-describedby="login-username"
												tabindex="1" autofocus value="{{ old('mobile') }}" />
										</div>
										<button type="button" onClick="sendOTP()" class="btn btn-primary w-100" tabindex="4">Send OTP</button>
									</form>
								</div>
								<div id="div-verifyotp" style="display:none;">
									<form class="auth-login-form mt-2"  autocomplete="off" method="POST" >
										@csrf
										<div class="mb-1">
											<label for="otp" class="form-label">Enter OTP</label>
											<input type="number" class="form-control"
												id="otp" name="otp" aria-describedby="login-username"
												tabindex="1" autofocus value="{{ old('otp') }}" />
												<div class="countdown text-right"></div>
												<p class="text-right mt-2">
													<span class="resendLink" style="display: none;"><a href="javascript:void(0)" onClick="sendOTP()">Resend OTP?</a></span>
												</p>
										</div>
									<button type="button" onClick="VerifyOTP()" class="btn btn-primary w-100" tabindex="4">Verfiy OTP</button>
									</form>
								</div>
								<div class="text-center mt-1">
									<a href="{{route('vendor')}}">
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
	$(document).ready(function(){
		$('.resendLink').hide();
		$('.countdown').show();
	});

	function otpCountDown(timer2){
		var interval = setInterval(function() {
			var timer = timer2.split(':');
		  	var minutes = parseInt(timer[0], 10);
		  	var seconds = parseInt(timer[1], 10);
		  	--seconds;
		 	minutes = (seconds < 0) ? --minutes : minutes;
		  	if (minutes < 0) clearInterval(interval);
		  	seconds = (seconds < 0) ? 59 : seconds;
		  	seconds = (seconds < 10) ? '0' + seconds : seconds;
		  	if(minutes == 0 && seconds == 0){
		  		$('.countdown').hide();
		  		$('.resendLink').show();
		  		clearInterval(interval);
		  	} else {
			  	$('.countdown').html(minutes + ':' + seconds);
			  	timer2 = minutes + ':' + seconds;
			}
		}, 1000);
	}

	function sendOTP(){
		$.ajax({
			type: "POST",
			url: "{{ route('vendor.web.send.otp') }}",
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			data: {mobile: $("#mobile").val()},
			success: function(result) {
				if(result)
				{
					if(result.code == 200){
						$("#ErrMsg").css("display","none");
						$("#SpanSucessMsg").html(result.msg);
						$("#SucessMsg").css("display","block");
						$("#div-verifyotp").css("display","block"); 
						$("#div-sendotp").css("display","none");
						otpCountDown("1:00");
						$('.resendLink').hide();
						$('.countdown').show();
					}else{
						$("#SucessMsg").css("display","none");
						$("#spanErrMsg").html(result.msg);
						$("#ErrMsg").css("display","block");
					}
				}
			},
			error: function(jqXhr){
			}
		});
	}
	function VerifyOTP(){
		$.ajax({
			type: "POST",
			url: "{{ route('vendor.web.verify.otp') }}",
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			data: {otp_code: $("#otp").val(),mobile: $("#mobile").val(),web:1},
			success: function(result) {
				if(result)
				{
					if(result.code == 200){
						$("#ErrMsg").css("display","none");
						$("#SpanSucessMsg").html(result.msg);
						$("#SucessMsg").css("display","block");
						setTimeout(function() { window.location = `{{route('vendor.dashboard')}}` }, 1000);
					}else{
						$("#SucessMsg").css("display","none");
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
