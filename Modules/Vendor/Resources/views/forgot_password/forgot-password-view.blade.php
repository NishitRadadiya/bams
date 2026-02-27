<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
@section('title', 'Vendor Login')
<!-- BEGIN: Head-->
<!-- END: Head-->

@section('page-style')
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/authentication.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-validation.css') }}">
@endsection
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('admin::layouts.panels.header')

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern blank-page navbar-floating footer-static   menu-collapsed"
	data-open="click" data-menu="vertical-menu-modern" data-col="blank-page">

    <div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <div class="auth-wrapper auth-basic px-2">
                    <div class="auth-inner my-2">
                        <!-- Forgot Password basic -->
                        <div class="card mb-0">
                            <div class="card-body">
                                <a href="" class="brand-logo">
                                    <img src="{{asset(MAIN_LOGO) }}" class="img img-responsive" width="100px" alt="BAMS" />
                                </a>
                                <h4 class="card-title mb-1">Forgot Password? 🔒</h4>
                                <p class="card-text mb-2">Enter your email and we'll send you a new password to login in to your account.</p>
                                <form class="form-validation" id="forgotusername" method="post">
									@csrf
                                    <div class="mb-1">
                                        <label for="forgot-password-email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="forgot-password-email" name="forgot-password-email" placeholder="john@example.com" aria-describedby="forgot-password-email" tabindex="1" autofocus required=""/>
                                        <span id = "message" style="color:red;"></span>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100" id = "forgot_username" tabindex="2">Send Reset Password</button>
                                    <p class="text-center mt-2">
                                        <a href="{{ route('vendor.login') }}"> <i data-feather="chevron-left"></i> Back to login </a>
                                    </p>
                                </form>
                            </div>
                        </div>
                        <!-- /Forgot Password basic -->
                    </div>
                </div>
            </div>
        </div>
    </div>
   
    
    @include('company::layouts.panels.formvalidation')
    @push('page-js')
    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
            
        });
        
		$("form#forgotusername").submit(function(event) {
            event.preventDefault();
            var username = $('#forgot-password-email').val();
            var validator = $("form#forgotusername").validate();
            if(validator.errorList.length > 0 || username == ''){
				return false;
			}
                $.ajax({
                    url: "{{ route('vendor.forgot-username') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: { 
                        email: username
                    },
                    beforeSend: function () {
					$('.btn-forget').prop('disabled', true);
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				complete: function () {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
				},
				success: function(success) {
					$('.btn-forget').prop('disabled', false);
					MyApp.alert({type:success.type,message:success.msg})
				},
				error: function (error) {
                    console.log(error);
					$('.btn-forget').prop('disabled', false);
					MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
				}
                });
        });
    </script>
@endpush
@section('page-js')
		<!-- BEGIN: Page JS-->
		<script src="{{ asset('assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
		<script src="{{ asset('assets/js/scripts/pages/auth-login.js') }}"></script>
		<!-- END: Page JS-->
	@endsection
    @include('admin::layouts.panels.scripts')