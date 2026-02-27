@extends('company::layouts/layout')

@section('title', 'Invoice Accounting')

@section('content')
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
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.po_number') }}" name="po_number" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="location_id">Invoice No.</label>
									<input type="text" class="form-control" name="invoice_reference_no" id="invoice_reference_no">
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_name') }}" name="vendor_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="billing_address_id">Bill To</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="billing_address_id" id="billing_address_id">
											<option value="" >Select Option</option>
											@foreach($location as $key=>$value)
												<option value="{{$value['id']}}">{{$value['ho_name']}}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="location_id">Ship To</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="location_id" id="location_id">
											<option value="" >Select Option</option>
											@foreach($location as $key=>$value)
												<option value="{{$value['id']}}">{{$value['ho_name']}}</option>
											@endforeach
										</select>
										
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="class_id">Class</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="ons_class_id" id="ons_class_id">
											<option value="" >Select Option</option>
											@foreach($classList as $key=>$value)
												<option value="{{$value["id"]}}">{{$value['class_name']}}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="cost_type">Department</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="ons_department_id" id="ons_department_id">
											<option value="" >Select Option</option>
											@foreach($departmentList as $key=>$value)
												<option value="{{$value["id"]}}">{{$value['department_name']}}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="cost_type">Expense Type</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="cost_type" id="cost_type">
											<option value="" >Select Option</option>
											@foreach($CostTypeList as $key=>$value)
												<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
											@endforeach
										</select>
										<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="cost_type">Hard Copy Received?</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="hard_copy_received" id="cost_type">
											<option value="" >Select Option</option>
											<option value="1" >Yes</option>
											<option value="-1" >No</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="accounting_status">Accounting Done?</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="accounting_status" id="accounting_status">
											<option value="" >Select Option</option>
											<option value="1" <?php if($is_accounting == 1) { echo "selected";} ?>>Yes</option>
											<option value="-1" <?php if($is_accounting == "-1") { echo "selected";} ?>>No</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="#msme_act"> MSME Act</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="msme_act" id="msme_act">
											<option value="" selected>SELECT</option>
											<option value="1" <?php if(isset($is_msme_act) && $is_msme_act == 1)  echo "selected";?>>Yes</option>
											<option value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="company_project_id">Project</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="company_project_id" id="company_project_id">
										<option value="">Select Option</option>
										@if(!empty($CompanyProjects))
											@foreach($CompanyProjects as $PRJECT_ID=>$PROJECT_TITLE)
												<option value="{{$PRJECT_ID}}">{{$PROJECT_TITLE}}</option>
											@endforeach
										@endif
									</select>
								</div>
								<div class="col-md-2">
									<x-select lable="Date Search On" name="date_status" :required="false">
										{!! GetDateStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="invoice_datepicker"/>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="payment_due_status">Payment Due Status</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="payment_due_status" id="payment_due_status">
											<option value="">Select Option</option>
											<option value="1" <?php if($payment_due==1){echo 'selected';}?>>Due</option>
											<option value="2" <?php if($payment_due==2){echo 'selected';}?>>Over Due</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="payment_status">Payment Status</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="payment_status" id="payment_status">
											<option value="">Select Option</option>
											<option value="0">Pending</option>
											<option value="1">Partial Paid</option>
											<option value="2">Done</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::locale.invoice_status') }}" name="is_approval" :required="false">
										{!! GetInvoiceApprovalStatusDropDown($is_approval) !!}
									</x-select>
								</div>
								<div class="col-md-2 p-t-25">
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
							<div class="row">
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
						<div class="row col-md-12">
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-4">
										<h4 class="card-title"><strong>Invoice Accounting</strong></h4>
									</div>
									@if($isInvoiceAccountingRight == 1)
									<div class="col-md-5">
										<h6 class="card-title">Payment OverDue: <span class="text-danger">{{$payment_OverDue_count}}</span></h6>
									</div>
									@endif
								</div>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-6">
										<legend>
											<small class="row col-md-12">
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-success">A</span>&nbsp;Approved
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-danger">R</span>&nbsp;Rejected
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-primary">P</span>&nbsp;Pending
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
									<div class="col-md-6">
										@CompanyRole(2031)
											<button type="button" class="btn btn-sm btn-primary pull-right m-r-5" onclick="downloadPaymentSheet()">
												<i class="fas fa-file-export"></i>&nbsp;Export ONS Sheet
											</button>
										@endCompanyRole
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th></th>
									<th width="1%"><input type="checkbox" name="chkall[]"  id="chkall" ></th>
									<th>INV. STATUS</th>
									<th>Invoice No</th>
									<th>PO NO.</th>
									<th>PROJECT</th>
									<th>VENDOR CODE</th>
									<th>VENDOR INV NO</th>
									<th>VENDOR NAME</th>
									<th>Invoice Date</th>
									<th>Payment Due Date</th>
									<th>Payment Status</th>
									<th>Hard Copy Received</th>
									<th>ACTION</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<div class="modal fade" id="openPoModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="po_name_no"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-8 col-lg-8 col-sm-12">
							<table class="table table-borderless p-0">
								<tr>
									<th>Name</th>
									<td class="po_name"></td>
								</tr>
								<tr>
									<th>PO Number</th>
									<td class="po_number"></td>
								</tr>
								<tr>
									<th>Mobile Number</th>
									<td class="mobile"></td>
								</tr>
								<tr>
									<th>Created BY</th>
									<td class="po-created-by"></td>
								</tr>
								<tr>
									<th>Address</th>
									<td class="branch_address"></td>
								</tr>
							</table>
						</div>
						<div class="col-md-4 col-lg-4 col-sm-12">
							<table class="table table-borderless p-0">
							<tr>
								<th>Gross Amt.</th>
								<td class="Gross_amount"></td>
							</tr>
							<tr>
								<th>Discount Amt.</th>
								<td class="discount_amount"></td>
							</tr>
							<tr>
								<th>GST Amt.</th>
								<td class="gst_amount"></td>
							</tr>
							<tr>
								<th>Net Amt.</th>
								<td class="net_amount"></td>
							</tr>
							</table>
						</div>
					</div>
					<div class="row border-top">
						<div class="table-responsive">
							<table class="table">
								<thead class="item-head"></thead>
								<tbody class="item-body"><tr></tr></tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div"></div>
					<button class="btn btn-white close" id="close_btn" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="invoiceCreate" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
			{{ Form::model('manage-invoice',['id'=>'manage-invoice','files'=>'true']) }}
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="invoice_title"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body"></div>
				<div class="modal-footer">
					<div class="approve-btn-div"></div>
					<button class="btn btn-white close" type="submit" id="close_btn">Save</button>
					<button class="btn btn-white close" id="close_btn" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
			{{ Form::close() }}
		</div>
	</div>
	<!-- /modal starts -->
	<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body"></div>
			</div>
		</div>
	</div>
	<!-- /modal ends -->
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {

			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.po.get-accounting-list') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: function(d) {
						var payment_date 			= $('input[name=payment_date]').val();
						var invoice_data 			= $('input[name=invoice_datepicker]').val();
						var start_date 				= invoice_data.split("to")[0];
						var end_date 				= invoice_data.split("to")[1];
						d.web 						= 1,
						d.invoice_reference_no 		= $('#invoice_reference_no').val(),
						d.po_number 				= $('input[name=po_number]').val(),
						d.vendor_code 				= $('input[name=vendor_code]').val(),
						d.stage_name 				= $('select[name=date_status] option:selected').val(),
						d.cost_type 				= $('select[name=cost_type] option:selected').val(),
						d.start_date 				= start_date,
						d.end_date 					= end_date,
						d.payment_date 				= payment_date,
						d.vendor_name 				= $('input[name=vendor_name]').val(),
						d.is_approval 				= $('select[name=is_approval] option:selected').val(),
						d.billing_address_id 		= $('select[name=billing_address_id] option:selected').val(),
						d.location_id 				= $('select[name=location_id] option:selected').val(),
						d.ons_class_id 				= $('select[name=ons_class_id] option:selected').val(),
						d.ons_department_id 		= $('select[name=ons_department_id] option:selected').val(),
						d.is_transporter_invoice 	= {{$is_transporter_invoice}},
						d.is_accounting 			= {{$is_accounting}},
						d.hard_copy_received 		= $('select[name=hard_copy_received] option:selected').val(),
						d.accounting_status 		= $('select[name=accounting_status] option:selected').val(),
						d.msme_act 					= $('select[name=msme_act] option:selected').val(),
						d.company_project_id 				= $('select[name=company_project_id] option:selected').val(),
						d.payment_due_status 		= $('select[name=payment_due_status] option:selected').val(),
						d.payment_status 			= $('select[name=payment_status] option:selected').val()
						
					}
				},
				columns: [
					{
						className: 'dt-control',
						orderable: false,
						data: null,
						defaultContent: '<i class="fa fa-plus-square text-primary"></i>'
					},
					{
						 sortable: false,
						 "render": function ( data, type, full, meta ) {
							var buttonID 	= full.id;
							var address_id = full.address_id;
							var d = new Date();
							var day = d.getDate();
							if(full.accounting_sheet_generated > 0 || full.accounting_status == 0){
							 	return '';
							} else {
							  	return '<input type="checkbox" name="chkall" id="chkall" class="checkall" value="'+buttonID+'">';
							}
						 }
					},
					{ data: 'status', data: 'status'},
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'po_number', data: 'po_number' },
					{ data: 'project_title', name: 'project_title' },
					{ data: 'vendor_code', data: 'vendor_code'},
					{ data: 'invoice_no', data: 'invoice_no'},
					{ data: 'name', data: 'name'},
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'payment_date_lable', data: 'payment_date_lable'},
					{ data: 'payment_status_label', data: 'payment_status_label'},
					{ data: 'net_amount', data: 'hard_copy_received_flag'},
					{ data: 'action', name: 'action', orderable: false, searchable: false},
				]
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
					'<th>Net Amount</th>' +
					'<th>Cost Type</th>' +
					'<th>Last Action By</th>' +
					'<th>Last Action On</th>' +
					'</tr>' +
					'<tr>' +
					'<td>'+(d.net_amount ? d.net_amount : 0)+'</td>' +
					'<td>'+d.cost_type+'</td>' +
					'<td>'+d.status_by+'</td>' +
					'<td>'+d.status_at+'</td>' +
					'</tr>' +
					'</table>');
			}
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=po_number]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('input[name=invoice_reference_no]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=location_id]').val(null).trigger('change').select2();
				$('select[name=billing_address_id]').val(null).trigger('change').select2();
				$('select[name=ons_class_id]').val(null).trigger('change').select2();
				$('select[name=ons_department_id]').val(null).trigger('change').select2();
				$('select[name=hard_copy_received]').val(null).trigger('change').select2();
				$('select[name=is_accounting]').val(null).trigger('change').select2();
				$('select[name=msme_act]').val(null).trigger('change').select2();
				$('select[name=company_project_id]').val(null).trigger('change').select2();
				$('select[name=company_project_id]').find('option').removeAttr('selected');
				$('select[name=payment_due_status]').val(null).trigger('change').select2();
				$('select[name=payment_status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				var invoice_data 				= $('input[name=invoice_datepicker]').val();
				var start_date 					= invoice_data.split("to")[0];
				var end_date 					= invoice_data.split("to")[1];
				var payment_date 				= $('input[name=payment_date]').val();
				var url 						= "{{ route('company.invoice.get-accounting-export') }}";
				var web 						= 1;
				var invoice_reference_no 		= $('#invoice_reference_no').val();
				var po_number 					= $('input[name=po_number]').val();
				var vendor_code 				= $('input[name=vendor_code]').val();
				var stage_name 					= $('select[name=date_status] option:selected').val();
				var cost_type 					= $('select[name=cost_type] option:selected').val();
				var vendor_name 				= $('input[name=vendor_name]').val();
				var is_approval 				= $('select[name=is_approval] option:selected').val();
				var billing_address_id 			= $('select[name=billing_address_id] option:selected').val();
				var location_id 				= $('select[name=location_id] option:selected').val();
				var ons_class_id 				= $('select[name=ons_class_id] option:selected').val();
				var ons_department_id 			= $('select[name=ons_department_id] option:selected').val();
				var is_transporter_invoice 		= {{$is_transporter_invoice}};
				var is_accounting 				= {{$is_accounting}};
				var msme_act 					= $('select[name=msme_act] option:selected').val();
				var hard_copy_received 			= $('select[name=hard_copy_received] option:selected').val();
				var accounting_status 			= $('select[name=accounting_status] option:selected').val();
				var payment_due_status 			= $('select[name=payment_due_status] option:selected').val();
				var payment_status 				= $('select[name=payment_status] option:selected').val();		
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						po_number 		: po_number,
						vendor_code 	: vendor_code,
						stage_name 		: stage_name,
						cost_type 		: cost_type,
						payment_date 	: payment_date,
						vendor_name 	: vendor_name,
						is_approval 	: is_approval,
						billing_address_id : billing_address_id,
						location_id 	: location_id,
						ons_class_id 	: ons_class_id,
						ons_department_id: ons_department_id,
						is_transporter_invoice: is_transporter_invoice,
						is_accounting	: is_accounting,
						hard_copy_received: hard_copy_received,
						start_date 		: start_date,
						end_date 		: end_date,
						invoice_reference_no : invoice_reference_no,
						accounting_status : accounting_status,
						msme_act 		: msme_act,
						payment_due_status : payment_due_status,
						payment_status 	: payment_status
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
			$('#chkall').change(function(){
				$('input:checkbox').not(this).prop('checked', this.checked);
			});
		});

		function test(){
			var count = $("[type='checkbox']:checked").length;
		}

		function downloadPaymentSheet(){
			var invoice_ids 	= [];
			var count 			= $("[type='checkbox']:checked").length;
			if(count > 0 ){
				$('input[name="chkall"]:checked').each(function() {
					invoice_ids.push(this.value);
				});
				$.ajax({
					type: "POST",
					headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: '{{route ('company.invoice.generate-accounting-export-sheet')}}',
					data: {invoice_id:invoice_ids},
					success: function (response, textStatus, request) {
						if(response.data != ""){
							window.location = response.data;
						}
						table.draw();
					},
					error: function (errorResponse) {
						MyApp.alert({type:'error',message:'Something went wrong.'});
					}
				});
			} else {
				MyApp.alert({type:'error',message:'Please select Invoice from listing.'});
			}
		}

		function downloadOnsList(){
			var invoice_ids 	= [];
			var count 			= $("[type='checkbox']:checked").length;
			if(count > 0 ){
				$('input[name="chkall"]:checked').each(function() {
					invoice_ids.push(this.value);
				});
				$.ajax({
					type: "POST",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					url: '{{route ('company.po.accounting-export')}}',
					data: {invoice_id:invoice_ids},
					success: function (response, textStatus, request) {
						var a = document.createElement("a");
						a.href = response.file;
						a.download = response.name;
						document.body.appendChild(a);
						a.click();
						a.remove();
						window.location = data;
						table.draw();
					},
					error: function (errorResponse) {
						MyApp.alert({type:'error',message:'Something went wrong.'});
					}
				});
			} else {
				MyApp.alert({type:'error',message:'Please select Invoice from listing.'});
			}
		}

		function viewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});
			return true;
		}
		function DocumentReceived(e,invoice_id) {
			var html = '';
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you received invoice hard copy?',
				html: html,
				showCancelButton: true,
				confirmButtonText: 'Yes, Hard Copy Received!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,	
				
			}).then(function (result) {
				if(result.isConfirmed){
					$.ajax({
						type: "POST",
						url: "{{ route('company.hard-copy-received') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': invoice_id,'status':1},
						success: function(result) {
							$('#openViewModal').modal('hide');
							MyApp.alert({type:result.type,message:result.msg})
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
		function RejectInvoiceFromAccounting(e,invoice_id,status={{INVOICE_REJECT_STATUS}}) {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want reject this Invoice?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
					id : 'remark'
				},
				inputPlaceholder: "Enter Remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, Reject it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,		
				preConfirm: (value) => {
			      if (value == null || value == "") {
			        Swal.showValidationMessage(
				        '<p style="color:red;font-weight: bold;">Reject reason required</p>'
				    )
			      }
			    }	
			}).then(function (result) {
				if(result.isConfirmed) {
					var remark 			= result.value;
					$.ajax({
						url:"{{ route('company.accounting-reject-invoice') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': invoice_id,'status': status,'approve_flag': 0,"remark" : remark},
						success: function(result) {
							$('#openViewModal').modal('hide');
							MyApp.alert({ type: result.type, message: result.msg })
							location.reload();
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

