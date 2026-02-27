<?php
$id 			= (isset($data->companyuserid) && (!empty($data->companyuserid)) ? $data->companyuserid : 0);
$first_name 	= (isset($data->firstname) && (!empty($data->firstname)) ? $data->firstname : "");
$last_name 		= (isset($data->lastname) && (!empty($data->lastname)) ? $data->lastname : "");
$username 		= (isset($data->username) && (!empty($data->username)) ? $data->username : "");
$hrms_code 		= (isset($data->orange_hrms_code) && (!empty($data->orange_hrms_code)) ? $data->orange_hrms_code : "");
$email 			= (isset($data->email) && (!empty($data->email)) ? $data->email : "");
$password 		= (isset($data->password) && (!empty($data->password)) ? $data->password : "");
$mobile 		= (isset($data->mobile) && (!empty($data->mobile)) ? $data->mobile : "");
$address 		= (isset($data->address1) && (!empty($data->address1)) ? $data->address1 : "");
$zipcode 		= (isset($data->zip) && (!empty($data->zip)) ? $data->zip : "");
$max_limit 		= (isset($data->max_limit) && (!empty($data->max_limit)) ? $data->max_limit : "");
$profile_photo 	= (isset($data->profile_photo_data) && (!empty($data->profile_photo_data)) ? $data->profile_photo_data : "");
$country_id 	= (isset($data->country_id) && (!empty($data->country_id)) ? $data->country_id : "");
$state_id 		= (isset($data->state_id) && (!empty($data->state_id)) ? $data->state_id : "");
$city_id 		= (isset($data->city) && (!empty($data->city)) ? $data->city : "");
$status 		= (isset($data->status) && (!empty($data->status)) ? $data->status : "");
$designation_id = (isset($data->designation_id) && (!empty($data->designation_id)) ? $data->designation_id : "");
$department_id 	= (isset($data->department_id) && (!empty($data->department_id)) ? $data->department_id : "");
$reporting_to 	= (isset($data->reporting_to) && (!empty($data->reporting_to)) ? $data->reporting_to : "");
$assign_to 		= (isset($data->assign_to) && (!empty($data->assign_to)) ? $data->assign_to : "");
$pettycase_enable = (isset($data->pettycase_enable) && (!empty($data->pettycase_enable)) ? $data->pettycase_enable : "");
$user_type 		= (isset($data->user_type) && (!empty($data->user_type)) ? $data->user_type : "");
?>
@extends('company::layouts/layout')

