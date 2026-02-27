<?php
	$first_name  	= (isset($myprofileData->firstname) && (!empty($myprofileData->firstname)) ? $myprofileData->firstname : "");
	$last_name  	= (isset($myprofileData->lastname) && (!empty($myprofileData->lastname)) ? $myprofileData->lastname : "");
	$name 			= $first_name." ".$last_name;
	$mobile  		= (isset($myprofileData->mobile) && (!empty($myprofileData->mobile)) ? $myprofileData->mobile : "");
	$email  		= (isset($myprofileData->email) && (!empty($myprofileData->email)) ? $myprofileData->email : "");
?>

@extends('company::layouts/layout')

@section('title', 'My Profile')

@section('content')

	<!-- BEGIN: Content-->
	<div class="app-content content ">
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
								<!-- header section -->
								<div class="d-flex">
									<a href="#" class="me-25">
										<img src="asset('assets/images/portrait/small/user.png')" id="account-upload-img" class="uploadedAvatar rounded me-50" alt="profile image" height="100" width="100" />
									</a>
									<!-- upload and reset button -->
									<div class="d-flex align-items-end mt-75 ms-1">
										<div>
											<label for="account-upload" class="btn btn-sm btn-primary mb-75 me-75">Upload</label>
											<input type="file" id="account-upload" hidden accept="image/*" />
											<button type="button" id="account-reset" class="btn btn-sm btn-outline-secondary mb-75">Reset</button>
											<p class="mb-0">Allowed file types: png, jpg, jpeg.</p>
										</div>
									</div>
									<!--/ upload and reset button -->
								</div>
								<!--/ header section -->

								<!-- form -->
								<form id="editprofile_form" class="validate-form mt-2 pt-50">
									<div class="row">
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="accountFirstName">Name</label>
											<input type="text" class="form-control" id="accountFirstName" name="firstname" placeholder="John" value="<?php echo $first_name; ?>" data-msg="Please enter first name" />
										</div>
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="accountFirstName">Name</label>
											<input type="text" class="form-control" id="accountFirstName" name="lastname" placeholder="John" value="<?php echo $last_name; ?>" data-msg="Please enter Last name" />
										</div>
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="accountEmail">Email</label>
											<input type="email" class="form-control" id="accountEmail" name="email" placeholder="Email" value="<?php echo $email; ?>" />
										</div>
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="accountPhoneNumber">Phone Number</label>
											<input type="text" class="form-control account-number-mask" id="accountPhoneNumber" name="mobile" placeholder="Phone Number" value="<?php echo $mobile; ?>" />
										</div>
										<div class="col-12 col-sm-6 mb-1">
											<label class="form-label" for="branch">Branch</label>
											<select id="branch" name="branch" class="select2 form-select">
												<option value="">Select Branch</option>
												<?php
													if(isset($CompnyBranchData) && (!empty($CompnyBranchData))) {
														foreach($CompnyBranchData as $key=>$value) {
															echo '<option value="'.$value["ho_name"].'" selected>'.$value["ho_name"].'</option>';
														}
													}
												?>
											</select>
										</div>
										<div class="col-12 col-sm-6 mb-1">
											<label for="branches" class="form-label">Branches</label>
												<select class="form-control" data-allow-clear="true" data-placeholder="Select Branch List" name="branches" id="company_branch_id" required="" multiple>
												</select>
												<span class="text-danger visible">{{ $errors->first('company_branch_id') }}</span>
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
	<script type="text/javascript">
	$(document).ready(function() {
		$(document).on('click', '.btn-profile', function() {
		   var values 	= $("#editprofile_form").serialize();
		   var url      = "{{ route('company.myprofile.my-profile-save') }}";
			$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:$("#editprofile_form").serialize(),
					success: function(success) {

					}
			});
		});
		$('#company_branch_id').select2({
			ajax: {
					url: "{{ route('company.autoComplateCompanyBranch') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					type: "POST",
					data: function(params) {
						var query = {terms: params.term}
						return query;
					},
					processResults: function(data) {
						var response = $.map(data, function (obj) {
							obj.id  = obj.id;
							obj.text = obj.ho_name;
							return obj;
						});
						return {results: response}
					}
			}
		});
		@php if (isset($CompnyBranchData) && !empty($CompnyBranchData)) { @endphp
			var PreSelectedBranch = $('#company_branch_id');
			@php foreach ($CompnyBranchData as $CompnyBranch) { @endphp
				var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", true, true);
				PreSelectedBranch.append(option).trigger('change');
			@php } @endphp
		@php } @endphp
	});
	</script>
@endpush