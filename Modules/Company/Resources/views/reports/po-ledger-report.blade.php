@extends('company::layouts/layout')

@section('title', 'Vendor Po Report')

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
									<label class="form-label" for="vendor_name">Vendor Code</label>
									<input type="text" class="form-control" name="vendor_code" id="vendor_code">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="vendor_name">Vendor Name</label>
									<input type="text" class="form-control" name="vendor_name" id="vendor_name">
								</div>
								<div class="col-md-2">
									<x-select lable="Amount Filter" name="amount_filter" :required="false">
										{!! GetAmountFilterDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="amount">Amount</label>
									<input type="text" class="form-control" name="amount" id="amount">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">Date Range</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="invoice_datepicker"/>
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
								<h4 class="card-title"><strong>Vendor PO Report</strong></h4>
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
									<th>Vendor Code</th>
									<th>Vendor Name</th>
									<th>Gross Amt.</th>
									<th>No of PO</th>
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

			var d = new Date();
           	var currMonth = d.getMonth();
           	var currYear = d.getFullYear();
           	var currday = d.getDate();
           	var startDate = new Date(currYear, currMonth, 1);
           	var endDate = new Date(currYear, currMonth, currday);
           	$('#fp-range').flatpickr({
           		mode: "range",
				altInput: true,
				altFormat: "Y-m-d",
				dateFormat: "Y-m-d",
				maxDate: endDate,
				allowInput: false,
				defaultDate: [startDate, endDate]
			});

			// DASHBOARD CONDITION FOR RESULT 
			table = $('.datatable').DataTable({
				"order": [[ 2, "desc" ]],
				"bSort": false,
				processing: true,
				serverSide: true,
				"searching": false,
				//"bPaginate": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.get-po-ledger-data') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {	
						var invoice_date 	= $('input[name=invoice_datepicker]').val();
						var start_date 		= invoice_date.split("to")[0];
						var end_date 		= invoice_date.split("to")[1];
						d.web 					= 1,
						d.vendor_code 			= $('#vendor_code').val(),
						d.vendor_name 			= $('#vendor_name').val(),
						d.amount_filter 		= $('select[name=amount_filter] option:selected').val(),
						d.amount 				= $('#amount').val(),
						d.start_date 			= start_date,
						d.end_date 				= end_date
					}
				},
				columns: [
					{ data: 'vendor_code', name: 'vendor_code' },
					{ data: 'vendor_name', name: 'vendor_name' },
					{ className: 'text-right', data: 'gross_amount', name: 'gross_amount', render: $.fn.dataTable.render.number( '', '.', 2)},
					{ data: 'no_of_po', name: 'no_of_po' }
				],
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=vendor_code]').val('');
				$('input[name=vendor_name]').val('');
				$('select[name=expense_type]').val(null).trigger('change').select2();
				$('select[name=amount_filter]').val(null).trigger('change').select2();
				$('input[name=amount]').val('');
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var url 				=  "{{ route('company.po-report-export') }}";

				var invoice_date 		= $('input[name=invoice_datepicker]').val();
				var start_date 			= invoice_date.split("to")[0];
				var end_date 			= invoice_date.split("to")[1];

				var vendor_name 		= $('#vendor_name').val();
				var vendor_code 		= $('#vendor_code').val();
				var amount_filter 		= $('select[name=amount_filter] option:selected').val();
				var amount 				= $('#amount').val();
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						vendor_name 	: vendor_name,
						vendor_code 	: vendor_code,
						amount_filter 	: amount_filter,
						amount 			: amount,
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
		
		function viewReport(_this,gross_amount=0)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			var invoice_date 	= $('input[name=invoice_datepicker]').val();
			var start_date 		= invoice_date.split("to")[0];
			var end_date 		= invoice_date.split("to")[1];
			$.ajax({
				url :dataURL,
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				type: "POST",
				data:{
					'start_date'	: start_date,
					'end_date' 		: end_date
				},
				beforeSend: function () {
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				complete: function () {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
				},
                success: function(response) {
                	$("#openViewModal").find('.modal-body').html(response);
                	$('#openViewModal').modal("show");
                	$("#total_gross").html(gross_amount);
            	}
			});
			return true;
		}
	</script>
@endpush