@section('title', 'User')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="user_form" action="{{ route('company.user.save') }}" method="POST" autocomplete="off" enctype="multipart/form-data" class="form-validation">
			@csrf
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">Add New User</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-3">
									<input type="hidden" name="id" value="{{$id}}">
									<x-input lable="First Name" name="first_name" value="{{$first_name}}" required="true"></x-input>
									<span class="text-danger visible">{{ $errors->first('first_name') }}</span>
								</div>
								<div class="col-md-3">
									<x-input lable="Last Name" name="last_name" value="{{$last_name}}" required="true"></x-input>
									<span class="text-danger visible">{{ $errors->first('last_name') }}</span>
								</div>
								<div class="col-md-3">
									<x-input lable="User Name" name="username" id="username" value="{{$username}}" required="true"></x-input>
									<span class="text-danger visible">{{ $errors->first('username') }}</span>
								</div>
								<div class="col-md-3">
									<x-input lable="HRMS Code" name="hrms_code" value="{{$hrms_code}}" required="true"  maxlength="10"></x-input>
									<span class="text-danger visible">{{ $errors->first('hrms_code') }}</span>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3">
									<x-input lable="Email" type="email" name="email" value="{{$email}}" required="true"></x-input>
									<span class="text-danger visible">{{ $errors->first('email') }}</span>
								</div>	
								<div class="col-md-3">
									<x-input lable="Password" type="password" name="password" id="login-password" required="true"></x-input>
									<span class="text-danger visible">{{ $errors->first('password') }}</span>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.company_mobile') }}" name="mobile"
										required="true" value="{{$mobile}}" data-numberonly  minlength="10" maxlength="10"></x-input>
									<span class="text-danger visible">{{ $errors->first('mobile') }}</span>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.address') }}" value="{{$address}}" name="address" required="true"></x-input>
									<span class="text-danger visible">{{ $errors->first('address') }}</span>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3">
									<label class="form-label" for="id_country_id"> <span class="text-danger">*</span> {{ __('admin::company.country') }}</label>
									<select data-allow-clear="true" data-placeholder="Select Country" class="select2 form-select" name="country_id" id="country_id" required="true">
										<option value="">select country</option>
										@foreach ($country as $countrys)
											<option value="{{ $countrys['country_id'] }}" @if ($country_id == $countrys['country_id']) selected @endif>{{ $countrys['country_name'] }}</option>
										@endforeach
									</select>
									<span class="text-danger visible">{{ $errors->first('country_id') }}</span>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.state') }}</label>
									<select data-allow-clear="true" data-placeholder="Select State" class="select2 form-select" name="state_id" id="state_id" required="true">
										<option value="">select state</option>
									</select>
									<span class="text-danger visible">{{ $errors->first('state_id') }}</span>
									<input type="hidden" value="{{$state_id}}" id="temp_state_id">
								</div>
								<div class="col-md-3">
									<label class="form-label" for="id_city_id"> <span class="text-danger">*</span> {{ __('admin::company.city') }}</label>
									<select data-allow-clear="true" data-placeholder="Select city" class="select2 form-select" name="city_id" id="city_id" required="true">
										<option value="">select city</option>
									</select>
									<span class="text-danger visible">{{ $errors->first('city_id') }}</span>
									<input type="hidden" value="{{$city_id}}" id="temp_city_id">
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.zipcode') }}" value="{{$zipcode}}" minlength="6" maxlength="6"
										name="zipcode" required="true">
										<span class="text-danger visible">{{ $errors->first('zipcode') }}</span>
									</x-input>
								</div>
							</div>
							<div class="row">
								<div class="col-md-3">
									<label><span class="text-danger">*</span> Status</label>
									<select name="status" class="select2" required="true">
										<option value="">Select Status</option>
										<option value="A" @if ($status == 'A') selected @endif>Active</option>
										<option value="I" @if ($status == 'I') selected @endif>Inactive</option>
									</select>
									<span class="text-danger visible">{{ $errors->first('status') }}</span>
								</div>
								<div class="col-md-3">
									<label><span class="text-danger">*</span> Department</label>
									<select name="department" class="select2" required="true" onchange="displayAssignUsers(this.value);">
										<option value="">Select Department</option>
										@foreach ($department as $departments)
											<option value="{{ $departments['id'] }}" @if ($department_id == $departments['id']) selected @endif>{{ $departments['name'] }}</option>
										@endforeach
									</select>
									<span class="text-danger visible">{{ $errors->first('department') }}</span>
								</div>
								<div class="col-md-3">
									<label><span class="text-danger">*</span> Designation</label>
									<select name="designation" id="designation" class="select2" required="true">
										<option value="">Select Designation</option>
										@foreach ($designation as $designations)
											<option value="{{ $designations['id'] }}" @if ($designation_id == $designations['id']) selected @endif>{{ $designations['name'] }}</option>
										@endforeach
									</select>
									<span class="text-danger visible">{{ $errors->first('designation') }}</span>
								</div>
								<div class="col-md-3">
									<label><span class="text-danger">*</span> Reporting To</label>
									<select name="reporting_to" id="reporting_to" class="select2" required="true">
										<option value="">Select User</option>
									</select>
									<span class="text-danger visible">{{ $errors->first('reporting_to') }}</span>
									<input type="hidden" value="{{$reporting_to}}" id="temp_reporting_to_id">
								</div>
							</div>
							<br />
							<div class="row">
								<div class="col-md-3">
									<label> Assign To</label>
									<select name="assign_to" id="assign_to" class="select2 form-select">
									</select>
									<span class="text-danger visible">{{ $errors->first('assign_to') }}</span>
									<input type="hidden" value="{{$assign_to}}" id="temp_assign_to_id">
								</div>
								<div class="col-md-3">
									<label><span class="text-danger">*</span> Role</label>
									<select name="user_type" class="select2" required="true">
										<option value="">Select Role</option>
										@foreach ($Roles as $role_data)
											<option value="{{ $role_data['group_id'] }}" @if ($role_data['group_id'] == $user_type) selected @endif>{{ $role_data['group_desc'] }}</option>
										@endforeach
									</select>
									<span class="text-danger visible">{{ $errors->first('user_type') }}</span>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.max_limit') }}" type="number" value="{{$max_limit}}" minlength="2" maxlength="12" name="max_limit" :required="false">
										<span class="text-danger visible">{{ $errors->first('max_limit') }}</span>
									</x-input>
									<span class="text-danger visible">{{ $errors->first('max_limit') }}</span>
								</div>
							</div>
							<br />
							<div class="row">
								<div class="col-md-6">
									<label for="branch"><span class="text-danger">*</span> Default Branch</label>
									<select id="primary_branch" name="primary_branch" class="select2 form-select" data-allow-clear="true" data-placeholder="Select Default Branch" required="true">
										<option value="">Select Default Branch</option>
										<?php
											if(isset($CompanyBranchData) && (!empty($CompanyBranchData)) ){
												foreach($CompanyBranchData as $key=>$value) {
													$Selected = ((isset($primary_branch_id) && $primary_branch_id == $value["id"])?" selected":"");
													echo '<option value="'.$value["id"].'"'.$Selected.'>'.$value["ho_name"].'</option>';
												}
											}
										?>
									</select>
									<span class="text-danger visible"></span>
								</div>
								<div class="col-md-6">
									<label for="branches">Allowed Branches</label>
									<select class="form-control" data-allow-clear="true" data-placeholder="Select Allowed Branches" name="secondary_branch[]" id="secondary_branch" multiple>
										<?php
											if(isset($CompanyBranchData) && (!empty($CompanyBranchData))) {
												foreach($CompanyBranchData as $key=>$value) {
													$Selected = ((isset($UserBranches) && in_array($value['id'],$UserBranches))?" selected":"");
													echo '<option value="'.$value["id"].'"'.$Selected.'>'.$value["ho_name"].'</option>';
												}
											}
										?>
									</select>
									<span class="text-danger visible"></span>
								</div>
							</div>
							<br />
							<div class="row">
								<div class="col-md-3">
									<div>
										<x-input type="file" lable="Profile Photo" name="profile_photo"
											accept="image/jpeg, image/png, image/jpg" :required="false">
										</x-input>
									</div>
								</div>
								<?php if($profile_photo != "") {?>
								<div class="col-md-3">
									<img src="{{$profile_photo}}" class="img-responsive" width="100" height="100" />
								</div>
								<?php } ?>
							</div>
							
						</div>
						
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12 text-center">
					<button class="btn btn-primary waves-effect waves-float waves-light" type="submit" >Submit</button>
					<a type="button" href="{{ route('company.user') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
				</div>
			</div>
		</form>
	</section>
	<!-- /Modern Horizontal Wizard -->
