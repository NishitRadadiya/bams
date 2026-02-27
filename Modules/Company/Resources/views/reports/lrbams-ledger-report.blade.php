@extends('company::layouts/layout')

@section('title', 'Vendor Outstanding Ledger Report')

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
									<label class="form-label" for="fp-range">Bill Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="bill_date"/>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="bill_type">Bill Type</label>
									<input type="text" class="form-control" name="bill_type" id="bill_type">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="vendor_code">Vendor Code</label>
									<input type="text" class="form-control" name="vendor_code" id="vendor_code">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="bill_no">Bill No</label>
									<input type="text" class="form-control" name="bill_no" id="bill_no">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="balance_amount">Balance Amount</label>
									<input type="text" id="balance_amount" class="form-control" name="balance_amount"/>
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
								<h4 class="card-title"><strong>Vendor Outstanding Ledger Report</strong></h4>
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
									<th>Bill Date</th>
									<th>Bill Type</th>
									<th>Vendor Code</th>
									<th>Vendor Name</th>
									<th>Bill No</th>
									<th>Balance Amount</th>
									<th>MRF Name</th>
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
				"order": [[ 1, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				//"bPaginate": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.get-lr-bams-ledger-report') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var bill_date 		= $('input[name=bill_date]').val();
						var start_date 		= bill_date.split("to")[0];
						var end_date 		= bill_date.split("to")[1];	
						d.web 				= 1,
						d.bill_type			= $('#bill_type').val(),
						d.vendor_code 		= $('#vendor_code').val(),
						d.bill_no 			= $('#bill_no').val(),
						d.balance_amount 	= $('#balance_amount').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'bill_date', name: 'bill_date' },
					{ data: 'bill_type', name: 'bill_type' },
					{ data: 'vendor_code', name: 'vendor_code' },
					{ data: 'vendor_name', name: 'vendor_name' },
					{ data: 'bill_no', name: 'bill_no', "width": "15%" },
					{ data: 'balance_amount', name: 'balance_amount' },
					{ data: 'mrf_name', name: 'mrf_name' }
				],
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=bill_type]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=bill_no]').val('');
				$('input[name=balance_amount]').val('');
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var url 				= "{{ route('company.lrbams-ledger-report-export') }}";
				var bill_date  			= $('input[name=bill_date]').val();
				var start_date 			= bill_date.split("to")[0];
				var end_date 			= bill_date.split("to")[1];
				var web 				= 1;
				var bill_type 			= $('#bill_type').val();
				var vendor_code 		= $('#vendor_code').val();
				var bill_no 			= $('#bill_no').val();
				var balance_amount 		= $('#balance_amount').val();
				var start_date 			= start_date;
				var end_date 			= end_date;
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						bill_type 			: bill_type,
						vendor_code 		: vendor_code,
						bill_no 			: bill_no,
						balance_amount 		: balance_amount,
						start_date 			: start_date,
						end_date 			: end_date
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
	</script>
@endpush
