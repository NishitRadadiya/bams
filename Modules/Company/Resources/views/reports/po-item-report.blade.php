@extends('company::layouts/layout')

@section('title', 'PO Item Report')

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
									<label class="form-label" for="vendor_name">Vendor Name</label>
									<input type="text" id="vendor_name" class="form-control" name="vendor_name"/>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="hsn_code">HSN Code</label>
									<input type="text" id="hsn_code" class="form-control" name="hsn_code"/>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="title">Item</label>
									<input type="text" class="form-control" name="title" id="title">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="po_date">PO Date</label>
									<input type="text" class="form-control flatpickr-range" name="po_date" id="fp-range">
								</div>
								<div class="col-md-2">
									<label class="form-label" for="po_number">PO Number</label>
									<input type="text" class="form-control" name="po_number" id="po_number">
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::requisition.is_open_po') }}" name="is_open_po" :required="false">
										{!! GetYesNoDropdown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="Labour Contractor PO" name="labour_contractor_po" :required="false">
										<option value="">Select:</option>
										<option value="1">Yes</option>
										<option value="0">No</option>
									</x-select>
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
									<x-select lable="{{ __('company::requisition.is_approve') }}" name="status" :required="false">
										{!! GetPOApprovalStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-4">{{-- Added By Jaimin @since 10-02-2025 --}}
									<label for="branches">Branch</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Allowed Branches" name="branch_id" id="branch_id" >
										<option value = ''>All</option>
									@if (isset($CompanyBranchData) && !empty($CompanyBranchData))
										@foreach($CompanyBranchData as $key=>$value)
											<option value="{{$value["id"]}}">{{$value['ho_name']}}</option>
										@endforeach
									@endif
									</select>
								</div>{{--END--}}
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
								<h4 class="card-title"><strong>PO Item Report</strong></h4>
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
									<th></th>
									<th>#</th>
									<th>Vendor Code</th>
									<th>Vendor Name</th>
									<th>PO Number</th>
									<th>PO Date</th>
									<th>PO Expiry</th>
									<th>Item</th>
									<th>Description</th>
									<th>HSN Code</th>
									<th>UOM</th>
									<th>QTY</th>
									<th>Rate</th>
									<th>Branch</th> {{-- Added By Jaimin @since 10-02-2025 --}}
									<th>Labour Contractor PO</th>
									<th>Open PO</th>
									<th>Cost Type</th>
									<th>Status</th>
									<th>Vendor Address</th>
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
					url: "{{ route('company.get-po-item-report') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var po_date 		= $('input[name=po_date]').val();
						var start_date 		= po_date.split("to")[0];
						var end_date 		= po_date.split("to")[1];
						d.web 				= 1,
						d.vendor_name		= $('#vendor_name').val(),
						d.hsn_code			= $('#hsn_code').val(),
						d.title				= $('#title').val(),
						d.po_number 		= $('#po_number').val(),
						d.is_open_po 		= $('#is_open_po').val(),
						d.labour_contractor_po 	= $('#labour_contractor_po').val(),
						d.cost_type 		= $('select[name=cost_type] option:selected').val(),
						d.status 			= $('select[name=status] option:selected').val(),
						d.branch_id 		= $('select[name=branch_id] option:selected').val(),/**Added By Jaimin @since 10-02-2025*/
						d.start_date 		= start_date,
						d.end_date 			= end_date
					}
				},
				columns: [
					{
						className: 'dt-control',
						orderable: false,
						data: null,
						defaultContent: '<i class="fa fa-plus-square text-primary"></i>'
					},
					{ data: 'DT_RowIndex', name: 'DT_RowIndex' },
					{ data: 'vendor_code', name: 'vendor_code' },
					{ data: 'Vendor_Name', name: 'Vendor_Name' },
					{ data: 'PO_Number', name: 'PO_Number' },
					{ data: 'PO_Date', name: 'PO_Date' },
					{ data: 'PO_Expiry', name: 'PO_Expiry' },
					{ data: 'title', name: 'title' },
					{ data: 'description', name: 'description' },
					{ data: 'hsn_code', name: 'hsn_code' },
					{ data: 'uom', name: 'uom' },
					{ data: 'qty', name: 'qty' },
					{ data: 'rate', name: 'rate' },
					{ data: 'BranchName', name: 'BranchName' },/**Added By Jaimin @since 10-02-2025*/
					{ data: 'Labour_Contractor_PO', name: 'Labour_Contractor_PO' },
					{ data: 'Open_PO', name: 'Open_PO' },
					{ data: 'para_value', name: 'para_value' },
					{ data: 'Status', name: 'Status' },
					{ data: 'vendor_address', name: 'vendor_address'}

				],
				createdRow: function(row, data, index) {
					// Updated Schedule Week 1 - 07 Mar 22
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
						'<th>CGST</th>' +
						'<th>CGST Amount</th>' +
						'<th>IGST</th>' +
						'<th>IGST Amount</th>' +
						'<th>SGST</th>' +
						'<th>SGST Amount</th>' +
						'<th>Gross Amount</th>' +
						'<th>GST Amount</th>' +
						'<th>NET Amount</th>' +
						'</tr>' +
						'<tr>' +
						'<td>'+(d.cgst ? d.cgst:0)+'</td>' +
						'<td>'+(d.cgst_amount ? d.cgst_amount:0)+'</td>' +
						'<td>'+(d.igst ? d.igst:0)+'</td>' +
						'<td>'+(d.igst_amount ? d.igst_amount:0)+'</td>' +
						'<td>'+(d.sgst ? d.sgst:0)+'</td>' +
						'<td>'+(d.sgst_amount ? d.sgst_amount:0)+'</td>' +
						'<td>'+(d.gross_amount ? d.gross_amount:0)+'</td>' +
						'<td>'+(d.gst_amount ? d.gst_amount:0)+'</td>' +
						'<td>'+(d.net_amount ? d.net_amount:0)+'</td>' +
						'</tr>' +
						'</table>');
			}
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=vendor_name]').val('');
				$('input[name=hsn_code]').val('');
				$('input[name=title]').val('');
				$('input[name=po_number]').val('');
				$('#fp-range')[0]._flatpickr.clear();
				$('select[name=is_open_po]').val(null).trigger('change').select2();
				$('select[name=is_open_po]').find('option').removeAttr('selected');
				$('select[name=labour_contractor_po]').val(null).trigger('change').select2();
				$('select[name=labour_contractor_po]').find('option').removeAttr('selected');
				$('select[name=cost_type]').val(null).trigger('change').select2();
				$('select[name=cost_type]').find('option').removeAttr('selected');
				$('select[name=status]').val(null).trigger('change').select2();
				$('select[name=status]').find('option').removeAttr('selected');
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				var url 				= "{{ route('company.po-item-report-export') }}";
				var po_date  			= $('input[name=po_date]').val();
				var start_date 			= po_date.split("to")[0];
				var end_date 			= po_date.split("to")[1];
				var web 				= 1;
				var vendor_name 		= $('#vendor_name').val();
				var hsn_code 			= $('#hsn_code').val();
				var title 				= $('#title').val();
				var po_number 			= $('#po_number').val();
				var is_open_po 			= $('select[name=is_open_po] option:selected').val();
				var labour_contractor_po= $('select[name=labour_contractor_po] option:selected').val();
				var cost_type			= $('select[name=cost_type] option:selected').val();
				var status 				= $('select[name=status] option:selected').val();
				var branch_id 			= $('select[name=branch_id] option:selected').val();
				var start_date 			= start_date;
				var end_date 			= end_date;
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						vendor_name 		: vendor_name,
						hsn_code 			: hsn_code,
						title 				: title,
						po_number 			: po_number,
						start_date 			: start_date,
						end_date 			: end_date,
						is_open_po 			: is_open_po,
						labour_contractor_po: labour_contractor_po,
						cost_type 			: cost_type,
						status 				: status,
						branch_id 			: branch_id /**Added By Jaimin @since 10-02-2025*/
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
