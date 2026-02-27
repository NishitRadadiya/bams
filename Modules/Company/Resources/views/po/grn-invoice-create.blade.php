@extends('company::layouts/layout')

@section('title', 'Invoice Generate')

@section('content')
<?php 
$vendor_name 			= (isset($GRN[0]['vendor_name'])) ? $GRN[0]['vendor_name'] : "";
$vendor_branch_address 	= (isset($GRN[0]['address'])) ? $GRN[0]['address'] : "";
$vendor_gst_no 			= (isset($GRN[0]['gst_no'])) ? $GRN[0]['gst_no'] : "";
$vendor_mobile 			= (isset($GRN[0]['mobile']) && !empty($GRN[0]['mobile'])) ? "+".$GRN[0]['mobile'] : "";
$currency 				= (isset($GRN[0]['currency']) && !empty($GRN[0]['currency'])) ? "+".$GRN[0]['currency'] : DEFAULT_CURRENCY;
?>
<div class="content-body">
	<section class="invoice-add-wrapper">
		<form id="form_invoice_generate" action="{{ route('company.po.invoice.save') }}" method="POST" enctype="multipart/form-data" class="form-validation invoice-repeater">
			@csrf
			<input type="hidden" name="approve_date" value="{{ date('Y-m-d',strtotime($GRN[0]['po_approve_date'])) }}">
			<input type="hidden" name="com_state_code" id="com_state_code" value="">
			<input type="hidden" name="ven_state_code" id="ven_state_code" value="">
			<input type="hidden" name="po_id" id="po_id" value="@if(isset($GRN[0]['po_id'])) {{ encode($GRN[0]['po_id']) }} @else {{encode($GRN[0]['po_id'])}} @endif">
			<input type="hidden" name="grn_id" id="grn_id" value="">
			<input type="hidden" name="grn_to_invoice" id="grn_to_invoice" value="1">
			<input type="hidden" name="invoice_id" id="invoice_id" value="{{ $invoice_id }}">
			<input type="hidden" name="vendor_id" id="vendor_id" value="{{ $GRN[0]['vendor_id'] }}">
			<input type="hidden" name="duplication_remark" id="duplication_remark">
			<input type="hidden" name="currency" id="currency" value="{{$currency}}">
			<div class="row invoice-add">
				<div class="col-xl-9 col-md-8 col-12">
					<div class="card invoice-preview-card">
						<div class="card-body my-2 py-50">
							<div class="row">
								<div class="logo-wrapper">
									<h3 class="text-primary invoice-logo">{{$vendor_name}}</h3>
								</div>
								<div class="invoice-padding pb-0">
									<p class="card-text mb-25">{{$vendor_branch_address}}</p>
									<p class="card-text mb-25"><strong>GST :</strong> {{$vendor_gst_no}}</p>
									<p class="card-text mb-0"><strong>Mobile :</strong> {{$vendor_mobile}}</p>
								</div>
							</div>
							<hr>
						</div>
						<div class="card-body invoice-padding pb-0">
							<div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
								<div class="invoice-number-date mt-md-0 mt-2">
									<div class="d-flex align-items-center mb-1">
										<span class="text-danger visible">*</span>
										<h4 class="invoice-title"><strong>Invoice</strong></h4>
										<div class="input-group input-group-merge invoice-edit-input-group" style="max-width: 13.21rem;">
											<div class="input-group-text">
												#
											</div>
											{{ Form::text('invoice_no','',array("class"=>"form-control invoice-edit-input","placeholder"=>"Enter No.","id"=>"invoice_no","required"=>"required")) }}

										</div>
										<br/>
										<div class="text-danger visible">{{ $errors->first('invoice_no') }}</div>
										<div></div>
									</div>
									<div class="d-flex align-items-center mb-1">
										<span class="text-danger visible">*</span>
										<span class="title"><strong>Invoice Date:</strong></span>
										<input type="text" class="form-control invoice-edit-input date-picker flatpickr-input" id="invoice_date" name="invoice_date" required value="">
										<div ></div>
										<span class="text-danger visible">{{ $errors->first('invoice_date') }}</span>
									</div>
									<div class="d-flex align-items-center mt-md-0 mt-2 mb-1">
										<span class="text-danger visible">*</span>
										<span class="title"><strong>Business Segment:</strong></span>
										<select class="form-control select2" data-placeholder="Select Segment" name="business_segment" id="business_segment" required="">
											<option value="" >Select Option</option>
											@if(!empty($businessSegments))
												@foreach($businessSegments as $key=>$value)
													@if($value["para_id"] != ALL_PARAMETER)
														@if(isset($value['para_id']) && ($value['para_id'] == $GRN[0]['business_segment']))
															<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
														@else
															<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
														@endif
													@endif
												@endforeach
											@endif
										</select>
										<span class="text-danger visible">{{ $errors->first('business_segment_name') }}</span>
									</div>
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>GRN No.</strong></p>
										<div class="">
											@if(isset($GRN) && !empty($GRN))
												@foreach($GRN as $grndetail)
													<div class="form-check form-check-inline">
														<label class="form-check-label">
															<input class="form-check-input" type="checkbox" name="grn_check" value="{{$grndetail['id']}}" id="grn_check" onchange="checkGRN()" <?php if(!empty($grndetail['invoice_id']) && $grndetail['invoice_id'] > 0){ echo "disabled";} ?>>{{$grndetail['grn_code']}}
														</label>
													</div>
												@endforeach
											@endif
											<span class="text-danger visible"></span>
										</div>
									</div>
								</div>
							</div>
							<hr class="invoice-spacing" />
						</div>
						<div class="table-responsive">
							<span class="text-danger visible" id="qty">{{ $errors->first('qty') }}</span>
							<table class="table">
								<thead>
									<tr>
										<th class="py-1">Item/Service</th>
										 {{-- <th class="py-1">HSN/SAC Code</th>
										<th class="py-1">CGST(%)</th>
										<th class="py-1">SGST(%)</th>
										<th class="py-1">IGST(%)</th>
										<th class="py-1">Qty.</th>
										<th class="py-1">Rate</th>
										<th class="py-1">UOM</th>
										<th class="py-1">Gross Amt.</th>
										<th class="py-1">GST Amt.</th>
										<th class="py-1">Net Amt.</th> --}}
									</tr>
								</thead>
								<tbody class="item-body">
								</tbody>
							</table>
						</div>
						
						<div class="card-body invoice-padding pb-0">
							<div class="row invoice-sales-total-wrapper">
									<div class="col-md-6 order-md-1 order-2 mt-md-0 mt-3">
									<p class="card-text mb-0">
										<span class="fw-bold"></span> <span class="ms-75"></span>
									</p>
								</div>
								<div class="col-md-6 d-flex justify-content-end order-md-2 order-1">
									<div class="invoice-total-wrapper">
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Subtotal:</strong></p>
											<p class="invoice-total-amount" id="grossAmt">0.00</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Discount:</strong></p>
											<p class="invoice-total-amount" id="discount_amount">0.00</p>
											<input type="hidden" name="discountAmt" id="discountAmt" value="">
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Tax:</strong></p>
											<p class="invoice-total-amount" id="gstAmt">0.00</p>
										</div>
										<hr class="my-50" />
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Net Amt.:</strong></p>
											<p class="invoice-total-amount" id="netAmt">0.00</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Adv. Amt.:</strong></p>
											<p class="invoice-total-amount" id="advAmt">0.00</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Total Amt.:</strong></p>
											<p class="invoice-total-amount" id="totalAmt">0.00</p>
										</div>
									</div>
								</div>
									
								
							</div>
						</div>
						<hr class="invoice-spacing" />

						<!-- Invoice Note starts -->
						<div class="card-body invoice-padding pt-0">
							<div class="row">
								<div class="col-12">
									<div class="remaining-total-item" style="float:right;">
										<p class="remaining-total-title"><strong>Balance PO Amt.:</strong>
											<span class="remaining-total-amount badge badge-center bg-warning bg-glow" id="remainingAmt">{{number_format($GRN[0]["remain_invoice_amount"],2)}}</span>
										</p>
									</div>
								</div>
							</div>
						</div>
						<!-- Invoice Note ends -->
						
					</div>
				</div>
				<!-- Invoice Actions -->
				<div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2">
					<div class="card">
						<div class="card-body">
							<span class="text-danger"><strong><small> Note: Kindly submit invoice hard copy (if it is not digitally signed) at our office address for further processing.</small></strong></span>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Invoice Copy" name="invoice_copy" required="true"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_PDF_LABLE') }}</small>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Eway Bill" name="eway_bill" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('eway_bill') }}</span>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Delivery Challan" name="delivery_chalan" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('delivery_chalan') }}</span>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Lorry Receipt" name="built_in" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('built_in') }}</span>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Weighment slip" name="webridge" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('webridge') }}</span>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document" name="other_docs[]" :required="false" multiple></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible"></span>
							</div>
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<button class="btn btn-primary w-100 mb-75" type="submit" id="invoice_submit_btn">Submit Invoice</button>
							<a type="button" href="{{ route('company.po.index') }}" class="btn btn-outline-danger w-100 mb-75 btn-cancel">Cancel</a>
						</div>
					</div>
				</div>
				<!-- /Invoice Actions -->
			</div>
		</form>
	</section>
