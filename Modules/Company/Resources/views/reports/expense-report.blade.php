@extends('company::layouts/layout')

@section('title', 'Expense Report')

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
									<label class="form-label" for="location_id">Invoice Ref. No./Invoice No.</label>
									<input type="text" class="form-control" name="invoice_reference_no" id="invoice_reference_no">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="vendor_name">Vendor Code</label>
									<input type="text" class="form-control" name="vendor_code" id="vendor_code">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="vendor_name">Vendor Name</label>
									<input type="text" class="form-control" name="vendor_name" id="vendor_name">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">Invoice Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="invoice_datepicker"/>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="expense_type">Expense Type</label>
									<select name="expense_type" id="expense_type" class="form-control select2" data-allow-clear="true" data-placeholder="Select Expense Type"> 
										<option value="">Select Option</option>
										@if(!empty($ExpenseData))
											@foreach($ExpenseData as $key => $exp)
												<option value="{{$exp['id']}}">{{$exp['text']}}</option>
											@endforeach
										@endif
									</select>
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
								<h4 class="card-title"><strong>Expense Report</strong></h4>
							</div>
							<div class="col-md-6">
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Inv. Ref. No.</th>
									<th>Inv. No.</th>
									<th>Inv. Date</th>
									<th>Expense Type</th>
									<th>Vendor Code</th>
									<th>Vendor Name</th>
									<th>Location</th>
									<th>Department</th>
									<th>Gross Amt.</th>
									<th>GST Amt.</th>
									<th>Net Amt.</th>
									<th>Audited By</th>
									<th>Verified By</th>
									<th>Approved By</th>
									<th>Accounting By</th>
									<th>Accounting At</th>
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
			// DASHBOARD CONDITION FOR RESULT 
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				"bPaginate": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.get-expense-report') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {	
						var invoice_date 	= $('input[name=invoice_datepicker]').val();
						var start_date 		= invoice_date.split("to")[0];
						var end_date 		= invoice_date.split("to")[1];
						d.web 					= 1,
						d.invoice_reference_no 	= $('#invoice_reference_no').val(),
						d.vendor_code 			= $('#vendor_code').val(),
						d.vendor_name 			= $('#vendor_name').val(),
						d.expense_type			= $('select[name=expense_type] option:selected').val(),
						d.start_date 			= start_date,
						d.end_date 				= end_date
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'invoice_no', name: 'invoice_no' },
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'expense_type', name: 'expense_type' },
					{ data: 'vendor_code', name: 'vendor_code' },
					{ data: 'vendor_name', name: 'vendor_name' },
					{ data: 'location', name: 'location' },
					{ data: 'department_name', name: 'department_name' },
					{ className: 'text-right', data: 'gross_amount', data: 'gross_amount', render: $.fn.dataTable.render.number( ',', '.', 2)},
					{ className: 'text-right', data: 'gst_amount', data: 'gst_amount', render: $.fn.dataTable.render.number( ',', '.', 2)},
					{ className: 'text-right', data: 'net_amount', data: 'net_amount', render: $.fn.dataTable.render.number( ',', '.', 2)},
					{ data: 'audited_by_name', name: 'audited_by_name' },
					{ data: 'verified_by_name', name: 'verified_by_name' },			
					{ data: 'approved_by_name', name: 'approved_by_name' },
					{ data: 'accounting_by_name', name: 'accounting_by_name' },
					{ data: 'accounting_at', name: 'accounting_at' }
				],
				
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=invoice_reference_no]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=vendor_name]').val('');
				$('select[name=expense_type]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var url 				=  "{{ route('company.expense-report-export') }}";

				var invoice_date 		= $('input[name=invoice_datepicker]').val();
				var start_date 			= invoice_date.split("to")[0];
				var end_date 			= invoice_date.split("to")[1];

				var web 				= 1;
				var invoice_reference_no = $('#invoice_reference_no').val();
				var vendor_name 		= $('#vendor_name').val();
				var vendor_code 		= $('#vendor_code').val();
				var expense_type 		= $('#expense_type').val();
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						invoice_reference_no : invoice_reference_no,
						vendor_name 	: vendor_name,
						vendor_code 	: vendor_code,
						expense_type 	: expense_type,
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