@endsection

@include('admin::layouts.panels.formvalidation')
@push('page-js')
<script>
		$(document).ready(function() {
			<?php if(!empty($id)) { ?>
				$('#login-password').prop('required',false);
				$('select[name="department"]').trigger("change");
			<?php } ?>
			var country_id = $("#country_id").val();
			if(country_id > 0) {
				$("#country_id").trigger('change');
				$("#designation").trigger('change');
			}
			var designation = $("#designation").val();
			if(designation > 0) {
				$("#designation").trigger('change');
			}
			$('#primary_branch').select2();
			$('#secondary_branch').select2();
		});

		$(document).on('change', '#country_id', function(e) {
			var id 			= $('#country_id option:selected').val();
			var url 		= "{{ route('user.country-by-state') }}";
			var state_id 	= $("#temp_state_id").val();
			$.ajax({
				url:url,
				type: "POST",
				data: {
					country_id: id,
					_token: '{{csrf_token()}}' 
				},
				dataType : 'json',
				success: function(result){
					var options = '<option>select state</option>';
					$.each(result,function(key,value){
						if(value.state_id == state_id){
							options += '<option value="' + value.state_id + '" selected>' + value.state_name + '</option>';
						}else{
							options += '<option value="' + value.state_id + '">' + value.state_name + '</option>';
						}
					});
					$("#state_id").html(options);
					$("#state_id").trigger('change');
				}
			});
		});

		function displayAssignUsers(department_id=null) {
			$('select[name=assign_to]').val(null).select2();
			var user_id = $('input[name="id"]').val();
			var assign_to_id 	= $("#temp_assign_to_id").val();
			$.ajax({
				url: "{{ route('company.user.autoComplateUserEmail') }}",
				type: "POST",
				data: {department_id: department_id, user_id: user_id, _token: '{{csrf_token()}}'},
				dataType : 'json',
				success: function(result){
					var options = '<option>Select Assign User</option>';
					$.each(result,function(key,value){
						if(value.id == assign_to_id){
							options += '<option value="' + value.id + '" selected>' + value.firstname+' '+value.lastname + '</option>';
						} else {
							options += '<option value="' + value.id + '" >' + value.firstname+' '+value.lastname + '</option>';
						}
					});
					$("#assign_to").html(options);
				}
			});
		}
		$('#user_form').submit(function (e) {
			e.preventDefault();
			var id = $("#id").val();
			if(id > 0){
				$("#login-password").attr("required",false);
			}
			if($("#login-password").val() == null){
				jQuery.validator.removeClassRules("password"); 
			}else{
				jQuery.validator.addClassRules("password"); 
			}
			if ($(this).valid()) {
				$.ajax({
					url: $(this).attr('action'),
					type: $(this).attr('method'),
					data: new FormData(this),
					cache: false,
					contentType: false,
					processData: false,
					beforeSend: function () {
						spinner.show();
						$(this).css({ 'opacity': '0.3' });
					},
					complete: function () {
						spinner.hide();
						$(this).css({ 'opacity': 'unset' });
					},
					success: function (response) {
						window.location.href = "{{ route('company.user')}}";
					},
					error: function (xhr, status, error) {
						let e = JSON.parse(xhr.responseText);
						$.each(e.errors, function( index, value ) {
							MyApp.alert({ type: 'error', message: value });
						});
					}
				});
			}
		});
		$(document).on('change', '#state_id', function(e) {
			var id 		= $('#state_id option:selected').val();
			var url 	= "{{ route('user.state-by-city') }}";
			var city 	= $("#temp_city_id").val();
			$.ajax({
				url:url,
				type: "POST",
				data: {
					state_id: id,
					_token: '{{csrf_token()}}' 
				},
				dataType : 'json',
				success: function(result){
					var options = '<option>select city</option>';
					$.each(result,function(key,value){
						if(value.city_id == city){
							options += '<option value="' + value.city_id + '" selected>' + value.city + '</option>';
						} else {
							options += '<option value="' + value.city_id + '" >' + value.city + '</option>';
						}
					});
					$("#city_id").html(options);
				}
			});
		});
		$(document).on('change', '#designation', function(e) {
			var designation_id 			= $('#designation option:selected').val();
			var url 					= "{{ route('user.reporting.user') }}";
			var temp_reporting_to_id 	= $("#temp_reporting_to_id").val();
			var companyuserid 			= '<?php echo $id; ?>';
			$.ajax({
				url:url,
				type: "POST",
				data: {
					designation_id: designation_id,
					companyuserid: companyuserid,
					_token: '{{csrf_token()}}' 
				},
				dataType : 'json',
				success: function(result){
					var options = '';
					$.each(result,function(key,value){
						if(value.id == temp_reporting_to_id){
							options += '<option value="' + value.id + '" selected>' + value.name + '</option>';
						} else {
							options += '<option value="' + value.id + '" >' + value.name + '</option>';
						}
					});
					$("#reporting_to").html(options);
				}
			});
		});
		$(function() {
			$.validator.addMethod('password', function (value) { 
				if(value.length > 0) {
					return /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/.test(value);
				} else {
					return (value.length==0);
				}
			}, 'Password must be more than 8 characters long, should contain at-least 1 Uppercase, 1 Lowercase, 1 Numeric and 1 special character.');
		});
</script>
@endpush