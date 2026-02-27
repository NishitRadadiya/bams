@extends('vendor::layouts/layout')

@section('title', 'Invoice')

@section('content')
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-12">
					 <form action="" id="search_form" method="post">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(VENDOR_GUARD_WEB)->user()->company_id }}">

						<div class="card card-body">
							<div class="row">
								<div class="col-md-2">
									<label class="form-label" for="invoice_reference_no">Invoice No.</label>
									<input type="text" class="form-control" name="invoice_reference_no" id="invoice_reference_no">
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.po_number') }}" name="po_number" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="payment_status">Payment Status</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="payment_status" id="payment_status">
										<option value="" >Select Option</option>
										<option value="0" >Pending</option>
										<option value="1" >Partial Paid</option>
										<option value="2" >Done</option>
									</select>
								</div>
								<!-- <div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_name') }}" name="name" :required="false">
									</x-input>
								</div> -->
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
								

							</div>
							<div class="row">
								<div class="col-md-12 text-center">
									<button type="button" class="btn btn-sm btn-search btn-primary">
										<i class="fa fa-search"></i>
									</button>
									<button type="reset" class="btn btn-sm btn-reset btn-primary">
										<i class="fa fa-refresh"></i>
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
						<div class="row col-md-12">
							<div class="col-md-6">
								<h4 class="card-title"><strong>Manage Invoice</strong></h4>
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
											</small>
										</legend>
									</div>
									<div class="col-md-6">
										@if($user_generate_invoice == 1)
										<div class="col-md-6 pull-right">
											<a href="{{ route('vendor.invoice.generate') }}" class="btn btn-sm btn-primary float-end waves-effect"><i class="fa fa-plus"></i> {{ __('company::vendor_po.create_invoice') }}</a>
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
									<th>#</th>
									<th>Invoice No</th>
									<th>PO NO.</th>
									<th>VENDOR INV NO.</th>
									<!-- <th>VENDOR CODE</th>
									<th>VENDOR NAME</th> -->
									<th>Invoice Date</th>
									<th>GROSS AMOUNT.</th>
									<th>GST AMOUNT</th>
									<!-- <th>DISCOUNT AMOUNT</th> -->
									<th>NET AMOUNT</th>
									<th>PAYMENT STATUS</th>
									<th>STATUS</th>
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
		$(function() {
			table = $('.datatable').DataTable({
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				 "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
				ajax: {
					url: "{{ route('vendor.po.get-invoice-list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var invoice_data 	= $('input[name=invoice_datepicker]').val();
						var start_date 		= invoice_data.split("to")[0];
						var end_date 		= invoice_data.split("to")[1];						
						d.web 				= 1,
						d.po_number 		= $('input[name=po_number]').val(),
						d.invoice_reference_no 	= $('#invoice_reference_no').val(),
						d.payment_status 	= $('select[name=payment_status] option:selected').val(),
						d.vendor_code 		= $('input[name=vendor_code]').val(),
						d.stage_name 		= $('select[name=date_status] option:selected').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.vendor_name 		= $('input[name=name]').val(),
						d.is_approval 		= <?php if(!empty($is_approval)){echo $is_approval;}else{?> $('select[name=is_approval] option:selected').val() <?php } ?>
					}
				},
				columns: [
					{ data: 'DT_RowIndex', name: 'DT_RowIndex' },
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'po_number', data: 'po_number' },
					{ data: 'invoice_no', data: 'invoice_no' },
					// { data: 'vendor_code', data: 'vendor_code', },
					// { data: 'name', data: 'name', },
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'gross_amount', data: 'invoice_gross_amount', },
					{ data: 'gst_amount', data: 'invoice_gst_amount', },
					//{ data: 'discount_amount', data: 'invoice_discount_amount', },
					{ data: 'net_amount', data: 'invoice_net_amount', },
					{ data: 'payment_status', data: 'payment_status', },
					{ data: 'status', data: 'status', },
					{ data: 'status_at', name: 'status_at'},
					{ data: 'action', name: 'action', orderable: false, searchable: false},
				]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=po_number]').val('');
				$('input[name=invoice_reference_no]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=payment_status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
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
