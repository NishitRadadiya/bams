@extends('company::layouts/layout')

@section('title', 'User Role')

@section('content')
	<section id="basic-datatable">
		<div class="row">
			<div class="col-12 pb-1 text-end">
				@if(ValidateTransactionAccess($CompanyTransaction->TrnUserRoleCreate,false,0,$user_type) == PERMISSION_ACCESS_CODE)
					<a href="{{ route('company.manage-role') }}" onclick="javascript:return editrow(this);" type="button" class="btn btn-primary btn-addnewparameter waves-effect"><i class="fa fa-plus"></i> Add new User Role</a>
				@endif
			</div>
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<table class="datatables-basic datatable table table-responsive" id="area-table">
							<thead>
								<tr>
									<th>#</th>
									<th>Role</th>
									<th>Status</th>
									<th>Created By</th>
									<th>Updated By</th>
									<th>Create Date</th>
									<th>Updated Date</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Add/Edit Confirmation Modal-->
	<div class="modal fade" id="UserRoleModal" tabindex="-1" role="dialog" aria-labelledby="UserRoleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			{{ Form::model('manage-role',['id'=>'manage-role']) }}
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<h5 class="modal-title" id="UserRoleModalLabel">Add/Edit User Role</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<!-- <button class="close" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button> -->
				</div>
				<div class="modal-body"></div>
				<div class="modal-footer">
					<button class="btn btn-primary" type="submit">Save</button>
					<button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
				</div>
			</div>
			{{ Form::close() }}
		</div>
	</div>

	<!-- Delete Confirmation Modal-->
	<div class="modal fade" id="DeleteModal" tabindex="-1" role="dialog" aria-labelledby="DeleteModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			{{ Form::model('deleterecord',['id'=>'deleterecord']) }}
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="DeleteModalLabel">Delete User Role</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					{{ Form::hidden('id','',array("id"=>"recordid")) }}

					Are you sure you would like to permanently delete this UserRole?<br />This action cannot be undone.<br /><br />Click 'OK' delete the UserRole (UserRole will be permanently deleted).<br /><br />Click 'Cancel' to abort.
				</div>
				<div class="modal-footer">
					<button class="btn btn-primary" type="submit">OK</button>
					<button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
				</div>
				{{ Form::close() }}
			</div>
		</div>
	</div>
@endsection

@include('company::layouts.panels.datatable')

@push('page-js')
	<script type="text/javascript">
		
		var table = $('#area-table').DataTable({
			processing: true,
			serverSide: true,
			ajax: "{{ route('company.get-list') }}",
			columns: [	{data: 'group_id',name: 'group_id'},
						{data: 'group_desc',name: 'group_desc'},
						{data: 'status',name: 'status'},
						{data: 'created',name: 'created'},
						{data: 'updated',name: 'updated'},
						{data: 'created_at',name: 'created_at'},
						{data: 'updated_at',name: 'updated_at'},
						{data: 'action',name: 'action',orderable: false,searchable: false}
					],
			
			columnDefs: [	{"targets": 2,"className": "text-center"},
				 			{"targets": 7,"className": "text-center"}
				 		],
			"language": {
				"emptyTable": "No records Found."
			}
		});

		$("form#manage-role").submit(function(event){
			event.preventDefault();
			$.ajax({
				type: "POST",
				url: '{{route("company.save-role")}}',
				//url: $(this).attr("action"),
				//data: $(this).serialize(),
				data:new FormData(this),
			    dataType:'JSON',
			    contentType: false,
			    cache: false,
			    processData: false,
				headers: {
	        		'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	    		},
				success: function (response) {
					if (response.status == <?php echo SUCCESS_STATUS ?>) {
					  $('#UserRoleModal').modal('toggle');
					  $('#custom_toast').addClass('show')
					  $('#custom_toast_title').html(response.message);
					  $('#success_toast_icon').removeClass('d-none');
					  $('#failed_toast_icon').addClass('d-none');
					  table.draw();
					} else {
					   	$('#custom_toast').addClass('show')
					  	$('#custom_toast_title').html(response.message);
					  	$('#failed_toast_icon').removeClass('d-none');
					  	$('#success_toast_icon').addClass('d-none');
					}
				},
				error: function (errorResponse) {
					var i =0
					$.each(errorResponse.responseJSON.message, function( index, value ) {
						$("#"+index+"_msg").html(value);
						$("#"+index+"_msg").css("color","#ff0000");
						i++;
					});
			  	}
		  	});
		});

		$("form#deleterecord").submit(function(event){
			event.preventDefault();
			$.ajax({
				type: "POST",
				url: '{{route("company.remove-role")}}',
				data: $(this).serialize(),
				success: function (response) {
					if (response.status == <?php echo SUCCESS ?>) {
						$('#DeleteModal').modal('toggle');
						$('#custom_toast').addClass('show')
						$('#custom_toast_title').html(response.message);
						$('#success_toast_icon').removeClass('d-none');
						$('#failed_toast_icon').addClass('d-none');
						table.draw();
					} else {
						$('#custom_toast').addClass('show')
					  	$('#custom_toast_title').html(response.message);
					  	$('#failed_toast_icon').removeClass('d-none');
					  	$('#success_toast_icon').addClass('d-none');
					}
				},
				error: function (errorResponse) {
				  	$('#DeleteModal').modal('toggle');
				  	$('#custom_toast').addClass('show')
					$('#custom_toast_title').html(errorResponse.responseJSON.message);
					$('#failed_toast_icon').removeClass('d-none');
					$('#success_toast_icon').addClass('d-none');
				}
			});
		});

		function validationchange(){
			//driver
			var role_name 		= $("#role_name").val();
			var group_code 		= $("#group_code").val();
			var status			= $("#status").val();

			if(role_name){
				$("#role_name_msg").html('');
			}
			if(group_code){
				$("#group_code_msg").html('');
			}
			if(status){
				$("#status_msg").html('');
			}
		}
		//$("#status").select2();

		function editrow(_this) {
			var dataURL = $(_this).attr('href');
			$("#UserRoleModal").find('.modal-body').html("");
			$("#UserRoleModal").find('.modal-body').load(dataURL,function(){
				$('#UserRoleModal').modal('show');
			});
			return false;
		}

		function deleterow(_this) {
			var _ID = $(_this).attr('data-id');
			$("#DeleteModal").find('#recordid').val(_ID);
			$('#DeleteModal').modal('show');
			return false;
		}
	</script>
@endpush
