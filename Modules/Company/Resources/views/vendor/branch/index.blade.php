@extends('company::layouts/layout')

@section('title', 'Vendor Branch')

@section('content')
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="col-12">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">

						<div class="card card-body">
							<div class="row">
								<div class="col-md-2">
									<x-input lable="{{ __('vendor::branch.ho_name') }}" name="ho_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('vendor::branch.address') }}" name="address" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('vendor::branch.city') }}" name="city" :required="false"></x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('vendor::branch.state') }}" name="state" :required="false"></x-select>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_name') }}" name="vendor_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('vendor::branch.ons_code') }}" name="ons_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('vendor::branch.gst_no') }}" name="gst_no" :required="false"></x-input>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('vendor::branch.status') }}" name="status" :required="false">
										<option value="">select option</option>
										<option value="1">Active</option>
										<option value="0">Inactive</option>
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('vendor::branch.is_head_qtr') }}" name="is_head_qtr" :required="false">
										<option value="">select option</option>
										<option value="1">Yes</option>
										<option value="0">No</option>
									</x-select>
								</div>
							</div>
							<div class="col-md-2 p-t-25">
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
								<h4 class="card-title"><strong>Vendor Branch List</strong></h4>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-7">
										<legend>
											<small class="row col-md-12">
												<legend><small class="d-flex justify-content-end" style="padding-right: 20px;"><span class="badge badge-glow bg-success">A</span>&nbsp;&nbsp;Active&nbsp;&nbsp;<span class="badge badge-glow bg-danger">I</span>&nbsp;&nbsp;Inactive</small></legend>
											</small>
										</legend>
									</div>
									<div class="col-md-5">
										<div class="col-md-6 pull-right">
											<a href="{{ route('company.vendor.branch.create') }}" class="btn btn-sm btn-primary float-end waves-effect"><i class="fa fa-plus"></i> Add New Branch</a>
										</div>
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
									<th>HO NAME</th>
									<th>VENDOR CODE</th>
									<th>ONS CODE</th>
									<th>VENDOR NAME</th>
									<th>ADDRESS</th>
									<th>CITY</th>
									<th>STATE / COUNTRY</th>
									<th>status</th>
									<th>ACTION</th>
								</tr>
							</thead>
						</table>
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
				ajax: {
					url: "{{ route('company.vendor.branch.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('input[name="_token"]').val()
					},
					type: "POST",
					data: function(d) {
						d.ho_name = $('input[name=ho_name]').val(),
						d.address = $('input[name=address]').val(),
						d.city = $('select[name=city]').val(),
						d.state = $('select[name=state]').val(),
						d.vendor_name = $('input[name=vendor_name]').val(),
						d.vendor_code = $('input[name=vendor_code]').val(),
						d.ons_code = $('input[name=ons_code]').val(),
						d.gst_no = $('input[name=gst_no]').val(),
						d.status = $('select[name=status] option:selected').val(),
						d.is_head_qtr = $('select[name=is_head_qtr] option:selected').val()
					}
				},
				columns: [  
							{ data: 'id', name: 'id' },
							{ data: 'ho_name', name: 'ho_name' },
							{ data: 'vendor_code', name: 'vendor_code' },
							{ data: 'ons_code', name: 'ons_code' },
							{ data: 'vendor_name', name: 'vendor_name' },
							{ data: 'address', name: 'address' },
							{ data: 'city_name', name: 'city_name', },
							{ data: 'state_country', name: 'state_country', },
							{ data: 'is_active', name: 'is_active' },
							{ data: 'action', name: 'action', orderable: false, searchable: false },
						]
			});

			$('#city').select2({
				ajax: {
					url: "{{ route('admin.city.byname') }}",
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {
							city: params.term
						}
						return query;
					},
					processResults: function(data) {
						console.log(data);
						return {
							results: $.map(data.data, function(city) {
								return {
									text: city.city,
									id: city.city_id
								}
							})
						}
					},
					cache: true
				},
				minimumInputLength: 1,
				allowClear: true,
			});

			$('#state').select2({
				ajax: {
					url: "{{ route('admin.state.byname') }}",
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {
							state: params.term
						}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data.data, function(state) {
								return {
									text: state.state_name,
									id: state.state_id
								}
							})
						}
					},
					cache: true
				},
				minimumInputLength: 1,
				allowClear: true,
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('#search_form')[0].reset();
				$('.select2').val(null).change();
				table.draw();
			});

			// MyApp.Delete({
			// 	url: "{{ route('company.vendor.branch.destroy') }}"
			// }, function(response) {
			// 	table.ajax.reload();
			// });
		});
		$(document).on('click', '#btn-change-status', function() {
			var id = $(this).attr("data-value");
			var title = $(this).attr("data-title");
			MyApp.ConfirmBox({
				title: 'Change vendor Status',
				text: 'Are you sure you want to change status of vendor to '+title+'?',
				input: 'text',
				cbt: 'Submit'
			}, function(e) {
				MyApp.Ajax({
					url: "{{ route('company.vendor.branch.destroy') }}",
					arg: {
						id: id
					},
					method: 'POST'
				}, function(response) {
					MyApp.alert({
						type: response.type,
						message: response.msg
					});
					table.ajax.reload();
				});
			})
		});
		function approveVendor(e,gst_registred_flag,two_level_verification=0,regional_segment=0) {
			var html = '';
			var paymentTermsTypeList= $.parseJSON($("#termsTypeList").val());
			var selectedTermType 	= $(e).attr("data-payment_term");
			var onsCategoryList 	= $.parseJSON($("#onsCategoryList").val());
			var selectedOnsCategory = $("#selectedOnsCategory").val();
			var expenseTypeList 	= $.parseJSON($("#expenseTypeList").val());
			var selectedExpenseType = $("#selectedExpenseType").val();
			var msmeTypeList 		= $.parseJSON($("#msmeTypeList").val());
			var selectedMsmeType 	= $("#selectedMsmeType").val();
			var is_msme_act 		= $("#is_msme_act").val();
			//var exist_ons_code = $(e).attr("data-ons_code");
			
			html += '<div class="swal2-title" id="swal2-title">Are you sure you want to Approve this Vendor?</div><br/>';
			html += '<div class="swal2-html-container sweet-container">';
			if(regional_segment==1) {
				if(!gst_registred_flag) {
					html += '<lable><input type="checkbox" value="1" id="swal2-checkbox" name="gst_verify" disabled> GST Verified</lable>&nbsp;<small>(GST is verified on the government portal.)</small><br/>';
				} else {
					html += '<lable><input type="checkbox" value="1" id="swal2-checkbox" name="gst_verify" >GST Verified</lable>&nbsp;<small>(GST is verified on the government portal.)</small><br/>';
				}
				html +='<lable><input type="checkbox" value="1" id="swal2-checkbox" name="pan_verify"> PAN Verified</lable><br/>';
			}
			html +='<lable><input type="checkbox" value="1" id="swal2-checkbox" name="bank_verify"> Bank Details Verified</lable><br/>' +
					'<lable  class="swal2-input-label sweet-lable"><strong>Payment Terms</strong></lable><br/>' +
					'<select class="swal2-select sweet-select" lable="Payment Term" id="payment_terms" name="payment_terms"><option value="">Select Term</option>';
					for (var i=0;i<paymentTermsTypeList.length;i++){
						var selected = '';
						if(paymentTermsTypeList[i].para_id == selectedTermType){
							selected += 'selected';
						}
						html += '<option value="'+paymentTermsTypeList[i].para_id+'" '+selected+' >'+paymentTermsTypeList[i].para_value+'</option>'
					}
			html += '</select><br/>';
			html += '<lable  class="swal2-input-label sweet-lable"><strong>ONS Category</strong></lable><br/>' +
					'<select class="swal2-select sweet-select" lable="ONS Category" id="ons_category" name="ons_category"><option value="">Select Category</option>';
					for (var i=0;i<onsCategoryList.length;i++){
						var selected = '';
						if(onsCategoryList[i].para_id == selectedOnsCategory){
							selected += 'selected';
						}
						html += '<option value="'+onsCategoryList[i].para_id+'" '+selected+' >'+onsCategoryList[i].para_value+'</option>'
					}
			html += '</select><br/>';
			html += '<lable  class="swal2-input-label sweet-lable"><strong>Expense Type</strong></lable><br/>' +
					'<select class="swal2-select sweet-select" lable="Expense Type" id="expense_type" name="expense_type"><option value="">Select Type</option>';
					for (var i=0;i<expenseTypeList.length;i++){
						var selected = '';
						if(expenseTypeList[i].para_id == selectedExpenseType){
							selected += 'selected';
						}
						html += '<option value="'+expenseTypeList[i].para_id+'" '+selected+' >'+expenseTypeList[i].para_value+'</option>'
					}
			html += '</select><br/>';
			if(is_msme_act && is_msme_act == 'Yes'){
				html += '<lable  class="swal2-input-label sweet-lable"><strong>MSME Type</strong></lable><br/>' +
						'<select class="swal2-select sweet-select" lable="MSME Type" id="vendor_msme_type" name="vendor_msme_type"><option value="">Select Type</option>';
						for (var i=0;i<msmeTypeList.length;i++){
							var selected = '';
							if(msmeTypeList[i].para_id == selectedMsmeType){
								selected += 'selected';
							}
							html += '<option value="'+msmeTypeList[i].para_id+'" '+selected+' >'+msmeTypeList[i].para_value+'</option>'
						}
				html += '</select><br/>';
			}
			//html += '<lable  class="swal2-input-label sweet-lable"><strong>ONS Code</strong></lable><br/>'+'<input type="text" placeholder="Enter ONS Code" class="form-control" name="onsCode" value="'+exist_ons_code+'">';
			html += '<textarea class="swal2-textarea sweet-textarea" placeholder="Enter Remark" name="remark" id="swal2-input" ></textarea>';
			html += '</div>'
			// IF TWO LEVEL APPROVAL THEN IT NOT DISPLAY DETAILS IN SECOND LEVEL APPROVAL
			if(two_level_verification == <?php echo VERIFY_VENDOR_STATUS ?>){
				html = '';
			}
			// IF TWO LEVEL APPROVAL THEN IT NOT DISPLAY DETAILS IN SECOND LEVEL APPROVAL
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to approve this vendor?',
				//icon: 'warning',
				html: html,
				showCancelButton: true,
				confirmButtonText: 'Yes, Approve it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,	
				preConfirm: () => {
					return [{
						'gst_verify' : $("input[name='gst_verify']:checked").val(),
						'pan_verify' : $("input[name='pan_verify']:checked").val(),
						'bank_verify':$("input[name='bank_verify']:checked").val(),
						'payment_terms':$("select[name='payment_terms']").val(),
						'ons_category':$("select[name='ons_category']").val(),
						'expense_type':$("select[name='expense_type']").val(),
						'msme_type':$("select[name='vendor_msme_type']").val(),
						//'onsCode'	: $("input[name='onsCode']").val(),
						'remark' 	: $("textarea[name='remark']").val()
					}]
				  },
			}).then(function (result) {
				$('.swal2-select').select2();
				gst_verify 	= (result.value[0].gst_verify) ? result.value[0].gst_verify : 0;
				pan_verify	= (result.value[0].pan_verify) ? result.value[0].pan_verify : 0;
				bank_verify	= (result.value[0].bank_verify) ? result.value[0].bank_verify : 0;
				payment_terms= (result.value[0].payment_terms) ? result.value[0].payment_terms : 0;
				ons_category= (result.value[0].ons_category) ? result.value[0].ons_category : 0;
				expense_type= (result.value[0].expense_type) ? result.value[0].expense_type : 0;
				msme_type	= (result.value[0].msme_type) ? result.value[0].msme_type : 0;
				//onsCode 	= (result.value[0].onsCode) ? result.value[0].onsCode : "";
				remark 		= (result.value[0].remark) ? result.value[0].remark : "";
				// IF TWO LEVEL APPROVAL THEN IT NOT DISPLAY DETAILS IN SECOND LEVEL APPROVAL
				var sendRequestData =  {
					'vendor_id'			: e.value,
					'status'			: <?php echo APPROVE_VENDOR_STATUS; ?>,
					'gst_verify' 		: (gst_verify) ? gst_verify : 0,
					'pan_verify' 		: (pan_verify) ? pan_verify : 0,
					'bank_verify'		: (bank_verify) ? bank_verify : 0,
					'payment_terms'		: (payment_terms) ? payment_terms : 0,
					'ons_category'		: (ons_category) ? ons_category : 0,
					'expense_type'		: (expense_type) ? expense_type : 0,
					'msme_type'			: (msme_type) ? msme_type : 0,
					//'ons_code'			: (onsCode) ? onsCode : 0,
					'remark' 			: (remark) ? remark : 0,
					'gst_registred_flag': (gst_registred_flag) ? gst_registred_flag : 0,
				};
				// IF TWO LEVEL APPROVAL THEN IT NOT DISPLAY DETAILS IN SECOND LEVEL APPROVAL
				$.ajax({
					type: "POST",
					url: "{{ route('company.vendor.approveVendor') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: sendRequestData,
					success: function(result) {
						$('#openViewModal').modal('hide');
						MyApp.alert({type:result.type,message:result.msg})
						table.draw();
					},
					error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
						
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				})
			})
		}

		function rejectVendor(e,gst_registred_flag,regional_segment=0) {
			var html = '';
			var vendorRejectReasonsList= $.parseJSON($("#rejectReasonsList").val());
			html = '<div class="swal2-title" id="swal2-title" style="display: block;">Are you sure you want to Reject this Vendor?</div><br/>';
			html +='<div style="float:left;"><table>';
			for (var i=0;i<vendorRejectReasonsList.length;i++){
				html += '<tr>';
				html += '<td><input type="checkbox" value="'+vendorRejectReasonsList[i].para_value+'" id="swal2-checkbox" class="rejectionReason" name="rejectionReason"></td><td></td><td style="float:left;">'+vendorRejectReasonsList[i].para_value+'</td></tr>';
			}
			html += '</table></div><textarea class="swal2-textarea  sweet-textarea" placeholder="Enter Remark" name="remark" id="swal2-input" ></textarea>';
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to reject this Vendor?',
				//icon: 'warning',
				html: html,
				showCancelButton: true,
				confirmButtonText: 'Yes, Reject it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,	
				preConfirm: () => {
					return [{
						'remark' 	: $("textarea[name='remark']").val()
					}]
				  },
			}).then(function (result) {
				remark 		= (result.value[0].remark) ? result.value[0].remark : "";
				$.ajax({
					type: "POST",
					url: "{{ route('company.vendor.approveVendor') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						'vendor_id': e.value,
						'status':<?php echo REJECT_VENDOR_STATUS; ?>,
						'remark': remark
					},
					success: function(result) {
						$('#openViewModal').modal('hide');
						MyApp.alert({type:result.type,message:result.msg})
						table.draw();
					},
					error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
						
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				})
			})
		}
		function viewDetails(_this)
		{
			var dataURL         = $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title           = $(_this).attr('data-title');
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});
			return true;
		}
		function approveVendorBranch(e,cbt='Approve') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' Vendor Branch?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "Enter Remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, '+cbt+' it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,				
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 			= $(e).attr('data-status');
					var id 				= $(e).attr('data-id');
					var remark 			= result.value;
					$.ajax({
						type: "POST",
						url: "{{ route('company.vendor.branch.approve') }}",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						data: { 'branch_id': id, 'status': status, 'remark' : remark },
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
