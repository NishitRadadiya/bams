@extends('company::layouts/layout')

@section('title',__('company::vendor.manage_vendors'))

@section('content')
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="row">
					<div class="col-12 pb-1 text-center">
						
					</div>
				</div>
				<div class="col-12">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">
						<div class="card card-body">
							<div class="row">
								<div class="col-md-2">
									<x-input lable="{{ __('company::vendor.vendor_code') }}" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="ons_code"> <span class="text-danger"></span>ONS Code</label>
									<input type="text" name="ons_code" id="ons_code" class="form-control">
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::vendor.name') }}" name="name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::vendor.mobile') }}" name="mobile" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::vendor.email') }}" name="email" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="#releted_party">Releted Party</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="releted_party" id="releted_party">
											<option value="" selected>SELECT</option>
											<option value="2">Yes</option>
											<option value="1">No</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<x-input lable="Relative Name" name="relative_name" :required="false"></x-input>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="id_city_id"> <span class="text-danger">*</span> {{ __('admin::company.city') }}</label>
										<select class="select2 form-select" name="city" id="city" data-allow-clear="true" data-placeholder="Select City"></select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.state') }}</label>
										<select data-allow-clear="true" data-placeholder="Select State" class="select2 form-select" name="state" id="state"></select>
									</div>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('admin::company.gst_no') }}" name="gst_no" :required="false"></x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('admin::company.pan') }}" name="pan_no" :required="false"></x-input>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::vendor.approve_status') }}" name="is_approval" :required="false">
										{!! GetApprovalStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('admin::company.status') }}" name="status" :required="false">
										{!! GetRecordStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="#kyc_status"> KYC Status</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="kyc_status" id="kyc_status"   >
											<option value="" selected>SELECT</option>
											<option value="2">Yes</option>
											<option value="1">No</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="#gst_registered"> GST Registered</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="gst_registered" id="gst_registered">
											<option value="" selected>SELECT</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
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
									<div class="mb-1">
										<label class="form-label" for="#msme_type"> MSME Category</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="msme_type" id="msme_type">
											<option value="">Select Msme Type</option>
											@foreach ($msmeTypeList as $type)
												<option value="{{$type['para_id']}}">{{$type['para_value']}}</option>
											@endforeach
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="#gst_registered"> Regional Segment</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="regional_segment" id="regional_segment">
											<option value="" selected>SELECT</option>
											<option value="1">Domestic</option>
											<option value="2">International</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="mb-1">
										<label class="form-label" for="#direct_invoice">Direct Invoice</label>
										<select class="select2 form-select" data-allow-clear="true" data-placeholder="select option" name="direct_invoice" id="direct_invoice">
											<option value="" selected>SELECT</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<x-input lable="Service Name" name="service_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">{{ __('company::vendor.date') }}</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="vendor_datepicker"/>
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
								<h4 class="card-title"><strong>{{ __('company::vendor.manage_vendors') }}</strong></h4>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-8">
										<legend>
											<small class="row col-md-12">
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-success">A</span>&nbsp;Approved/Active
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-danger">R</span>&nbsp;Reject
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-warning">V</span>&nbsp;Verified
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-primary">P</span>&nbsp;Pending
												</div>
												<div class="col-md-4 mb-1">
													<span class="badge badge-glow bg-danger">I</span>&nbsp;Inactive
												</div>
											</small>
										</legend>
									</div>
									<div class="col-md-4">
										@CompanyRole(2001)
											<a href="{{ route('company.vendor.create') }}" class="btn btn-sm btn-primary float-end waves-effect">
												<i class="fa fa-plus"></i>&nbsp;{{ __('company::vendor.add_new_vendor') }}
											</a>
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
										<th></th>
										<th>#</th>
										<th>VENDOR CODE</th>
										<th>ONS CODE</th>
										<th>ONS CATEGORY</th>
										<th>NAME</th>
										<th>MOBILE</th>
										<th>Regional Segment</th>
										<th>KYC Status</th>
										<th>GST Registered</th>
										<th>Approve Status</th>
										<th>status</th>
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
	<div class="modal fade" id="openVendorModal" aria-hidden="true" data-bs-focus="false"  aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog  modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="vendor_name"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12 overflow-auto">
							<table class="table table-borderless">
							<tr>
								<th>Email</th>
								<td id="email"></td>
								<th>Mobile</th>
								<td id="mobile"></td>
							</tr>
							<tr>
								<th>Is MSME ACT.</th>
								<td id="msme_act"></td>
								<th>MSME Doc.</th>
								<td id="msme_docs"></td>
							</tr>
							<tr>
								<th>Pan No.</th>
								<td id="pan_no"></td>
								<th>Pan Doc.</th>
								<td id="pan_docs"></td>
							</tr>
							<tr>
								<th>GST No.</th>
								<td id="gst_no"></td>
								<th>GST Doc.</th>
								<td id="gst_docs"></td>
							</tr>
							</table>
						</div>
						<div class="col-12 border-top overflow-auto">
							<h5>Contacts</h5>
							<table class="table table-borderless">
								<thead>
									<th>Contact Name</th>
									<th>Email</th>
									<th>Mobile</th>
								</thead>
								<tbody id="contacts_data"></tbody>
							</table>
						</div>
						<div class="col-12 border-top overflow-auto">
							<h5>Banks</h5>
							<table class="table table-borderless">
								<thead>
									<tr>
										<th>Account No.</th>
										<th>Bank Name</th>
										<th>IFSC Code</th>
										<th>Branch Address</th>
										<th>Account Type</th>
										<th>Account Docs</th>
									</tr>
								</thead>
								<tbody id="banks_data"></tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div"></div>
					<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>

	<!-- /modal starts -->
	<div class="modal fade" id="openViewModal" data-bs-focus="false"  aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
	<!-- Send Link Modal start -->
	<div class="modal fade" id="sendLinkModal" data-bs-focus="false"  aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header border-bottom">
					<h5 class="modal-title">Send Registration Link</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" class="form-control " id="vendor_id" name="vendor_id">
					<div class="row">
						<div class="col-md-12">
							<div class="mb-1">
								<label class="form-label" for="vendor_email"> <span class="text-danger">*</span>&nbsp;Email Address</label>
								<input type="email" value="" class="form-control" id="vendor_email" name="vendor_email" required="">
							</div>
							<span class="text-danger visible"></span>
						</div>
					</div>
					<div class="row">
						<div class="col-12 text-center">
							<button type="button" class="btn btn-primary waves-effect waves-float waves-light" id="send_link">Send</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Send Link Modal End -->

	<div id="changeMobileModal" class="modal fade" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Change Mobile Number</h5>
					<button type="button" class="close vendor-mobile-number" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					
				</div>
				<div class="modal-body">
					<form id="changeMobileForm">
						<div class="form-group">
							<label for="new_mobile">New Mobile Number</label>
							<input type="text" class="form-control" id="new_mobile" name="new_mobile" required>
						</div>
						<input type="hidden" id="vendor_id" name="vendor_id">
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" id="saveMobileBtn">Save changes</button>
				</div>
			</div>
		</div>
	</div>

	<div id="changePasswordModal" class="modal fade" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Change Password</h5>
					<button type="button" class="close vendor-password" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
					
				</div>
				<div class="modal-body">
					<form id="changePasswordForm">
						<div class="form-group">
							<label for="new_password">New Password:</label>
							<input type="text" class="form-control" id="new_password" name="new_password" required>
						</div>
						<input type="hidden" id="vendor_id" name="vendor_id">
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" id="savePasswordBtn">Save changes</button>
				</div>
			</div>
		</div>
	</div>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(function() {
			$(".filter-body").css("display", "none");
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
					url: "{{ route('company.vendor.list') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: function(d) {
						var vendor_data 	= $('input[name=vendor_datepicker]').val();
						var start_date 		= vendor_data.split("to")[0];
						var end_date 		= vendor_data.split("to")[1];
						d.vendor_code 		= $('input[name=vendor_code]').val(),
						d.name 				= $('input[name=name]').val(),
						d.mobile 			= $('input[name=mobile]').val(),
						d.email 			= $('input[name=email]').val(),
						d.city 				= $('select[name=city]').val(),
						d.state 			= $('select[name=state]').val(),
						d.address 			= $('input[name=address]').val(),
						d.gst_no 			= $('input[name=gst_no]').val(),
						d.pan_no 			= $('input[name=pan_no]').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.service_name 		= $('input[name=service_name]').val(),
						d.is_approval 		= $('select[name=is_approval] option:selected').val(),
						d.status 			= $('select[name=status] option:selected').val(),
						d.kyc_status 		= $('select[name=kyc_status] option:selected').val(),
						d.gst_registered 	= $('select[name=gst_registered] option:selected').val(),
						d.msme_act 			= $('select[name=msme_act] option:selected').val(),
						d.relative_name 	= $('input[name=relative_name]').val(),
						d.releted_party 	= $('select[name=releted_party] option:selected').val(),
						d.ons_code 			= $('input[name=ons_code]').val(),
						d.msme_type 		= $('select[name=msme_type] option:selected').val(),
						d.ons_category 		= $('select[name=ons_category] option:selected').val(),
						d.regional_segment  = $('select[name=regional_segment] option:selected').val(),
						d.direct_invoice  	= $('select[name=direct_invoice] option:selected').val()
					}
				},
				columns: [
					{
						className: 'dt-control',
						orderable: false,
						data: null,
						defaultContent: '<i class="fa fa-plus-square text-primary"></i>'
					},
					{ data: 'id', name: 'id'},
					{ data: 'vendor_code', name: 'vendor_code'},
					{ data: 'ons_code', name: 'ons_code'},
					{ data: 'ons_category_name', name: 'ons_category_name'},
					{ data: 'name', name: 'name'},
					{ data: 'mobile', name: 'mobile'},
					{ data: 'regional_segment', name: 'regional_segment'},
					{ data: 'kyc_status', name: 'kyc_status' },
					{ data: 'gst_registered_label', name: 'gst_registered_label' },
					{ data: 'is_approved', name: 'is_approved' },
					{ data: 'status', name: 'status' },
					{ data: 'action', name: 'action', orderable: false, searchable: false}
				],

			});
			$(document).on('keypress', 'input', function() {
				if (e.which == 13) {
					table.draw();
				}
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
					'<th>EMAIL</th>' +
					'<th>CITY</th>' +
					'<th>STATE / COUNTRY</th>' +
					'<th>CREATED AT</th>' +
					'</tr>' +
					'<tr>' +
					'<td>'+d.email+'</td>' +
					'<td>'+d.city_name+'</td>' +
					'<td>'+d.state_country+'</td>' +
					'<td>'+d.created_date+'</td>' +
					'</tr>' +
					'</table>');
			}
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var vendor_data 		= $('input[name=vendor_datepicker]').val();
				var start_date 			= vendor_data.split("to")[0];
				var end_date 			= vendor_data.split("to")[1];
				var url 				= "{{ route('company.vendor.vendor-export') }}";
				var vendor_code 		= $('input[name=vendor_code]').val();
				var name 				= $('input[name=name]').val();
				var mobile 				= $('input[name=mobile]').val();
				var email 				= $('input[name=email]').val();
				var city 				= $('select[name=city]').val();
				var state 				= $('select[name=state]').val();
				var gst_no 				= $('input[name=gst_no]').val();
				var pan_no 				= $('input[name=pan_no]').val();
				var start_date 			= start_date;
				var end_date 			= end_date;
				var is_approval 		= $('select[name=is_approval] option:selected').val();
				var status 				= $('select[name=status] option:selected').val();
				var kyc_status 			= $('select[name=kyc_status] option:selected').val();
				var gst_registered 		= $('select[name=gst_registered] option:selected').val();
				var kyc_status 			= $('select[name=kyc_status] option:selected').val();
				var msme_act 			= $('select[name=msme_act] option:selected').val();
				var relative_name 		= $('select[name=relative_name] option:selected').val();
				var msme_type 			= $('select[name=msme_type] option:selected').val();
				var ons_category 		= $('select[name=ons_category] option:selected').val();
				var service_name 		= $('input[name=service_name]').val();
				var regional_segment 	= $('select[name=regional_segment] option:selected').val();
				var direct_invoice 		= $('select[name=direct_invoice] option:selected').val();
				
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						vendor_code : vendor_code,
						name 		: name,
						mobile 		: mobile,
						email 		: email,
						city 		: city,
						state 		: state,
						is_approval : is_approval,
						gst_no 		: gst_no,
						pan_no		: pan_no,
						status 		: status,
						start_date 	: start_date,
						end_date 	: end_date,
						gst_registered 	: gst_registered,
						kyc_status 	: kyc_status,
						msme_act 	: msme_act,
						msme_type 	: msme_type,
						ons_category 	: ons_category,
						regional_segment 	: regional_segment,
						service_name 	: service_name,
						relative_name 	: relative_name,
						direct_invoice 	: direct_invoice,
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
			$(document).on('click', '.btn-reset', function() {
				location.reload(true);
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
						var response = $.map(data.data, function (obj) {
							obj.id = obj.city_id;
							obj.text = obj.city;
							return obj;
						});
						return {
							results: response
						}
					}
				}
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
						var response = $.map(data.data, function (obj) {
							obj.id = obj.state_id;
							obj.text = obj.state_name;
							return obj;
						});

						return {
							results: response
						}
					}
				}
			});
			$(".view-details").click(function(){
				var dataURL 		= $(this).attr('data-url');
				var dataServiceType = $(this).attr('data-service-type');
				var title 			= $(this).attr('data-title');
				$('#openViewModal').find('.modal-title').html(title);
				$("#openViewModal").find('.modal-body').html("");
				$("#openViewModal").find('.modal-body').load(dataURL,function(){
					$('#openViewModal').modal("show");
				});
			});

			MyApp.Delete({url: "{{ route('company.vendor-destroy') }}"}, function(response) {table.ajax.reload();});

			$(document).on('click', '.btn-send-mail', function() {
				var email = $(this).attr("data-email");
				var id = $(this).attr("data-id");
				$("#vendor_email").val(email);
				$("#vendor_id").val(id);
				$('#sendLinkModal').modal('toggle');
			});

			$(document).on('click', '#send_link', function() {
				$('#sendLinkModal').modal('hide');
				var email = $("#vendor_email").val();
				var id = $("#vendor_id").val();
				const arg = {id: id,email: email}
				MyApp.ConfirmBox({
					text: 'Are You Sure your want to send registration link?',
					cbt: 'Send Link'
				}, function(e) {
					MyApp.Ajax({
						url: "{{ route('company.vendor.sendlink') }}",
						arg: arg,
						method: 'POST'
					}, function(response) {
						MyApp.alert({
							type: response.type,
							message: response.msg
						});
					});
				})
			});

			$(document).on('click', '#btn-change-status', function() {
				const arg = {id: $(this).attr("data-value")}
				var title = $(this).attr("data-title");
				MyApp.ConfirmBox({
					title: 'Change vendor Status',
					text: 'Are you sure you want to change status of vendor to '+title+'?',
					cbt: 'Submit'
				}, function(e) {
					MyApp.Ajax({
						url: "{{ route('company.vendor.change-status') }}",
						arg: arg,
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

			$(document).on('click', '#btn-can-invoice-generate', function() {
				const arg = {id: $(this).attr("data-value")}
				var title = $(this).attr("data-title");
				MyApp.ConfirmBox({
					title: 'Confirmation',
					text: 'Are you sure you want to change permission?',
					cbt: 'Yes'
				}, function(e) {
					MyApp.Ajax({
						url: "{{ route('company.vendor.generate-invoice-status') }}",
						arg: arg,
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

			$(document).on('click', '.filter', function() {
				$(".filter-body").slideToggle("slow");
			});
			$(document).on('change','.rejectionReason', function(e) {
				var remark = '';
				$("input:checkbox[name=rejectionReason]:checked").each(function(){
					remark += $(this).val()+'\n';
				});
				$("textarea[name='remark']").text(remark);
		    });


			$(document).on("click", ".change-mobile-btn", function () {
						$(document).on("click", ".vendor-mobile-number", function () {
								$("#changeMobileModal").modal("hide");
						});

					var oldMobile = $(this).attr("data-mobile");
					var vendorId = $(this).attr("data-id");

					$("#new_mobile").val(oldMobile);
					$("#changeMobileModal").modal("show");
					$("#saveMobileBtn").click(function () {
					var newMobile = $("#new_mobile").val();
					var csrfToken = $('meta[name="csrf-token"]').attr("content");

					// AJAX request to save the new mobile number
					$.ajax({
					url: "{{ route('vendorUpdateMobile') }}",
					method: "POST",
					data: {
						vendor_id: vendorId,
						new_mobile: newMobile,
						old_mobile: oldMobile,
						_token: csrfToken,
					},
					success: function (response) {
						alert("Mobile number updated successfully!");
						$("#changeMobileModal").modal("hide");
					},
					error: function (xhr) {
						if (xhr.status === 422) {
							let errors = xhr.responseJSON.errors;
							let errorMessages = ''; 
							$.each(errors, function(key, value) {
								errorMessages += value[0] + '\n'; 
							});
							alert(errorMessages); 
						} else {
							alert('An unexpected error occurred.'); 
						}
					},
					});
				});
			});
			
			// Start - Send To Oracle By Jaimin @since 21-08-2025
			$(document).on("click", ".send-to-oracle-btn", function () {

					var vendorId = $(this).attr("data-id");
					var csrfToken = $('meta[name="csrf-token"]').attr("content");

					// AJAX request to save the new mobile number
					$.ajax({
					url: "{{ route('updateVendorInNetSuit') }}",
					method: "POST",
					data: {
						vendor_id: vendorId,
						_token: csrfToken,
					},
					success: function (response) {
						alert("Vendor Data Will Be Synced With Orcale In Few Moments!");
					},
					error: function (xhr) {
						if (xhr.status === 422) {
							let errors = xhr.responseJSON.errors;
							let errorMessages = ''; 
							$.each(errors, function(key, value) {
								errorMessages += value[0] + '\n'; 
							});
							alert(errorMessages); 
						} else {
							alert('An unexpected error occurred.');
						}
					},
					});
				});
			// END - Send To Oracle By Jaimin @since 21-08-2025

			$(document).on("click", ".change-password-btn", function () {
						$(document).on("click", ".vendor-password", function () {
								$("#changePasswordModal").modal("hide");
						});

					var vendorId = $(this).attr("data-id");

					$("#changePasswordModal").modal("show");
					$("#savePasswordBtn").click(function () {
					var newPassword = $("#new_password").val();
					var csrfToken = $('meta[name="csrf-token"]').attr("content");

					// AJAX request to save the new mobile number
					$.ajax({
					url: "{{ route('vendorUpdatePassword') }}",
					method: "POST",
					data: {
						vendor_id: vendorId,
						new_password: newPassword,
						_token: csrfToken,
					},
					success: function (response) {
						alert("Password updated successfully!");
						$("#changePasswordModal").modal("hide");
					},
					error: function (xhr) {
						if (xhr.status === 422) {
							let errors = xhr.responseJSON.errors;
							let errorMessages = ''; 
							$.each(errors, function(key, value) {
								errorMessages += value[0] + '\n'; 
							});
							alert(errorMessages); 
						} else {
							alert('An unexpected error occurred.'); 
						}
					},
					});
				});
			});

		});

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

		function openVendorModal(vendor_id) {
			var gst_registred;
			$.ajax({
				type: "POST",
				url: "{{ route('company.vendor.getById') }}",
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				data: {'vendor_id': vendor_id},
				success: function(result) {
					$('#contacts_data').empty()
					$('#banks_data').empty()
					$('#vendor_name').text(result.data.name + ' ' + result.data.vendor_code)
					$('#email').text(result.data.email)
					$('#mobile').text(result.data.mobile)
					$('#pan_no').text(result.data.pan_no)
					$('#gst_no').text(result.data.gst_no)
					gst_registred = result.data.gst_registerd;
					$('#msme_act').html((result.data.is_msme_act) ? `<span>Yes</span>` :`<span>No</span>`)
					if(typeof result.data.msme_docs!=undefined && result.data.msme_docs.length>0){
						$('#msme_docs').html(result.data.msme_docs[0]['url'] ? '<a target="_blank" href="' + result.data .msme_docs[0]['url'] + '"><span class="badge badge-glow bg-success" title="MSME">Link </span></a>' : '')
					}else{
						$('#msme_docs').html('<span>MSME Act Document Not Found.</span>')
					}
					if(typeof result.data.pan_docs!=undefined && result.data.pan_docs.length >0){
						$('#pan_docs').html(result.data.pan_docs[0]['url'] ? '<a target="_blank" href="' + result.data .pan_docs[0]['url'] + '"><span class="badge badge-glow bg-success" title="PAN">Link </span></a>' : '')
					}else{
						$('#pan_docs').html('<span>PAN Document Not Found.</span>')
					}
					if(typeof result.data.gst_docs!=undefined && result.data.gst_docs.length >0){
						$('#gst_docs').html(result.data.gst_docs[0]['url'] ? '<a target="_blank" href="' + result.data .gst_docs[0]['url'] + '"><span class="badge badge-glow bg-success" title="PAN">Link </span></a>' : '')
					}
					else{
						$('#gst_docs').html('<span>GST Document Not Found.</span>')
					}
					if (result.data.is_approved==0) {
						let btn =
							`<button class="btn btn-success waves-effect waves-float waves-light" id="approve_btn" onclick="approveVendor(this,${gst_registred})" value="${result.data.id}" style="">Approve </button>`;
						btn +=
							`&nbsp;<button class="btn btn-danger waves-effect waves-float waves-light" id="reject_btn" onclick="rejectVendor(this,${gst_registred})" value="${result.data.id}" style="">Reject</button>`;
						$('#openVendorModal').find('.approve-btn-div').empty().html(btn);
					} else {
						$('#openVendorModal').find('.approve-btn-div').empty();
					}

					var contacts ='';
					/* Contact Person data start  */
					if (typeof result.data.persons !=undefined && result.data.persons.length > 0) {
						result.data.persons.forEach(element => {
							contacts += '<tr>';
							contacts += '<td>' + element.contact_name + '</td>';
							contacts += '<td>' + element.contact_email + '</td>';
							contacts += '<td>' + element.contact_mobile + '</td>';
							contacts += '</tr>';
						});
					}
					else{
						contacts += '<tr><td colspan="4">No Contact Person Record Found</td></tr>';
					}
					$('#contacts_data').append(contacts);
					/* Contact Person data end  */
					/* Band Details start  */
					var banks_data ='';
					if (typeof result.data.banks!=undefined && result.data.banks.length > 0) {
						result.data.banks.forEach(element => {
							banks_data += '<tr>';
							banks_data += '<td>' + element.branch_account_no + '</td>';
							banks_data += '<td>' + element.name_of_bank + '</td>';
							banks_data += '<td>' + element.ifsc_code + '</td>';
							banks_data += '<td>' + element.branch_address + '</td>';
							banks_data += '<td>' + element.account_type_name + '</td>';
							banks_data += '<td>' + backdocscheck(element.bank_docs) + '</td>';
							banks_data += '</tr>';
						});
					} else {
						banks_data += `<tr><td colspan="6">No Bank Record Found.</td></tr>`;
					}
					banks_data += '</tbody>';
					$('#banks_data').append(banks_data);
					/* Bank details End  */
				}
			})
			$('#openVendorModal').modal('toggle');
		}

		let backdocscheck=function(docs){
			if(typeof docs!=undefined && docs.length >0){
				return (docs[0]['url'] ? '<a target="_blank" href="' + docs[0]['url'] + '"><span class="badge badge-glow bg-success" title="Bank">Link </span></a>' : '')
			}else{
				return ('<span>Account Document Not Found.</span>')
			}
		}

		function verifyVendor(e,gst_registred_flag,regional_segment=0) {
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
			
			html += '<div class="swal2-title" id="swal2-title">Are you sure you want to verify this vendor?</div><br/>';
			html += '<div class="swal2-html-container sweet-container">';

			if(regional_segment==1) {
				if(!gst_registred_flag) {
					html += '<lable><input type="checkbox" value="1" id="swal2-checkbox" name="gst_verify" disabled> GST Verified</lable><br/>';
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
			
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to verify this vendor?',
				//icon: 'warning',
				html: html,
				showCancelButton: true,
				confirmButtonText: 'Yes, Verify it!',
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
						//'onsCode'	: $("input[name='onsCode']").val(),
						'ons_category':$("select[name='ons_category']").val(),
						'expense_type':$("select[name='expense_type']").val(),
						'msme_type':$("select[name='vendor_msme_type']").val(),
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

				$.ajax({
					type: "POST",
					url: "{{ route('company.vendor.approveVendor') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						'vendor_id'			: e.value,
						'status'			: <?php echo VERIFY_VENDOR_STATUS; ?>,
						'gst_verify' 		: gst_verify,
						'pan_verify' 		: pan_verify,
						'bank_verify'		: bank_verify,
						'payment_terms'		: payment_terms,
						'ons_category'		: ons_category,
						'expense_type'		: expense_type,
						'msme_type'			: msme_type,
						//'ons_code'			: onsCode,
						'remark' 			: remark,
						'gst_registred_flag': gst_registred_flag,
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
		function viewNotiDetail(vendor_id)
		{
			if(vendor_id && vendor_id != ''){
				var dataURL = "{{route('company.vendor.view-vendor',[':id'])}}";
				dataURL = dataURL.replace(':id', vendor_id);
				$('#openViewModal').find('.modal-title').html("");
				$("#openViewModal").find('.modal-body').html("");
				$("#openViewModal").find('.modal-body').load(dataURL,function(){
					$('#openViewModal').modal("show");
				});
				return true;
			}
		}

	</script>
@endpush