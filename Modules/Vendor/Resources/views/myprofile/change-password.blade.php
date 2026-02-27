
@extends('vendor::layouts/layout')

@section('title', 'My Profile')

@section('content')
   
	<!-- BEGIN: Content-->
	<div class="app-content content p-0 ">
		<div class="content-overlay"></div>
		<div class="header-navbar-shadow"></div>
		<div class="content-wrapper container-xxl p-0">
		   
			<div class="content-body">
				<div class="row">
					<div class="col-12">
						<ul class="nav nav-pills mb-2">
							<!-- account -->
							<li class="nav-item">
								<a class="nav-link" href="{{ route('vendor.myprofile.view-profile') }}">
									<i data-feather="user" class="font-medium-3 me-50"></i>
									<span class="fw-bold">Account</span>
								</a>
							</li>
							<!-- security -->
							<li class="nav-item">
								<a class="nav-link active" href="{{ route('vendor.myprofile.change-password') }}">
									<i data-feather="lock" class="font-medium-3 me-50"></i>
									<span class="fw-bold">Security</span>
								</a>
							</li>
							
						</ul>

						<!-- security -->

						<div class="card">
							<div class="card-header border-bottom">
								<h4 class="card-title">Change Password</h4>
							</div>
							<div class="card-body pt-1">
								<!-- form -->
								<form class="form-validation" id="forgotusername" method="post">
									@csrf
									<div class="row">
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="account-old-password">Current password</label>
											<div class="input-group form-password-toggle input-group-merge">
												<input type="password" class="form-control" id="account-old-password" name="old_password" placeholder="Enter current password" required=""/>
												<div class="input-group-text cursor-pointer">
													<i data-feather="eye"></i>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="account-new-password">New Password</label>
											<div class="input-group form-password-toggle input-group-merge">
												<input type="password" id="account-new-password" name="new_password" class="form-control" placeholder="Enter new password" required=""/>
												<div class="input-group-text cursor-pointer">
													<i data-feather="eye"></i>
												</div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="account-retype-new-password">Confirm New Password</label>
											<div class="input-group form-password-toggle input-group-merge">
												<input type="password" class="form-control" id="account-retype-new-password" name="confirm_password" placeholder="Confirm your new password" required=""/>
												<div class="input-group-text cursor-pointer"><i data-feather="eye"></i></div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-12">
											<button type="submit" class="btn btn-primary btn-passwordchange me-1 mt-1">Save changes</button>
											<button type="reset" class="btn btn-outline-secondary mt-1">Discard</button>
										</div>
									</div>
								</form>
								<!--/ form -->
							</div>
						</div>


			</div>
		</div>
	</div>
	<!-- END: Content-->

	<div class="sidenav-overlay"></div>
	<div class="drag-target"></div>

	@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
@push('page-js')
<script>
	$(document).ready(function() {
		$(document).on('submit', 'form#forgotusername', function(e) {
			event.preventDefault();
			var old_password 				= $('input[name=old_password]').val();
		   
			var new_password 			= $('input[name=new_password]').val();
		   
			var confirm_password 				= $('input[name=confirm_password]').val();
		   
			var url 		=  "{{ route('vendor.myprofile.change-password-save') }}"; 
			if(old_password == '' && new_password == '' && confirm_password == ''){
				return false;
			}
			if(new_password == confirm_password){
				let pattern = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/;
				if (!pattern.test(new_password)) {
					MyApp.alert({ type: "error", message:  'Password must be more than 6 characters long, should contain at-least 1 Uppercase, 1 Lowercase, 1 Numeric and 1 special character.' });
					return false;
				}
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						old_password 		: old_password,
						password 		: new_password,
						confirm_password 	: confirm_password
					},
					success: function(success) {
						MyApp.alert({type:success.type,message:success.msg})
					},
					error: function (error) {
						MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
					}
				});
			} else{
				MyApp.alert({ type: "error", message:  'Confirm Password does not match with new password.	' })
			}
		});
	});
</script>
@endpush
