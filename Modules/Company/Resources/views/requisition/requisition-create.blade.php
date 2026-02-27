@extends('company::layouts/layout')

@section('title',__('company::requisition.manage_requisition'))

@section('content')
<!-- /section starts -->
<section class="vendor-section">
	<div class="row">
		<div class="col-md-12">
			@if (session()->has('message'))
				<div class="alert alert-success alert-dismissible fade show" role="alert">
					<div class="alert-body">
						{{ session()->get('message') }}
					</div>
					<button type="button" class="btn-close" data-bs-dismiss="alert"
						aria-label="Close"></button>
				</div>
			@endif
		</div>
	</div>
	<form id="requistion_form" action="{{ route('company.users.requsition.save') }}" method="POST" class="form-validation" enctype="multipart/form-data">
		<input type="hidden" id="web" name="web" value="1">
		<input type="hidden" value="{{$company_id}}" id="company_id" name="company_id">  
		<input type="hidden" value="{{$requisition_id}}" id="requisition_id" name="requisition_id">
		<input type="hidden" value="{{ $requisitionData->company_branch_id }}" id="company_branch_data_id" name="company_branch_data_id">
		@csrf
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-bottom">
						<h4 class="card-title">{{ __('company::requisition.add_requisition') }}</h4>
					</div>
					<div class="card-body my-2 py-50">
						<div class="row">
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('company::requisition.requisition_info') }}</legend>
									<div class="row">
										<div class="col-md-4">
											<div class="mb-1">
												<label class="form-label" for="title"> <span class="text-danger">*</span>Title</label>
												<input type="text" value="{{ $requisitionData->title }}" class="form-control " id="title" name="title" required="" value="{{$requisitionData->title}}">
												<span class="text-danger visible">{{ $errors->first('title') }}</span>
											</div>
										</div>
										<div class="col-md-8">
											<div class="mb-1">
												<label class="form-label" for="company_branch_id"> <span class="text-danger">*</span>Billing addess</label>
												<select class="form-control" data-allow-clear="true" data-placeholder="Select Billing addess" name="company_branch_id" id="company_branch_id" required="">
												</select>
												<span class="text-danger visible">{{ $errors->first('company_branch_id') }}</span>
											</div>
										</div>
										<div class="col-md-4">
											<div class="mb-1">
												<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Expense Type</label>
												<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Expense Type" name="cost_type" id="cost_type" required="">
													<option value="" >Select Option</option>
													@if(!empty($CostTypeList))
														@foreach($CostTypeList as $key=>$value)
															@if($value["para_id"] != ALL_PARAMETER)
																@if(isset($requisitionData->cost_type) && ($requisitionData->cost_type == $value['para_id']))
																	<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
																@else
																	<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																@endif
															@endif
														@endforeach
													@endif
												</select>
												<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
											</div>
										</div>
										<div class="col-md-8" >
											<div class="mb-1">
												<label class="form-label" for="shipping_address_id"> <span class="text-danger">*</span>Shipping Address</label>
												<select class="form-control" data-allow-clear="true" data-placeholder="Select Shipping Address" name="shipping_address_id" id="shipping_address_id" required="">
												</select>
												<span class="text-danger visible">{{ $errors->first('company_branch_address') }}</span>
											</div>
										</div>
									</div>
								</fieldset>
							</div>
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('company::requisition.vendor_detail') }}</legend>
									<div class="row">
										<div class="col-md-12">
											<div class="mb-1">
												<label class="form-label" for="vendor_data"><span class="text-danger">*</span>Vendor</label>
												<select class="form-control" multiple="multiple" data-allow-clear="true" data-placeholder="Select Vendor" name="vendor_data[]" id="vendor_data" required="">
												</select>
												<span class="text-danger"><small><strong> Note:&nbsp;</strong>Minimum 2 vendors required for generating requisition.</small></span>
												<span class="text-danger visible">{{ $errors->first('vendor_data') }}</span>
											</div>
										</div>
									</div>
								</fieldset>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Upload Supporting Document</legend>
										<div class="col-md-12 mb-2">
											<div class="mb-1">
												<label class="form-label" for="document"> <span class="text-danger"></span>Document</label>
												<input type="file" class="form-control " id="quote_document" name="quote_document[]" multiple><small>
													{{ __('message.FILE_TYPE_LABLE') }}
												</small>
											</div>
											<span class="text-danger visible"></span>
										</div>
									</fieldset>
								</div>
							</div>
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">Company Projects</legend>
									<div class="row">
										<div class="col-md-12">
											<div class="mb-1">
												<label class="form-label" for="company_project_id">Project Info</label>
												<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Project" name="company_project_id" id="company_project_id">
													<option value="">Select Option</option>
													@if(!empty($CompanyProjects))
														@foreach($CompanyProjects as $PROJECT_ID=>$PROJECT_TITLE)
															@if(isset($requisitionData->company_project_id) && ($requisitionData->company_project_id == $PROJECT_ID))
																<option value="{{$PROJECT_ID}}" selected>{{$PROJECT_TITLE}}</option>
															@else
																<option value="{{$PROJECT_ID}}">{{$PROJECT_TITLE}}</option>
															@endif
														@endforeach
													@endif
												</select>
											</div>
										</div>
									</div>
								</fieldset>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('company::requisition.item_detail') }}</legend>
									<div class="col-md-12" id="invoice">
										<div class="row text-end my-2">
											<div class="col-md-12">
												<button id="add_more" class="btn btn-icon btn-primary" type="button" data-child="<?php if(count($RequisitionItemData) > 0 ) { echo count($RequisitionItemData); } else { echo 0; } ?>">
													<i data-feather="plus" class="me-25"></i>&nbsp;<span>Add More</span>
												</button>
											</div>
										</div>
										<div class="row table-responsive" id="item_detail">
											<span class="text-danger visible">{{ $errors->first('item') }}</span>
											<span class="text-danger visible">{{ $errors->first('item_id') }}</span>
											<span class="text-danger visible">{{ $errors->first('qty') }}</span>
											<span class="text-danger visible">{{ $errors->first('unit_rate') }}</span>
											<table class="table m-0 p-0 table-bordered" id="">
												<thead>
													<th width="20%" style="white-space: nowrap;" class="text-center">Item / Service</th>
													<th width="15%" style="white-space: nowrap;" class="text-center">Description</th>
													<th width="10%" class="text-center">Qty</th>
													<th width="10%" class="text-center">Estimated Rate</th>
													<th width="10%" class="text-center">UOM</th>
													<th width="5%" class="text-center"></th>
												</thead>
												@if(isset($RequisitionItemData) && (!empty($RequisitionItemData)))
												<tbody class="item-body">
													@foreach ($RequisitionItemData as $key => $item)
														<tr class="item_data{{$key}} item_detail">
															<td class="p-1">
																<div>
																	<select required class="form-control"  placeholder='Select Item' name="item[{{ $key }}][item_id]" id="item_id_{{ $key }}" onchange="itemChange(this.value, {{ $key }})">
																		@if(isset($ItemData) && (!empty($ItemData)))
																		@foreach($ItemData as $item_data)
																			@if($item_data->id == $item->item_id)
																				<option value="{{ $item->item_id }}" selected="selected" id="{{ encode($item->item_id) }}">{{ $item_data->title }}</option>
																			@endif
																			@if($item->item_id == 0)
																				<option value="{{ $item->name }}" selected="selected" id="{{ encode($item->name) }}">{{ $item->name }}</option>
																			@endif
																		@endforeach
																		@endif
																	</select>
																	<input type="hidden" name="item[{{$key}}][name]" id="item_name_{{$key}}" value="{{(isset($item->item_id) && $item->item_id == 0) ? $item->name: ''}}">
																	<span class="finalize_msg"></span>
																</div>
															</td>
															<td class="text-center">
																<textarea name="item[{{ $key }}][description]" id="description_{{ $key }}" class="form-control description text-center" value="" >{{ $item->description }}</textarea>
															</td>
															<td class="text-center">
																<input required class="form-control text-center" name="item[{{ $key }}][qty]" id="qty_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $item->qty }}" />
															</td>
															<td class="text-center">
																<input required class="form-control text-center" name="item[{{ $key }}][unit_rate]" id="rate_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})" onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $item->unit_rate }}" />
															</td>
															<td>
																<select class="form-select select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[{{ $key }}][uom]" id="uom_{{ $key }}" >
																	<option value="" >Select UOM</option>
																	@if(!empty($UOMList))
																		@foreach($UOMList as $key=>$value)
																			@if(isset($item->uom))
																				<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
																			@else
																				<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																			@endif
																		@endforeach
																	@endif
																</select>
															</td>
															<td class="text-center">
																<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="{{$key}}"><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
															</td>
														</tr>
													@endforeach
												</tbody>
												@else
													<tbody class="item-body"></tbody>
												@endif
											</table>
										</div>
									</div>
								</fieldset>
							</div>
						</div>
						<div class="row">
							<fieldset class="fieldset-border">
								<legend class="fieldset-legend bg-dark">Terms and Condition</legend>
								<div class="row">
									<div class="col-md-12">
										<div class="mb-1">
											<div id="full-container">
												<div class="editor">{!! $requisitionData->terms_condition !!}</div>
											</div>
											<textarea id="terms_condition" class="d-none" name="terms_condition">{!! $requisitionData->terms_condition !!}</textarea>
										</div>
									</div>
								</div>
							</fieldset>
						</div>
						<div class="row">
							<div class="col-md-12 my-2">
								<div class="mb-1 text-center">
									<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save</button>
									<a type="button" href="{{ route('company.users.requsition.list') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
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
		var quill = new Quill('#full-container', {
		  modules: {
		    toolbar: [
		      [{ header: [1, 2, 3, 4, 5, 6,  false] }],
		      ['bold', 'italic', 'underline','strike'],
		      [{ 'script': 'sub'}, { 'script': 'super' }],
		      [{ 'list': 'ordered'}, { 'list': 'bullet' }],
		      ['clean']
		    ]
		  },
		  placeholder: 'Enter text here',
		  theme: 'snow'  // or 'bubble'
		});

		var terms_condition_content;

		$("document").ready(function(){
			$('.ql-editor').html($('#terms_condition').val());

		})
		$("#requistion_form").on("submit",function() {
			$('#terms_condition').val($(".ql-editor").html());
			var selectedValues = [];
			var selectMinimum = 2;
			selectedValues	= $('#vendor_data').val();
			if(selectedValues.length<selectMinimum){
			  	$("#vendor_select").css("display", "block");
			  	return false;
			}
		});
		var title 				= '{{ old('title') }}';
		var old_company_branch 	= '{{ old('company_branch_id') }}';
		var old_shipping_address= '{{ old('shipping_address_id') }}';
		var old_cost_type 		= '{{ old('cost_type') }}';
		var old_item			= '{{ (collect(old('item'))) }}';
		if(title){
			$("input[name='title']").val(title);
		}
		if(old_cost_type) {
			$("select[name='cost_type']").val(old_cost_type);

		}
		
		var addMoreCount = 0;
		var company_branch 		= "{{ $requisitionData->company_branch_id }}";
		var shipping_address 	= "{{ $requisitionData->shipping_address_id }}";
		function uomList(){
			$('[id^=uom_]').select2({
				allowClear: true,
				dropdownParent: $('.table-responsive'),
			});
		}
		$(document).ready(function() {
			$('#company_branch_id').select2({
				ajax: {
					url: "{{ route('company.autoComplateCompanyBranch') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					type: "POST",
					data: function(params) {
						var query = {terms: params.term,is_billing:1}
						return query;
					},
					processResults: function(data) {
						var response = $.map(data, function (obj) {
								obj.id 	= obj.id;
								obj.text = obj.ho_name;
							return obj;
						});
						return {results: response}
					}
				}
			});
			
			$('#shipping_address_id').select2({
				ajax: {
					url: "{{ route('company.autoComplateCompanyBranch') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					type: "POST",
					data: function(params) {
						var query = {terms: params.term,is_billing:0}
						return query;
					},
					processResults: function(data) {
						
						var response = $.map(data, function (obj) {
							
							
								obj.id 	= obj.id;
								obj.text = obj.ho_name;
								
						
							return obj;
						});
						return {results: response}
					}
				}
			});

			$("#add_more").on('click', function() {
				addMoreCount++
				var i 	= $(this).attr('data-child');
				html 	= `<tr class="item_data${i}">
							<td class="p-1" style="white-space: nowrap;">
								<div class="finalize_msg">
									<select required class="form-control item_id"  placeholder='ADD ITEM / SERVICE' name="item[${i}][item_id]" id="item_id_${i}" onchange="itemChange(this.value, ${i})">
										<option value="">ADD ITEM / SERVICE</option>
									</select>
									<input type="hidden" name="item[${i}][name]" id="item_name_${i}">
									<span class="finalize_msg"></span>
								</div>
							</td>
							<td class="text-center">
								<textarea type="text" name="item[${i}][description]" id="description_${i}" class="form-control description text-center" ></textarea>
							</td>
							<td class="text-center">
								<input required class="form-control text-center" name="item[${i}][qty]" id="qty_${i}" onkeyup="qtyRateChange(this.value, ${i})" onchange="qtyRateChange(this.value, ${i})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" />
							</td>
							<td class="text-center">
								<input required class="form-control text-center" name="item[${i}][unit_rate]" id="rate_${i}" onkeyup="qtyRateChange(this.value, ${i})" onchange="qtyRateChange(this.value, ${i})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" />
							</td>
							<td>
								<select class="form-select select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[${i}][uom]" id="uom_${i}" required="">
									<option value="" >Select UOM</option>
									@if(!empty($UOMList))
										@foreach($UOMList as $key=>$value)
											<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
										@endforeach
									@endif
								</select>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="${i}"><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
							</td>
						</tr>`;
				$(".item-body").append(html);
				i++;
				$(this).attr('data-child', i);
				itemSelect();
				uomList()
				check_vendor_gst_and_branch_gst();
			});
			itemSelect();
			uomList()
			$('.item-body').on('click', '.delete_row', function() {
				$(this).closest('tr').remove();
			});
			$('#vendor_data').select2({
				ajax: {
					url: "{{ route('company.vendor.autoComplateVendor') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {terms: params.term}
						return query;
					},
					processResults: function(data) {
						var response 	= $.map(data, function (obj) {
							obj.id 		= obj.id;
							obj.text 	= obj.name;
							return obj;
						});
						return {
							results: response
						}
					}
				}
			});
			@php if (!isset($requisition_id) || empty($requisition_id)) { @endphp
				$("#add_more").click();
			@php } @endphp
			@php if (isset($VendorData) && !empty($VendorData)) { @endphp
				var PreSelectedVendors = $('#vendor_data');
				@php foreach ($VendorData as $VendorRow) { @endphp
					@php if(!empty($requisition_id)) { @endphp
							var option = new Option("{{$VendorRow->name}}","{{$VendorRow->id}}", true, true);
							PreSelectedVendors.append(option).trigger('change');
						
					@php } else { @endphp
						var old_vendor = "{{(collect(old('vendor_data'))->contains($VendorRow->id))}}";
						var option = new Option("{{$VendorRow->name}}","{{ (collect(old('vendor_data'))->contains($VendorRow->id)) }}", true, true);
						if(old_vendor){
							PreSelectedVendors.append(option).trigger('change');
						}
					@php } @endphp
				@php } @endphp
			@php } @endphp
			@php if (isset($CompnyBranchData) && !empty($CompnyBranchData)) { @endphp
				var PreSelectedBranch = $('#company_branch_id');
				@php foreach ($CompnyBranchData as $CompnyBranch) { @endphp
					if ({{$CompnyBranch->id}} == parseInt(company_branch)) {
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", true, true);
						PreSelectedBranch.append(option).trigger('change');
					} else if({{$CompnyBranch->id}} == old_company_branch){
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", true,true);
						PreSelectedBranch.append(option).trigger('change');
					} else {
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", false,false);
					}
				@php } @endphp
			@php } @endphp

			@php if (isset($CompnyBranchData) && !empty($CompnyBranchData)) { @endphp
				var PreSelectedBranch = $('#shipping_address_id');
				@php foreach ($CompnyBranchData as $CompnyBranch) { @endphp
					if ({{$CompnyBranch->id}} == parseInt(shipping_address)) {
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", true, true);
						PreSelectedBranch.append(option).trigger('change');
					} else if({{$CompnyBranch->id}} == old_shipping_address){
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", true,true);
						PreSelectedBranch.append(option).trigger('change');
					} else {
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", false,false);
					}
				@php } @endphp
			@php } @endphp
		});

		function itemSelect()
		{
			$('[id^=item_id_]').select2({
				tags: true,
				ajax: {
					type: "POST",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					url: "{{ route('company.autoComplateVendorItem') }}",
					data: function(params) {
						var query = {terms: params.term}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(itemData) {
								return {text: itemData.title,id: itemData.id}
							})
						};
					}
				}
			});
		}

		function itemChange(e, i)
		{
			var data = $("#item_id_"+i+" option:selected").text();
			if($("#item_id_"+i+" option:selected").attr('data-select2-tag') == "true"){
				$("#item_id_"+i+" option:selected").val("0");
				$("#item_name_"+i).val(data);
			}
			
		}

		function qtyRateChange(val, i)
		{
			var rate 	= parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
			var qty 	= parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
			var igst 	= parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
			var cgst 	= parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
			var sgst 	= parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)

		}

		function ValidateDecimalInputs(e, before_decimal, after_decimal)
		{
			var beforeDecimal = before_decimal;
			var afterDecimal = after_decimal;
			$('#' + e.id).on('input', function() {
				this.value = this.value
					.replace(/[^\d.]/g, '')
					.replace(new RegExp("(^[\\d]{" + beforeDecimal + "})[\\d]", "g"), '$1')
					.replace(/(\..*)\./g, '$1')
					.replace(new RegExp("(\\.[\\d]{" + afterDecimal + "}).", "g"), '$1');
			});
		}

		function check_vendor_gst_and_branch_gst()
		{
			$('.invoice .row').each(function(i,e) {
				if($('#item_id_'+i).val()) {
					$('#item_id_'+i).change();
					$('#rate_'+i).change();
				}
			});
		}


	</script>
@endpush