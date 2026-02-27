@extends('vendor::layouts/layout')

@section('title', 'Invoice')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="form_invoice_generate" action="{{ route('vendor.invoice.store') }}" method="POST" class="form-validation invoice-repeater" enctype="multipart/form-data" autocomplete="off">
			@csrf
			<input type="hidden" name="po_id" id="po_id">
			<input type="hidden" name="duplication_remark" id="duplication_remark">
			<div class="row">
				<div class="col-xl-9 col-md-8 col-12">
					<div class="card">
						<div class="card-header border-bottom">
							<h4 class="card-title">{{ __('company::vendor_po.create_invoice') }}</h4>
						</div>
						<div class="card-body my-2 py-50">
							<div class="row">
								<div class="col-md-6">
									<input type="hidden" name="vendor_id" id="vendor_id" value="{{$user_id}}">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Vendor Detail</legend>
										<div class="col-md-12 mb-2">
											<div class="mb-1">
												<label class="form-label" for="vendor_branch_id"> <span class="text-danger">*</span>{{ __('company::vendor_po.branch_list') }}</label>
											
												<select class="form-control"  data-placeholder="Select Vendor Branch" name="vendor_branch_id" id="vendor_branch_id" required="">
												<option value="" >Select Option</option>
												@if(!empty($BranchData))
													@foreach($BranchData as $key=>$value)
														<option value="{{$value['id']}}">{{$value['ho_name']}}</option>
													@endforeach
												@endif
												</select>
												<span class="text-danger visible">{{ $errors->first('vendor_branch_id') }}</span>
												<div class="col-md-12 mt-1">
													<span id="v_info_title">Full Address :</span>
													<div class="vendor_information pt-1 pb-1"></div>
													<input type="hidden" name="ven_branch_id" id="ven_branch_id" value="">
													<input type="hidden" name="ven_state_code" id="ven_state_code" value="">
													<input type="hidden" name="regional_segment" id="regional_segment" value="{{$VendorData[0]['regional_segment']}}">
												</div>
											</div>
										</div>
									</fieldset>
								</div>
								<div class="col-md-6">
									<div class="col-md-12">
										<fieldset class="fieldset-border">
											<legend class="fieldset-legend bg-dark">Invoice Detail</legend>
											<div class="col-md-12 mb-2">
												<div class="mb-1">
													<label class="form-label"> <span class="text-danger">*</span>  Invoice</label>
													<div class="input-group input-group-merge invoice-edit-input-group" style="max-width: 13.21rem;">
														<div class="input-group-text">
															#
														</div>
														{{ Form::text('invoice_no','',array("class"=>"form-control invoice-edit-input","placeholder"=>"Enter No.","id"=>"invoice_no","required"=>"required")) }}
													</div>
												</div>
												<span class="text-danger visible"></span>
											</div>
											<div class="col-md-12 mb-2">
												<div class="mb-1">
													<label class="form-label" for="document"> <span class="text-danger">*</span>  Invoice Date</label>
													<input type="text" class="form-control invoice-edit-input date-picker flatpickr-input" id="invoice_date" name="invoice_date" required>
												</div>
												<span class="text-danger visible">{{ $errors->first('invoice_date') }}</span>
											</div>
										</fieldset>
									</div>
								</div>
								<div class="col-md-6">
									<div class="row">
										<div class="col-md-12">
											<fieldset class="fieldset-border">
												<legend class="fieldset-legend bg-dark">Expense Type</legend>
												<div class="col-md-12">
													<div class="mb-1">
														<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Expense Type</label>
														<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Expense Type" name="cost_type" id="cost_type" required="">
															<option value="" >Select Option</option>
															@if(!empty($CostTypeList))
																@foreach($CostTypeList as $key=>$value)
																	@if($value["para_id"] != ALL_PARAMETER)
																		<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																	@endif
																@endforeach
															@endif
														</select>
														<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
													</div>
												</div>
											</fieldset>
										</div>
										<div class="col-md-12">
											<fieldset class="fieldset-border">
												<legend class="fieldset-legend bg-dark">Company User</legend>
												<div class="col-md-12">
													<div class="mb-1">
														<label class="form-label" for="company_id"> <span class="text-danger">*</span>Company User</label>
														<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Company User" name="company_user_id" id="company_user_id" required="">
															<option value="" >Select Option</option>
														</select>
														<span class="text-danger visible">{{ $errors->first('company_user_id') }}</span>
													</div>
												</div>
											</fieldset>
										</div>
										@if(isset($VendorData[0]['regional_segment']) && $VendorData[0]['regional_segment'] == 2)
										<div class="col-md-6 currency_sec">
											<fieldset class="fieldset-border">
												<legend class="fieldset-legend bg-dark">Currency</legend>
												<div class="col-md-12">
													<div class="mb-1">
														<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Currency</label>
														<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Currency" name="currency" id="currency" required="">
															<option value="" >Select Option</option>
															@if(!empty($currencyList))
																@foreach($currencyList as $key=>$value)
																	@if($value["para_id"] != ALL_PARAMETER)
																		@if(isset($VendorData[0]['currency']) && ($VendorData[0]['currency'] == $value["para_id"]))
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
											</fieldset>
										</div>
										@endif
									</div>
								</div>
								<div class="col-md-6">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Company Detail</legend>
										<div class="col-md-12">
											<div class="mb-1">
												<label class="form-label" for="branch_id"> <span class="text-danger">*</span>Billing Address</label>
												<select class="form-control" data-placeholder="Select Branch" name="branch_id" id="branch_id" required="">
												</select>
											</div>
											<span class="text-danger visible">{{ $errors->first('branch_id') }}</span>
											<div class="col-md-12">
												<span id="c_info_title">{{ __('company::vendor_po.full_address') }} :</span>
												<div class="full_address pt-1"></div>
											<!-- 	<input type="hidden" name="branch_id" id="branch_id" value=""> -->
											</div>
										</div>
										<div class="col-md-12" >
											<div class="mb-1">
												<label class="form-label" for="shipping_address_id"> <span class="text-danger">*</span>Shipping Address</label>
												<select class="form-control" data-allow-clear="true" data-placeholder="Select Shipping Address" name="shipping_address_id" id="shipping_address_id" required="">
												</select>
												<span class="text-danger visible">{{ $errors->first('company_branch_address') }}</span>
												<div class="col-md-12">
												<span id="shipping_info_title" style="display: none;">{{ __('company::vendor_po.full_address') }} :</span>
												<div class="full_shipping_address pt-1"></div>
											</div>
										</div>
									</fieldset>
								</div>
								
							</div>
							<div class="row">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">{{ __('company::vendor_po.po_item') }}</legend>
										<div class="row">
											<div class="col-md-12 text-end mb-2">
												<button id="add_more" class="btn btn-icon btn-primary" type="button" data-child="0">
													<i data-feather="plus" class="me-25"></i>
													<span>Add More</span>
												</button>
											</div>
											<div class="col-md-12 table-responsive" id="invoice">
												<span class="text-danger visible">{{ $errors->first('item') }}</span>
												<span class="text-danger visible">{{ $errors->first('qty') }}</span>
												<span class="text-danger visible">{{ $errors->first('rate') }}</span>
												<span class="text-danger visible">{{ $errors->first('gross_amount') }}</span>
												<span class="text-danger visible">{{ $errors->first('net_amount') }}</span>
												<table class="table m-0 p-0 table-bordered">
													<div class="item-body">
													</div>
													<tbody>
														<tr>
															<td colspan="10" class="text-right"><strong>Gross Amt.</strong> </td>
															<td colspan="2"><strong id="grossAmt">0</strong></td>
														</tr>
														@if(isset($VendorData[0]['regional_segment']) && $VendorData[0]['regional_segment'] != 2)
															<tr>
																<td colspan="10" class="text-right"><strong>GST Amt.</strong> </td>
																<td colspan="2"><strong id="gstAmt">0</strong></td>
															</tr>
														@endif
														@if(DISCOUNT_FLAG == 1)
														<tr>
															<td colspan="10" class="text-right"><strong>{{ __('company::vendor_po.discount_amount') }}</strong> </td>
															<td colspan="2"><input type="text" id="discount" name="discount_amount"
																	class="form-control input-sm" data-numberonly></td>
														</tr>
														@endif
														<tr>
															<td colspan="10" class="text-right"><strong>Total Amt.</strong> </td>
															<td colspan="2"><strong id="netAmt">0</strong></td>
														</tr>
														<tr>
															<td colspan="2" id="blank_td"></td>
															<td colspan="2" align="left" id="adv_yes_no">
																<label><strong> Advance</strong></label>
																<div class="">
																	<div class="form-check form-check-inline">
																		<label class="form-check-label" for="is_advance_yes">
																			<input class="form-check-input" type="radio" name="is_advance" id="is_advance_yes" value="1"> Yes
																		</label>
																	</div>
																	<div class="form-check form-check-inline">
																		<label class="form-check-label" for="is_advance_no">
																			<input class="form-check-input" type="radio" name="is_advance" id="is_advance_no" value="0" checked> NO
																		</label>
																	</div>
																	<span class="text-danger visible">{{ $errors->first('is_advance_yes') }}</span>
																</div>
															</td>
															<td colspan="2" class="adv_detail_view" id="adv_type_data">
																<label class="form-label" for="adv_type"><strong><span class="text-danger">*</span> Advance Type</strong></label>
																<select class="form-control select2" data-placeholder="Select Type" name="advance_type" id="adv_type">
																	<option value="" >Select Type</option>
																	@foreach($AdvanceType as $key=>$value)
																		<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																	@endforeach
																</select>
															</td>
															<td colspan="2" class="adv_detail_view"  id="adv_amt_data">
																<label class="form-label" for="advance_amount"><strong><span class="text-danger">*</span> Advance Amt.</strong></label>
																<input type="text" value="" class="form-control " id="adv_amt" name="advance_amount">
															</td>
															<td colspan="2" class="text-right" id="adv_final_amt"><strong>Advance Amt.</strong> </td>
															<td colspan="2"><strong id="advAmt">0</strong></td>
														</tr>
														<tr>
															<td colspan="10" class="text-right"><strong>Net Amount</strong> </td>
															<td colspan="2"><strong id="totalAmt"></strong></td>
														</tr>
													</tbody>
												</table>
											</div>									
										</div>
									</fieldset>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Terms and Condition</legend>
										<div class="row">
											<div class="col-md-12">
												<div class="mb-1">
													<div id="full-container">
														<div class="editor"></div>
													</div>
													<textarea id="terms_condition" class="d-none" name="terms_condition"></textarea>
												</div>
											</div>
										</div>
									</fieldset>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Invoice Actions -->
				<div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2">
					<div class="card">
						<div class="card-body">
							<span class="text-danger"><strong><small> Note: Kindly submit invoice hard copy (if it is not digitally signed) at our office address for further processing.</small></strong></span>
							<?php $req_flag = false;
							$req_flag = (isset($PO->invoice_copy) && !empty($PO->invoice_copy)) ? false:true;?>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Invoice Copy" name="invoice_copy" required="{{$req_flag}}"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_PDF_LABLE') }}</small>
								<div class="profile-img px-auto">
									@if(isset($PO->invoice_copy) && !empty($PO->invoice_copy))
									<a target="_blank" href="{{ isset($PO->invoice_copy) && !empty($PO->invoice_copy[0]['url']) ? $PO->invoice_copy[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
									@endif
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Eway Bill" name="eway_bill" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('eway_bill') }}</span>
								@if(isset($PO->eway_bill) && !empty($PO->eway_bill))
								<a target="_blank" href="{{ isset($PO->eway_bill) && !empty($PO->eway_bill[0]['url']) ? $PO->eway_bill[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Delivery Challan" name="delivery_chalan" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('delivery_chalan') }}</span>
								@if(isset($PO->delivery_chalan) && !empty($PO->delivery_chalan))
								<a target="_blank" href="{{ isset($PO->delivery_chalan) && !empty($PO->delivery_chalan[0]['url']) ? $PO->delivery_chalan[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Lorry Receipt" name="built_in" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('built_in') }}</span>
								@if(isset($PO->built_in) && !empty($PO->built_in))
								<a target="_blank" href="{{ isset($PO->built_in) && !empty($PO->built_in[0]['url']) ? $PO->built_in[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Weighment slip" name="webridge" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('webridge') }}</span>
								@if(isset($PO->webridge) && !empty($PO->webridge))
								<a target="_blank" href="{{ isset($PO->webridge) && !empty($PO->webridge[0]['url']) ? $PO->webridge[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<!-- <div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document -1" name="front_stamp" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('front_stamp') }}</span>
								@if(isset($PO->front_stamp) && !empty($PO->front_stamp))
								<a target="_blank" href="{{ isset($PO->front_stamp) && !empty($PO->front_stamp[0]['url']) ? $PO->front_stamp[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document - 2" name="back_stamp" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('back_stamp') }}</span>
								@if(isset($PO->back_stamp) && !empty($PO->back_stamp))
								<a target="_blank" href="{{ isset($PO->back_stamp) && !empty($PO->back_stamp[0]['url']) ? $PO->back_stamp[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div> -->
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document" name="other_docs[]" :required="false" multiple></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible"></span>
							</div>
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<button class="btn btn-primary w-100 mb-75" type="submit" id="invoice_submit_btn">Submit Invoice</button>
							<a type="button" href="{{ route('company.po.invoice-list') }}" class="btn btn-outline-danger w-100 mb-75 btn-cancel">Cancel</a>
						</div>
					</div>
				</div>
			</div>
		</form>
	</section>
	<!-- /Modern Horizontal Wizard -->

