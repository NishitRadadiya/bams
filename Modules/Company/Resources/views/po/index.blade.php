@extends('company::layouts/layout')

@section('title', 'Purchase Order')
<style>
.tooltips {
	position: relative;
	display: inline-block;
	border-bottom: 1px dotted black;
}

.tooltips .tooltiptext {
	visibility: hidden;
	background-color: #555;
	color: #fff;
	text-align: center;
	font-weight: 600;
	border-radius: 6px;
	position: absolute;
	z-index: 1;
	top: -5px;
	left: 100%;
	opacity: 0;
	transition: opacity 0.3s;
}

.tooltips .tooltiptext::after {
	content: "";
	position: absolute;
	top: 100%;
	left: 50%;
	margin-left: -5px;
	border-width: 5px;
	border-style: solid;
	border-color: #555 transparent transparent transparent;
}

.tooltips:hover .tooltiptext {
	visibility: visible;
	opacity: 1;
}
span.tooltiptext tr td {
	white-space: pre;
}
</style>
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
									<x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_name') }}" name="name" :required="false">
									</x-input>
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
									<x-select lable="{{ __('company::requisition.is_approve') }}" name="is_approval" :required="false">
										{!! GetPOApprovalStatusDropDown($is_approval) !!}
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
								<div class="col-md-2">
									<x-select lable="{{ __('company::requisition.is_open_po') }}" name="is_open_po" :required="false">
										{!! GetYesNoDropdown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::requisition.rcm_applicable') }}" name="rcm_applicable" :required="false">
										{!! GetYesNoDropdown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="shipping_address_id">Ship To</label>
									<select class="form-control" name="shipping_address_id" id="shipping_address_id">
									</select>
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
											<option value="1">Yes</option>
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
									<label class="form-label" for="fp-range">{{ __('company::vendor_po.date') }}</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="vendorpo_datepicker"/>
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
									<div class="col-md-6">
										<h4 class="card-title"><strong>{{ __('company::vendor_po.po_register_list') }}</strong></h4>
										<span class="text-danger">
											<strong>
												<small>
													NOTE:<br/>
													<ol>
														<li>Please check and resolve any open queries</li>
														<li>Check PO is accepted by vendor</li>
														<li>Confirm material/ service received for Capex Transactions</li>
														<li>Add invoice option will now be enabled</li>
													</ol>
												</small>
											</strong>
										</span>
									</div>
								</div>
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
											@CompanyRole(2005)
											<a href="{{ route('company.po.create') }}" class="btn btn-sm btn-primary float-end waves-effect"><i class="fa fa-plus"></i>
												{{ __('company::vendor_po.add_new_po') }}
											</a>
											@endCompanyRole
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table" style="font-weight: bold !important;">
							<thead>
								<tr>
									<th></th>
									<th>#</th>
									<th>STATUS</th>
									<th>PO NO.</th>
									<th>PROJECT</th>
									<th>VENDOR CODE</th>
									<th>VENDOR NAME</th>
									<th>Open PO</th>
									<th>NET AMT.</th>
									<th>REMAINING AMT.</th>
									<th>COST TYPE</th>
									<th>Acknowledgement</th>
									<th>Branch Name</th>
									<th>NEXT ACTION BY</th>
									<th>Po Expired Date</th>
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
			<form method="POST" action="{{route('company.po.invoice.save')}}" id="invoice-form" class="form-validation" autocomplete="off" enctype="multipart/form-data">
				@csrf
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
					<div class="row">
						<div class="col-md-12">
							<div class="invoice-info">

							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div">

					</div>
					<button type="button" class="btn btn-primary close" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
			</form>
		</div>
	</div>

	<!-- /modal starts -->
	<div class="modal fade" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
	<div class="modal fade" id="openAmendModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body" style="border: solid 15px #7b71716e;">
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="openmaterialViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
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
	</div>
	<div class="modal fade" id="requisitionViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
	<div class="modal fade" id="QuotationViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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

	{{-- <div class="modal fade" id="invoiceCreate" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-md">
			{{ Form::model('manage-invoice',['id'=>'manage-invoice','files'=>'true']) }}
				<input type="hidden" value="1" >
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="invoice_title">Invoice Create</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">

					</div>
					<div class="modal-footer">
						<button class="btn btn-success close" type="submit" id="save-btn">Save</button>
						<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
					</div>
				</div>
			{{ Form::close() }}
		</div>
	</div> --}}
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.formvalidation')

@include('admin::layouts.panels.pickers')
<script src="{{ asset('assets/js/scripts/forms/company-form-wizard.js') }}"></script>
@push('page-js')
	<script type="text/javascript">
		var table;
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			var querystring = getUrlVars();
			if(querystring && querystring.notification != ''){
				viewNotiDetail(querystring.notification);
			}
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
				ajax: {
					url: "{{ route('company.po.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						var vendorpo_data 		= $('input[name=vendorpo_datepicker]').val();
						var start_date 			= vendorpo_data.split("to")[0];
						var end_date 			= vendorpo_data.split("to")[1];
						d.web 					= 1,
						d.po_number 			= $('input[name=po_number]').val(),
						d.vendor_code 			= $('input[name=vendor_code]').val(),
						d.keyword				= $('input[name=name]').val(),
						d.stage_name 			= $('select[name=date_status] option:selected').val(),
						d.cost_type 			= $('select[name=cost_type] option:selected').val(),
						d.msme_act 				= $('select[name=msme_act] option:selected').val(),
						d.start_date 			= start_date,
						d.end_date 				= end_date,
						d.is_approval 			= $('select[name=is_approval] option:selected').val(),
						d.action_by_me 			= $('select[name=action_by_me] option:selected').val(),
						d.is_open_po 			= $('select[name=is_open_po] option:selected').val(),
						d.rcm_applicable 		= $('select[name=rcm_applicable] option:selected').val(),
						d.shipping_address_id 	= $('select[name=shipping_address_id] option:selected').val(),
						d.company_project_id 	= $('select[name=company_project_id] option:selected').val()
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
							{ data: 'status', name: 'status' },
							{ data: 'po_number', name: 'po_number' },
							{ data: 'project_title', name: 'project_title' },
							{ data: 'vendor_code', name: 'vendor_code' },
							{ data: 'name',name: 'name'},
							{ data: 'discount_amount', name: 'discount_amount' },
							{ data: 'net_amount', name: 'net_amount' },
							{ data: 'remain_invoice_amount', name: 'remain_invoice_amount' },
							{ data: 'cost_type', name: 'cost_type' },
							{ data: 'po_accepted', name: 'po_accepted' },
							{ data: 'branch_name', name: 'branch_name' },
							{ data: 'next_approver', data: 'next_approver', },
							{ data: 'po_expiry', name: 'po_expiry' },
							{ data: 'action', name: 'action', orderable: false, searchable: false},
							{ data: 'special_approval_po_color_code', name: 'special_approval_po_color_code', visible: false, searchable: false}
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
						'<th>Gross Amount</th>' +
						'<th>GST Amount</th>' +
						'<th>Total Paid Amount</th>' +
						'<th>Created By</th>' +
						'<th>Last Action By</th>' +
						'<th>Last Action On</th>' +
						'</tr>' +
						'<tr>' +
						'<td>'+(d.gross_amount ? d.gross_amount:0)+'</td>' +
						'<td>'+(d.gst_amount ? d.gst_amount:0)+'</td>' +
						'<td>'+d.total_paid_amt+'</td>' +
						'<td>'+d.create_by_name+'</td>' +
						'<td>'+d.status_by+'</td>' +
						'<td>'+d.status_at+'</td>' +
						'</tr>' +
						'</table>');
			}
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				var vendorpo_data 			= $('input[name=vendorpo_datepicker]').val();
				var start_date 				= vendorpo_data.split("to")[0];
				var end_date 				= vendorpo_data.split("to")[1];
				var url 					= "{{ route('company.po.export') }}";
				var web 					= 1;
				var po_number 				= $('input[name=po_number]').val();
				var vendor_code 			= $('input[name=vendor_code]').val();
				var keyword					= $('input[name=name]').val();
				var stage_name 				= $('select[name=date_status] option:selected').val();
				var start_date 				= start_date;
				var end_date 				= end_date;
				var is_approval 			= $('select[name=is_approval] option:selected').val();
				var is_open_po 				= $('select[name=is_open_po] option:selected').val();
				var msme_act 				= $('select[name=msme_act] option:selected').val();
				var rcm_applicable 			= $('select[name=rcm_applicable] option:selected').val();
				var shipping_address_id 	= $('select[name=shipping_address_id] option:selected').val();
				var company_project_id 		= $('select[name=company_project_id] option:selected').val();
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{	po_number 		: po_number,
							keyword 		: keyword,
							vendor_code 	: vendor_code,
							stage_name 		: stage_name,
							is_approval 	: is_approval,
							is_open_po 		: is_open_po,
							rcm_applicable 	: rcm_applicable,
							shipping_address_id : shipping_address_id,
							company_project_id : company_project_id,
							start_date 		: start_date,
							end_date 		: end_date },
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
			$(document).on('click', '#save_material_btn', function() {
				var formDataSerialize = $('#my_form').serialize();
				var formData = new FormData($('#my_form')[0]);
				var itemArray 			= [];

				$('input[name="item_check[]"]:checked').each(function(i){
					var $this 							= $(this);
					if($this.is(":checked")){
						var additionalData  			= {};
						var currentIndex 				= $this.attr("id").replace("chk_", "");
						var item_id 					= $("#chk_item_id_"+currentIndex).val();
						var qty 						= parseFloat($("#qty_"+currentIndex).val());
						additionalData["id"] 			= item_id;
						additionalData["qty"] 			= qty;
						itemArray.push(additionalData);
					}
				});
				formData.append('grn_items', JSON.stringify(itemArray));
				$.ajax({
					type: "POST",
					url: "{{ route('company.po.material-received') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					data: formData,
					processData: false,
						contentType: false,

					success: function(result) {
						$('#openmaterialViewModal').modal('hide');
						MyApp.alert({ type: result.type, message: result.msg })
							table.draw();

					},
					error: function (errorResponse) {

						var result = $.parseJSON(errorResponse.responseText);
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});

					}
				});
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=po_number]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('select[name=cost_type]').val(null).trigger('change').select2();
				$('select[name=cost_type]').find('option').removeAttr('selected');
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=is_approval]').find('option').removeAttr('selected');
				$('select[name=is_open_po]').val(null).trigger('change').select2();
				$('select[name=is_open_po]').find('option').removeAttr('selected');
				$('select[name=rcm_applicable]').val(null).trigger('change').select2();
				$('select[name=rcm_applicable]').find('option').removeAttr('selected');
				$('select[name=shipping_address_id]').val(null).change();
				$('select[name=shipping_address_id]').find('option').removeAttr('selected');
				$('select[name=company_project_id]').val(null).change();
				$('select[name=company_project_id]').find('option').removeAttr('selected');
				$('select[name=action_by_me]').val(null).select2();
				$('select[name=action_by_me]').find('option').removeAttr('selected');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});

			$(document).on('click', '.invoice-generate', function() {
				MyApp.Ajax({
					url: "{{ route('company.po.get-by-id') }}",
					arg: {
						web: 1,
						po_id: $(this).attr('data-row')
					},
					method: 'POST'
				}, function(response) {
					if(response.status){
						if(response.data!=undefined){
							let data = response.data;
							InvoiceModalShow(data);
						}
					}
				});
			});
			MyApp.Delete({
				url: '{{ route('company.branch-destroy') }} '
			}, function(response) {
				table.ajax.reload();
			});


			$(document).on('click', '#btn-po-change-status', function() {
				const arg = { id: $(this).attr("data-value") };
				var title = $(this).attr("data-title");

				// Show SweetAlert2 confirmation dialog
				Swal.fire({
					title: 'Change Vendor PO Status',
					text: 'Are you sure you want to change the status of vendor PO to ' + title + '?',
					input: 'text', // Input type
					inputPlaceholder: 'Enter your remark here',
					showCancelButton: true,
					confirmButtonText: 'Submit',
					cancelButtonText: 'Cancel',
					preConfirm: (remark) => {
						if (!remark) {
							Swal.showValidationMessage('Please enter a remark');
						}
						return { remark: remark }; // Return the remark
					}
				}).then((result) => {
					if (result.isConfirmed) {
						arg.remark = result.value.remark; // Add remark to the argument

						// Perform the AJAX request
						$.ajax({
							url: "{{ route('company.vendor.po.change-status') }}", 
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

			$(document).on('click', '#btn-vendor-po-extend-day', function() {
				const arg = { id: $(this).attr("data-value") };
				var title = $(this).attr("data-title");

				// Show SweetAlert2 confirmation dialog with two input fields
				Swal.fire({
					title: 'How Many Po Extend Day',
					html: `
						<input id="swal-input-day" class="swal2-input" placeholder="Enter your Extend Day Here">
						<textarea id="swal-input-remark" class="swal2-textarea" placeholder="Enter your Remark Here" rows="4"></textarea>
					`,
					showCancelButton: true,
					confirmButtonText: 'Submit',
					cancelButtonText: 'Cancel',
					preConfirm: () => {
						const day = document.getElementById('swal-input-day').value;
						const remark = document.getElementById('swal-input-remark').value;

						if (!day) {
							Swal.showValidationMessage('Please enter an Extend Day');
						}
						return { day: day, remark: remark }; // Return both day and remark
					}
				}).then((result) => {
					if (result.isConfirmed) {
						arg.day = result.value.day; // Add day to the argument
						arg.remark = result.value.remark; // Add remark to the argument

						// Perform the AJAX request
						$.ajax({
							url: "{{ route('company.vendor.po.extend-day') }}", 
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

			$(document).on('click', '#btn-is-open-po', function() {
				const arg = { id: $(this).attr("data-value") };
				var title = $(this).attr("data-title");

				Swal.fire({
					title: 'Change Vendor Open PO',
					text: 'Are You Sure You Want To Change Vendor PO To  ' + title + '?',
					showCancelButton: true,
					confirmButtonText: 'Submit',
					cancelButtonText: 'Cancel',
				}).then((result) => {
					if (result.isConfirmed) {
						$.ajax({
							url: "{{ route('company.vendor.po.open-po') }}", 
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							type: 'POST',
							data: arg,
							success: function(response) {
								Swal.fire({
									icon: response.type,
									title: response.msg,
									showConfirmButton: false,
									timer: 1500
								});
								table.ajax.reload(); 
							},
							error: function(xhr, status, error) {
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

		function approvePo(e,cbt='Approve') {
			$('.btn-success').prop('disabled', true);
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this PO?',
				input: 'textarea',
				inputAttributes: {name: 'remark',},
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
					var status 			= $(e).attr('data-status');
					var id 				= $(e).attr('data-id');
					var approve_flag 	= $(e).attr('data-approve-flag');
					var remark 			= result.value;
					console.log(status);
					$.ajax({
						type: "POST",
						url: "{{ route('company.po.approvePo') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'approve_flag': 1, 'status': status, 'remark' : remark },
						beforeSend: function () {
							$('#openViewModal').modal('hide');
							spinner.show();
						},
						success: function(result) {
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						complete: function () {
							spinner.hide();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);
							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
							$('#close_btn').prop("disabled", false);
						}
					})
				}
			})
		}
		function hoApprovePo(e,cbt='Ho Verify') {
			$('.btn-success').prop('disabled', true);
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this PO?',
				input: 'textarea',
				inputAttributes: {name: 'remark'},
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
					var status 			= $(e).attr('data-status');
					var id 				= $(e).attr('data-id');
					var ho_approve_flag = $(e).attr('data-ho-approve-flag');
					var remark 			= result.value;
					console.log(status);
					$.ajax({
						type: "POST",
						url: "{{ route('company.po.approvePo') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'ho_approve_flag': 1, 'status': status, 'remark' : remark },
						beforeSend: function () {
							$('#openViewModal').modal('hide');
							spinner.show();
						},
						success: function(result) {
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						complete: function () {
							spinner.hide();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);

							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
							$('#close_btn').prop("disabled", false);
						}
					})
				}
			})
		}
		function verifyPO(e,cbt='Verify') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to "'+cbt+' this PO"?',
				input: 'textarea',
				inputAttributes: {name: 'remark'},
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
						type: "POST",
						url: "{{ route('company.po.approvePo') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'status': status, 'verify_flag': verify_flag, 'remark' : remark },
						beforeSend: function () {
							$('#openViewModal').modal('hide');
							spinner.show();
						},
						success: function(result) {
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						complete: function () {
							spinner.hide();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);
							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
							$('.btn-success').prop('disabled', false);
						}
					})
				}
			})
		}

		function checkPO(e,cbt='Checked') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to "'+cbt+'" this PO?',
				input: 'textarea',
				inputAttributes: {name: 'remark',class: 'swal2-textarea sweet-textarea'},
				inputPlaceholder: "Enter Remark",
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
						type: "POST",
						url: "{{ route('company.po.approvePo') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'status': status, 'checked_flag': check_flag, 'remark' : remark },
						beforeSend: function () {
							$('#openViewModal').modal('hide');
							spinner.show();
						},
						success: function(result) {
							MyApp.alert({ type: result.type, message: result.msg })
							table.draw();
						},
						complete: function () {
							spinner.hide();
						},
						error: function (errorResponse) {
							var result = $.parseJSON(errorResponse.responseText);
							$.each(result.errors, function( index, value ) {
								MyApp.alert({ type: result.type, message: value })
							});
							$('#close_btn').prop('disabled', false);
						}
					})
				}
			})
		}

		function poClose(e) {
			var title = $(e).attr('data-title');
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to close this PO?',
				icon: 'warning',
				input: 'textarea',
				inputAttributes: {name: 'remark',class: 'swal2-textarea sweet-textarea'},
				inputPlaceholder: "Enter Remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, Close it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= 1;
					var id 			= $(e).attr('data-id');
					var remark 		= result.value;
					$.ajax({
						type: "POST",
						url: "{{ route('company.po.close') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'status': status, 'remark' : remark },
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

		function poMaterialReceived(e) {
			var title	= $(e).attr('data-title');

			Swal.fire({
				title: 'Confirmation',
				text: 'Is Material/Service Received from Vendor?',
				html:
								'<form id="material_form" enctype="multipart/form-data"><div class="swal2-html-container">Is Material/Service Received from Vendor?</div>' +
								'<input type="file" name="remark_file[]" id="material_file" class="swal2-file" multiple>' +
								'<textarea name="remark" id="material_remark" class="swal2-textarea" placeholder="Enter Remark"></textarea></form>',
				/*input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "Enter Remark",*/
				showCancelButton: true,
				confirmButtonText: 'OK',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= 1;
					var id 			= $(e).attr('data-id');
					var remark 		= $("#material_remark").val();
					var files 		= $('#material_file')[0].files;
					var file_cnt = files.length;
					var form_data = new FormData();
					$.each(jQuery('#material_file')[0].files, function(i, file){
						 form_data.append('file' + i, file)
					});
					form_data.append('remark', remark);
					form_data.append('po_id', id);
					form_data.append('status', 1);
					form_data.append('file_cnt', file_cnt);
					// var form = $("#material_form");
						// you can't pass Jquery form it has to be javascript form object
						// var formData = new FormData(form[0]);
					//form_data.append("files", files);

					$.ajax({
						type: "POST",
						url: "{{ route('company.po.material-received') }}",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						processData: false, // important
							contentType: false, // important
						// data: { 'po_id': id, 'status': 1, 'remark' : remark, 'filedata': form_data},
						data: form_data,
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

		let InvoiceModalShow=function(data){

			$('#po_name_no').text(data.name + ' ' + data.po_number);
			$('.po_name').text(data.name);
			$('.po_number').text(data.po_number);
			$('.mobile').text(data.mobile);
			$('.po-date').text(data.created_at);
			$('.po-created-by').text(data.created_by_name);
			$('.branch_address').text(data.branch_address);
			$('.Gross_amount').text(data.gross_amount);
			$('.discount_amount').text(data.discount_amount);
			$('.gst_amount').text(data.gst_amount);
			$('.net_amount').text(data.net_amount);
			if (typeof data.vendor_po_item!=undefined && data.vendor_po_item.length > 0) {
				var thead = '';
				thead += '<tr>';
				thead += '<th class="py-1">Item Name</th>';
				thead += '<th class="py-1">HSN Code</th>';
				thead += '<th class="py-1">Quantity</th>';
				thead += '<th class="th-gst">CGST (%)</th>';
				thead += '<th class="th-gst">SGST (%)</th>';
				thead += '<th class="th-igst">IGST (%)</th>';
				thead += '<th class="py-1">Gross Amt.</th>';
				thead += '<th class="py-1">GST Amt.</th>';
				thead += '<th class="py-1">Net Amt.</th>';
				thead += '</tr>';

				$('.item-head').empty().html(thead);

				var tr 	= '';
				var i 	= 0;
				data.vendor_po_item.forEach(e => {
					tr += '<tr>';
					tr += '<td>' + e.title + '</td>';
					tr += '<td>' + e.hsn_code + '</td>';
					if(e.qty != 0)
					{
						tr += '<td> <input name="item['+i+'][item_id]" type="hidden" value="' + e.item_id + '" /><input class="foam-control" name="item['+i+'][qty]" type="text" value="' + e.qty + '" width="50%"/></td>';
					} else{
						tr += '<td> <input name="item['+i+'][item_id]" type="hidden" value="' + e.item_id + '" /><input class="foam-control" type="text" value="' + e.qty + '" width="50%" disabled/></td>';
					}
					if (e.same_state_flag == 1) {
						$('.th-igst').hide();
						$('.th-gst').show();
						tr += '<td>' + e.cgst + '</td>';
						tr += '<td>' + e.sgst + '</td>';
					} else {
						$('.th-igst').show();
						$('.th-gst').hide();
						tr += '<td>' + e.igst + '</td>';
					}
					tr += '<td>' + e.gross_amount + '</td>';
					tr += '<td>' + e.gst_amount + '</td>';
					tr += '<td>' + e.net_amount + '</td>';
					tr += '</tr>';
				});
			} else {
				tr += '<tr>';
				tr += '<td colspan="8">No Item Record Found.</td>';
				tr += '</tr>';
			}
			$('.item-body').empty().html(tr);
			var invoice_template=`
								<div class="row">
									<table class="table">
										<tr>
											<td>Approve Date :</td>
											<td>${data.approve_date}</td>
											<td>Approve By </td>
											<td>${data.approved_by}</td>
										</tr>
									</table>
								</div>
								<div class="row">
									<input type="hidden" value="${data.id_enc}" name="po_id" id="po_id">
									<input type="hidden" value="1" name="web" id="web">
									<div class="col-md-6 mb-2">
										<x-input lable="Invoice Date" name="invoice_date" placeholder="Enter Invoice Date as dd/mm/yyyy"></x-input>
									</div>

									<div class="col-md-6 mb-2">
										<x-input lable="invoice No" name="invoice_no" placeholder="Enter Invoice No."></x-input>
									</div>
									<div class="col-md-6 mb-2">
										<x-input type="file" lable="Invoice Copy" name="invoice_copy"></x-input>
									</div>
									<div class="col-md-6 mb-2">
										<x-input type="file" lable="Eway Bill" name="eway_bill" :required="false"></x-input>
									</div>
									<div class="col-md-6 mb-2">
										<x-input type="file" lable="Delivery Chalan" name="delivery_chalan" :required="false"></x-input>
									</div>
									<div class="col-md-6 mb-2">
										<x-input type="file" lable="Webridge" name="webridge" :required="false"></x-input>
									</div>
									<div class="col-md-6 mb-2">
										<x-input type="file" lable="Front Stamp" name="front_stamp" :required="false"></x-input>
									</div>
									<div class="col-md-6 mb-2">
										<x-input type="file" lable="Back Stamp" name="back_stamp" :required="false"></x-input>
									</div>
								</div>`;
			$(".invoice-info").empty().html(invoice_template)
			btn=`<button class="btn btn-success close" type="submit" id="close_btn">Save</button>`;
			$('#openPoModal').find('.approve-btn-div').empty().html(btn);
			$('#invoice_date').flatpickr({
				altInput: true,
				altFormat: "F j, Y",
				dateFormat: "Y-m-d",
					allowInput: false,
				minDate: data.approve_date,
				maxDate:new Date().fp_incr(0)
			});
			$('#openPoModal').modal('show');
			MyApp.fileValidation({Tag:"#invoice_copy"});
			MyApp.fileValidation({Tag:"#eway_bill"});
			MyApp.fileValidation({Tag:"#delivery_chalan"});
			MyApp.fileValidation({Tag:"#webridge"});
			MyApp.fileValidation({Tag:"#front_stamp"});
			MyApp.fileValidation({Tag:"#back_stamp"});
		}

		$(function() {
			MyApp.Submit({form:"#invoice-form"},function(response){
				if(response.status){
					$("#openPoModal").modal('hide');
					table.draw();
				}
			});
		});

		function viewDetails(_this,po_id)
		{
			if(po_id && po_id != ''){
				var dataURL = "{{route('company.users.po.view-po')}}"+"/"+po_id;
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
			} else {
				var dataURL 		= $(_this).attr('data-url');
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
				var po_id 			= $(_this).attr('data-id');
			}
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				viewQueryGenerateList(po_id);
				$('#openViewModal').modal("show");
			});
			return true;
		}

		function amendModal(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var title 			= $(_this).attr('data-title');
			$('#openAmendModal').find('.modal-title').html(title);
			$("#openAmendModal").find('.modal-body').html("");
			$("#openAmendModal").find('.modal-body').load(dataURL,function(){
				$('#openAmendModal').modal("show");
			});
			return true;
		}

		function viewNotiDetail(po_id)
		{
			if(po_id && po_id != ''){
				var dataURL = "{{route('company.users.po.view-po')}}"+"/"+po_id;
				$('#openViewModal').find('.modal-title').html('');
				$("#openViewModal").find('.modal-body').html("");
				$("#openViewModal").find('.modal-body').load(dataURL,function(){
					viewQueryGenerateList(po_id);
					$('#openViewModal').modal("show");
				});
				return true;
			} 
			return false;
		}

		function requisitionViewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#requisitionViewModal').find('.modal-title').html(title);
			$("#requisitionViewModal").find('.modal-body').html("");
			$("#requisitionViewModal").find('.modal-body').load(dataURL,function(){
				$('#requisitionViewModal').modal("show");
			});
			return true;
		}

		function quotationViewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#QuotationViewModal').find('.modal-title').html(title);
			$("#QuotationViewModal").find('.modal-body').html("");
			$("#QuotationViewModal").find('.modal-body').load(dataURL,function(){
				$('#QuotationViewModal').modal("show");
			});
			return true;
		}
		function viewmaterialDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openmaterialViewModal').find('.modal-title').html(title);
			$("#openmaterialViewModal").find('.modal-body').html("");
			$("#openmaterialViewModal").find('.modal-body').load(dataURL,function(){
				$('#openmaterialViewModal').modal("show");
			});
			return true;
		}
		function viewQueryGenerateList(po_id){
			$.ajax({
				type: "POST",
				url: "{{ route('company.po.get-query-generate-list') }}",
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				data: {'po_id': po_id},
				success: function(result) {
					var html = '';
					if(result.data.result && result.data.result.length > 0) {
						$.each(result.data.result, function( index, value ) {
							if(value.is_sender){
								html 	+= "<div class='chat' >";
								html 	+= "<div class='chat-body'>";
								html 	+= "<div class='chat-content'>";
								html 	+= "<p>"+value.remark+"</p>"
								//html 	+= "<p><small>"+value.receiver_name+"</small></p>"
								html 	+= "<p><small>"+value.generate_date+"</small></p>"
								if(value.is_resolved_remark == 1){
									html 	+= "<p><small>Resolved Remark</small></p>"	
								}
								html 	+= "</div>";
								html 	+= "</div>";
								html 	+= "</div>";
							} else {
								html 	+= "<div class='chat chat-left'>";
								html 	+= "<div class='chat-body'>";
								html 	+= "<div class='chat-content'>";
								html 	+= "<p>"+value.remark+"</p>";
								html 	+= "<p><small>"+value.sender_name+"</small></p>";
								html 	+= "<p><small>"+value.generate_date+"</small></p>"
								html 	+= "</div>";
								html 	+= "</div>";
								html 	+= "</div>";
							}
						});
					} else {
						html 	+= "<p>No Record Found</p>";
					}
					$('#chat-data').html(html);
				},
				error: function (errorResponse) {
					var result = $.parseJSON(errorResponse.responseText);
					$.each(result.errors, function( index, value ) {
						MyApp.alert({ type: result.type, message: value })
					});
				}
			})
		}

		function QueryGenerate(_this){
			var po_id = $(_this).attr('data-id');
			var remark = $("#remark").val();
			$.ajax({
				type: "POST",
				url: "{{ route('company.po.query-generate') }}",
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				data: {'po_id': po_id, "status" : 1, "remark": remark},
				success: function(result) {
					MyApp.alert({ type: result.type, message: result.msg })
					viewQueryGenerateList(po_id);
					$('#remark').val('');
				},
				error: function (errorResponse) {
					var result = $.parseJSON(errorResponse.responseText);
				
					$.each(result.errors, function( index, value ) {
						MyApp.alert({ type: result.type, message: value })
					});
				}
			})
		}

		function QueryResolved (e){
			var title	= $(e).attr('data-title');
			
			Swal.fire({
				title: 'Confirmation',
				text: 'Have all your queries been solved?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "Enter Remark",
				showCancelButton: true,
				confirmButtonText: 'OK',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,				
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= 1;
					var id 			= $(e).attr('data-id');
					var remark 		= result.value;

					$.ajax({
						type: "POST",
						url: "{{ route('company.po.query-resolved') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'status': 1, 'remark' : remark },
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

		function synclrStatus (e) {
			var title			= $(e).attr('data-title');
			Swal.fire({
				title: 'Are you sure?',
				text: 'Do you want to Update status in LR?',
				showCancelButton: true,
				confirmButtonText: 'Yes',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,				
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= 1;
					var id 			= $(e).attr('data-id');
					$.ajax({
						type: "POST",
						url: "{{ route('company.po.syncPoToLR') }}",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: { 'po_id': id, 'status': status },
						success: function(result) {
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

		function poAcceptanceAcknowledgementRequest(e) {
            var title = $(e).attr('data-title');
            Swal.fire({
                title: 'Accept Purchase Order',
                html: `
        <div class="text-center px-1">

            {{-- Switch Toggle --}}
            <div class="d-flex align-items-center justify-content-between bg-light rounded-3 px-3 py-2 mb-3 border" id="emailReceivedWrapper">
                <div>
                    <p class="mb-0 fw-semibold text-dark" style="font-size:0.92rem;">
                        Received email from vendor? <span class="text-danger">*</span>
                    </p>
                    <small class="text-muted">Toggle if you received confirmation email</small>
                    <div id="emailReceivedError" style="display:none;">
                        <small class="text-danger"><i class="ti ti-alert-circle me-1"></i>This field is required.</small>
                    </div>
                </div>
                <div class="form-check form-switch m-0">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        role="switch" 
                        id="emailReceived" 
                        name="emailReceived"
                        style="width:2.8rem; height:1.45rem; cursor:pointer;"
                    >
                </div>
            </div>

            {{-- Image Field (hidden by default, shown + mandatory when switch ON) --}}
            <div id="imageFieldWrapper" style="display:none; overflow:hidden; transition: opacity 0.25s ease; opacity:0;">
                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold text-dark mb-1" style="font-size:0.88rem;">
                        Attach Document <span class="text-danger">*</span>
                    </label>
                    <input 
                        type="file" 
                        id="image" 
                        name="image" 
                        accept=".jpg,.jpeg,.png,.pdf"
                        class="form-control form-control-sm"
                    >
                    <div id="imageError" class="text-danger text-start mt-1" style="display:none; font-size:0.82rem;">
                        <i class="ti ti-alert-circle me-1"></i> Please attach a document.
                    </div>
                    <div class="form-text text-muted">Accepted: JPG, JPEG, PNG, PDF</div>
                </div>
            </div>

            {{-- Remarks --}}
            <div class="mb-1">
                <label for="remarks" class="form-label fw-semibold text-dark mb-1">
                    Remark <span class="text-danger">*</span>
                </label>
                <textarea 
                    id="remarks" 
                    name="remarks" 
                    class="swal2-textarea w-100 mt-0" 
                    placeholder="Enter remarks here..."
                    style="min-height:85px; resize:vertical; font-size:0.9rem;"
                ></textarea>
                <div id="remarksError" class="text-danger text-start mt-1" style="display:none; font-size:0.82rem;">
                    <i class="ti ti-alert-circle me-1"></i> Remark is required.
                </div>
            </div>

        </div>
        `,
                showCancelButton: true,
                confirmButtonText: '<i class="ti ti-check me-1"></i> Yes, Accept it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-outline-danger ms-1',
                    popup: 'rounded-3 shadow',
                    title: 'fs-5 fw-bold pt-4',
                    htmlContainer: 'px-3 pb-1'
                },
                buttonsStyling: false,
                focusConfirm: false,
                didOpen: () => {

                    // Toggle switch change event
                    document.getElementById('emailReceived').addEventListener('change', function() {
                        const wrapper = document.getElementById('imageFieldWrapper');

                        // Hide switch error when toggled ON
                        if (this.checked) {
                            document.getElementById('emailReceivedError').style.display = 'none';
                            // Show & fade in image field
                            wrapper.style.display = 'block';
                            setTimeout(() => {
                                wrapper.style.opacity = '1';
                            }, 10);
                        } else {
                            // Fade out & hide image field, clear file input
                            wrapper.style.opacity = '0';
                            setTimeout(() => {
                                wrapper.style.display = 'none';
                                document.getElementById('image').value = '';
                                document.getElementById('imageError').style.display = 'none';
                            }, 260);
                        }
                    });

                    // Live validation: hide remarks error on input
                    document.getElementById('remarks').addEventListener('input', function() {
                        if (this.value.trim() !== '') {
                            document.getElementById('remarksError').style.display = 'none';
                        }
                    });

                    // Live validation: hide image error on file select
                    document.getElementById('image').addEventListener('change', function() {
                        if (this.files.length > 0) {
                            document.getElementById('imageError').style.display = 'none';
                        }
                    });

                },
                preConfirm: () => {
                    const emailReceived = document.getElementById('emailReceived').checked;
                    const remarks = document.getElementById('remarks').value.trim();
                    const image = document.getElementById('image').files[0];

                    let isValid = true;

                    // Validate: Switch must be turned ON
                    if (!emailReceived) {
                        document.getElementById('emailReceivedError').style.display = 'block';
                        isValid = false;
                    } else {
                        document.getElementById('emailReceivedError').style.display = 'none';
                    }

                    // Validate: Image required if switch is ON
                    if (emailReceived && !image) {
                        document.getElementById('imageError').style.display = 'block';
                        isValid = false;
                    }

                    // Validate: Remarks required
                    if (!remarks) {
                        document.getElementById('remarksError').style.display = 'block';
                        isValid = false;
                    }

                    if (!isValid) return false;

                    return {
                        remarks,
                        image,
                        emailReceived
                    };
                }
            }).then(function(result) {

                if (result.isConfirmed) {
                    var id = $(e).attr('data-id');
                    var vendorId = $(e).attr('data-vendorId');
                    var formData = new FormData();
                    formData.append('po_id', id);
                    formData.append('vendor_id', vendorId);
                    formData.append('remarks', result.value.remarks);
                    formData.append('email_received', result.value.emailReceived ? 1 : 0);

                    if (result.value.image) {
                        formData.append('image', result.value.image);
                    }

                    $.ajax({
                        type: "POST",
                        url: "{{ route('company.vendor.po.request-po-acknowledge') }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(result) {
                            $('#openViewModal').modal('hide');
                            MyApp.alert({
                                type: result.type,
                                message: result.msg
                            });
                            table.draw();
                        },
                        error: function(errorResponse) {
                            var result = $.parseJSON(errorResponse.responseText);
                            $.each(result.errors, function(index, value) {
                                MyApp.alert({
                                    type: result.type,
                                    message: value
                                });
                            });
                        }
                    });
                }

            });
        }

        function poAcceptanceAcknowledgementApproveReject(e) {
            var id = $(e).attr('data-id');

            var formData = new FormData();
            formData.append('po_id', id);
            $.ajax({
                type: "GET",
                url: "{{ route('company.vendor.po.po-acknowledge-details') }}",
                data: {
                    po_id: id,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(record) {
                    approveACKReqPopUp(id, record);
                },
                error: function() {
                    MyApp.alert({
                        type: 'error',
                        message: 'Failed to load PO details.'
                    });
                }
            });
        }

        function approveACKReqPopUp(id, record) {
            Swal.fire({
                title: '',
                html: `
        <div class="px-1">

            <!-- Header -->
            <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                <div class="text-start">
                    <h6 class="fw-bold mb-1 text-dark">Purchase Order Acknowledgement</h6>
                    <small class="text-muted">Approve or reject the request below</small>
                </div>
            </div>

            <!-- PO Info Table -->
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0 rounded-3 overflow-hidden">
                    <tbody>
                        <tr>
                            <td class="text-uppercase fw-semibold text-muted bg-light" style="font-size:10px; letter-spacing:.5px; width:40%; white-space:nowrap;">PO Number</td>
                            <td class="fw-bold text-dark small" id="swal-po-number">—</td>
                        </tr>
                        <tr>
                            <td class="text-uppercase fw-semibold text-muted bg-light" style="font-size:10px; letter-spacing:.5px; white-space:nowrap;">Vendor</td>
                            <td class="fw-bold text-dark small" id="swal-vendor-name">—</td>
                        </tr>
                        <tr>
                            <td class="text-uppercase fw-semibold text-muted bg-light" style="font-size:10px; letter-spacing:.5px; white-space:nowrap;">Requested By</td>
                            <td class="fw-bold text-dark small" id="swal-po-date">—</td>
                        </tr>
                        <tr>
                            <td class="text-uppercase fw-semibold text-muted bg-light" style="font-size:10px; letter-spacing:.5px; white-space:nowrap;">Email</td>
                            <td class="fw-bold text-dark small" id="swal-vendor-email">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr class="text-muted opacity-25 my-1">

            <!-- Document Preview -->
            <div id="swal-doc-preview" class="mb-3" style="display:none;">
                <div class="d-flex align-items-center gap-1 mb-2">
                    <span class="text-uppercase fw-semibold text-muted" style="font-size:10px;letter-spacing:.5px;">Attached Document</span>
                </div>
                <div id="swal-doc-container"></div>
            </div>

            <hr class="text-muted opacity-25 my-1">

            <!-- Remarks -->
            <div class="text-start mb-1">
                <label for="remarks" class="form-label fw-semibold text-secondary small mb-2">
                    Remarks <span class="text-danger">*</span>
                </label>
                <textarea
                    id="remarks"
                    class="form-control form-control-sm"
                    rows="3"
                    placeholder="Add a note or reason…"
                ></textarea>
                <div id="remarks-error" class="invalid-feedback d-none">
                    <i class="bi bi-exclamation-circle me-1"></i> Remarks is required.
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2 mt-3">
                <button id="btn-ack-approve" class="btn btn-success btn-sm flex-fill fw-semibold d-flex align-items-center justify-content-center" style="white-space:nowrap;">
                    Approve
                </button>
                <button id="btn-ack-reject" class="btn btn-warning btn-sm flex-fill fw-semibold d-flex align-items-center justify-content-center" style="white-space:nowrap;">
                    Reject Request
                </button>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button id="btn-ack-final-reject" class="btn btn-danger btn-sm flex-fill fw-semibold d-flex align-items-center justify-content-center" style="white-space:nowrap;">
                    Final Reject
                </button>
                <button id="btn-cancel" class="btn btn-outline-secondary btn-sm fw-semibold d-flex align-items-center justify-content-center px-3">
                    Back
                </button>
            </div>

        </div>
        `,
                showConfirmButton: false,
                showCancelButton: false,
                customClass: {
                    popup: 'rounded-4 shadow border-0',
                    htmlContainer: 'p-3',
                },
                buttonsStyling: false,
                allowOutsideClick: false,
                width: '480px',
                didOpen: () => {
                    if (!record || !record.data) {
                        document.getElementById('btn-cancel').addEventListener('click', () => Swal.close());
                        Swal.showValidationMessage('No record data found. Please try again.');
                        return;
                    }

                    // Populate PO details
                    document.getElementById('swal-po-number').textContent = record.data.po_number ?? '—';
                    document.getElementById('swal-vendor-name').textContent = record.data.vendor_name ?? '—';
                    document.getElementById('swal-po-date').textContent = record.data.requested_by_name ?? '—';
                    document.getElementById('swal-vendor-email').textContent = record.data.vendor_email ?? '—';

                    /* Document Preview */
                    const docData = record.data.image ?? null;
                    const previewWrap = document.getElementById('swal-doc-preview');
                    const docContainer = document.getElementById('swal-doc-container');

                    if (docData) {
                        const isPdf = docData.includes('data:application/pdf');
                        const isImage = docData.includes('data:image/');

                        if (isPdf) {
                            docContainer.innerHTML = `
                        <iframe 
                            src="${docData}" 
                            width="100%" 
                            height="200px" 
                            style="border:1px solid #dee2e6; border-radius:8px;"
                        ></iframe>
                        <div class="mt-1">
                            <a href="${docData}" download="document.pdf" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-download me-1"></i> Download PDF
                            </a>
                        </div>
                    `;
                        } else if (isImage) {
                            docContainer.innerHTML = `
                        <img 
                            src="${docData}" 
                            class="img-fluid rounded-3 border w-100" 
                            style="max-height:200px; object-fit:contain; background:#f8f9fa;"
                            alt="Attached Document"
                        />
                    `;
                        } else {
                            docContainer.innerHTML = `
                        <div class="alert alert-secondary py-2 small mb-0">
                            <i class="bi bi-paperclip me-1"></i> Document attached — type not previewable.
                        </div>
                    `;
                        }

                        previewWrap.style.display = 'block';
                    }

                    document.getElementById('btn-cancel').addEventListener('click', () => Swal.close());

                    /* Helper: Validate Remarks */
                    function validateRemarks() {
                        const remarksField = document.getElementById('remarks');
                        const errorDiv = document.getElementById('remarks-error');

                        if (!remarksField.value.trim()) {
                            remarksField.classList.add('is-invalid');
                            errorDiv.classList.remove('d-none');
                            errorDiv.classList.add('d-block');
                            remarksField.focus();
                            return false;
                        }

                        remarksField.classList.remove('is-invalid');
                        errorDiv.classList.add('d-none');
                        errorDiv.classList.remove('d-block');
                        return true;
                    }

                    /* Helper: handle API response uniformly */
                    function handleAckResponse(data, successTitle, reloadOnSuccess = true) {
                        Swal.fire({
                            icon: data.status ? 'success' : 'error',
                            title: data.status ? successTitle : 'Failed',
                            text: data.msg ?? data.message ?? 'Something went wrong.',
                            confirmButtonColor: data.status ? '#198754' : '#dc3545'
                        }).then(() => {
                            if (data.status && reloadOnSuccess) location.reload();
                        });
                    }

                    /* Approve */
                    document.getElementById('btn-ack-approve').addEventListener('click', () => {
                        if (!validateRemarks()) return;
                        const remarksValue = document.getElementById('remarks').value.trim();
                        Swal.fire({
                            title: 'Approving...',
                            text: 'Please wait.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => Swal.showLoading()
                        });
                        fetch('{{ route('company.vendor.po.approve-request-po-acknowledge') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({
                                id: record.data.id,
                                remarks: remarksValue  
                            })
                        })
                        .then(res => res.json())
                        .then(data => handleAckResponse(data, 'Approved!'))
                        .catch(() => Swal.fire({ icon: 'error', title: 'Network Error', text: 'Please check your connection.' }));
                    });

                    /* Reject */
                    document.getElementById('btn-ack-reject').addEventListener('click', () => {
                        if (!validateRemarks()) return;
                        const remarksValue = document.getElementById('remarks').value.trim();
                        Swal.fire({
                            title: 'Rejecting...',
                            text: 'Please wait.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => Swal.showLoading()
                        });

                        fetch('{{ route('company.vendor.po.reject-request-po-acknowledge') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({
                                    id: record.data.id,
                                    remarks: remarksValue 
                                })
                            })
                            .then(res => res.json())
                            .then(data => handleAckResponse(data, 'Rejected!'))
                            .catch(() => Swal.fire({
                                icon: 'error',
                                title: 'Network Error',
                                text: 'Please check your connection.'
                            }));
                    });

                    /* Final Reject */
                    document.getElementById('btn-ack-final-reject').addEventListener('click', () => {
                        if (!validateRemarks()) return;
                        const remarksValue = document.getElementById('remarks').value.trim();

                        Swal.fire({
                            title: 'Rejecting...',
                            text: 'Please wait.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => Swal.showLoading()
                        });

                        fetch('{{ route('company.vendor.po.reject-request-po-acknowledge') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({
                                    id: record.data.id,
                                    remarks: remarksValue,
                                    finalReject: true
                                })
                            })
                            .then(res => res.json())
                            .then(data => handleAckResponse(data, 'Rejected!'))
                            .catch(() => Swal.fire({
                                icon: 'error',
                                title: 'Network Error',
                                text: 'Please check your connection.'
                            }));
                    });

                    /* Live validation on remarks */
                    document.getElementById('remarks').addEventListener('input', function() {
                        if (this.value.trim()) {
                            this.classList.remove('is-invalid');
                            const errorDiv = document.getElementById('remarks-error');
                            errorDiv.classList.add('d-none');
                            errorDiv.classList.remove('d-block');
                        }
                    });
                }
            });
        }
	</script>
@endpush
