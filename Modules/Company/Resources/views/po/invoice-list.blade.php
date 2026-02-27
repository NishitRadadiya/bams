@extends('company::layouts/layout')

@section('title', 'Invoice')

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
						<input type="hidden" name="web" value="1">
						<input type="hidden" name="msmeActiveInvoice" value="{{(isset($msmeActiveInvoice) && !empty($msmeActiveInvoice)) ? $msmeActiveInvoice : ''}}">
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
									<label class="form-label" for="shipping_address_id">Ship To</label>
									<select class="form-control" name="shipping_address_id" id="shipping_address_id">
									</select>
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
										<label class="form-label" for="action_by_me">Action By Me</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="action_by_me" id="action_by_me">
											<option value="" >Select Option</option>
												<option value="1" <?php if($action_by_me == USER_ACTION_BY_ME_YES)  echo "selected";?>>Yes</option>
												<option value="2" <?php if($action_by_me == USER_ACTION_BY_ME_NO)  echo "selected";?>>No</option>
											</select>
										<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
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
									<x-select lable="{{ __('company::requisition.date_status') }}" name="date_status" :required="false">
										{!! GetDateStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="invoice_datepicker"/>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::locale.is_approve') }}" name="is_approval" :required="false">
										{!! GetInvoiceApprovalStatusDropDown($is_approval) !!}
									</x-select>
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
								<div class="col-md-3">
									<label class="form-label" for="business_segment">Business Segment</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="business_segment" id="business_segment">
										<option value="">Select Option</option>
										@foreach($BUSINESS_SEGMENT as $key=>$value)
											<option value="{{$value['para_id']}}">{{$value['para_value']}}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="net_suit_class_id">Netsuit Class</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="net_suit_class_id" id="net_suit_class_id">
										<option value="">Select Option</option>
										@foreach($NetSuitClass as $key=>$value)
											<option value="{{$value['id']}}">{{$value['class_name']}}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="net_suit_department_id">Netsuit Department</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="net_suit_department_id" id="net_suit_department_id">
										<option value="">Select Option</option>
										@foreach($NetSuitDepartments as $key=>$value)
											<option value="{{$value['id']}}">{{$value['department_name']}}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="invoice_without_po">Invoice Without PO</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="invoice_without_po" id="invoice_without_po">
											<option value="" >Select Option</option>
												<option value="1">Yes</option>
												<option value="0" selected>No</option>
											</select>
										<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
									</div>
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
								<h4 class="card-title"><strong>Manage Invoices</strong></h4>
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
										@if(DIRECT_INVOICE == 1)
										<div class="col-md-8 pull-right">
											<a href="{{ route('company.invoice.generate') }}" class="btn btn-sm btn-primary float-end waves-effect"><i class="fa fa-plus"></i> {{ __('company::vendor_po.create_invoice') }}</a>
										</div>
										@endif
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
									<th>#</th>
									<th>STATUS</th>
									<th>Invoice No</th>
									<th>PO Number</th>
									<th>VENDOR CODE</th>
									<th>VENDOR INV NO.</th>
									<th>VENDOR NAME</th>
									<th>Invoice Date</th>
									<th>NET AMOUNT</th>
									<th>COST TYPE</th>
									<th>Payment Status</th>
									<th>Branch Name</th>
									<th>NEXT ACTION BY</th>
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
								<thead class="item-head">
								</thead>
								<tbody class="item-body">
									<tr>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div">
					</div>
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
					<div class="modal-body">
						
					</div>
					<div class="modal-footer">
						<div class="approve-btn-div">

						</div>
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
				<div class="modal-body">
				</div>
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
			/*var is_approval 			=  <?php echo $is_approval; ?>;
			var selected_is_approval 	= $('select[name=is_approval] option:selected').val();
			if(selected_is_approval == "" && is_approval >= 0){
				$('select[name=is_approval]').val(is_approval).trigger('change');
			}*/

			$('#shipping_address_id').select2({
				ajax: {
					url: "{{ route('company.autoComplateCompanyBranch') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(params) {
						var query = {terms: params.term,is_billing:0}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(e) {
								return {
									text: e.ho_name,
									id: e.id,
								}
							})
						}
					}
				}
			});
			$("#shipping_address_id").select2("trigger", "select", {
			    data: { id: '<?php echo $location; ?>', text: '<?php echo $userBranch; ?>' }
			});
			
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.po.get-invoice-list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var invoice_data 			= $('input[name=invoice_datepicker]').val();
						var start_date 				= invoice_data.split("to")[0];
						var end_date 				= invoice_data.split("to")[1];
						d.web 						= 1,
						d.invoice_reference_no 		= $('#invoice_reference_no').val(),
						d.po_number 				= $('input[name=po_number]').val(),
						d.msmeActiveInvoice 		= $('input[name=msmeActiveInvoice]').val(),
						d.vendor_code 				= $('input[name=vendor_code]').val(),
						d.stage_name 				= $('select[name=date_status] option:selected').val(),
						d.action_by_me 				= $('select[name=action_by_me] option:selected').val(),
						d.invoice_without_po 		= $('select[name=invoice_without_po] option:selected').val(),
						d.cost_type 				= $('select[name=cost_type] option:selected').val(),
						d.msme_act 					= $('select[name=msme_act] option:selected').val(),
						d.start_date 				= start_date,
						d.end_date 					= end_date,
						d.vendor_name 				= $('input[name=vendor_name]').val(),
						d.is_approval 				= $('select[name=is_approval] option:selected').val(),
						d.shipping_address_id 		= $('select[name=shipping_address_id] option:selected').val(),
						d.business_segment 			= $('select[name=business_segment] option:selected').val(),
						d.company_project_id 				= $('select[name=company_project_id] option:selected').val(),
						d.net_suit_department_id 	= $('select[name=net_suit_department_id] option:selected').val(),
						d.net_suit_class_id 		= $('select[name=net_suit_class_id] option:selected').val()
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
					{ data: 'status', data: 'status', },
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					// { data: 'project_title', name: 'project_title' },
					{ data: 'po_number', name: 'po_number' },
					{ data: 'vendor_code', data: 'vendor_code', },
					{ data: 'invoice_no', data: 'invoice_no' },
					{ data: 'name', data: 'name', },
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'net_amount', data: 'invoice_net_amount', },
					{ data: 'cost_type', data: 'cost_type', },
					{ data: 'payment_status', data: 'payment_status', },
					{ data: 'branch_name', name: 'branch_name' },
					{ data: 'next_approver', data: 'next_approver', },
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
				return (
					'<table cellpadding="3" cellspacing="0" border="0" width="100%" class="table table-responsive table-bordered">' +
					'<tr class="bg-primary text-white">' +
					'<th>Project</th>' +
					'<th>Gross Amount</th>' +
					'<th>GST Amount</th>' +
					'<th>Total Paid Amount</th>' +
					'<th>Created By</th>' +
					'<th>Last Action By</th>' +
					'<th>Last Action On</th>' +
					'</tr>' +
					'<tr>' +
					'<td>'+(d.project_title ? d.project_title:0)+'</td>' +
					'<td>'+(d.gross_amount ? d.gross_amount:0)+'</td>' +
					'<td>'+(d.gst_amount ? d.gst_amount:0)+'</td>' +
					'<td>'+(d.total_paid_amt ? d.total_paid_amt:0)+'</td>' +
					'<td>'+d.create_by_name+'</td>' +
					'<td>'+d.status_by+'</td>' +
					'<td>'+d.status_at+'</td>' +
					'</tr>' +
					'</table>');
			}
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=invoice_reference_no]').val('');
				$('input[name=po_number]').val('');
				$('input[name=msmeActiveInvoice]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=shipping_address_id]').val('').change();
				$('select[name=shipping_address_id]').find('option').removeAttr('selected');
				$('select[name=cost_type]').val(null).trigger('change').select2();
				$('select[name=cost_type]').find('option').removeAttr('selected');
				$('select[name=action_by_me]').val(null).trigger('change').select2();
				$('select[name=action_by_me]').find('option').removeAttr('selected');
				$('select[name=invoice_without_po]').val(null).trigger('change').select2();
				$('select[name=invoice_without_po]').find('option').removeAttr('selected');
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=is_approval]').find('option').removeAttr('selected');
				$('select[name=business_segment]').val(null).trigger('change').select2();
				$('select[name=business_segment]').find('option').removeAttr('selected');
				$('select[name=company_project_id]').val(null).trigger('change').select2();
				$('select[name=company_project_id]').find('option').removeAttr('selected');
				$('select[name=net_suit_department_id]').val(null).trigger('change').select2();
				$('select[name=net_suit_department_id]').find('option').removeAttr('selected');
				$('select[name=net_suit_class_id]').val(null).trigger('change').select2();
				$('select[name=net_suit_class_id]').find('option').removeAttr('selected');
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				var invoice_datepicker 		= $('input[name=invoice_datepicker]').val();
				var start_date 				= invoice_datepicker.split("to")[0];
				var end_date 				= invoice_datepicker.split("to")[1];
				var url 					=  "{{ route('company.po.get-invoice-export') }}";
				var inv_number 				= $('input[name=inv_number]').val();
				var po_number 				= $('input[name=po_number]').val();
				var vendor_code 			= $('input[name=vendor_code]').val();
				var name 					= $('input[name=vendor_name]').val();
				var invoice_without_po 		= $('select[name=invoice_without_po] option:selected').val();
				var msme_act 				= $('select[name=msme_act] option:selected').val();
				var date_status 			= $('select[name=date_status] option:selected').val();
				var is_approval 			= $('select[name=is_approval] option:selected').val();
				var shipping_address_id 	= $('select[name=shipping_address_id] option:selected').val();
				var business_segment 		= $('select[name=business_segment] option:selected').val();
				var net_suit_department_id 	= $('select[name=net_suit_department_id] option:selected').val();
				var net_suit_class_id 		= $('select[name=net_suit_class_id] option:selected').val();
				var cost_type 				= $('select[name=cost_type] option:selected').val();

				var start_date 				= start_date;
				var end_date 				= end_date;
				var invoice_reference_no 	= $('#invoice_reference_no').val();
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						inv_number 				: inv_number,
						po_number 				: po_number,
						vendor_code 			: vendor_code,
						vendor_name 			: name,
						date_status 			: date_status,
						is_approval 			: is_approval,
						invoice_without_po 		: invoice_without_po,
						shipping_address_id 	: shipping_address_id,
						start_date 				: start_date,
						end_date 				: end_date,
						invoice_reference_no 	: invoice_reference_no,
						business_segment 		: business_segment,
						net_suit_department_id 	: net_suit_department_id,
						net_suit_class_id 		: net_suit_class_id,
						cost_type				: cost_type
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

			$(document).on('click', '#btn-vendor-invoice-date-change', function() {
				const arg = { id: $(this).attr("data-value") };
				const options = `
					<input type="date" id="date-input" class="swal2-input" placeholder="Select a date">
					<textarea id="remark-input" class="swal2-textarea" placeholder="Enter your remark" rows="4"></textarea>
				`;

				Swal.fire({
					title: 'Vendor Invoice Date Change',
					html: options,
					showCancelButton: true,
					confirmButtonText: 'Submit',
					cancelButtonText: 'Cancel',
					preConfirm: () => {
						const selectedDate = document.getElementById('date-input').value;
						const remark = document.getElementById('remark-input').value;

						if (!selectedDate) {
							Swal.showValidationMessage('Please select a date');
							return false; // Prevent form submission
						}

						return { date: selectedDate, remark: remark }; // Return both date and remark
					}
				}).then((result) => {
					if (result.isConfirmed) {
						const { date, remark } = result.value; // Destructure date and remark from result
						arg.date = date;
						arg.remark = remark; // Add remark to the arg object

						$.ajax({
							url: "{{ route('company.vendor.invoice.change-date') }}",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							type: 'POST',
							data: arg,
							success: (response) => {
								Swal.fire({
									icon: response.type,
									title: response.msg,
									showConfirmButton: false,
									timer: 1500
								});
								table.ajax.reload(); // Reload the table data
							},
							error: (xhr, status, error) => {
								Swal.fire({
									icon: 'error',
									title: 'Oops...',
									text: xhr.responseJSON?.message || 'Something went wrong! Please try again.',
								});
							}
						});
					}
				});
			});


			$(document).on('click', '#btn-invoice-change-status', function() {
				const arg = { id: $(this).attr("data-value") };
				var title = $(this).attr("data-title");

				// Show SweetAlert2 confirmation dialog
				Swal.fire({
					title: 'Change Invoice Status',
					text: 'Are you sure you want to change the status of Invoice to ' + title + '?',
					html: `
						<select id="status" class="swal2-input">
							<option value="">Select status</option>
							<option value="0">Pending</option>
							<option value="2">Rejected</option>
						</select>
						<input type="text" id="remark" class="swal2-input" placeholder="Enter your remark here">
					`,
					focusConfirm: false,
					showCancelButton: true,
					confirmButtonText: 'Submit',
					cancelButtonText: 'Cancel',
					preConfirm: () => {
						const status = document.getElementById('status').value;
						const remark = document.getElementById('remark').value;

						if (!status) {
							Swal.showValidationMessage('Please select a status');
						}
						if (!remark) {
							Swal.showValidationMessage('Please enter a remark');
						}
						return { status: status, remark: remark }; // Return the status and remark
					}
				}).then((result) => {
					if (result.isConfirmed) {
						arg.status = result.value.status; // Add status to the argument
						arg.remark = result.value.remark; // Add remark to the argument

						// Perform the AJAX request
						$.ajax({
							url: "{{ route('company.vendor.invoice.change-status') }}", 
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							type: 'POST',
							data: arg,
							success: function(response) {
								// Handle the response from the server
								Swal.fire({
									icon: response.type,
									title: response.msg,
									showConfirmButton: false,
									timer: 1500
								});
								table.ajax.reload(); // Reload the table data
							},
							error: function(xhr, status, error) {
								// Handle any errors
								Swal.fire({
									icon: 'error',
									title: 'Oops...',
									text: 'Something went wrong! Please try again.',
								});
							}
						});
					}
				});
			});


		});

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
	</script>
@endpush
