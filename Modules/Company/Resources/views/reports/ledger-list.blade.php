@extends('company::layouts/layout')

@section('title', 'Ledger Report')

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
									<x-input lable="{{ __('company::locale.po_number') }}" name="po_number" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="location_id">Invoice No.</label>
									<input type="text" class="form-control" name="invoice_reference_no" id="invoice_reference_no">
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_name') }}" name="vendor_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.ons_code') }}" name="ons_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="location_id">location</label>
									<select class="form-control" name="location_id" id="location_id">
									</select>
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
									<label class="form-label" for="payment_status">Payment Status</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="payment_status" id="payment_status">
										<option value="" >Select Option</option>
										<option value="0" >Pending</option>
										<option value="1" >Partial Paid</option>
										<option value="2" >Done</option>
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
						<div class="col-md-6 pull-left">
							<h4 class="card-title"><strong>Ledger Report</strong></h4>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Invoice No</th>
									<th>PO NO.</th>
									<th>ONS CODE</th>
									<th>VENDOR NAME</th>
									<th>LOCATION</th>
									<th>PROJECT</th>
									<th>CUSTOMER CATEGORY</th>
									<th>Invoice Date</th>
									<th>GROSS AMOUNT.</th>
									<th>Open Amount</th>
									<th>Due Date</th>
									<th>Payment Status</th>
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
			// DASHBOARD CONDITION FOR RESULT 
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.get-ledger-list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {					
						d.web 				= 1,
						d.is_accounted 	= {{$is_accounted}},
						d.invoice_reference_no 	= $('#invoice_reference_no').val(),
						d.po_number 		= $('input[name=po_number]').val(),
						d.ons_code 			= $('input[name=ons_code]').val(),
						d.vendor_name 		= $('input[name=vendor_name]').val(),
						d.location_id 		= $('select[name=location_id] option:selected').val(),
						d.company_project_id = $('select[name=company_project_id] option:selected').val(),
						d.payment_status 	= $('select[name=payment_status] option:selected').val()
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'invoice_reference_no', name: 'invoice_reference_no' },
					{ data: 'po_number', data: 'po_number' },
					{ data: 'ons_code', data: 'ons_code', },
					{ data: 'name', data: 'name', },
					{ data: 'location', data: 'location', },
					{ data: 'project_title', name: 'project_title' },
					{ data: 'ons_category_name', data: 'ons_category_name', },
					{ data: 'invoice_date', name: 'invoice_date' },
					{ data: 'gross_amount', data: 'invoice_gross_amount', },
					{ data: 'remaining_amt', data: 'remaining_amt', },
					{ data: 'payment_date_lable', data: 'payment_date_lable', },
					{ data: 'payment_status', data: 'payment_status', },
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
				$('input[name=vendor_name]').val('');
				$('select[name=location_id]').val('').change();
				$('select[name=company_project_id]').val(null).trigger('change').select2();
				$('select[name=company_project_id]').find('option').removeAttr('selected');
				$('select[name=payment_status]').val(null).trigger('change').select2();
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var url 				=  "{{ route('company.ledger-report-export') }}";
				var web 				= 1;
				var is_accounted 		= {{$is_accounted}};			
				var inv_number 			= $('input[name=inv_number]').val();
				var po_number 			= $('input[name=po_number]').val();
				var vendor_code 		= $('input[name=vendor_code]').val();
				var vendor_name 		= $('input[name=vendor_name]').val();
				var invoice_reference_no = $('#invoice_reference_no').val();
				var location_id 		= $('select[name=location_id] option:selected').val();
				var payment_status 		= $('select[name=payment_status] option:selected').val();
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						is_accounted 	: is_accounted,
						inv_number 		: inv_number,
						po_number 		: po_number,
						vendor_code 	: vendor_code,
						vendor_name 	: vendor_name,
						location_id 	: location_id,
						payment_status 	: payment_status,
						invoice_reference_no : invoice_reference_no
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
			$('#location_id').select2({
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
		function viewQueryGenerateList(invoice_id){
			$.ajax({
				type: "POST",
				url: "{{ route('company.invoice.get-query-generate-list') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: {'invoice_id': invoice_id},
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
			var invoice_id = $(_this).attr('data-id');
			var remark = $("#remark").val();
			$.ajax({
				type: "POST",
				url: "{{ route('company.invoice.query-generate') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: {'invoice_id': invoice_id, "status" : 1, "remark": remark},
				success: function(result) {
					MyApp.alert({ type: result.type, message: result.msg })
					viewQueryGenerateList(invoice_id);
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
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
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
	</script>
@endpush