</div>
@endsection

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/app-invoice.css') }}">

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
@include('admin::layouts.panels.pickers')
@push('page-js')
<script>
	var po_id 					= "{{ (isset($GRN[0]['po_id']) && !empty($GRN[0]['po_id']) ? $GRN[0]['po_id'] : 0)}}";
	var regional_segment 		= "{{ (isset($GRN[0]['regional_segment']) && !empty($GRN[0]['regional_segment']) ? $GRN[0]['regional_segment'] : 0)}}";
	var approve_date 			= $('#approve_date').val();
	var branch_gst_state_code 	= $('#com_state_code').val();
	var vendor_gst_state_code 	= $('#ven_state_code').val();
	var item_count 				= $('#item_count').val();
	var discountAmt 			= $('#discountAmt').val();
	var POdiscAmt  				= "{{ (isset($GRN[0]["po_discount_amount"]) && !empty($GRN[0]["po_discount_amount"])) ? $GRN[0]["po_discount_amount"] : $GRN[0]["discount_amount"] }}";
	var POgrossAmt 				= "{{ $GRN[0]["gross_amount"]}}";
	var POgstAmt 				= "{{ $GRN[0]["gst_amount"] }}";
	var POadvAmt 				= "{{ $GRN[0]["remaining_advance_amount"] }}";
	var totalAmt 				= parseFloat(POgrossAmt) + parseFloat(POgstAmt)
	var calcPerc 				= (POdiscAmt * 100) / totalAmt
	var remainingAmt 			= "{{ $GRN[0]["remain_invoice_amount"] }}";

	qtyRateChange();

	$(function() {
		MyApp.Submit({
			form: "#form_invoice_generate"
		});
	});
	
	$('#invoice_date').flatpickr({
		altInput: true,
		altFormat: "Y-m-d",
		dateFormat: "Y-m-d",
		allowInput: false,
		minDate: "{{ date('Y-m-d',strtotime($GRN[0]['po_approve_date'])) }}",
		maxDate:"{{ date('Y-m-d') }}"
	});

	function checkGRN(){
		var grn_ids = [];
		$("input:checkbox[name=grn_check]:checked").each(function(){
		    grn_ids.push($(this).val());
		});
		$("#grn_id").val(String(grn_ids));
		$.ajax({
			type: "POST",
			headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
			url: "{{ route('company.po.grn-item-list') }}",
			dataType:'text',
			data: {'grn_ids': grn_ids},
			success: function(result) {
				var result = $.parseJSON(result);
				var itemHtml = '';
				var grossAmt = 0
				var gstAmt = 0
				var netAmt = 0
				$.each(result.data, function( index, item ) {

					var rate 		= parseFloat(item.rate ? item.rate : 0)
					var cgst 		= parseFloat(item.cgst ? item.cgst : 0)
					var sgst 		= parseFloat(item.sgst ? item.sgst : 0)
					var igst 		= parseFloat(item.igst ? item.igst : 0)
					var qty 		= parseFloat(item.qty ? item.qty : 0)
					var gross_amount= (rate * qty);
					var gst_amount	= (gross_amount * (cgst + sgst + igst))/100;
					var net_amount	= (gross_amount + gst_amount);
					grossAmt 		= grossAmt + gross_amount;
					gstAmt 			= gstAmt + gst_amount;
					netAmt 			= netAmt + net_amount;

					if(qty && qty > 0){
						itemHtml += `<div class="po_data mb-0" data-repeater-list="group-a">
							    <div class="repeater-wrapper pt-0 pt-md-1" data-repeater-item>
							    	<div class="d-flex border rounded position-relative pe-0 border-bottom-0">
							    		<div class="row w-100 p-3 pb-0">
							    			<div class="ccol-md-12 col-lg-3 col-xs-12 col-centered mb-1">
							    				<p class="mb-1 repeater-title">ITEM / SERVICE</p>
							    				<input name="item[`+index+`][item_no]" id="item_no" type="hidden" value="`+index+`" />
												<input name="item[`+index+`][item_id]" id="item_id" type="hidden" value="`+item.id+`" />
												<input name="item[`+index+`][id]" id="item_id" type="hidden" value="`+item.item_id+`" />
												<input type="hidden" id="remain_qty_`+index+`" value="`+item.qty+`" />
												<p class="card-text fw-bold mb-25">`+item.title+`</p>
												<p class="card-text text-nowrap"></p>
							    			</div>
							    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
							    				<p class="mb-1 repeater-title">HSN/SAC Code</p>
							    				<input name="item[`+index+`][hsn_code_id]" id="hsn_code_id" type="hidden" value="`+item.hsn_code_id+`" />
												<input name="item[`+index+`][hsn_code]" id="hsn_code" type="hidden" value="`+item.hsn_code+`" />
												<span class="fw-bold">`+item.hsn_code+`</span>
							    			</div>
							    			<div class="col-md-12 col-lg-2 col-xs-12 col-centered mb-2">
							    				<p class="mb-2 repeater-title">DESCRIPTION</p>
							    				<input name="item[`+index+`][description]" id="description" type="hidden" value="`+item.product_description+`" />
							    				<p class="card-text">
													<span class="fw-bold">`+item.product_description+`</span>
												</p>
							    			</div>`;
								itemHtml += `<div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-2 domestic">
							    				<p class="mb-1 repeater-title">CGST(%)</p>
							    				<input class="form-control" name="item[`+index+`][cgst]" id="cgst_`+index+`" type="hidden" value="`+item.cgst+`" width="50%"/>
												<span class="fw-bold">`+item.cgst+`</span>
							    			</div>
							    			<div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-2 domestic">
							    				<p class="mb-1 repeater-title">SGST(%)</p>
							    				<input class="form-control" name="item[`+index+`][sgst]" id="sgst_`+index+`" type="hidden" value="`+item.sgst+`" width="50%"/>
												<span class="fw-bold">`+item.sgst+`</span>
							    			</div>
							    			<div class="col-md-12 col-lg-2 col-xs-12 col-centered mb-2 domestic">
							    				<p class="mb-1 repeater-title">IGST(%)</p>
							    				<input class="form-control" name="item[`+index+`][igst]" id="igst_`+index+`" type="hidden" value="`+item.igst+`" width="50%"/>
							    				<span class="fw-bold">`+item.igst+`</span>
											</div>`;
						itemHtml += `</div>
							    	</div>
							    	<div class="d-flex border rounded position-relative pe-0 border-bottom-0 border-top-0">
								    	<div class="row w-100 p-3 pb-0 pt-1">
								    		<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
							    				<p class="mb-1 repeater-title">Qty</p>
												<input style="width: 50px"  name="item[`+index+`][qty]" type="hidden" value="`+item.qty+`" id="qty_`+index+`" width="50px" readonly="" />
												<span class="fw-bold"> `+item.qty+`</span>
								    		</div>
								    		<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
								    			<p class="mb-1 repeater-title">Rate</p>
								    			<input class="foam-control" name="item[`+index+`][rate]" id="rate_`+index+`" type="hidden" value="`+item.rate+`" width="50%"/>
												<span class="fw-bold" id="rate1_`+index+`">`+item.rate+`</span>
								    		</div>
								    		<div class="col-md-12 col-lg-2 col-xs-12 col-centered mb-2">
								    			<p class="mb-1 repeater-title">UOM</p>
												<span class="fw-bold" id="uom_`+index+`">`+item.uom_name+`</span>
											</div>
										</div>
									</div>
									<div class="d-flex border rounded position-relative pe-0 border-top-0">
								    	<div class="row w-100 p-3 pt-1">
											<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-1">
												<p class="mb-1 repeater-title">Gross Amt.</p>
												<span class="fw-bold" id="gross_`+index+`">`+gross_amount.toFixed(2)+`</span>
											</div>
											<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-3 domestic">
												<p class="mb-1 repeater-title">GST Amt.</p>
												<span class="fw-bold" id="gst_`+index+`">`+gst_amount.toFixed(2)+`</span>
											</div>
											<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-3">
												<p class="mb-1 repeater-title">NET Amt.</p>
												<span class="fw-bold" id="net_`+index+`">`+net_amount.toFixed(2)+`</span>
											</div>
							    		</div>
							    	</div>
							    </div>
							</div>`;
					}
				});
				$(".item-body").html(itemHtml);
				var discAmt = ((grossAmt + gstAmt) * calcPerc) / 100;
	  			if(isNaN(discAmt)) {
	  				discAmt = 0;
	  			}
	  			
	        	var netAmount 	= (grossAmt + gstAmt) - discAmt;
	        	if(POadvAmt > grossAmt){
	        		var advAmount = grossAmt;
	        	} else {
	        		var advAmount = POadvAmt;
	        	}
	        	var finalAmount	= netAmount-advAmount;
				$('#grossAmt').html(grossAmt.toFixed(2))
				$('#gstAmt').html(gstAmt.toFixed(2))
				$('#advAmt').html(advAmount)
				$('#discount_amount').html(discAmt.toFixed(2))
				$('#discountAmt').val(discAmt.toFixed(2))
				$('#netAmt').html(netAmount.toFixed(2))
				$('#totalAmt').html(finalAmount.toFixed(2))
				if(remainingAmt > finalAmount){
					$('#remainingAmt').html((remainingAmt - finalAmount).toFixed(2))
				} else {
					$('#remainingAmt').html(0.00)
				}
				if(regional_segment && regional_segment == 2) {
					$(".domestic").hide();
				}
			},
			error: function (errorResponse) {
				var result = $.parseJSON(errorResponse.responseText);
				$.each(result.msg, function( index, value ) {
					$("#"+index+"_msg").html(value);
					$("#"+index+"_msg").css("color","#ff0000");
					i++;
				});
			}
		});
	}

	function qtyRateChange(val, j) {
		$("[id='item_no']").each(function(k) {
			var i = $(this).val();
			var rate 		= parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
			var remain_qty 	= parseFloat($('#remain_qty_' + i).val() ? $('#remain_qty_' + i).val() : 0)
			var qty 		= parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
			var igst 		= parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
			var cgst 		= parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
			var sgst 		= parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)
			var disAmount 	= parseFloat($('#discount_amount').val() ? $('#discount_amount').val() : 0)

			if (rate !== '' && qty !== '') {
				/*console.log("rate"+rate);
				console.log("qty"+qty);*/
				var itemsLength = $('.item-body').find('tr').length
				var gross = rate * qty
				var gst = 0
				if (branch_gst_state_code == vendor_gst_state_code) {
					gst = gross * (cgst + sgst) / 100
				} else {
					gst = gross * igst / 100
				}
				var net = gst + gross
				var grossAmt = 0
				var gstAmt = 0
				var netAmt = 0
				
				$('#gross_' + i).val(gross.toFixed(2))
				$('#gst_' + i).val(gst.toFixed(2))
				$('#net_' + i).val(net.toFixed(2))
				$('#gross_' + i).html(gross.toFixed(2))
				$('#gst_' + i).html(gst.toFixed(2))
				$('#net_' + i).html(net.toFixed(2))
				for (let index = 0; index <= item_count; index++) {
					grossAmt = grossAmt + parseFloat($('#gross_' + index).val() ? $('#gross_' + index).val() : 0)
					gstAmt = gstAmt + parseFloat($('#gst_' + index).val() ? $('#gst_' + index).val() : 0)
					netAmt = netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
				}
	  			var discAmt = ((grossAmt + gstAmt) * calcPerc) / 100;
	  			if(isNaN(discAmt)) {
	  				discAmt = 0;
	  			}
	  			
	        	var netAmount 	= (grossAmt + gstAmt) - discAmt;
	        	if(POadvAmt > grossAmt){
	        		var advAmount = grossAmt;
	        	} else {
	        		var advAmount = POadvAmt;
	        	}
	        	var finalAmount	= netAmount-advAmount;
				$('#grossAmt').html(grossAmt.toFixed(2))
				$('#gstAmt').html(gstAmt.toFixed(2))
				$('#advAmt').html(advAmount)
				$('#discount_amount').html(discAmt.toFixed(2))
				$('#discountAmt').val(discAmt.toFixed(2))
				$('#netAmt').html(netAmount.toFixed(2))
				$('#totalAmt').html(finalAmount.toFixed(2))
				if(remainingAmt > finalAmount){
					$('#remainingAmt').html((remainingAmt - finalAmount).toFixed(2))
				} else {
					$('#remainingAmt').html(0.00)
				}

			} else {
				$('#rate_' + i).val(0)
				$('#gross_' + i).val(0)
				$('#gst_' + i).val(0)
				$('#net_' + i).val(0)
			}

			var error_flag = 0;
			if(qty > remain_qty) {
				$('#qty').html('Item quantity should not be greater than Item remaining quantity.');
				error_flag = 1;
			}

			if(qty === 0) {
				$('#qty').html('Item Quantity should not be zero.');
				error_flag = 1;
			}
			if(error_flag){
				return false;
			} else {
				$('#qty').html('');
			}
		});
	}

	@if(isset($GRN[0]['invoice_copy']) && !empty($GRN[0]['invoice_copy']))
		$('#invoice_copy').prop('required', false);
	@endif

	$('#discount').keyup(function(e) {
		var netAmt = 0
		var grossAmt =parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
		var gstAmt =parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
		var discount = parseFloat(($(this).val()) ? $(this).val() : 0)
		var itemsLength = $('.item-body').find('tr').length
		netAmt = (grossAmt+gstAmt)-discount;
		if(discount > grossAmt){
			MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
			$(this).val(
				function(index, value){
					return value.substr(0, value.length - 1);
			});
			netAmt = (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
		}
		$('#netAmt').html((netAmt).toFixed(2))
	})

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
</script>
@endpush