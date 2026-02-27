@extends('vendor::layouts/layout')

@section('title',__('company::quotation.manage_quotation'))

@section('content')

@php 
	$GST_REGISTERD = (isset($RequisitionData[0]["gst_registerd"]) && !empty($RequisitionData[0]["gst_registerd"])) ? $RequisitionData[0]["gst_registerd"] : 0;


@endphp

	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="quotation_form" action="{{ route('vendor.quotation.save') }}" method="POST" class="form-validation" enctype="multipart/form-data" autocomplete="off">
			<input type="hidden" value="{{$company_id}}" id="company_id" name="company_id">  
			<input type="hidden" value="{{$vendor_id}}" id="vendor_id" name="vendor_id">  
			<input type="hidden" value="{{$requisition_id}}" id="requisition_id" name="requisition_id">
			<input type="hidden" value="{{ $RequisitionData[0]["company_branch_id"] }}" id="company_branch_id" name="company_branch_id">
			<input type="hidden" class="form-control" name="quotation_id" id="quotation_id"  value="{{ $quotation_id }}" />
			@csrf
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header border-bottom">
							<h4 class="card-title">{{ __('vendor::quotation.add_quotation') }}</h4>
						</div>
						<div class="card-body my-2 py-50">
							<div class="row">
								<div class="col-md-4">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">{{ __('vendor::quotation.requisition_info') }}</legend>
										<table class="table table-borderless">
										<tr>
											<th>Company</th>
											<td id="company_name">{{ $RequisitionData[0]["company_name"] }}</td>
										</tr>
										<tr>
											<th>Branch Title</th>
											<td id="company_branch_title">{{ $RequisitionData[0]["company_branch_title"] }}</td>
										</tr>
										<tr>
											<th>Address</th>
											<td id="company_address">{{ $RequisitionData[0]["company_branch_address"] }}</td>
										</tr>
										<tr>
											<th>Requisition No</th>
											<td id="requisition_no"><a title="View Requsition" class="text-primary" onclick="javascript:return modalForm(this);" data-url="{{ route('vendor.requsition.show',['requisition_id'=>encode($RequisitionData[0]['id'])]) }}" data-service-type="W" data-title="{{ __('company::requisition.requisition_no') }}# {{$RequisitionData[0]['requisition_no']}}"><b>{{ $RequisitionData[0]["requisition_no"] }}</b></a></td>
										</tr>
										<tr>
											<th>Requisition Title</th>
											<td id="title">{{ $RequisitionData[0]["title"] }}</td>	
										</tr>
										</table>
									</fieldset>
								</div>
								<div class="col-md-2">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('vendor::quotation.quotation_expiry') }}</legend>
									<div class="row">
										<div class="col-md-12">
											<div class="mb-1">
												<label class="form-label" for="#quotation_expiry"> <span class="text-danger">*</span>Quotation Expiry Days</label>
												<input type="text" id="fp-range" class="form-control flatpickr-range" name="quotation_expiry"/>
											</div>
											<span class="text-danger visible">{{ $errors->first('vendor_branch_id') }}</span>
										</div>
									</div>
								</fieldset>
							</div>
								<div class="col-md-3">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">{{ __('vendor::quotation.vendor_branch_info') }}</legend>
										<div class="row">
											<div class="col-md-12">
												<div class="mb-1">
													<input type="hidden" name="ven_state_code" id="ven_state_code" value="<?php if(isset($RequisitionData[0]["ven_state_code"]) && (!empty($RequisitionData[0]["ven_state_code"])))  { echo $RequisitionData[0]["ven_state_code"]; } else { echo '0'; } ?>">
													<label class="form-label" for="#vendor_branch_id"> <span class="text-danger">*</span> Vendor Branch List</label>
													<select class="form-control" data-allow-clear="true" data-placeholder="Select Branch List" name="vendor_branch_id" id="vendor_branch_id" required="">
														
													</select>
												</div>
												<span class="text-danger visible">{{ $errors->first('vendor_branch_id') }}</span>
											</div>
										</div>
									</fieldset>
								</div>
								<div class="col-md-3">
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
							</div>
							
							<div class="row">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
										<span class="text-danger visible">{{ $errors->first('item_id') }}</span>
										<span class="text-danger visible">{{ $errors->first('qty') }}</span>
										<span class="text-danger visible">{{ $errors->first('rate') }}</span>
										<div class="table table-responsive">
											<table class="table m-0 p-0 table-bordered">
												<thead>
													<th style="white-space: nowrap;">Item/Service </th>
													<th style="white-space: nowrap;width: 10%;">HSN/SAC Code</th>
													<th style="white-space: nowrap;">Description</th>
													@if(isset($VendorBranchData[0]['regional_segment']) && $VendorBranchData[0]['regional_segment'] != 2)
														<th class="item_cgst">CGST(%)</th>
														<th class="item_sgst">SGST(%)</th>
														<th class="item_igst">IGST(%)</th>
													@endif
													<th>Qty</th>
													<th>Rate</th>
													<th style="white-space: nowrap;width: 10%;">UOM</th>
													<th  class="white-space: nowrap;"></th>
												</thead>
												@if(isset($RequisitionData[0]['vendorData'][0]['itemData']))
												<tbody class="item-body">
													@foreach ($RequisitionData[0]['vendorData'][0]['itemData'] as $key => $item)
														<?php $gst_flag = $RequisitionData[0]['vendorData'][0]['gst_registerd'];
														if($gst_flag == 0){ 
															$item->quotation_cgst = 0;
															$item->quotation_sgst = 0;
															$item->quotation_igst = 0;
															$item->product_cgst = 0;
															$item->product_sgst = 0;
															$item->product_igst = 0;
															$input_class = 'form-control-plaintext';
														} else {
															$input_class = 'form-control';
														} ?>

														<tr class="item_data{{$key}}">
															<td>
																<input type="hidden" class="form-control" name="item[{{ $key }}][item_id]" id="item_id_{{ $key }}"  value="{{ $item->item_id }}" />
																<input type="hidden" class="form-control" name="item[{{ $key }}][temp_item_id]" id="temp_item_id_{{ $key }}"  value="{{ $item->temp_item_id }}" />
																<label class="label">{{ $item->name }} </label>
															</td>
															<td>
																<select class="form-control hsn_code" placeholder='Enter HSN/SAC Code' id="hsn_id_{{ $key }}" name="item[{{ $key }}][hsn_code_id]" onchange="hsnCodeChange(this.value, {{ $key }})" required>
																	<option value="">Enter HSN/SAC Code</option>
																	@if($item->hsn_code_id )
																		<option value="{{ $item->hsn_code_id }}" selected="selected">{{ $item->hsn_code }}</option>
																	@endif
																</select>
															</td>
															<td>
																<textarea name="item[{{ $key }}][description]" id="description_{{ $key }}" class="form-control description">@if(!empty($quotation_id)) {{ $item->quotation_description }} @else {{ $item->description }} @endif</textarea>
															</td>
															@if(isset($VendorBranchData[0]['regional_segment']) && $VendorBranchData[0]['regional_segment'] != 2)
																<td  class="item_cgst">
																	<input type="number" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" class="{{$input_class}} cgst" max="<?php echo GST_HALF_PERCENT; ?>" value="<?php if(!empty($quotation_id)){echo $item->quotation_cgst;}else{echo $item->product_cgst;} ?>" <?php if($RequisitionData[0]['vendorData'][0]['gst_registerd'] == 0){ echo 'disabled';} ?> required="true"/>
																</td>
																<td class="item_sgst">
																	<input type="number" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" class="{{$input_class}} sgst" max="<?php echo GST_HALF_PERCENT; ?>" value="<?php if(!empty($quotation_id)){echo $item->quotation_sgst;}else{echo $item->product_sgst;} ?>" <?php if($RequisitionData[0]['vendorData'][0]['gst_registerd'] == 0){ echo 'disabled';} ?> required="true"/>
																</td>
																<td class="item_igst">
																	<input type="number" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" class="{{$input_class}} igst" max="<?php echo GST_MAX_PERCENT; ?>"  value="<?php if(!empty($quotation_id)){echo $item->quotation_igst;}else{echo $item->product_igst;} ?>" <?php if($RequisitionData[0]['vendorData'][0]['gst_registerd'] == 0){ echo 'disabled';} ?> required="true"/>
																</td>
															@endif
															<td>
																<input type="number" class="form-control" name="item[{{ $key }}][qty]" id="qty_{{ $key }}"  value="{{ $item->qty }}" <?php if(!empty($item->qty) && $item->qty >0){ echo 'max="'.$item->qty.'"'; }?> min="1" required="true" />
															</td>
															<td>
																@if(!empty($item->quotation_rate))
																	<input class="form-control quotation_rate" name="item[{{ $key }}][rate]" id="rate_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})" onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $item->quotation_rate }}" required />
																@else
																	<input class="form-control quotation_rate" name="item[{{ $key }}][rate]" id="rate_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})" onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $item->rate }}" required/>
																@endif
															</td>
															<td>
																<select class="form-control select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[{{ $key }}][uom]" id="uom_{{ $key }}" required="">
																<option value="" >Select UOM</option>
																@if(!empty($UOMList))
																	@foreach($UOMList as $key=>$value)
																		@if(isset($item->uom) && ($item->uom == $value['para_id']))
																			<option value='{{$value["para_id"]}}' selected>{{$value['para_value']}}</option>
																		@else
																			<option value='{{$value["para_id"]}}'>{{$value['para_value']}}</option>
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
												@endif
											</table>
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
													<div class="editor"></div>
												</div>
												@if(!empty($quotation_id))
													<textarea id="terms_condition" class="d-none" name="terms_condition"><?php if(isset($RequisitionData[0]['vendorData'][0]["quote_term_condition"]) && (!empty($RequisitionData[0]['vendorData'][0]["quote_term_condition"])))  { echo $RequisitionData[0]['vendorData'][0]["quote_term_condition"]; } ?></textarea>
												@else
													<textarea id="terms_condition" class="d-none" name="terms_condition"><?php if(isset($RequisitionData[0]["terms_condition"]) && (!empty($RequisitionData[0]["terms_condition"])))  { echo $RequisitionData[0]["terms_condition"]; } ?></textarea>
												@endif
											</div>
										</div>
									</div>
								</fieldset>
							</div>
						</div>
					</div>					
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="mb-1 text-center">
						@if(isset($RequisitionData[0]['isEditable']) && ($RequisitionData[0]['isEditable']))
							<button type="submit" id="save_quote" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Submit Quote</button>
						@endif
						<a type="button" href="{{ route('vendor.requisition') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
					</div>
				</div>
			</div>
		</form>
	</section>
	<!-- /Modern Horizontal Wizard -->
	<!-- /modal starts -->
	<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="requisition_title"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
				</div>
			</div>
		</div>
	</div>
	<!-- /modal ends -->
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

	<script>
		var addMoreCount 		= 0;
		var com_gst_state_code 	= '<?php if(isset($RequisitionData[0]["com_state_code"]) && (!empty($RequisitionData[0]["com_state_code"])))  { echo $RequisitionData[0]["com_state_code"]; } else { echo '0'; } ?>';
		var ven_state_code		= 0;
		ven_state_code 			= $('#ven_state_code').val();
		var old_vendor_branch 	= '{{ old('vendor_branch_id') }}';
		
		$('.item_igst').hide();
		$('#v_address_show').hide();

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

		$("document").ready(function(){
			$('.ql-editor').html($('#terms_condition').val());

		})
		$("#quotation_form").on("submit",function() {
			$('#terms_condition').val($(".ql-editor").html())
		});
		uomList()
		function uomList(){
			$('[id^=uom_]').select2({
				allowClear: true,
				//dropdownParent: $('.table-responsive'),
			});
		}
		$('#fp-range').flatpickr({
			altInput: true,
			altFormat: "Y-m-d",
			dateFormat: "Y-m-d",
			allowInput: false,
			minDate: "{{ date('Y-m-d') }}"
		});
		$(function() {
			var status = 1;
			uomList()
			$('#vendor_branch_id').select2({
				templateSelection: function(data) {
					$('#vendor_branch_address').html(data.full_address);
					$('#ven_state_code').val(data.gst_state_code);
					if(data.gst_state_code){
						ven_state_code 	= $('#ven_state_code').val();
					}
					if(com_gst_state_code == ven_state_code) {
						$('.item_igst').hide();
						$('.item_cgst').show();
						$('.item_sgst').show();
					} else {
						$('.item_cgst').hide();
						$('.item_sgst').hide();
						$('.item_igst').show();
					}
					return data.text;
				},
				ajax: {
					url: "{{ route('vendor.branch.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data:{
						status:status
					},
					processResults: function(data) {
						return {
							results: $.map(data.data, function(e) {
								return {
									text: e.ho_name,
									id: e.id,
									full_address: e.full_address,
									gst_state_code:e.ven_state_code
								}
							})
						}
					}
				}
			});

			$('[id^=hsn_id_]').select2({
				minLength: 3,
				ajax: {
					type: "POST",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					url: "{{ route('vendor.autoComplateItemHSN') }}",
					data: function(params) {
						var query = {terms: params.term}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(hsnData) {
								return {text: hsnData.hsn_code,id: hsnData.id}
							})
						};
					}
				}
			});
			
		});
		$('#vendor_branch_id').trigger('change');
		$('.item-body').on('click', '.delete_row', function() {
			$(this).closest('tr').remove();
		});
		$("#save_quote").click(function(e){
				
			var inputs = $(".quotation_rate");
			var valid = 0;
			for(var i = 0; i < inputs.length; i++){
				if($(inputs[i]).val() != ''){
					valid = 1;
				}
			}
			if(valid == 0){
				$('.quotation_rate').attr('required', 'required');
			} else {
				$(".quotation_rate").removeAttr("required");
			}
			
			$( "form#quotation_form" ).submit();
		});
		var vendor_branch = @if(isset($QuotationData[0]['vendor_branch_id'])  && (!empty($QuotationData[0]['vendor_branch_id']))) "{{ $QuotationData[0]['vendor_branch_id'] }}" @else ""  @endif;
		@php if (isset($VendorBranchData) && !empty($VendorBranchData)) { @endphp
			var PreSelectedBranch = $('#vendor_branch_id');
			@php foreach ($VendorBranchData as $VendorBranch) { @endphp
				if ({{$VendorBranch->id}} == parseInt(vendor_branch)) {
					var option = new Option("{{$VendorBranch->ho_name}}","{{$VendorBranch->id}}", true, true);
					PreSelectedBranch.append(option).trigger('change');
				} else if({{$VendorBranch->id}} == old_vendor_branch){
					var option = new Option("{{$VendorBranch->ho_name}}","{{$VendorBranch->id}}", true,true);
					PreSelectedBranch.append(option).trigger('change');
				} else {
					var option = new Option("{{$VendorBranch->ho_name}}","{{$VendorBranch->id}}", false,false);
				}
			@php } @endphp
		@php } @endphp

		function qtyRateChange(val, i) {
			var rate = parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
			var qty = parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
			var igst = parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
			var cgst = parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
			var sgst = parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)
			$(".quotation_rate").removeClass("error");
			var inputs = $(".quotation_rate");
			for(var i = 0; i < inputs.length; i++){
				$("#rate_"+i+"-error").hide();
			}
		}

		function ValidateDecimalInputs(e, before_decimal, after_decimal) {
			var beforeDecimal = before_decimal;
			var afterDecimal = after_decimal;
			$('#' + e.id).on('input', function() {
				this.value = this.value
					.replace(/[^\d.]/g, '')
					.replace(new RegExp("(^[\\d]{" + beforeDecimal + "})[\\d]", "g"), '$1')
					.replace(/(\..*)\./g, '$1')
					.replace(new RegExp("(\\.[\\d]{" + afterDecimal + "}).", "g"), '$1');
			});
			$(".quotation_rate").removeClass("error");
			var inputs = $(".quotation_rate");
			for(var i = 0; i < inputs.length; i++){
				$("#rate_"+i+"-error").hide();
			}
		}
		function modalForm(_this) {
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openViewModal').find('#requisition_title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});			
		}

		function hsnCodeChange(e, i)
		{
			let gst_registerd = {{$RequisitionData[0]['vendorData'][0]['gst_registerd']}};
			console.log(gst_registerd);
			$.ajax({
				type: "POST",
				url: "{{ route('vendor.hsncode') }}",
				headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
				data: {hsncode_id: e,'web':1},
				success: function(data) {
					if(gst_registerd == 1){
						$('#igst_' + i).val('');
						$('#cgst_' + i).val('');
						$('#sgst_' + i).val('');
					} else {
						$('#igst_' + i).val('');
						$('#cgst_' + i).val('');
						$('#sgst_' + i).val('');
					}
				}
			})
		}
	</script>
@endpush
