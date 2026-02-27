<form id="form_po_register" class="form-validation invoice-repeater" enctype="multipart/form-data" autocomplete="off">
	@csrf
	<div class="row overflow-auto pt-10">
		<div class="row">
			<div class="col-md-6">
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">{{ __('company::quotation.vendor_info') }}</legend>
						<table class="table table-borderless">
						<tr>
							<th class="align-top">Vendor</th>
							<td class="align-top" id="company_name">{{$data->vendor_name}}</td>
							<th class="align-top">Mobile</th>
							<td class="align-top" id="company_address">{{$data->vendor_mobile}}</td>
						</tr>
						<tr>
							<th class="align-top">Address</th>
							<td class="align-top" id="company_address" colspan="3">{{$data->vendor_address}}</td>
						</tr>
						</table>
					</fieldset>
				</div>
			</div>
			<div class="col-md-3">
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">Procurement Type</legend>
						<div class="mb-1">
							<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Procurement Type</label>
							<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="cost_type" id="cost_type" required="">
								<option value="" >Select Option</option>
								@if(!empty($CostTypeList))
									@foreach($CostTypeList as $key=>$value)
										@if($value["para_id"] != ALL_PARAMETER)
											@if(isset($data->requisition_cost_type) && ($data->requisition_cost_type == $value['para_id']))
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
					</fieldset>
				</div>
			</div>
			<div class="col-md-3">
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">Upload Supporting Document</legend>
						<div class="col-md-12 mb-2">
							<div class="mb-1">
								<label class="form-label" for="document"> Document</label>
								<input type="file" class="form-control " id="file" name="file[]" multiple>
								<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
							</div>
							<span class="text-danger visible">{{ $errors->first('file') }}</span>
						</div>
					</fieldset>
				</div>
			</div>
		</div>
		<div class="row">
			@if(isset($data->regional_segment) && $data->regional_segment != 2)
			<div class="col-md-4">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">RCM (Reverse Charge Mechanism)</legend>
					<div class="row">
						<div class="col-md-12">
							<div class="mb-1">
								<label class="form-label" for="rcm_applicable"> <span class="text-danger">*</span>RCM (Reverse Charge Mechanism)</label>
								<div class="">
									<div class="form-check form-check-inline">
										<label class="form-check-label" for="rcm_applicable_yes">
											<input class="form-check-input" type="radio" name="rcm_applicable" id="rcm_applicable_yes" value="1" required="true"> Yes
										</label>
									</div>
									<div class="form-check form-check-inline">
										<label class="form-check-label" for="rcm_applicable_no">
											<input class="form-check-input" type="radio" name="rcm_applicable" id="rcm_applicable_no" value="0" required="true" checked> NO
										</label>
									</div>
									<span class="text-danger visible">{{ $errors->first('rcm_applicable') }}</span>
								</div>
							</div>
						</div>
					</div>
				</fieldset>
			</div>
			@endif
			<div class="col-md-2">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">OPEN PO</legend>
					<div class="row">
						<div class="col-md-12">
							<div class="mb-1">
								<label class="form-label" for="open_po"> <span class="text-danger">*</span>Open PO</label>
								<div class="">
									<div class="form-check form-check-inline">
										<label class="form-check-label" for="open_po_yes">
											<input class="form-check-input" type="radio" name="is_open_po" id="open_po_yes" value="1" required="true"> Yes
										</label>
									</div>
									<div class="form-check form-check-inline">
										<label class="form-check-label" for="open_po_no">
											<input class="form-check-input" type="radio" name="is_open_po" id="open_po_no" value="0" required="true" checked> NO
										</label>
									</div>
									<span class="text-danger visible">{{ $errors->first('is_open_po') }}</span>
								</div>
							</div>
						</div>
					</div>
				</fieldset>
			</div>
			<div class="col-md-3">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">PO Expiry</legend>
					<div class="row">
						<div class="col-md-12">
							<div class="mb-1">
								<label class="form-label" for="#quotation_expiry"> <span class="text-danger">*</span>PO Expiry Date</label>
								<input type="text" id="fp-range" class="form-control flatpickr-range" name="po_expiry" id="po_expiry" required="true"/>
							</div>
							<span class="text-danger visible">{{ $errors->first('vendor_branch_id') }}</span>
						</div>
					</div>
				</fieldset>
			</div>
			<div class="col-md-3">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">Company Projects</legend>
					<div class="row">
						<div class="col-md-12">
							<div class="mb-1">
								<label class="form-label" for="company_project_id">Project</label>
								<select class="form-control select2" data-placeholder="Select Project" name="company_project_id" id="company_project_id">
									<option value="">Select Option</option>
									@if(!empty($CompanyProjects))
										@foreach($CompanyProjects as $PROJECT_ID=>$PROJECT_TITLE)
											@if(isset($data->company_project_id) && $data->company_project_id == $PROJECT_ID)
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
			@if(isset($data->regional_segment) && $data->regional_segment == 2)
			<div class="col-md-3">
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
			@endif
		</div>
		<!-- table -->
		<div class="row">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
				<div class="row">
					<input type="hidden" value="{{ encode($data['vendor_id']) }}" name="vendor_id" id="vendor_id" />
					<input type="hidden" value="{{ encode($data['company_branch_id']) }}" name="branch_id" id="branch_id" />
					<input type="hidden" value="{{ encode($data['vendor_branch_id']) }}" name="vendor_branch_id" id="vendor_branch_id" />
					<input type="hidden" value="{{ encode($data['shipping_address_id']) }}" name="shipping_address_id" id="shipping_address_id" />
					<input type="hidden" value="{{ encode($data['id']) }}" name="quotation_id" id="quotation_id" />
					<div class="col-md-12 table-responsive">
						<table class="table">
							<thead>
								<th></th>
								<th>No.</th>
								<th>Item/Service</th>
								<th>HSN/SAC Code</th>
								<th>QTY.</th>
								<th>RATE</th>
								<th>UOM</th>
								@if(isset($data->regional_segment) && $data->regional_segment != 2)
									@if($data->same_state_flag)
										<th>SGST(%)</th>
										<th>CGST(%)</th>
									@else
										<th>IGST(%)</th>
									@endif
								@endif
								<th>Gross Amt.</th>
								@if(isset($data->regional_segment) && $data->regional_segment != 2)
									<th>GST Amt.</th>
								@endif
								<th>Net Amt.</th>
							</thead>
							<tbody id="contacts_data" class="item-body">
								@isset($data->itemData)
									@foreach ($data->itemData as $RowID=>$item)

									<tr class="details_{{$RowID}}" >
										<td>
											@if($user_type == COMPANY_USER_TYPE && $item->item_flag)
												<label><input type="checkbox" name="chk[]" id="chk_{{$RowID}}" value="{{ $item->item_id}}_{{ $item->temp_item_id}}" onchange="checkItem(this,{{$RowID}})"></label>
												<input type="hidden" id="chk_item_id_{{$RowID}}" value="{{ $item->item_id}}">
												<input type="hidden" id="chk_temp_item_id_{{$RowID}}" value="{{ $item->temp_item_id}}">

											@endif
										</td>
										<td>{{$RowID+1}}</td>
										<td>{{$item->product_title}}<br/><small>{{$item->description}}</small></td>
										<td id="hsn_code_{{$RowID}}">{{$item->hsn_code}}</td>
										<input type="hidden" id="hsn_code_id_{{$RowID}}" value="{{ $item->hsn_code_id}}">
										<td>

											<label>
												@php 
													$remain_qty = $item->remain_qty ; 
													if($remain_qty > 0){
												@endphp
													<input type="number" name="qty_{{$RowID}}" id="qty_{{$RowID}}" value="{{$item->remain_qty}}" onchange ="CheckPoQty({{$RowID}})"style="width:70px" class="float-number">
												@php
													}else{ 
												@endphp
													<label id="rate_{{$RowID}}">{{$item->quotation_order_qty}}</label></td>
												@php
													}
												@endphp
											</label>
											
											<input type="hidden" id="remain_qty_{{$RowID}}" value="{{$item->remain_qty}}">
											<span class="text-danger visible" id="qty_error_{{$RowID}}"></span>

										</td>
										<td><label id="rate_{{$RowID}}">{{$item->rate}}</label></td>
										<td>{{$item->uom_name}}</td>
										@if(isset($data->regional_segment) && $data->regional_segment != 2)
											@if($item->same_state_flag == '1')
												<td class="text-center">
													<label id="sgst_{{$RowID}}">{{$item->sgst}}</label>
												</td>
												<td class="text-center">
													<label id="cgst_{{$RowID}}">{{$item->cgst}}</label>
												</td>
											@else
												<td class="text-center">
													<label id="igst_{{$RowID}}">{{$item->igst}}</label>
												</td>
											@endif
										@endif
										<td>
											<label id="gross_{{$RowID}}">{{number_format((float)$item->gross_amount, 2, '.', '')}}</label>
										</td>
										@if(isset($data->regional_segment) && $data->regional_segment != 2)
											<td>
												<label id="gst_{{$RowID}}">{{number_format((float)$item->gst_amount, 2, '.', '')}}</label>
											</td>
										@endif
										<td>
											<label id="net_{{$RowID}}">{{number_format((float)$item->net_amount, 2, '.', '')}}</label>
										</td>
									</tr>
									@endforeach
									@php
										if($user_type == COMPANY_USER_TYPE){
											$colspan = ($item->same_state_flag=='1')?12:11;
										} else {
											$colspan = ($item->same_state_flag=='1')?11:10;
										}
									@endphp
									<tr class="details">
										<td colspan="{{$colspan-1}}" class="text-right"><b>Gross Amount</b></td>
										<td class="text-right"><label id="grossAmt">{{number_format((float)$data->gross_amount, 2, '.', '')}}</label></td>
									</tr>
									<tr class="details">
										<td colspan="{{$colspan-1}}" class="text-right"><b>GST Amount </b></td>
										<td class="text-right"><label id="gstAmt">{{number_format((float)$data->gst_amount, 2, '.', '')}}</label></td>
									</tr>
									@if(DISCOUNT_FLAG == 1)
									<tr>
										<td colspan="{{$colspan-1}}" class="text-right"><strong>Discount Amt.</strong> </td>
										<td colspan="2"><input type="text" id="discount" name="discount_amount" class="form-control input-sm" data-numberonly></td>
									</tr>
									@endif
									<tr class="details">
										<td colspan="{{$colspan-1}}" class="text-right"><b>Total Amount </b></td>
										<td class="text-right"><label id="netAmt">{{number_format((float)$data->net_amount, 2, '.', '')}}</label></td>
									</tr>
									<tr>
										<td colspan="4" id="blank_td"></td>
										<td colspan="2" align="left" id="adv_yes_no" width="10%">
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
										<td colspan="2" class="adv_detail_view" id="adv_type_data" width="10%">
											<label class="form-label" for="adv_type"><strong><span class="text-danger">*</span> Advance Type</strong></label>
											<select class="form-control select2" data-placeholder="Select Type" name="adv_type" id="adv_type">
												<!-- <option value="" >Select Type</option> -->
												@foreach($AdvanceType as $key=>$value)
													<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
												@endforeach
											</select>
										</td>
										<td colspan="2" class="adv_detail_view"  id="adv_amt_data">
											<label class="form-label" for="adv_amt"><strong><span class="text-danger">*</span> Advance Amt.</strong></label>
											<input type="text" value="" class="form-control " id="adv_amt" name="adv_amt">
										</td>
										<td colspan="2" class="text-right" id="adv_final_amt"><strong>Advance Amt.</strong> </td>
										<!-- <td colspan="1"><strong id="advAmt" class="text-right">0</strong></td> -->
										<td colspan="2" class="text-right" id="advAmt"><strong>0</strong> </td>
									</tr>
									@php
										$roundOff 	= 0; 
										$roundOff 	= ($data->net_amount-round($data->net_amount));
										$roundOff 	= ($roundOff > 0)?$roundOff:0;
										$net_amount = $data->net_amount;
									@endphp
									<tr class="details">
										<td colspan="{{$colspan-1}}" class="text-right"><b>Net Amount</b></td>
										<td class="text-right"><label id="totalAmt"> {{number_format($net_amount, 2, '.', '')}}</label></td>
									</tr>
									<tr class="details">
										<td colspan="{{$colspan}}" class="text-left"><b>Amount Chargeable (In Words) :</b><span id="words">{{getIndianCurrency($net_amount)}} </span></td>
									</tr>
								@endisset
							</tbody>
						</table>
					</div>
				</div>
			</fieldset>
		</div>
		<!-- table -->
		<div class="row">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">Terms and Condition</legend>
				<div class="row">
					<div class="col-md-12">
						<div class="mb-1">
							<div id="full-container">
								<div class="editor"></div>
							</div>
							<textarea id="terms_condition" class="d-none" name="terms_condition">{!! $data->terms_condition !!}</textarea>
						</div>
					</div>
				</div>
			</fieldset>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-primary waves-effect waves-float waves-light" name="submit" id="save-btn" value="submit">Generate PO</button>
		<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
	</div>
