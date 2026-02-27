@extends('vendor::layouts/layout')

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
</style>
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
									<x-input lable="{{ __('company::locale.po_number') }}" name="po_number" :required="false">
									</x-input>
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
									<label class="form-label" for="fp-range">{{ __('company::vendor_po.date') }}</label>
                            		<input type="text" id="fp-range" class="form-control flatpickr-range" name="vendorpo_datepicker"/>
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
						<div class="col-md-6 pull-left">
							<h6>{{ __('company::vendor_po.po_register_list') }}</h6>
							<span class="text-danger"><strong><small> NOTE:<br/> 
								1. Add Queries if any? or accept PO<br/>
								2. Add Invoice against purchase order once material delivered/service provided<br/>
								3. Add Invoice option will now be enabled if all queries to be resolve by company user<br/>
								</small></strong></span>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<div class="table table-responsive">
							<table class="datatables-basic datatable table">
								<thead>
									<tr>
										<th>#</th>
										<th>PO NO.</th>
										<!-- <th>VENDOR NAME</th> -->
										<th>GROSS AMOUNT.</th>
										<th>GST AMOUNT</th>
										<!-- <th>Open PO</th> -->
										<th>NET AMOUNT</th>
										<th>ACKNOWLEDGEMENT</th>
										<th>ACTION</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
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
	
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.formvalidation')

@include('admin::layouts.panels.pickers')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(function() {
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				"lengthMenu": [10, 25, 50, 100],
				ajax: {
					url: "{{ route('vendor.po.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('input[name="_token"]').val()
					},
					type: "POST",
					data: function(d) {
						var vendorpo_data 	= $('input[name=vendorpo_datepicker]').val();
						var start_date 		= vendorpo_data.split("to")[0];
						var end_date 		= vendorpo_data.split("to")[1];
						
						d.web 				= 1,
						d.po_number 		= $('input[name=po_number]').val(),
						d.vendor_code 		= $('input[name=vendor_code]').val(),
						d.keyword			= $('input[name=name]').val(),
						d.stage_name 		= 1,
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.is_approval 		= 1,
						d.is_acknowledge 	= '<?php echo (!empty($is_acknowledge))?$is_acknowledge:''; ?>'
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'po_number', name: 'po_number' },
					// { data: 'name',name: 'name'},
					{ data: 'gross_amount', name: 'gross_amount' },
					{ data: 'gst_amount', name: 'gst_amount' },
					//{ data: 'discount_amount', name: 'discount_amount' },
					{ data: 'net_amount', name: 'net_amount'},
					{ data: 'po_accepted', name: 'po_accepted'},
					{ data: 'action', name: 'action', orderable: false, searchable: false},
				]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=po_number]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});

		});

		function viewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			var po_id 			= $(_this).attr('data-id');
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				viewQueryGenerateList(po_id);
				$('#openViewModal').modal("show");
			});
			return true;
		}

		function viewQueryGenerateList(po_id){
			$.ajax({
				type: "POST",
				url: "{{ route('vendor.po.get-query-generate-list') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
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
								//html 	+= "<p><small>"+value.sender_name+"</small></p>"
								html 	+= "<p><small>"+value.generate_date+"</small></p>"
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
								if(value.is_resolved_remark == 1){
									html 	+= "<p><small>Resolved Remark</small></p>"	
								}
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
		function QueryGenerate(_this){
			var po_id = $(_this).attr('data-id');
			var remark = $("#remark").val();
			$.ajax({
				type: "POST",
				url: "{{ route('vendor.po.query-generate') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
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

		function poAcceptance (e) {
			var title			= $(e).attr('data-title');
			Swal.fire({
				title: 'Are you sure?',
				text: 'Do you want to accept this PO?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "remark",
				showDenyButton: true,
				showCancelButton: true,
				confirmButtonText: 'Yes, Accept it!',
				denyButtonText: 'Reject',
				customClass: {
					confirmButton: 'btn btn-primary',
					denyButton: 'btn btn-danger ms-1',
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
						url: "{{ route('vendor.po.acceptance') }}",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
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
				} else if (result.isDenied){
					var status 		= 2;
					var id 			= $(e).attr('data-id');
					var remark 		= $('textarea[name="remark"]').val();
					if(remark){
						$.ajax({
							type: "POST",
							url: "{{ route('vendor.po.acceptance') }}",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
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
					} else {
						MyApp.alert({type:'error',message:'Please enter remark.'});
					}
				}
			})
		}

	</script>
@endpush
