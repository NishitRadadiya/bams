@extends('company::layouts/layout')

@section('title', 'Transporter Invoice')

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
										{!! GetApprovalStatusDropDown() !!}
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
						<div class="col-md-6 pull-left">
							<h4 class="card-title"><strong>Manage Transporter Invoices</strong></h4>
						</div>
					</div>
					<div class="card-body overflow-auto">
					<legend><small class="d-flex justify-content-end" style="padding-right: 20px;"><span class="badge badge-glow bg-success">A</span>&nbsp;&nbsp;Approved&nbsp;&nbsp;<span class="badge badge-glow bg-danger">R</span>&nbsp;&nbsp;Rejected&nbsp;&nbsp;<span class="badge badge-glow bg-primary bg-darken-2">P</span>&nbsp;&nbsp;Pending&nbsp;&nbsp;<span class="badge badge-glow bg-primary bg-darken-2">Cex</span>&nbsp;&nbsp;CAPEX&nbsp;&nbsp;<span class="badge badge-glow bg-info bg-lighten-2">Oex</span>&nbsp;&nbsp;OPEX</small></legend>
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Invoice No</th>
									<th>PO NO.</th>
									<th>VENDOR CODE</th>
									<th>VENDOR NAME</th>
									<th>Invoice Date</th>
									<th>GROSS AMOUNT.</th>
									<th>GST AMOUNT</th>
									<th>DISCOUNT AMOUNT</th>
									<th>NET AMOUNT</th>
									<th>COST TYPE</th>
									<th>STATUS</th>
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
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.invoice.get-transporter-list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var invoice_data 	= $('input[name=invoice_datepicker]').val();
						var start_date 		= invoice_data.split("to")[0];
						var end_date 		= invoice_data.split("to")[1];		
						d.invoice_reference_no = $('#invoice_reference_no').val(),					
						d.web 				= 1,
						d.po_number 		= $('input[name=po_number]').val(),
						d.vendor_code 		= $('input[name=vendor_code]').val(),
						d.stage_name 		= $('select[name=date_status] option:selected').val(),
						d.cost_type 		= $('select[name=cost_type] option:selected').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.vendor_name 		= $('input[name=name]').val(),
						d.is_approval 		= $('select[name=is_approval] option:selected').val()
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'po_number', data: 'po_number' },
					{ data: 'vendor_code', data: 'vendor_code', },
					{ data: 'name', data: 'name', },
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'gross_amount', data: 'invoice_gross_amount', },
					{ data: 'gst_amount', data: 'invoice_gst_amount', },
					{ data: 'discount_amount', data: 'invoice_discount_amount', },
					{ data: 'net_amount', data: 'invoice_net_amount', },
					{ data: 'cost_type', data: 'cost_type', },
					{ data: 'status', data: 'status', },
					{ data: 'status_by', data: 'status_by', },
					{ data: 'status_at', name: 'status_at'},
					{ data: 'action', name: 'action', orderable: false, searchable: false},
				]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=invoice_reference_no]').val('');
				$('input[name=po_number]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var invoice_datepicker = $('input[name=invoice_datepicker]').val();
				var invoice_reference_no = $('#invoice_reference_no').val();				
				var start_date 			= invoice_datepicker.split("to")[0];
				var end_date 			= invoice_datepicker.split("to")[1];
				var url 				=  "{{ route('company.po.get-invoice-export') }}";
				var inv_number 			= $('input[name=inv_number]').val();
				var po_number 			= $('input[name=po_number]').val();
				var vendor_code 		= $('input[name=vendor_code]').val();
				var name 				= $('input[name=name]').val();
				var date_status 		= $('select[name=date_status] option:selected').val();
				var is_approval 		= $('select[name=is_approval] option:selected').val();
				var start_date 			= start_date;
				var end_date 			= end_date;
				var is_transporter 		= 1;
				
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						inv_number 		: inv_number,
						po_number 		: po_number,
						vendor_code 	: vendor_code,
						vendor_name 	: name,
						date_status 	: date_status,
						is_approval 	: is_approval,
						start_date 		: start_date,
						end_date 		: end_date,
						is_transporter 	: is_transporter,
						invoice_reference_no 	: invoice_reference_no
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
