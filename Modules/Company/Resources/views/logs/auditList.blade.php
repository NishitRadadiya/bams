@extends('company::layouts/layout')

@section('title', 'Audit Logs')

@section('content')
<style type="text/css">
	table.dataTable td, table.dataTable th {
	    white-space: normal;
	}
</style>
<?php //prd($company_users); ?>
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="col-12">
					 <form action="" id="search_form" method="post">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">
						<div class="card card-body">
							<div class="row">
								<div class="col-md-3">
									<x-input lable="Action By" name="action_by" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="Audit Type" name="audit_type" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-select lable="User Type" name="user_type" :required="false">
										<option value=''></option>
										<option value="{{COMPANY_USER_TYPE}}">Company</option>
										<option value="{{VENDOR_TYPE}}">Vendor</option>
									</x-select>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="fp-range">{{ __('company::vendor_po.date') }}</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="log_datepicker"/>
								</div>
								<div class="col-md-3 p-t-25">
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
						<div class="col-md-6 pull-left">
							<h4 class="card-title"><strong>Audit Logs</strong></h4>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th></th>
									<th>#</th>
									<th>action by</th>
									<th>User Type</th>
									<th>event</th>
									<th>Audit Type</th>
									<th>Audit value</th>
									<th>Date</th>
									<th>ip</th>
								</tr>
							</thead>
						</table>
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
		$(".filter-body").css("display", "none");
	   	$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			var table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				"bPaginate": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.logs.auditList') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						var logdate_data 	= $('input[name=log_datepicker]').val();
						var start_date 		= logdate_data.split("to")[0];
						var end_date 		= logdate_data.split("to")[1];
						d.action_by 		= $('input[name=action_by]').val(),
						d.audit_type 		= $('input[name=audit_type]').val(),
						d.user_type 		= $('select[name=user_type] option:selected').val(),
						d.request_from 		= $('select[name=request_from] option:selected').val(),
						d.action 			= $('select[name=action] option:selected').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date
					}
				},
				columns: [	
							{
								className: 'dt-control',
								orderable: false,
								data: null,
								defaultContent: '<i class="fa fa-plus-square text-primary"></i>'
							},
							{ data: 'id', name: 'id' },
							{ data: 'requested_by', name: 'requested_by' },
							{ data: 'user_type', name: 'user_type' },
							{ data: 'event', name: 'event' },
							{ data: 'auditable_type', name: 'auditable_type', },
							{ data: 'auditable_id', name: 'auditable_id', },
							{ data: 'created_at', name: 'created_at', },
							/*{ data: 'old_values', name: 'old_values', },
							{ data: 'new_values', name: 'new_values' },*/
							{ data: 'ip_address', name: 'ip_address' }
				],
				createdRow: function(row, data, index) {
					if (data.special_approval_po_color_code != "") {
						$('td', row).css('background-color', data.special_approval_po_color_code);  //Original Date
					}
				},
			});
			// Add event listener for opening and closing details
			$('.datatable tbody').on('click', 'td.dt-control', function () {
				var tr 	= $(this).closest('tr');
				var row = table.row(tr);
				if (row.child.isShown()) {
					// This row is already open - close it
					row.child.hide();
					tr.removeClass('shown');
					$(this).html('<i class="fa fa-plus-square text-primary"></i>');
				} else {
					// Open this row
					row.child(format(row.data())).show();
					tr.addClass('shown');
					$(this).html('<i class="fa fa-minus-square text-primary"></i>');
				}
			});
			function format(d) {
				// `d` is the original data object for the row
				return (
						'<table cellpadding="3" cellspacing="0" border="0" width="100%" class="table table-responsive table-bordered">' +
						'<tr class="bg-primary text-white">' +
						'<th>Old Value</th>' +
						'<th>New Value</th>' +
						'</tr>' +
						'<tr>' +
						'<td>'+d.old_values+'</td>' +
						'<td>'+d.new_values+'</td>' +
						'</tr>' +
						'</table>');
			}
			$(document).on('click', '.btn-search', function() {
				table.draw();
			});
			$("#search_form").submit(function(e){
				e.preventDefault();
				table.draw();
				return false;
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=action_by]').val('');
				$('input[name=audit_type]').val('');
				$('select[name=user_type]').val(null).trigger('change').select2();
				$('select[name=request_from]').val(null).trigger('change').select2();
				$('select[name=action]').val(null).trigger('change').select2();
				$('select[name=log_datepicker]').val(null).trigger('change').select2();
				table.draw()
			});
		});

		$(document).on('click', '.btn-export', function() {
					var logdate_data 	= $('input[name=log_datepicker]').val();
					var start_date 		= logdate_data.split("to")[0];
					var end_date 		= logdate_data.split("to")[1];
					var url 					= "{{ route('company.audit-logs.export') }}";
				    var web 					= 1;
					var action_by 				= $('input[name=action_by]').val();
					var audit_type 				= $('input[name=audit_type]').val();
				   var user_type 				= $('select[name=user_type] option:selected').val();
				   
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{	
							action_by 		: action_by,
							audit_type 		: audit_type,
							user_type 		: user_type,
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
						var a = document.createElement("a");
						a.href = success.file;
						a.download = success.name;
						document.body.appendChild(a);
						a.click();
						a.remove();
						$('.btn-export').prop("disabled", false);
					},
					error:function(success) {
						$('.btn-export').prop("disabled", false);
					}
				});
			});
	</script>
@endpush
