<?php
$first_name 		= (isset($myprofileData->firstname) && (!empty($myprofileData->firstname)) ? $myprofileData->firstname : "");
$last_name  		= (isset($myprofileData->lastname) && (!empty($myprofileData->lastname)) ? $myprofileData->lastname : "");
$name 				= $first_name.' '.$last_name;
$mobile  			= (isset($myprofileData->mobile) && (!empty($myprofileData->mobile)) ? $myprofileData->mobile : "");
$email  			= (isset($myprofileData->email) && (!empty($myprofileData->email)) ? $myprofileData->email : "");
$profile_photo  	= (isset($myprofileData->profile_photo) && (!empty($myprofileData->profile_photo)) ? $myprofileData->profile_photo : "");
$profile_photo_data = (isset($myprofileData->profile_photo_data) && (!empty($myprofileData->profile_photo_data)) ? $myprofileData->profile_photo_data:"");
?>

@extends('company::layouts/layout')

@section('title', 'My Profile')

@section('content')

<!-- BEGIN: Content-->
<div class="app-content content p-0">
	<div class="content-overlay"></div>
	<div class="header-navbar-shadow"></div>
	<div class="content-wrapper container-xxl p-0">
		<div class="content-body">
			<div class="row">
				<div class="col-12">
					<ul class="nav nav-pills mb-2">
						<!-- account -->
						<li class="nav-item">
							<a class="nav-link active" href="{{ route('company.myprofile.view-profile') }}">
								<i data-feather="user" class="font-medium-3 me-50"></i>
								<span class="fw-bold">Account</span>
							</a>
						</li>
						<!-- security -->
						<li class="nav-item">
							<a class="nav-link" href="{{ route('company.myprofile.change-password') }}">
								<i data-feather="lock" class="font-medium-3 me-50"></i>
								<span class="fw-bold">Security</span>
							</a>
						</li>
					</ul>

					<!-- profile -->
					<div class="card">
						<div class="card-header border-bottom">
							<h4 class="card-title">Profile Details</h4>
						</div>
						<div class="card-body py-2 my-25">
							<!-- form -->
							<form id="editprofile_form" class="validate-form mt-2 pt-50" enctype="multipart/form-data">
								<!-- header section -->
								<div class="col-md-6 mb-2">
									<div class="row">
										<div class="col-md-9">
											<x-input type="file" lable="Profile Image" name="profile_photo" :required="false"></x-input>
											<span class="text-danger visible">{{ $errors->first('profile_photo') }}</span>
											<div class="profile-img px-auto">
											</div>
										</div>
										<div class="col-md-3">
										<img class="img-responsive" src="@if(session()->has('PROFILE_PHOTO')) {{ session()->get('PROFILE_PHOTO') }} @else {{ asset('assets/images/portrait/small/user.png') }} @endif" alt="avatar" width="100" height="100">
										</div>
									</div>
								</div>
								
								<!--/ header section -->
								<div class="row">
									<div class="col-12 col-sm-6 mb-1">
										<label class="form-label" for="accountFirstName">First Name</label>
										<input type="text" class="form-control" id="accountFirstName" name="firstname" placeholder="John" value="<?php echo $first_name; ?>" data-msg="Please enter first name" />
									</div>
									<div class="col-12 col-sm-6 mb-1">
										<label class="form-label" for="accountLastName">Last Name</label>
										<input type="text" class="form-control" id="accountLastName" name="lastname" placeholder="John" value="<?php echo $last_name; ?>" data-msg="Please enter Last name" />
									</div>

									<div class="col-12 col-sm-6 mb-1">
										<label class="form-label" for="accountEmail">Email</label>
										<input type="email" class="form-control" id="accountEmail" name="email" placeholder="Email" value="<?php echo $email; ?>" />
									</div>

									<div class="col-12 col-sm-6 mb-1">
										<label class="form-label" for="accountPhoneNumber">Phone Number</label>
										<input type="text" class="form-control account-number-mask" id="accountPhoneNumber" name="mobile" placeholder="Phone Number" value="<?php echo $mobile; ?>" />
									</div>
									<div class="col-12">
										<button type="button" class="btn btn-primary btn-profile mt-1 me-1">Save changes</button>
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
			$(document).on('click', '.btn-profile', function() {
				var formDataSerialize = $('#editprofile_form').serialize();
				var formData = new FormData($('#editprofile_form')[0]);
				var values  = $("#editprofile_form").serialize();
				var url   = "{{ route('company.myprofile.my-profile-save') }}";
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: formData,
					cache:false,
					contentType: false,
					processData: false,
					success: function(success) {
						MyApp.alert({type:success.type,message:success.msg})
	                },
					error: function (error) {
	                   	MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
	                }
				});
			});
		});
	</script>
@endpush