</form>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-quill-editor.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/katex.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.bubble.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.snow.css') }}">
<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/katex.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/quill.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/highlight.min.js') }}"></script>
<script>
	function calculatePOAmt(){
		$("[id^='qty_']").each(function() {
			var id = $(this).attr('id');			
			id = id.replace("qty_",'');
			var qty = $('#qty_'+id).val();
			qtyRateChange(qty,id);
		});
	}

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
	});

	function checkItem(_this,key)
	{
		calculatePricing();
	}
	$('#fp-range').flatpickr({
		altInput: true,
		altFormat: "Y-m-d",
		dateFormat: "Y-m-d",
		allowInput: false,
		minDate: "{{ date('Y-m-d') }}"
	});
	function calculatePricing(){
		// debugger;
		var totalGross 	= 0;
		var totalGst 	= 0;
		var totalNet 	= 0;
		var flag 		= false;
		var numberNotChecked = $('input[name="chk[]"]:checked').length;
		if(numberNotChecked == 0){
			$('#grossAmt').text(0);
			$('#gstAmt').text(0);
			$('#netAmt').text(0);
			if($('#discount')){
				$('#discount').val(0);
			}
			$("#advAmt").text(0);
			$("#adv_amt").val(0.00);
			$("#totalAmt").text(0.00);
			totalAmtWord((0).toFixed(2))
		}
		$('input[name="chk[]"]:checked').each(function(){
			var $this 		= $(this);
			if($this.is(":checked")){
				flag 	= true;
				strID 	= $this.attr("id");
				i 		= strID.replace('chk_','');
				var rate 		= parseFloat($('#rate_' + i).text() ? $('#rate_' + i).text() : 0)
				var qty 		= parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
				var igst 		= parseFloat($('#igst_' + i).text() ? $('#igst_' + i).text() : 0)
				var cgst 		= parseFloat($('#cgst_' + i).text() ? $('#cgst_' + i).text() : 0)
				var sgst 		= parseFloat($('#sgst_' + i).text() ? $('#sgst_' + i).text() : 0)
				var adv_type 	= $('#adv_type').val();
				var gross 		= parseFloat(rate * qty);
				var gst 		= 0
				@if ($data["same_state_flag"])
					gst = gross * (cgst + sgst) / 100
				@else
					gst = gross * igst / 100
				@endif
				
				var net 		= gst + gross
				var grossAmt 	= 0
				var gstAmt 		= 0
				var netAmt 		= 0
				var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
				var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				// console.log("GROSS AMOUNT " +gross+" GST "+gst+" NET AMOUNT"+net);
				totalGross 	= totalGross + gross;
				totalGst 	= totalGst + gst;
				totalNet 	= totalNet + net;
				$('#grossAmt').text(totalGross.toFixed(2));
				$('#gstAmt').text(totalGst.toFixed(2));
				$('#netAmt').text(totalNet.toFixed(2));
				$('#totalAmt').text(totalNet.toFixed(2));
				$("#discount").trigger("keyup");
				// var finalAmt = $("#totalAmt").text();
				// FnRoundOff(finalAmt);
			}
		});
	}
	calculatePOAmt();
	function qtyRateChange(val, i,count=0) {

		var rate 	= parseFloat($('#rate_' + i).text() ? $('#rate_' + i).text() : 0)
		var qty 	= parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
		var igst 	= parseFloat($('#igst_' + i).text() ? $('#igst_' + i).text() : 0)
		var cgst 	= parseFloat($('#cgst_' + i).text() ? $('#cgst_' + i).text() : 0)
		var sgst 	= parseFloat($('#sgst_' + i).text() ? $('#sgst_' + i).text() : 0)
		var adv_type = $('#adv_type').val();
		
		var itemsLength;
		if(count == 0){
			itemsLength = $('.item-body').find('tr').length
			itemsLength = $(":checkbox:checked").length;
		} else {
			itemsLength = count
		}
		if (rate !== '' && qty !== '') {

			var gross = rate * qty
			var gst = 0
			@if ($data["same_state_flag"])
				gst = gross * (cgst + sgst) / 100
			@else
				gst = gross * igst / 100
			@endif
			var net 		= gst + gross
			var grossAmt 	= 0
			var gstAmt 		= 0
			var netAmt 		= 0
			var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			$('#gross_' + i).text(gross.toFixed(2))
			$('#gst_' + i).text(gst.toFixed(2))
			$('#net_' + i).text(net.toFixed(2))
			$('input[name="chk[]"]:checked').each(function(){
				var $this 		= $(this);
				var chk_attr 	= $(this).attr("id");
				var check_id 	= chk_attr.substr(chk_attr.indexOf("_") + 1)
				if($this.is(":checked")){
					grossAmt 	= grossAmt + parseFloat($('#gross_' + check_id).text() ? $('#gross_' + check_id).text() : 0)
					gstAmt 		= gstAmt + parseFloat($('#gst_' + check_id).text() ? $('#gst_' + check_id).text() : 0)
					netAmt 		= netAmt + parseFloat($('#net_' + check_id).text() ? $('#net_' + check_id).text() : 0)
				}
			});
			$('#grossAmt').html(grossAmt.toFixed(2))
			$('#gstAmt').html(gstAmt.toFixed(2))
			$('#netAmt').html((netAmt - discountAmt).toFixed(2))
			var finalNetAmt = netAmt - discountAmt;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((finalNetAmt-adv_amt).toFixed(2))
			// var finalAmt = $("#totalAmt").text();
			// FnRoundOff(finalAmt);
			totalAmtWord((finalNetAmt-adv_amt).toFixed(2))
		}
	}

	function po_item_check()
	{
		/*var itemArray 	= [];
		var vendor_id 	= $("#vendor_id").val();
		var company_branch_id = $('input[name="shipping_address_id"]').val();
		var items 		= $(".item_id");
		$('input[name="chk[]"]:checked').each(function(i){
			var $this 		= $(this);
			console.log($this);
			if($this.is(":checked")){
				var currentIndex 	= $this.attr("id").replace("chk_", "");
				var item_id 		= $("#chk_item_id_"+currentIndex).val();
				if(item_id > 0){
					itemArray.push(item_id);
				}
			}
		});
		if (itemArray.length > 0) {
			$.ajax({
				type: "POST",
				url: "{{ route('company.po.check_exist_item') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: {itemArray: itemArray, vendor_id: vendor_id, company_branch_id: company_branch_id,web:1},
				success: function(result) {
					console.log(result);
					var poView = '';
					if(result.data.length > 0){
						poView += result.data;
					}
					poView += '<textarea name="duplication_remark" id="duplication_remark" class="swal2-textarea" placeholder="Enter Remark"></textarea>';
					if(result.count > 0){
						Swal.fire({
							title: 'Same Item Detected',
							text: 'Are you sure you want to generate PO for same Item?',
							html: poView,
							icon: 'warning',
							showCancelButton: true,
							confirmButtonText: 'Yes',
							customClass: {
								confirmButton: 'btn btn-primary',
								cancelButton: 'btn btn-outline-danger ms-1'
							},
							buttonsStyling: false,		
						}).then(function (result) {
							if(result.isConfirmed) {
								var remark 		= $("#duplication_remark").val();
								if(remark.length > 0){
									$("#item_duplication_remark").val(remark);
									//$("#form_po_register").submit();
									//return true;
								} else {
									MyApp.alert({type:'error',message:'Please enter remark.'});
									return false;
								}
							} else {
								return false;
							}
						})
					}
				},
				error: function(jqXhr){
					
				}
			});
		}*/
	}

	$(document).ready(function() {
		$('input[name="is_advance"]').change(function(e) {
			if ($(this).val() == true) {
				$('.adv_detail_view').show();
				$('#adv_type').show();
				$('#adv_amt').show();
				$('#adv_type').prop('required', true);
				$('#adv_amt').prop('required', true);
				@if($data["same_state_flag"])
					$('#blank_td').removeAttr('colspan','5');
					$('#blank_td').attr('colspan','3');
				@else
					$('#blank_td').removeAttr('colspan','6');
					$('#blank_td').attr('colspan','2');
				@endif
			} else {

				$('.adv_detail_view').hide();
				$('#adv_type').hide();
				$('#adv_amt').hide();
				@if($data["same_state_flag"])
					$('#blank_td').removeAttr('colspan','2');
					$('#blank_td').attr('colspan','7');
				@else
					$('#blank_td').removeAttr('colspan','2');
					$('#blank_td').attr('colspan','6');
				@endif
				
				$('#adv_type').prop('required', false);
				$('#adv_amt').prop('required', false);
				$('#adv_amt').val(0);
				$('#advAmt').text(0);
				calculatePricing();
			}
		});
		$('input[name="is_advance"]').trigger('change');
		$('#discount').keyup(function(e) {
			var netAmt = 0
			var grossAmt 	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($(this).val()) ? $(this).val() : 0)
			var adv_type 	= $('#adv_type').val();
			var adv_amt;
			var netAdvAmt=0;
			var itemsLength = $('.item-body').find('tr').length
			netAmt = (grossAmt+gstAmt)-discount;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			netAdvAmt = netAmt - adv_amt;
			if(discount > grossAmt){
				MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
				$(this).val(
					function(index, value){
						return 0;
				});
				netAmt		= (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
				netAdvAmt 	= netAmt - adv_amt
			}
			$('#advAmt').html(adv_amt);
			$('#netAmt').html((netAmt).toFixed(2))
			$('#totalAmt').html((netAdvAmt).toFixed(2))
			// var finalAmt = $("#totalAmt").text();
			// FnRoundOff(finalAmt);
			totalAmtWord((netAdvAmt).toFixed(2))
		})
		$("#adv_type").change(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var itemsLength = $('.item-body').find('tr').length
			var adv_type 	= $('#adv_type').val();
			netAmt 			= (grossAmt+gstAmt)-discount;
			var netAdvAmt 	= 0;
			netAdvAmt 		= netAmt - adv_amt;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				if(advance > 100){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
					netAdvAmt = (netAmt - adv_amt);
				}
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				if(advance > grossAmt){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then Gross Amount.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (netAmt - adv_amt);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
			// var finalAmt = $("#totalAmt").text();
			// FnRoundOff(finalAmt);
		});
		$("#adv_amt").keyup(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var itemsLength = $('.item-body').find('tr').length
			var adv_type 	= $('#adv_type').val();
			netAmt 			= (grossAmt+gstAmt)-discount;
			var netAdvAmt 	= 0;
			netAdvAmt 		= netAmt - adv_amt;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				if(advance > 100){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
					netAdvAmt = (netAmt - adv_amt);
				}
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				if(advance > grossAmt){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then Gross Amount.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (netAmt - adv_amt);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			var finalAmt = (netAmt-adv_amt).toFixed(2);
			$("#totalAmt").html(finalAmt);
			totalAmtWord((netAmt-adv_amt).toFixed(2))
			// FnRoundOff(finalAmt);
		});
		//$("form#form_po_register").submit(function() {
		$("#save-btn").click(function() {

			/*------------------------------*/
			po_item_check();
			/*------------------------------*/

			var count  = $(":checkbox:checked").length;
			if(count === 0){
				MyApp.alert({type:'error',message:'Please select at least one Item of Vendor.'});
				return false;
			}
			var expiry = $("input[name=po_expiry]").val();
			if(!expiry || expiry == ''){
				MyApp.alert({type:'error',message:'Please select Po Expiry Date.'});
				return false;
			}
			@if(isset($data->regional_segment) && $data->regional_segment == 2)
				var currency = $('select[name=currency] option:selected').val();
				if(!currency || currency == ''){
					MyApp.alert({type:'error',message:'Please select Currency.'});
					return false;
				}
			@endif
			Swal.fire({
				title: "Confirmation",
				text: "You want to generate PO?",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Generate PO',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false
			}).then(function (result) {
				if(result.isConfirmed) {

					$('#terms_condition').val($(".ql-editor").html())
					var formDataSerialize 	= $('#form_po_register').serialize();
					var $boxes 				= $('input[name=thename]:checked');
					var items 				= [];
					
					var values  			= $("#form_po_register").serialize();
					
					var itemArray 			= [];
					var maxFlag 	= false;
					$('input[name="chk[]"]:checked').each(function(i){
						var $this 		= $(this);
						if($this.is(":checked")){
							var additionalData  	= {};
							var currentIndex 				= $this.attr("id").replace("chk_", "");
							var item_id 					= $("#chk_item_id_"+currentIndex).val();
							var temp_item_id 				= $("#chk_temp_item_id_"+currentIndex).val();
							var qty 						= parseFloat($("#qty_"+currentIndex).val());
							var rate 						= parseFloat($("#rate_"+currentIndex).text());
							var hsn_code 					= $("#hsn_code_"+currentIndex).text();
							var hsn_code_id 				= $("#hsn_code_id_"+currentIndex).val();
							var net 						= $("#net_"+currentIndex).text();
							if(net == "" || net == 0){
								net = 0;
							}
							additionalData["item_id"] 		= item_id;
							if(!maxFlag){
								maxFlag = CheckMaxPoQty(currentIndex);
							}
							additionalData["qty"] 			= qty;
							additionalData["rate"] 			= rate;
							additionalData["temp_item_id"] 	= temp_item_id;
							additionalData["hsn_code_id"] 	= hsn_code_id;
							additionalData["hsn_code"] 		= hsn_code;
							additionalData["hsn_code"] 		= hsn_code;
							additionalData["net"] 			= net;
							itemArray.push(additionalData);
						}
					});	
					if(maxFlag){
						MyApp.alert({type:'error',message:'Quantity should not be zero or greater than max quantity.'});
						return false;
					}
					var formData 			= new FormData($('#form_po_register')[0]);
					formData.set('item',JSON.stringify(itemArray));
					// return false;
					var url   = "{{ route('company.po.generate-quote') }}"; 
					$.ajax({
						url :url,
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						type: "POST",
						//data:$("#form_po_register").serialize(),
						data: formData,
						cache:false,
						contentType: false,
						processData: false,
						beforeSend: function () {
							$('#openViewModal').modal('hide');
							spinner.show();
							$(this).css({ 'opacity': '0.3' });
						},
						complete: function () {
							spinner.hide();
							$(this).css({ 'opacity': 'unset' });
						},
						success: function(success) {
							MyApp.alert({type:success.type,message:success.msg});
							//setTimeout(function(){ location.reload() }, 2000);
						},
						error: function (error) {
							MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
						}
					});
				}						
			});
			return false;
		});
	});

	var a = ['','one ','two ','three ','four ', 'five ','six ','seven ','eight ','nine ','ten ','eleven ','twelve ','thirteen ','fourteen ','fifteen ','sixteen ','seventeen ','eighteen ','nineteen '];
	var b = ['', '', 'twenty','thirty','forty','fifty', 'sixty','seventy','eighty','ninety'];

	function totalAmtWord(totalAmt) {
		var totalAmount = numberToWords(totalAmt);
		var amount_word = capitalizeFirstLetter(totalAmount);
		$('#words').html(amount_word);
	}
	function numberToWords(number) {  
		var digit = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine'];  
		var elevenSeries = ['ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'];  
		var countingByTens = ['twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'];  
		var shortScale = ['', 'thousand', 'million', 'billion', 'trillion'];  
  
		number = number.toString(); number = number.replace(/[\, ]/g, ''); if (number != parseFloat(number)) return 'not a number'; var x = number.indexOf('.'); if (x == -1) x = number.length; if (x > 15) return 'too big'; var n = number.split(''); var str = ''; var sk = 0; for (var i = 0; i < x; i++) { if ((x - i) % 3 == 2) { if (n[i] == '1') { str += elevenSeries[Number(n[i + 1])] + ' '; i++; sk = 1; } else if (n[i] != 0) { str += countingByTens[n[i] - 2] + ' '; sk = 1; } } else if (n[i] != 0) { str += digit[n[i]] + ' '; if ((x - i) % 3 == 0) str += 'hundred '; sk = 1; } if ((x - i) % 3 == 1) { if (sk) str += shortScale[(x - i - 1) / 3] + ' '; sk = 0; } } str = str.replace(/\number+/g, ' '); if(str == ''){ str += ' Zero';} if(str != ''){ str += ' Rupees Only';} return str.trim() + ".";  
	}
	 

	function capitalizeFirstLetter(string){
    	return string.charAt(0).toUpperCase() + string.slice(1);
	}

	function FnRoundOff(totalAmount=0){
		totalAmtWord((Math.round(totalAmount)).toFixed(2))
	}

	function CheckMaxPoQty(id){
		var PO_QTY 	= $("#qty_"+id).val();
		var MAX_QTY = $("#remain_qty_"+id).val();
		if(parseFloat(PO_QTY) > parseFloat(MAX_QTY) || parseFloat(PO_QTY) <= 0){
			return true;
		}else{
			return false;
		}
	}

	function CheckPoQty(id){
		var PO_QTY 	= $("#qty_"+id).val();
		var MAX_QTY = $("#remain_qty_"+id).val();
		if(parseFloat(PO_QTY) > parseFloat(MAX_QTY) || parseFloat(PO_QTY) <= 0){
			// MyApp.alert({type:'error',message:'Qty. Must be less then or equal to '+MAX_QTY});
			$("#qty_error_"+id).html('Invalid Qty.');
		}else{
			$("#qty_error_"+id).html('');
		}
		qtyRateChange(PO_QTY,id);
	}

	jQuery(document).ready(function() {
    $('.float-number').keypress(function(event) {
        if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
            event.preventDefault();
        }
    });
});
</script>