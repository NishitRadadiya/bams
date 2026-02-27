{{ Form::hidden('role_id',$role_id,array("id"=>"role_id")) }}

<div class="form-group row">
	<div class="col-md-12 mb-2">
		{{ Form::text('role_name',$RoleInfo->group_desc,array("class"=>"form-control","placeholder"=>"Enter Role","id"=>"role_name","onchange"=>"return validationchange();")) }}
		<span class="text-danger" id="role_name_msg"></span>
	</div>
	<div class="col-md-12 mb-2">
		{{ Form::text('group_code',$RoleInfo->group_code,array("class"=>"form-control","placeholder"=>"Enter Code","id"=>"group_code","onchange"=>"return validationchange();")) }}
		<span class="text-danger" id="group_code_msg"></span>
	</div>
	<div class="col-md-12 mb-2">
		{{ Form::select('status',array("Active"=>"Active","Inactive"=>"In-Active"),$RoleInfo->status,array("class"=>"form-control select2","placeholder"=>"Select Status","id"=>"status","onchange"=>"return validationchange();")) }}
		<span class="text-danger" id="status_msg"></span>
	</div>
</div>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/forms/select/select2.min.css') }}">
<script src="{{ asset('assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/js/scripts/forms/form-select2.js') }}"></script>
<script>
	$('#status').select2({placeholder:"Select Status",allowClear: true});
</script>