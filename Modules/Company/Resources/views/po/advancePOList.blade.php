@extends('company::layouts/layout')

@section('title', 'Purchase Order Advance List')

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
									<x-select lable="{{ __('company::requisition.is_open_po') }}" name="is_open_po" :required="false">
										{!! GetYesNoDropdown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::requisition.rcm_applicable') }}" name="rcm_applicable" :required="false">
										{!! GetYesNoDropdown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::requisition.date_status') }}" name="date_status" :required="false">
										{!! GetDateStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">{{ __('company::vendor_po.date') }}</label>
                            		<input type="text" id="fp-range" class="form-control flatpickr-range" name="vendorpo_datepicker"/>
								</div>
								<div class="col-md-3 p-t-25">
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
								<div class="row">
									<div class="col-md-6">
										<h4 class="card-title"><strong>PO Advance List</strong></h4>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-8"></div>
									<div class="col-md-4">
										@CompanyRole(2031)
											<button type="button" class="btn btn-sm btn-primary pull-right" onclick="downloadPaymentSheet()">
												<i class="fas fa-file-export"></i>&nbsp;Export ONS Sheet
											</button>
										@endCompanyRole
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<div class="table table-responsive">
							<table class="datatables-basic datatable table">
								<thead>
									<tr>
										<th width="1%"><input type="checkbox" name="chkall[]"  id="chkall" ></th>
										<th>PO NO.</th>
										<th>VENDOR CODE</th>
										<th>VENDOR NAME</th>
										<th>Advance Amount</th>
										<th>Open PO</th>
										<th>COST TYPE</th>
										<th>STATUS</th>
										<th>Last ACTION BY</th>
										<th>LAST ACTION ON</th>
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
	<div class="modal fade" id="openPoModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<form method="POST" action="{{route('company.po.invoice.save')}}" id="invoice-form" class="form-validation" autocomplete="off" enctype="multipart/form-data">
				@csrf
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
					<div class="row">
						<div class="col-md-12">
							<div class="invoice-info"></div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div"></div>
					<button type="button" class="btn btn-primary close" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
			</form>
		</div>
	</div>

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
	<div class="modal fade" id="openmaterialViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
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
	
	{{-- <div class="modal fade" id="invoiceCreate" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-md">
			{{ Form::model('manage-invoice',['id'=>'manage-invoice','files'=>'true']) }}
				<input type="hidden" value="1" >
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="invoice_title">Invoice Create</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">

					</div>
					<div class="modal-footer">
						<button class="btn btn-success close" type="submit" id="save-btn">Save</button>
						<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
					</div>
				</div>
			{{ Form::close() }}
		</div>
	</div> --}}
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.formvalidation')

@include('admin::layouts.panels.pickers')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			var querystring = getUrlVars();
			if(querystring && querystring.notification != ''){
				viewNotiDetail(querystring.notification);
			}
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.po.advancePOList') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						var vendorpo_data 	= $('input[name=vendorpo_datepicker]').val();
						var start_date 		= vendorpo_data.split("to")[0];
						var end_date 		= vendorpo_data.split("to")[1];
						d.web 				= 1,
						d.po_number 		= $('input[name=po_number]').val(),
						d.vendor_code 		= $('input[name=vendor_code]').val(),
						d.keyword			= $('input[name=name]').val(),
						d.stage_name 		= $('select[name=date_status] option:selected').val(),
						d.cost_type 		= $('select[name=cost_type] option:selected').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.is_approval 		= $('select[name=is_approval] option:selected').val(),
						d.is_open_po 		= $('select[name=is_open_po] option:selected').val(),
						d.rcm_applicable 	= $('select[name=rcm_applicable] option:selected').val()
					}
				},
				columns: [
					{
						 sortable: false,
						 "render": function ( data, type, full, meta ) {
							var buttonID 	= full.id;
							var address_id = full.address_id;
							var d = new Date();
							var day = d.getDate();
							if(full.is_advance_accounting > 0){
							 	return '';
							} else {
							  	return '<input type="checkbox" name="chkall" id="chkall" class="checkall" value="'+buttonID+'">';
							}
						 }
					},
					{ data: 'po_number', name: 'po_number' },
					{ data: 'vendor_code', name: 'vendor_code' },
					{ data: 'name',name: 'name'},
					{ data: 'advance_amount', name: 'advance_amount' },
					{ data: 'discount_amount', name: 'discount_amount' },
					{ data: 'cost_type', name: 'cost_type' },
					{ data: 'status', name: 'status' },
					{ data: 'status_by', name: 'status_by' },
					{ data: 'status_at', name: 'status_at' },
					{ data: 'action', name: 'action', orderable: false, searchable: false}
				]
			});

			$('#chkall').change(function(){
				$('input:checkbox').not(this).prop('checked', this.checked);
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});

			$(document).on('click', '.btn-export', function() {
				var vendorpo_data 	= $('input[name=vendorpo_datepicker]').val();
				var start_date 		= vendorpo_data.split("to")[0];
				var end_date 		= vendorpo_data.split("to")[1];
				var url 			= "{{ route('company.po.export') }}";
				var web 			= 1;
				var po_number 		= $('input[name=po_number]').val();
				var vendor_code 	= $('input[name=vendor_code]').val();
				var keyword			= $('input[name=name]').val();
				var stage_name 		= $('select[name=date_status] option:selected').val();
				var start_date 		= start_date;
				var end_date 		= end_date;
				var is_approval 	= $('select[name=is_approval] option:selected').val();
				var is_open_po 		= $('select[name=is_open_po] option:selected').val();
				var rcm_applicable 	= $('select[name=rcm_applicable] option:selected').val();
				
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{	po_number 		: po_number,
							keyword 		: keyword,
							vendor_code 	: vendor_code,
							stage_name 		: stage_name,
							is_approval 	: is_approval,
							is_open_po 		: is_open_po,
							rcm_applicable 	: rcm_applicable,
							start_date 		: start_date,
							end_date 		: end_date },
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
			$(document).on('click', '#save_material_btn', function() {
				var formDataSerialize 	= $('#my_form').serialize();
				var formData 			= new FormData($('#my_form')[0]);
				var itemArray 			= [];
				$('input[name="item_check[]"]:checked').each(function(i){
					var $this 							= $(this);
					if($this.is(":checked")){
						var additionalData  			= {};
						var currentIndex 				= $this.attr("id").replace("chk_", "");
						var item_id 					= $("#chk_item_id_"+currentIndex).val();
						var qty 						= parseFloat($("#qty_"+currentIndex).val());
						additionalData["id"] 			= item_id;
						additionalData["qty"] 			= qty;
						itemArray.push(additionalData);
					}
				});
				formData.append('grn_items', JSON.stringify(itemArray));
				$.ajax({
					type: "POST",
					url: "{{ route('company.po.material-received') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					data: formData,
					processData: false,
  					contentType: false,
					success: function(result) {
						$('#openmaterialViewModal').modal('hide');
						MyApp.alert({ type: result.type, message: result.msg })
						table.draw();
					},
					error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				});
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=po_number]').val('');
				$('input[name=vendor_code]').val('');
				$('input[name=name]').val('');
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=cost_type]').val(null).trigger('change').select2();
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_open_po]').val(null).trigger('change').select2();
				$('select[name=rcm_applicable]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			
		});

		function downloadPaymentSheet() {
			var po_ids 	= [];
			var count 	= $("[type='checkbox']:checked").length;
			if(count > 0 ){
				$('input[name="chkall"]:checked').each(function() {
					po_ids.push(this.value);
				});
				$.ajax({
					type: "POST",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					url: '{{route ('company.po.generate-advance-ons-sheet')}}',
					data: {po_id:po_ids},
					success: function (response, textStatus, request) {
						if(response.data != "") {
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

		function getUrlVars()
		{
			var vars = [], hash;
			var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
			for(var i = 0; i < hashes.length; i++)
			{
				hash = hashes[i].split('=');
				vars.push(hash[0]);
				vars[hash[0]] = hash[1];
			}
			return vars;
		}

		function viewDetails(_this,po_id)
		{
			if(po_id && po_id != ''){
				var dataURL 		= "{{route('company.users.po.view-po')}}"+"/"+po_id;
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
			} else {
				var dataURL 		= $(_this).attr('data-url');
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
				var po_id 			= $(_this).attr('data-id');
			}
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				viewQueryGenerateList(po_id);
				$('#openViewModal').modal("show");
			});
			return true;
		}

		function viewNotiDetail(po_id)
		{
			if(po_id && po_id != ''){
				var dataURL = "{{route('company.users.po.view-po')}}"+"/"+po_id;
				$('#openViewModal').find('.modal-title').html('');
				$("#openViewModal").find('.modal-body').html("");
				$("#openViewModal").find('.modal-body').load(dataURL,function(){
					viewQueryGenerateList(po_id);
					$('#openViewModal').modal("show");
				});
				return true;
			} 
			return false;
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
		function viewmaterialDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openmaterialViewModal').find('.modal-title').html(title);
			$("#openmaterialViewModal").find('.modal-body').html("");
			$("#openmaterialViewModal").find('.modal-body').load(dataURL,function(){
				$('#openmaterialViewModal').modal("show");
			});
			return true;
		}
		function viewQueryGenerateList(po_id){
			$.ajax({
				type: "POST",
				url: "{{ route('company.po.get-query-generate-list') }}",
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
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
			var po_id = $(_this).attr('data-id');
			var remark = $("#remark").val();
			$.ajax({
				type: "POST",
				url: "{{ route('company.po.query-generate') }}",
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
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

		function QueryResolved (e){
			var title	= $(e).attr('data-title');
			Swal.fire({
				title: 'Confirmation',
				text: 'Have all your queries been solved?',
				input: 'textarea',
				inputAttributes: {name: 'remark',},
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
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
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
