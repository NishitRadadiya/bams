@extends('company::layouts/layout')

@section('title', 'Requisition')

@section('content')
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="row">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<div class="row">
							<div class="col-md-2">
								<x-input lable="{{ __('company::requisition.requisition_no') }}" name="requisition_no" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="{{ __('company::requisition.requisition_title') }}" name="requisition_title" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="{{ __('company::requisition.requisition_branch_title') }}" name="branch_title" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<div class="mb-1">
									<label class="form-label" for="cost_type">Expense Type</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="cost_type" id="cost_type">
										@foreach($CostTypeList as $key=>$value)
											<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
										@endforeach
									</select>
									<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
								</div>
							</div>
							<div class="col-md-2">
								<x-select lable="{{ __('company::requisition.is_approve') }}" name="is_approval" :required="false">
									{!! GetApprovalStatusDropDown() !!}
								</x-select>
							</div>
							<div class="col-md-2">
								<x-select lable="{{ __('company::requisition.date_search') }}" name="date_status" :required="false">
									{!! GetDateStatusDropDown() !!}
								</x-select>
							</div>
							<div class="col-md-2">
								<label class="form-label" for="fp-range">{{ __('company::requisition.date') }}</label>
								<input type="text" id="fp-range" class="form-control flatpickr-range" name="requisition_datepicker"/>
							</div>
							<div class="col-md-12 text-center">
								<button type="button" class="btn btn-sm btn-search btn-primary">
									<i class="fa fa-search"></i>
								</button>
								<button type="reset" class="btn btn-sm btn-reset btn-primary">
									<i class="fa fa-refresh"></i>
								</button>
								<button type="button" class="btn btn-sm btn-export btn-primary">
									<i class="fa fa-file-excel-o" aria-hidden="true"></i>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<section id="basic-datatable">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
							<!-- <div class="col-md-6 pull-left">
								<h4 class="card-title"><strong>{{ __('company::requisition.requisition_list') }}</strong></h4>
							</div>
							<div class="col-md-6 pull-right">
								@CompanyRole(8002)
									<a href="{{ route('company.users.requsition.create') }}" class="btn btn-sm btn-primary float-end waves-effect">
										<i class="fa fa-plus"></i>&nbsp;{{ __('company::requisition.add_new_requisition') }}
									</a>
								@endCompanyRole
							</div> -->
						<div class="row col-md-12">
							<div class="col-md-6">
								<h4 class="card-title"><strong>{{ __('company::requisition.requisition_list') }}</strong></h4>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-8">
										<legend>
											<small class="row col-md-12">
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-primary">P</span>&nbsp;Pending
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-info">CK</span>&nbsp;Checked
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-warning">V</span>&nbsp;Verified
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-success">A</span>&nbsp;Approved/Active
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-dark">C</span>&nbsp;Closed
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-danger">R</span>&nbsp;Rejected
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-danger">I</span>&nbsp;Inactive
												</div>												
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-primary bg-darken-2">Cex</span>&nbsp;CAPEX
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-info bg-lighten-2">Oex</span>&nbsp;OPEX
												</div>
											</small>
										</legend>
									</div>
									<div class="col-md-4">
										@CompanyRole(8002)
										`	<a href="{{ route('company.users.requsition.create') }}" class="btn btn-sm btn-primary float-end waves-effect">
											<i class="fa fa-plus"></i>&nbsp;{{ __('company::requisition.add_new_requisition') }}
											</a>
										@endCompanyRole
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="requisition-list" class="datatables-basic datatable table">
						<thead>
							<tr>
								<th>#</th>
								<th>{{ __('company::requisition.requisition_no') }}</th>
								<th>{{ __('company::requisition.company_project') }}</th>
								<th>{{ __('company::requisition.requisition_title') }}</th>
								<th>{{ __('company::requisition.requisition_branch_title') }}</th>
								<th>{{ __('company::requisition.requisition_cost_type') }}</th>
								<th>{{ __('company::requisition.requisition_status') }}</th>
								<th>{{ __('company::requisition.requisition_last_action_by') }}</th>
								<th>{{ __('company::requisition.requisition_last_action_on') }}</th>
								<th>ACTION</th>
							</tr>
						</thead>
						</table>
					</div>
				</div>
			</div>
			<div class="modal fade" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="requisition_title"></h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table;
		var user_type 	= "{{ $user_type }}";
		var url 		= ({{ $user_type }} == <?php echo VENDOR_TYPE ?>)?"{{ route('vendor.get-requisition-data') }}" : "{{ route('company.users.requsition.get-requisition-data') }}";
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			table = $('#requisition-list').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: function(d) {
						var requisition_datepicker 	= $('input[name=requisition_datepicker]').val();
						var start_date 				= requisition_datepicker.split("to")[0];
						var end_date 				= requisition_datepicker.split("to")[1];
						
						d.requisition_no 			= $('input[name=requisition_no]').val(),
						d.title 					= $('input[name=requisition_title]').val(),
						d.branch_name 				= $('input[name=branch_title]').val(),
						d.stage_name 				= $('select[name=date_status] option:selected').val(),
						d.is_approval 				= $('select[name=is_approval] option:selected').val(),
						d.cost_type 				= $('select[name=cost_type] option:selected').val(),
						d.start_date 				= start_date,
						d.end_date 					= end_date
					}
				},
				columns: [
					{ data: 'id', name: 'id'},
					{ data: 'requisition_no', name: 'requisition_no'},
					{ data: 'project_title', name: 'project_title'},
					{ data: 'title', name: 'title'},
					{ data: 'company_branch_title', name: 'company_branch_title'},
					{ data: 'cost_type', name: 'cost_type'},
					{ data: 'status', name: 'status'},
					{ data: 'status_by', name: 'status_by'},
					{ data: 'status_at', name: 'status_at'},
					{ data: 'action', name: 'action', orderable: false, searchable: false}
				],

			});
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=requisition_no]').val('');
				$('input[name=requisition_title]').val('');
				$('input[name=branch_title]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=cost_type]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$("select[name=date_status]").change(function(){
				if(this.value == ""){
					$('#fp-range')[0]._flatpickr.clear();
				}
			});
			$(document).on('click', '.btn-export', function() {				
				var requisition_datepicker 	= $('input[name=requisition_datepicker]').val();				
				var start_date 				= requisition_datepicker.split("to")[0];
				var end_date 				= requisition_datepicker.split("to")[1];
				var url 					= "{{ route('company.users.requsition.get-requisition-export') }}";
				var requisition_no 			= $('input[name=requisition_no]').val();
				var title 					= $('input[name=requisition_title]').val();
				var stage_name 				= $('select[name=date_status] option:selected').val();
				var is_approval 			= $('select[name=is_approval] option:selected').val();
				var cost_type 				= $('select[name=cost_type] option:selected').val();
				var start_date 				= start_date;
				var end_date 				= end_date;				
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						requisition_no 	: requisition_no,
						title 			: title,
						stage_name 		: stage_name,
						is_approval 	: is_approval,
						start_date 		: start_date,
						end_date 		: end_date
					}, 
					beforeSend: function () {
						$('.btn-export').prop('disabled', true);
						spinner.show();
						$(this).css({ 'opacity': '0.3' });
					},
					complete: function () {
						spinner.hide();
						$(this).css({ 'opacity': 'unset' });
						
					},
					success: function(success) {
						$('.btn-export').prop("disabled", false);
						var a = document.createElement("a");
						a.href = success.file; 
						a.download = success.name;
						document.body.appendChild(a);
						a.click();
						a.remove();
					}
				});
			});

			var querystring = getUrlVars();
			if(querystring && querystring.notification != ''){
				modalForm('',querystring.notification);
			}
		});

		function getUrlVars()
		{
			var vars = [], hash;
			var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
			for(var i = 0; i < hashes.length; i++)
			{
				hash = hashes[i].split('=');
				vars.push(hash[0]);
				vars[hash[0]] = hash[1];
			}
			return vars;
		}

		function modalForm(_this,requisition_id='') {
			if(requisition_id && requisition_id != ''){
				var dataURL = "{{route('company.users.requsition.show')}}"+"/"+requisition_id;
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
			} else {
				var dataURL 		= $(_this).attr('data-url');
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
			}
			console.log(title);

			$('#openViewModal').find('#requisition_title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});
		}

		function approve(e,cbt='Approve') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Requisition?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "remark",
				showCancelButton: true,
				confirmButtonText: 'Submit',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 			= $(e).attr('data-status');
					var id 				= $(e).attr('data-id');
					var approve_flag 	= $(e).attr('data-approve-flag');
					var remark 			= result.value;
					$.ajax({
						url:'{{ route("company.users.requisition.approve") }}',
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'requisition_id': id,'status': status,'approve_flag': approve_flag,'remark' : remark},
						success: function(result) {
							$('#openViewModal').modal('hide');
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);
							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
						}
					})
				}
			})
			return false;
		}

		function verify(e,cbt='Verify') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Requisition?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, '+cbt+' it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= $(e).attr('data-status');
					var id 			= $(e).attr('data-id');
					var verify_flag = $(e).attr('data-verify-flag');
					var remark 		= result.value;
					$.ajax({
						url:"{{ route('company.users.requisition.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'requisition_id': id,'status': status,'verify_flag': verify_flag,'remark' : remark},
						success: function(result) {
							$('#openViewModal').modal('hide');
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);
							
							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
						}
					})
				}
			})
		}

		function check(e,cbt='Checked') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Requisition?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, '+cbt+' it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= $(e).attr('data-status');
					var id 			= $(e).attr('data-id');
					var check_flag 	= $(e).attr('data-check-flag');
					var remark 		= result.value;
					$.ajax({
						url:"{{ route('company.users.requisition.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'requisition_id': id,'status': status,'check_flag': check_flag,'remark' : remark},
						success: function(result) {
							$('#openViewModal').modal('hide');
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);
							
							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
						}
					})
				}
			})
		}
	</script>
@endpush
