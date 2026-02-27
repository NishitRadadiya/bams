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
									<x-input lable="{{ __('company::locale.vendor_name') }}" name="name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="location_id">Location</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="location_id" id="location_id">
											<option value="" >Select Option</option>
											@foreach($location as $key=>$value)
												<option value="{{$value["id"]}}">{{$value['ho_name']}}</option>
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
									<x-select lable="{{ __('company::locale.is_approve') }}" name="is_approval" :required="false">
										{!! GetApprovalStatusDropDown() !!}
									</x-select>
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
								
								<div class="col-md-2 p-t-25">
									<button type="button" class="btn btn-sm btn-search btn-primary">
										<i class="fa fa-search"></i>
									</button>
									<button type="reset" class="btn btn-sm btn-reset btn-primary">
										<i class="fa fa-refresh"></i>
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
								<h4 class="card-title"><strong>Invoice Accounting</strong></h4>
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
											<a href="{{ route('company.invoice.generate') }}" class="btn btn-sm btn-primary float-end waves-effect pull-right">
												<i class="fa fa-plus"></i> {{ __('company::vendor_po.create_invoice') }}
											</a>
										@endif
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
									<th width="1%"><input type="checkbox" name="chkall[]"  id="chkall" ></th>
									<th>Invoice No</th>
									<th>PO NO.</th>
									<th>VENDOR CODE</th>
									<th>VENDOR NAME</th>
									<th>Invoice Date</th>
									<th>Payment Date</th>
									<th>Payment Status</th>
									<th>Advance AMOUNT</th>
									<th>COST TYPE</th>
									<th>LAST ACTION By</th>
									<th>LAST ACTION ON</th>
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
					url: "{{ route('company.invoice.get-transporter-accounting-list') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: function(d) {
						var invoice_data 	= $('input[name=invoice_datepicker]').val();
						var start_date 		= invoice_data.split("to")[0];
						var end_date 		= invoice_data.split("to")[1];
						d.web 				= 1,
						d.po_number 		= $('input[name=po_number]').val(),
						d.invoice_reference_no 		= $('#invoice_reference_no').val(),
						d.vendor_code 		= $('input[name=vendor_code]').val(),
						d.stage_name 		= $('select[name=date_status] option:selected').val(),
						d.cost_type 		= $('select[name=cost_type] option:selected').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.vendor_name 		= $('input[name=vendor_name]').val(),
						d.is_approval 		= $('select[name=is_approval] option:selected').val(),
						d.location_id 		= $('select[name=location_id] option:selected').val(),
						d.ons_class_id 		= $('select[name=ons_class_id] option:selected').val(),
						d.ons_department_id = $('select[name=ons_department_id] option:selected').val()
					}
				},
				columns: [
				{
						 sortable: false,
						 "render": function ( data, type, full, meta ) {
							var buttonID 	= full.id;
							var address_id 	= full.address_id;
							var d 			= new Date();
							var day 		= d.getDate();
							if(full.accounting_sheet_generated > 0){
							 	return '';
							} else {
							  	return '<input type="checkbox" name="chkall" id="chkall" class="checkall" value="'+buttonID+'">';
							}
						 }
					},
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'po_number', data: 'po_number' },
					{ data: 'vendor_code', data: 'vendor_code', },
					{ data: 'name', data: 'name', },
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'payment_date_lable', data: 'payment_date_lable', },
					{ data: 'payment_status_label', data: 'payment_status_label', },
					{ data: 'advance_amount', data: 'advance_amount', },
					{ data: 'cost_type', data: 'cost_type', },
					{ data: 'status_by', data: 'status_by', },
					{ data: 'status_at', name: 'status_at'},
					{ data: 'action', name: 'action', orderable: false, searchable: false},
				]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=po_number]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=invoice_reference_no]').val('');
				$('input[name=name]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=location_id]').val(null).trigger('change').select2();
				$('select[name=ons_class_id]').val(null).trigger('change').select2();
				$('select[name=ons_department_id]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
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
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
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
					url: '{{route ('company.invoice.transporter-invoice-accounting-export')}}',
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
	</script>
@endpush