@endsection

@include('company::layouts.panels.formvalidation')
@include('admin::layouts.panels.pickers')
@push('page-js')
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-quill-editor.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/katex.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.bubble.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.snow.css') }}">
	<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/katex.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/quill.min.js') }}"></script>
	<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/highlight.min.js') }}"></script>
	<script>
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

		var vendor_gst_state_code, branch_gst_state_code
		var addMoreCount 		= 0
		var po_id 				= $("#po_id").val();
		var vendor_id
		var old_vendor_id 		= '{{ old('vendor_id') }}';
		var old_company_branch 	= '{{ old('branch_id') }}';
		var old_vendor_branch_id= '{{ old('vendor_branch_id') }}';
		var old_cost_type 		= '{{ old('cost_type') }}';
		var old_adv_type 		= '{{ old('adv_type') }}';
		var old_item			= '{{ (collect(old('item'))) }}';
		$("#form_po_register").on("submit",function() {
			$('#terms_condition').val($(".ql-editor").html())
		});
		$("select[name='cost_type']").val(old_cost_type);
		$("select[name='adv_type']").val(old_adv_type);
		$('#c_info_title').hide();
		$('.adv_detail_view').hide();
		$('#adv_type').hide();
		$('#adv_amt').hide();
		$('#advance_detail').hide();

		$('#invoice_date').flatpickr({
			altInput: true,
			altFormat: "Y-m-d",
			dateFormat: "Y-m-d",
			allowInput: false,
			//minDate: "{{ date('Y-m-d') }}",
			maxDate:"{{ date('Y-m-d') }}"
		});
		
		function uomList(){
			$('[id^=uom_]').select2({
				allowClear: true,
				dropdownParent: $('.table-responsive'),
			});
		}
		var advance_amount  	= 0;
		vendorChange();
		$('#v_info_title').hide();
		function vendorChange(){
			var vendor_id = $("#vendor_id").val();
			if(vendor_id){
				$.ajax({
					type: "POST",
					url: "{{ route('vendor.branch.get-data') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {vendor_id: vendor_id},
					success: function(result) {
						//var result = $.parseJSON(res);

						$('#vendor_branch_id').empty();
						var options = '';
						options += '<option value="">Select  Vendor Branch</option>';
						if(result)
						{
							$.each(result,function(key,value){
								options += '<option value="' + value.id + '" data-state-code="'+ value.ven_state_code +'" data-address="' + value.address + '">' + value.ho_name + '</option>';
								//$('#vendor_branch_id').append();
							});
							$("#vendor_branch_id").html(options);								
						}
					},
					error: function(jqXhr){
						
					}
				});
			} else {

			}
		}
		$(function() {
			$("#adv_type").select2({
				dropdownParent: $('.table-responsive')
			});

			MyApp.Submit({
				form: "#form_invoice_generate"
			});

			$('input[name="is_advance"]').change(function(e) {
				if ($(this).val() == true) {
					$('.adv_detail_view').show();
					$('#adv_type').show();
					$('#adv_amt').show();
					$('#adv_type').prop('required', true);
					$('#adv_amt').prop('required', true);
					$('#blank_td').removeAttr('colspan','6');				
					$('#blank_td').attr('colspan','2');
				} else {
					$('.adv_detail_view').hide();
					$('#adv_type').hide();
					$('#adv_amt').hide();
					$('#blank_td').removeAttr('colspan','2');
					$('#blank_td').attr('colspan','6');
					
					$('#adv_type').prop('required', false);
					$('#adv_amt').prop('required', false);
					$('#adv_amt').val('');

					var netAmt 		= 0
					var ad 			= 0
					var adv_amt 	= 0
					var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
					var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
					var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
					var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					var adv_type 	= $('#adv_type').val();
					var itemsLength = $('.item-body').find('tr').length
					netAmt 			= (grossAmt+gstAmt)-discount;
					var netAdvAmt 	= 0;
					netAdvAmt 		= netAmt - adv_amt;

					$('#advAmt').html((adv_amt).toFixed(2))
					$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
				}
			});
			$('input[name="is_advance"]').trigger('change');

			$('#branch_id').select2({
				templateSelection: function(data) {
					if(data.full_address){
						$('#c_info_title').show();
					}
					$('#branch_id').val(data.id);
					$('.full_address').text(data.full_address);
					branch_gst_state_code = data.gst_state_code;
					if(data.gst_state_code!=undefined && data.gst_state_code==null){
						MyApp.alert({type:'info',message:'Branch State Not Exits'});
					}

					check_vendor_gst_and_branch_gst();
					return data.text;
				},
				ajax: {
					url: "{{ route('vendor.autoComplateCompanyBranch') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(params) {
						var query = {terms: params.term,is_billing:1}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(e) {
								return {
									text: e.ho_name,
									id: e.id,
									full_address: e.full_address,
									gst_state_code:e.gst_state_code
								}
							})
						}
					}
				}
			});
			$('#shipping_address_id').select2({
				templateSelection: function(data) {
					if(data.full_address){
						$('#shipping_info_title').show();
					}
					$('#shipping_address_id').val(data.id);
					$('.full_shipping_address').text(data.full_address);
					if(data.gst_state_code!=undefined && data.gst_state_code==null){
						MyApp.alert({type:'info',message:'Branch State Not Exits'});
					}

					check_vendor_gst_and_branch_gst();
					return data.text;
				},
				ajax: {
					url: "{{ route('vendor.autoComplateCompanyBranch') }}",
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
									full_address: e.full_address,
									gst_state_code:e.gst_state_code
								}
							})
						}
					}
				}
			});
			$('#company_user_id').select2({
				minimumInputLength: 3,
				ajax: {
					url: "{{ route('vendor.autoCompleteCompanyUser') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(params) {
						var query = {name: params.term,companyuser:1}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(e) {
								console.log(e.name);
								return {
									text: e.name,
									id: e.companyuserid
								}
							})
						}
					}
				}
			});

			@php if (isset($CompnyBranchData) && !empty($CompnyBranchData)) { @endphp
				var PreSelectedBranch = $('#branch_id');
				@php foreach ($CompnyBranchData as $CompnyBranch) { @endphp
					if({{$CompnyBranch->id}} == old_company_branch){
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", true,true);
						PreSelectedBranch.append(option).trigger('change');
						$('#c_info_title').show();
						$('.full_address').text("{{$CompnyBranch->full_address}}");
					} else {
						var option = new Option("{{$CompnyBranch->ho_name}}","{{$CompnyBranch->id}}", false,false);
					}
				@php } @endphp
			@php } @endphp		

			$('#vendor_branch_id').select2();
			$('#vendor_branch_id').on('change',function (e) {
				$('#v_info_title').show();
				var address = $('#vendor_branch_id').find(':selected').attr('data-address')
				vendor_gst_state_code = $('#vendor_branch_id').find(':selected').attr('data-state-code')
				$('.vendor_information').html(address);
				$('#ven_state_code').val(vendor_gst_state_code);
				vendor_gst_state_code = $('#ven_state_code').val();
				check_vendor_gst_and_branch_gst();
			})

			$("#add_more").on('click', function() {
				addMoreCount++
				if(addMoreCount!=1) {
					var label = $('body').find('label.error');
					if(label.length!=0) {
						$('label.error').remove();
					}
				}
				var i = $(this).attr('data-child');
				var innerHTML = `<div class="po_data mb-0" data-repeater-list="group-a">
								    <div class="repeater-wrapper pt-0 pt-md-1" data-repeater-item>
								    	<div class="d-flex border rounded position-relative pe-0">
								    		<div class="row row-centered pos p-3">
								    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered">
								                    <p class="mb-0 repeater-title">ITEM / SERVICE</p>
								                    <select required="" class="form-select item-details mb-1" placeholder='Select An Item' name="item[${i}][item_id]" id="item_id_${i}" onchange="itemChange(this.value,${i})">
														<option value="">Add Item / Service</option>
													</select>	
													<input type="hidden" name="item[${i}][name]" id="item_name_${i}">
													<span class="finalize_msg"></span>									
								                </div>
								                <div class="col-md-12 col-lg-3 col-xs-12 col-centered">
								                    <p class="mb-0 repeater-title">HSN/SAC CODE</p>
								                    <select class="form-select item-details hsn_code mb-3" id="hsn_id_${i}" name="item[${i}][hsn_code_id]" onchange="hsnCodeChange(this.value, ${i})" required>
								                    	<option value="">Enter HSN/SAC Code</option>
								                    </select>
								                </div>
								                 <div class="col-lg-6 col-md-12 col-xs-12 col-centered">
								                 	<p class="mb-0 repeater-title">DESCRIPTION</p>
								                    <textarea name="item[${i}][description]" id="description_${i}" class="form-control description mb-1" rows="2" placeholder="Description"></textarea>
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered domestic">
								                 	<p class="mb-0 repeater-title">SGST(%)</p>
								                    <input name="item[${i}][sgst]" id="sgst_${i}" max="14" min="0" class="form-control sgst mb-1" onkeydown="ValidateDecimalInputs(this, 2, 2)"  />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered domestic">
								                 	<p class="mb-0 repeater-title">CGST(%)</p>
								                    <input name="item[${i}][cgst]" id="cgst_${i}" max="14" min="0" class="form-control cgst mb-1" onkeydown="ValidateDecimalInputs(this, 2, 2)"  />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered domestic">
								                 	<p class="mb-0 repeater-title">IGST(%)</p>
								                    <input name="item[${i}][igst]" id="igst_${i}" max="28" min="0" class="form-control igst mb-1" onkeydown="ValidateDecimalInputs(this, 2, 2)"  />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered">
								                  	<span>QTY</span>
	                								<input required="" name="item[${i}][qty]" id="qty_${i}" class="form-control invoice-item-price" onkeyup="qtyRateChange(this.value, ${i})" onchange="qtyRateChange(this.value, ${i})"  onkeydown="ValidateDecimalInputs(this, 7, 3)" />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered">
								                  	<span>RATE</span>
	                								<input required="" name="item[${i}][rate]" id="rate_${i}" class="form-control invoice-item-price onkeyup="qtyRateChange(this.value, ${i})" onchange="qtyRateChange(this.value, ${i})"  onkeydown="ValidateDecimalInputs(this, 9, 2)" />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered">
								                  	<span>UOM</span>
								                    <select class="form-select item-details mb-3" name="item[${i}][uom]" id="uom_${i}" required="">
								                      <option selected disabled>Select UOM</option>
								                      	@if(!empty($UOMList))
									 						@foreach($UOMList as $key=>$value)
									 							<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
									 						@endforeach
									 					@endif
							                    	</select>
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered">
								                  	<span>GROSS AMT.</span>
	                    							<input type="text" name="item[${i}][gross]" id="gross_${i}" readonly class="form-control-plaintext grossAmt mb-0" value="0.00" />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered domestic">
								                  	<span>GST AMT.</span>
	                    							<input type="text" name="item[${i}][gst]" id="gst_${i}" readonly class="form-control-plaintext gstAmt mb-0" value="0.00" />
								                  </div>
								                  <div class="col-lg-2 col-md-12 col-xs-12 col-centered">
								                  	<span>NET AMT.</span>
	                    							<input type="text" name="item[${i}][net]" id="net_${i}" readonly class="form-control-plaintext netAmt mb-0" value="0.00" />
								                  </div>
								            </div>
								            <div class="d-flex flex-column align-items-center justify-content-between border-start p-1">
												<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="${i}"><i class='fa fa-close fa-lg'></i>
												</button>
											</div>
								    	</div>
								    </div>
								</div>`;
				$(".item-body").append(innerHTML).ready(function(){
					if(addMoreCount!=1) {
						if(label.length!=0) {
							$( "#form_invoice_generate" ).submit();
						}
					}
				});
				i++;
				$(this).attr('data-child', i);
				$('#advance_detail').show();
				itemSelect();
				hsnSelect();
				uomList();
				check_vendor_regional();
				check_vendor_gst_and_branch_gst();
				// roleSelect();
			});
			$("#add_more").click();
			$('.item_id').select2({ width: 'resolve'});
			itemSelect();
			hsnSelect();
			uomList();
			$('.item-body').on('click', '.delete_row', function() {
				$(this).closest('div.po_data').remove();
				deleteRowAmtUpdate()
			})

			function itemSelect() {
				$('[id^=item_id_]').select2({
					tags: true,
					ajax: {
						type: "POST",
						headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
						url: "{{ route('vendor.autoComplateVendorItem') }}",
						data: function(params) {
							var query = {terms: params.term}
							return query;
						},
						processResults: function(data) {
							
							return {
								results: $.map(data, function(itemData) {
									return {text: itemData.title,id: itemData.id,a_key:itemData.title}
								})
							};
						}
					}
				});
			}

			function hsnSelect() {
				$('[id^=hsn_id_]').select2({
					ajax: {
						type: "POST",
						headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
						url: "{{ route('vendor.autoComplateItemHSN') }}",
						minLength: 3,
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
			}

		});

		function itemChange(e, i) {

			var data = $("#item_id_"+i+" option:selected").text();
			if($("#item_id_"+i+" option:selected").attr('data-select2-tag') == "true"){
				$("#item_id_"+i+" option:selected").val("0");
				$("#item_name_"+i).val(data);
			}
		}

		function hsnCodeChange(e, i)
		{
			var vendor_id = $("#vendor_id").val();
			var vendor_branch_id = $("#vendor_branch_id").val();
			$.ajax({
				type: "POST",
				url: "{{ route('vendor.hsncode') }}",
				headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
				data: {hsncode_id: e,'web':1,'vendor_id':vendor_id},
				success: function(data) {
					if (vendor_gst_state_code && branch_gst_state_code && vendor_gst_state_code == branch_gst_state_code) {
						if(data.gst_registered && data.gst_registered == 1) {
							$('#cgst_' + i).prop('disabled', false);
							$('#sgst_' + i).prop('disabled', false);
							$('#igst_' + i).val('');
							$('#igst_' + i).prop('disabled', true);
						} else {
							$('#cgst_' + i).val('');
							$('#sgst_' + i).val('');
							$('#igst_' + i).val('');
							$('#cgst_' + i).prop('disabled', true);
							$('#sgst_' + i).prop('disabled', true);
							$('#igst_' + i).prop('disabled', true);
						}
					} else {
						if(data.gst_registered && data.gst_registered == 1) {
							$('#cgst_' + i).val('');
							$('#cgst_' + i).prop('disabled', true);
							$('#sgst_' + i).val('');
							$('#sgst_' + i).prop('disabled', true);
							$('#igst_' + i).prop('disabled', false);
						} else {
							if(vendor_id && vendor_branch_id) {
								$('#cgst_' + i).val('');
								$('#sgst_' + i).val('');
								$('#igst_' + i).val('');
								$('#cgst_' + i).prop('disabled', true);
								$('#cgst_' + i).removeClass("error");
								$('#cgst_'+i+'-error').hide();
								$('#sgst_' + i).prop('disabled', true);
								$('#sgst_' + i).removeClass("error");
								$('#sgst_'+i+'-error').hide();
								$('#igst_' + i).prop('disabled', true);
								$('#igst_' + i).removeClass("error");
								$('#igst_'+i+'-error').hide();
							}
						}
					}
					qtyRateChange(e, i)
				}
			})
		}

		function changeGstAmt(){
			$("[id^='hsn_id_']").each(function() {
				var id = $(this).attr('id');
				id = id.replace("hsn_id_",'');
				var hsn_code = $('#hsn_id_'+id).val();
				hsnCodeChange(hsn_code,id);
			});
		}

		function deleteRowAmtUpdate() {
			var grossAmt = 0
			var gstAmt = 0
			var netAmt = 0
			var itemsLength = $('.item-body').find('tr').length
			var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
			var adv_amt = parseFloat($('#adv_amt').val() ? $('#adv_amt').val() : 0)
			for (let index = 0; index <= addMoreCount; index++) {
				grossAmt = grossAmt + parseFloat($('#gross_' + index).val() ? $('#gross_' + index).val() : 0)
				gstAmt = gstAmt + parseFloat($('#gst_' + index).val() ? $('#gst_' + index).val() : 0)
				netAmt = netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
			}
			$('#grossAmt').html(grossAmt.toFixed(2))
			$('#gstAmt').html(gstAmt.toFixed(2))
			$('#netAmt').html((netAmt - discountAmt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
			netAmt 		= $('#netAmt').html();
			if(netAmt == 0) {
				$('adv_amt').val('0');
				$('advAmt').html('0');
			}
		}

		function qtyRateChange(val, i) {
			var rate = parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
			var qty = parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
			var igst = parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
			var cgst = parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
			var sgst = parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)
			var adv_type = $('#adv_type').val()

			if (rate !== '' && qty !== '') {

				var itemsLength = $('.item-body').find('tr').length
				var gross 		= rate * qty
				var gst 		= 0
				if (branch_gst_state_code == vendor_gst_state_code) {
					gst 		= gross * (cgst + sgst) / 100
				} else {
					gst 		= gross * igst / 100
				}
				var net 		= gst + gross
				var grossAmt 	= 0
				var gstAmt 		= 0
				var netAmt 		= 0
				var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
				var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)

				$('#gross_' + i).val(gross.toFixed(2))
				$('#gst_' + i).val(gst.toFixed(2))
				$('#net_' + i).val(net.toFixed(2))
				for (let index = 0; index <= addMoreCount; index++) {
					grossAmt	= grossAmt + parseFloat($('#gross_' + index).val() ? $('#gross_' + index).val() : 0)
					gstAmt 		= gstAmt + parseFloat($('#gst_' + index).val() ? $('#gst_' + index).val() : 0)
					netAmt 		= netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
				}
				$('#grossAmt').html(grossAmt.toFixed(2))
				$('#gstAmt').html(gstAmt.toFixed(2))
				$('#netAmt').html((netAmt - discountAmt).toFixed(2))

				var discNetAmount = netAmt - discountAmt;

				if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
					adv_amt 	= discNetAmount * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				} else {
					adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				}
				
				$('#advAmt').html((adv_amt).toFixed(2))
				$('#totalAmt').html((discNetAmount-adv_amt).toFixed(2))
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
		}

		$('#discount').keyup(function(e) {
			var netAmt = 0
			var grossAmt =parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt =parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount = parseFloat(($(this).val()) ? $(this).val() : 0)
			var adv_type = $('#adv_type').val();
			var adv_amt;

			var itemsLength = $('.item-body').find('tr').length
			netAmt = (grossAmt+gstAmt)-discount;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			netAmt = netAmt - adv_amt;
			if(discount > grossAmt){
				MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
				$(this).val(
					function(index, value){
						return value.substr(0, value.length - 1);
				});
				netAmt = (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
				netAmt = netAmt - adv_amt
			}
			$('#advAmt').html(adv_amt);
			$('#netAmt').html((netAmt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
		})

		$("#adv_type").change(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var adv_type 	= $('#adv_type').val();
			var itemsLength = $('.item-body').find('tr').length
			netAmt 			= (grossAmt+gstAmt)-discount;
			var netAdvAmt 	= 0;
			netAdvAmt 		= netAmt - adv_amt;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				if(advance > 100){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
					netAdvAmt = (netAmt - advance);
				}
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				if(advance > grossAmt){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then Gross Amount.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt = parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (netAmt - advance);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
		});

		$("#adv_amt").keyup(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var adv_type 	= $('#adv_type').val();
			var itemsLength = $('.item-body').find('tr').length
			netAmt 			= (grossAmt+gstAmt)-discount;
			var netAdvAmt 	= 0;
			netAdvAmt 		= netAmt - adv_amt;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				if(advance > 100){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
					netAdvAmt = (netAmt - advance);
				}
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				if(advance > grossAmt){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then Gross Amount.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt = parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (netAmt - advance);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
			
		});

		function check_vendor_regional(){
			var regional_segment = $("#regional_segment").val();
			if(regional_segment == 2) {
				$(".domestic").each(function(){
					$(this).hide();
				});
			}
		}

		function check_vendor_gst_and_branch_gst(){
			if(vendor_gst_state_code && branch_gst_state_code){
				
				$('tbody.item-body tr').each(function(i,e){
					if($('#item_id_'+i).val()){
						$(this).find('#item_id_'+i).change();
						$(this).find('#rate_'+i).change();
					}
				});
			}
			changeGstAmt();
		}
	</script>
@endpush
