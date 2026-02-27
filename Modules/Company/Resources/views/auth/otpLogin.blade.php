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
								<h4 class="card-title mb-1">You have logged in after 7 days, Please confirm your Identification</h4>
								<div class="card-text mb-2">(OTP is valid only for 10 min.)</div>
								<form class="otp-login-form mt-2" id="otp-form" action="{{ route('company.otp.verify') }}" autocomplete="off" method="POST" action="">
									@csrf
									<div class="mb-1">
										<label for="Enter OTP" class="form-label">ENTER OTP : </label>
										<input type="hidden" name="companyuserid" value="{{$data['companyuserid']}}">
										<input type="hidden" name="mobile" value="{{$data['mobile']}}">
										<input type="hidden" name="username" value="{{$data['username']}}">
										<input type="hidden" name="password" value="{{$data['password']}}">
										<input type="text" class="form-control @error('otp') is-invalid @enderror"
											id="login-otp" name="otp" aria-describedby="otp"
											tabindex="1" autofocus value="{{ old('otp') }}" />
										@error('otp')
											<span class="invalid-feedback" role="alert">
												<strong>{{ $message }}</strong>
											</span>
										@enderror
									</div>
									<button type="submit" class="btn btn-primary w-100" tabindex="4">Submit</button>
								</form>
								<br>
								<div class="row">
									<div class="col-md-8"><a href="#" onclick="resendOTP();" class="resend">Resend OTP</a></div>
									<div class="col-md-4"><a href="#">Time: <span class="countdown"></span></a></div>
								</div>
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
		<script src="{{ asset('assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
		<script type="text/javascript">
			$(function () {
			  var pageOTPForm = $('.otp-login-form');

			  // jQuery Validation
			  // --------------------------------------------------------------------
				if (pageOTPForm.length) {
				    pageOTPForm.validate({
				      rules: {
				        'otp': {
				          required: true,
				          number: true
				        }
				      }
				    });
				}
			});
			timer();
			$('.resend').hide();
			function timer() {
				var timer2 = "{{OTP_TIMER}}";
				var interval = setInterval(function() {
					var timer = timer2.split(':');
					//by parsing integer, I avoid all extra string processing
					var minutes = parseInt(timer[0], 10);
					var seconds = parseInt(timer[1], 10);
					--seconds;
					minutes = (seconds < 0) ? --minutes : minutes;
					if ((minutes == 0 && seconds == '00')){clearInterval(interval);$('.resend').show();} 
					seconds = (seconds < 0) ? 59 : seconds;
					seconds = (seconds < 10) ? '0' + seconds : seconds;
					//minutes = (minutes < 10) ?  minutes : minutes;
					$('.countdown').html(minutes + ':' + seconds);
					timer2 = minutes + ':' + seconds;
				}, 1000);
			}
			function resendOTP() {
				var data = $('#otp-form').serialize();

				$.ajax({
                    type: 'POST',
                    url: '{{route("company.otplogin")}}',
                    data: data,
                    success: (data) => {
                    	timer();
                    	$('.resend').hide();
                        MyApp.alert({
                            type: 'success',
                            message: 'OTP has been resent successfully!!!'
                        });
                    },
                    error: function(data) {
                        console.log(data);
                        MyApp.ajax({
                            type: 'error',
                            message: data
                        });
                    }
                });
			}
		</script>
		<!-- END: Page JS-->
	@endpush
	@include('admin::layouts.panels.scripts')
</body>
<!-- END: Body-->
</html>