@extends('company::layouts/layout')

@section('title', 'TAT Report')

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
						<div class="card card-body">
							<div class="row">
								<div class="col-md-2">
									<label class="form-label" for="location_id">Invoice No.</label>
									<input type="text" class="form-control" name="invoice_reference_no" id="invoice_reference_no">
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="vendor_name">Vendor Name.</label>
									<input type="text" class="form-control" name="vendor_name" id="vendor_name">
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
									<label class="form-label" for="fp-range">Payment Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="payment_datepicker"/>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="payment_status">Payment Status</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="payment_status" id="payment_status">
										<option value="" >Select Option</option>
										<option value="1" >Partial Paid</option>
										<option value="2" >Done</option>
									</select>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="payment_due_status">Payment Due Status</label>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="payment_due_status" id="payment_due_status">
											<option value="">Select Option</option>
											<option value="1" <?php if(isset($payment_due) && $payment_due==1){echo 'selected';}?>>Due</option>
											<option value="2" <?php if(isset($payment_due) && $payment_due==2){echo 'selected';}?>>Over Due</option>
										</select>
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
						<div class="row">
							<div class="col-md-12 pull-left">
								<h4 class="card-title"><strong>Payment TAT Report (In Days)</strong></h4>
								<div class="col-md-2 col-centered mb-3"></div>
								<legend>
									<small class="row row-centered pos">
										<div class="col-md-2 col-centered mb-1" style="width: 20%;">
											<span class="badge badge-glow bg-primary">STAGE 1</span>&nbsp;PO Approve Vs Invoice Created
										</div>
										<div class="col-md-2 col-centered mb-1" style="width: 20%;">
											<span class="badge badge-glow bg-primary">STAGE 2</span>&nbsp;Invoice Created Vs Approval Date
										</div>
										<div class="col-md-2 col-centered mb-1" style="width: 20%;">
											<span class="badge badge-glow bg-primary">STAGE 3</span>&nbsp;Invoice Approval Vs Accounting Date
										</div>											
										<div class="col-md-3 col-centered mb-1" style="width: 20%;">
											<span class="badge badge-glow bg-primary">STAGE 4</span>&nbsp;Account Approval Date Vs Payment
										</div>
										<div class="col-md-2 col-centered mb-1">
											<span class="badge badge-glow bg-primary">STAGE 5</span>&nbsp;Invoice Created Vs Payment
										</div>
										<div class="col-md-2 col-centered mb-1" style="width: 20%;">
											<span class="badge badge-glow bg-primary">STAGE 6</span>&nbsp;Invoice Date Vs Payment
										</div>
										<div class="col-md-3 col-centered mb-1">
											<span class="badge badge-glow bg-primary">STAGE 7</span>&nbsp;Vendor Payment Terms days Vs Payment
										</div>
									</small>
								</legend>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Inv. No</th>
									<th>Vendor Code</th>
									<th>Vendor Name</th>
									<th>Inv. Amt.</th>
									<th>Paid Amt.</th>
									<th>Stage 1</th>
									<th>Stage 2</th>
									<th>Stage 3</th>
									<th>Stage 4</th>
									<th>Stage 5</th>
									<th>Stage 6</th>
									<th>Stage 7</th>
									<th>Payment Terms</th>
									<th>Payment Date</th>
									<th>Payment Status</th>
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
					url: "{{ route('company.get-tat-report') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {	
						var payment_data 	= $('input[name=payment_datepicker]').val();
						var start_date 		= payment_data.split("to")[0];
						var end_date 		= payment_data.split("to")[1];
						d.web 				= 1,
						d.invoice_reference_no 	= $('#invoice_reference_no').val(),
						d.vendor_code 			= $('input[name=vendor_code]').val(),
						d.vendor_name 		= $('#vendor_name').val(),
						d.msme_act 			= $('select[name=msme_act] option:selected').val(),
						d.payment_status 	= $('select[name=payment_status] option:selected').val(),
						d.payment_due_status= $('select[name=payment_due_status] option:selected').val(),
						d.tat_stage_name	= $('select[name=date_status] option:selected').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'vendor_code', name: 'vendor_code' },
					{ data: 'vendor_name', name: 'vendor_name' },
					// { data: 'invoice_date', name: 'invoice_date' },
					{ data: 'net_amount', data: 'net_amount', },
					{ data: 'total_paid_amt', data: 'total_paid_amt', },
					// { data: 'approve_at', data: 'approve_at', },
					// { data: 'approved_by_name', data: 'approved_by_name', },
					// { data: 'accounting_at', data: 'accounting_at', },
					// { data: 'accounting_by_name', data: 'accounting_by_name', },
					{ className: 'text-center', data: 'po_to_invoice_days', data: 'po_to_invoice_days', },
					{ className: 'text-center', data: 'invoice_to_approve_days', data: 'invoice_to_approve_days', },
					{ className: 'text-center', data: 'invoice_to_accounting_days', data: 'invoice_to_accounting_days', },	
					{ className: 'text-center', data: 'accounting_approve_to_payment_days', data: 'accounting_approve_to_payment_days', },
					{ className: 'text-center', data: 'invoice_to_payment_days', data: 'invoice_to_payment_days', },
					{ className: 'text-center', data: 'invoice_create_to_payment_days', data: 'invoice_create_to_payment_days', },
					{ className: 'text-center', data: 'payment_terms_days_to_payment_days', data: 'payment_terms_days_to_payment_days', },
					{ data: 'payment_terms_name', data: 'payment_terms_name', },
					{ data: 'invoice_payment_date', data: 'invoice_payment_date', },
					// { data: 'payment_duration', data: 'payment_duration', },
					// { data: 'payment_by_name', data: 'payment_by_name', },
					{ data: 'payment_status', data: 'payment_status', }
				]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=invoice_reference_no]').val('');
				$('input[name=vendor_name]').val('');
				$('select[name=msme_act]').val(null).trigger('change').select2();
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=payment_status]').val(null).trigger('change').select2();
				$('select[name=payment_due_status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var url 				=  "{{ route('company.tat-report-export') }}";

				
				var payment_data 	= $('input[name=payment_datepicker]').val();
				var start_date 		= payment_data.split("to")[0];
				var end_date 		= payment_data.split("to")[1];
				var web 				= 1;
				var invoice_reference_no = $('#invoice_reference_no').val();
				var vendor_name 		= $('#vendor_name').val();
				var msme_act 			= $('select[name=msme_act] option:selected').val();
				var payment_status 		= $('select[name=payment_status] option:selected').val();
				var payment_due_status 	= $('select[name=payment_due_status] option:selected').val();
				var start_date 			= start_date;
				var end_date 			= end_date;
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						invoice_reference_no : invoice_reference_no,
						// vendor_code 	: vendor_code,
						vendor_name 	: vendor_name,
						payment_status 	: payment_status,
						payment_due_status 	: payment_due_status,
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
