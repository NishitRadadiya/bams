@extends('company::layouts/layout')

@section('title','Assign PO/Invoice')

@section('content')
<!-- /section starts -->
<section class="vendor-section">
	@if ($errors->any())
		@error('message')
			<div class="demo-spacing-0">
				<div class="alert alert-danger mt-1 alert-validation-msg" role="alert">
					<div class="alert-body d-flex align-items-center">
						<span>{{ $message }}</span>
					</div>
				</div>
			</div>
		@enderror
	@endif
	<form id="assign_form" action="{{ route('company.assign.store') }}" method="POST" class="form-validation" enctype="multipart/form-data">
		<input type="hidden" id="web" name="web" value="1">
		@csrf
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-bottom">
						<h4 class="card-title">Assign PO/Invoice</h4>
					</div>
					<div class="card-body my-2 py-50">
						<div class="row">
							<div class="col-md-12">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">Assign To</legend>
									<div class="row">
										<div class="col-md-3">
											<div class="mb-1">
												<label class="form-label" for="type"> <span class="text-danger">*</span>Type</label>
												<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Type" name="type" id="type" required="" onchange="displayPOInvoice()">
													<option value="">Select Type</option>
													<option value="1">PO</option>
													<option value="2">Invoice</option>
												</select>
												<span class="text-danger visible">{{ $errors->first('type') }}</span>
											</div>
										</div>
										<div class="col-md-3" >
											<div class="mb-1">
												<label class="form-label" for="user_id"> <span class="text-danger">*</span>Users</label>
												<select class="form-control select2" data-allow-clear="true" data-placeholder="Select User" name="user_id" id="user_id" required="" onchange="displayPOInvoice()">
												</select>
												<span class="text-danger visible">{{ $errors->first('user_id') }}</span>
											</div>
										</div>
										<div class="col-md-3" >
											<div class="mb-1">
												<label class="form-label" for="assign_to"> <span class="text-danger">*</span>Assign To</label>
												<select class="form-control select2" data-allow-clear="true" data-placeholder="Assign To" name="assign_to" id="assign_to" required="">
												</select>
												<span class="text-danger visible">{{ $errors->first('assign_to') }}</span>
											</div>
										</div>
										<div class="col-md-3" >
											<div class="mb-1">
												<label class="form-label" for="invoice_po">Invoice No./PO No.</label>
												<input type="text" name="invoice_po" id="invoice_po"class="form-control" onblur="displayPOInvoice()" value="">
												<span class="text-danger visible">{{ $errors->first('invoice_po') }}</span>
											</div>
										</div>
									</div>
								</fieldset>
							</div>
							<div class="col-md-12">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">PO/Invoice</legend>
									<div class="item-body"></div>
								</fieldset>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 my-2">
								<div class="mb-1 text-center">
									<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save</button>
									<a type="button" href="{{ route('company.dashboard') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</section>
<!-- /section ends -->
@endsection
@include('admin::layouts.panels.formvalidation')
@push('page-js')
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-quill-editor.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/katex.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.bubble.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.snow.css') }}">
	<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/katex.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/quill.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/highlight.min.js') }}"></script>
	<script type="text/javascript">
	$(document).ready(function() {
		$('#user_id').select2({
			ajax: {
				url: "{{ route('company.user.autoComplateUserEmail') }}",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				type: "POST",
				data: function(params) {
					var query = {assignterms: params.term}
					return query;
				},
				processResults: function(data) {
					var response = $.map(data, function (obj) {
							obj.id 	 = obj.id;
							obj.text = obj.firstname+' '+obj.lastname;
						return obj;
					});
					return {results: response}
				}
			}
		});
	});
	function displayPOInvoice() {
		var type = $('#type').val();
		var user_id = $('#user_id').val();
		var invoice_po = $('#invoice_po').val();

		$('select[name=assign_to]').val(null).select2();
		$('#assign_to').select2({
			ajax: {
				url: "{{ route('company.user.autoComplateUserEmail') }}",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				type: "POST",
				data: function(params) {
					var query = {assignterms: params.term, user_id: user_id}
					return query;
				},
				processResults: function(data) {
					var response = $.map(data, function (obj) {
							obj.id 	= obj.id;
							obj.text = obj.firstname+' '+obj.lastname;
						return obj;
					});
					return {results: response}
				}
			}
		});

		var url = (type==1)?"{{ route('company.po.get-by-id') }}":"{{ route('company.po.get-invoice-list') }}";
		var data = 'user_id='+user_id+'&invoice_po='+invoice_po;

		if(type!='' && user_id!=null) {
			$.ajax({
				headers:{'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				type:"POST",
				url:url,
				data:data,
				beforeSend: function () {
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				complete: function () {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
				},
				success: function(response) {
					var data = (response.result)?response.result:response.data.result;

					if(type==1) {
						var	html = `<table cellpadding="3" cellspacing="0" border="0" width="100%" class="table table-responsive table-bordered">
								<tr class="bg-primary text-white">
									<th><input type="checkbox" name="chkall" id="chkall" class="chkall" value="" /></th>
									<th>PO NUMBER</th>
									<th>Vendor Name</th>
									<th>Vendor Code</th>
									<th>Net Amount</th>
									<th>Assigned User</th>
								</tr>`;
							if(data != '') {
								$.each(data, function(index, value) {
									if(value.po_number && value.po_number!=0) {
										html +=`<tr>
											<td><input type="checkbox" name="chk[]" id="chk" class="chk" value="`+value.id+`" /></td>
											<td><div class="tooltips"><a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{URL::to('/company/vendor/po/view-po/`+value.encodedid+`')}}" data-title="{{__('company::vendor_po.po_no')}}#`+value.po_number+`"><b class="text-sm">`+(value.po_number ? value.po_number:0)+`</b></a><span class="tooltiptext"></span></div></td>
											<td>`+(value.name ? value.name:0)+`</td>
											<td><a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{URL::to('/company/vendor/view-vendor/`+value.encodedvendorid+`')}}" data-title="{{__('company::vendor.vendor_code')}}#'`+value.vendor_code+`"><b class="text-sm">`+value.vendor_code+`</b></a></td>
											<td>`+(value.net_amount ? value.net_amount:0)+`</td>
											<td>`+(value.assign_to_name ? value.assign_to_name:'')+`</td>
										</tr>`;
									}
								});
							} else {
								html += `<tr><td colspan="6">No Records Found.</td></tr>`
							}
						html +=`</table>`;
					} else {
						var	html = `<table cellpadding="3" cellspacing="0" border="0" width="100%" class="table table-responsive table-bordered">
								<tr class="bg-primary text-white">
									<th><input type="checkbox" name="chkall" id="chkall" class="chkall" value="" /></th>
									<th>INVOICE NO</th>
									<th>Vendor Name</th>
									<th>Vendor Code</th>
									<th>Net Amount</th>
									<th>Assigned User</th>
								</tr>`;
						if(data != '') {
							$.each(data, function(index, value) {
								html +=`<tr>
									<td><input type="checkbox" name="chk[]" id="chk" value="`+value.id+`" /></td>
									<td><a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm" href="{{URL::to('/company/vendor/invoice/detail/`+value.encodedid+`')}}" target="_blank" ><b class="text-sm">`+(value.invoice_reference_no ? value.invoice_reference_no:0)+`</b></a></td>
									<td>`+(value.name ? value.name:0)+`</td>
									<td><a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{URL::to('/company/vendor/view-vendor/`+value.encodedvendorid+`')}}" data-title="{{__('company::vendor.vendor_code')}}#'`+value.vendor_code+`"><b class="text-sm">`+value.vendor_code+`</b></a></td>
									<td>`+(value.net_amount ? value.net_amount:0)+`</td>
									<td>`+(value.assign_to_name ? value.assign_to_name:'')+`</td>
								</tr>`;
							});
						} else {
							html += `<tr><td colspan="6">No Records Found.</td></tr>`
						}
						html +=`</table>`;
					}
					$('.item-body').html(html);
				}
			});
		}
	}
	$(function() {
		$('body').on('change','#chkall',function(){
			$('input:checkbox').not(this).prop('checked', this.checked);
		});
		$('body').on('change','#chk',function(){
			$('#chkall').prop('checked', false);
		});
	});
	$('#assign_form').submit(function() {
		var valid = $('#assign_form').valid();
		if(valid){
			var count = $("[id='chk']:checked").length;
			if(count == 0 ){
				MyApp.alert({type:'error',message:'Please select atleast one PO/Invoice from the list.'});
				return false;
			}
		}
		return true;
	});
	</script>
@endpush