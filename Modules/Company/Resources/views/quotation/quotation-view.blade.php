<?php 
	$ext_url 	= array("png", "jpg", "gif");
?>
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
						<!-- <tr>
							<th class="align-top">Shipping Address</th>
							<td class="align-top" id="shipping_address" colspan="3">{{$data->branch_address}}</td>
						</tr> -->
						</table>
					</fieldset>
				</div>
			</div>
			<div class="col-md-3">
				<div class="col-md-12">
					@if(isset($data->expiry_date) && (!empty($data->expiry_date)))
						<fieldset class="fieldset-border">
							<legend class="fieldset-legend bg-dark">Quotation Expiry</legend>
							<table class="table table-borderless">
								<?php 
									$expiry_date 	= (isset($data["expiry_date"])&& (!empty($data["expiry_date"]))?$data["expiry_date"]:'');
								?>
								<tr>
									<td>Expiry Date</td>
									<td>{{$expiry_date}}</td>
								</tr>
						</table>
					</fieldset>
					@endif
				</div>
			</div>
			@if(isset($data->quote_doc) && (!empty($data->quote_doc)))
			<div class="col-md-3">
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">Document</legend>
						<table class="table table-borderless">
						@foreach($data->quote_doc as $d_key=>$d_value)
							<?php 
							//dd($d_value['title']);
								$mime_type 	= (isset($d_value["mime_type"])&& (!empty($d_value["mime_type"]))?$d_value["mime_type"]:'');
								$icon_bank 	= (in_array($mime_type, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
							?>
							<tr>
								<td>Document</td>
								<td><a href='{{ $d_value["url"] }}' target="_blank"><i class="{{$icon_bank}}" aria-hidden='true'></i></a></td>
							</tr>
						@endforeach
						</table>
					</fieldset>
				</div>
			</div>
			@endif
		</div>
		<div class="row">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
					<input type="hidden" value="{{ $data['vendor_id'] }}" name="vendor_id" id="vendor_id" />
					<input type="hidden" value="{{ $data['company_branch_id'] }}" name="branch_id" id="branch_id" />
					<input type="hidden" value="{{ $data['vendor_branch_id'] }}" name="vendor_branch_id" id="vendor_branch_id" />
					<div class="table table-responsive">
					<table class="table table-bordered">
					<thead>
						<tr>
							<th>No.</th>
							<th>Item/Service</th>
							<th>HSN/SAC Code</th>
							<th>QTY</th>
							<th>RATE</th>
							<th>UOM</th>
							@if($data->same_state_flag=='1')
								<th>SGST(%)</th>
								<th>CGST(%)</th>
							@else
								<th>IGST(%)</th>
							@endif
							<th>Gross Amt.</th>
							<th>GST Amt.</th>
							<th>Net Amt.</th>
						</tr>
					</thead>
					<tbody id="contacts_data" class="item-body">
						@isset($data->itemData)
							@foreach ($data->itemData as $RowID=>$item)
							<tr class="details_{{$RowID}}" >
								<td>{{$RowID+1}}</td>
								<td>{{$item->product_title}}<br/><small>{{$item->description}}</small></td>
								<td class="text-center">{{$item->hsn_code}}</td>
								<td class="text-center"><label id="qty_{{$RowID}}">{{$item->qty}}</label></td>
								<td class="text-right"><label id="rate_{{$RowID}}">{{$item->rate}}</label></td>
								<td>{{ $item->uom_name }}</td>

								@if($item->same_state_flag=='1')
									<td class="text-center"><label id="sgst_{{$RowID}}">@if(!empty($item->sgst)) {{ $item->sgst }} @else {{ 'NA' }} @endif</label></td>
									<td class="text-center"><label id="cgst_{{$RowID}}">@if(!empty($item->cgst)) {{ $item->cgst }} @else {{ 'NA' }} @endif</label></td>
								@else
									<td class="text-center"><label id="igst_{{$RowID}}">@if(!empty($item->igst)) {{ $item->igst }} @else {{ 'NA' }} @endif</label></td>
								@endif
								<td class="text-right"><label id="gross_{{$RowID}}">{{ $item->gst_amount }} </label></td>
								<td class="text-right"><label id="gst_{{$RowID}}">{{number_format((float)$item->gst_amount, 2, '.', '')}}</label></td>
								<td class="text-right"><label id="net_{{$RowID}}">{{number_format((float)$item->net_amount, 2, '.', '')}}</label></td>
							</tr>
							@endforeach
							@php
								if($user_type == COMPANY_USER_TYPE && $item->item_flag){
									$colspan = ($item->same_state_flag=='1')?10:9;
								} else {
									$colspan = ($item->same_state_flag=='1')?10:9;
								}
							@endphp
							<tr class="details">
								<td colspan="{{$colspan}}" class="text-right"><b>Gross Amount</b></td>
								<td class="text-right"><label id="grossAmt">{{number_format((float)$data->gross_amount, 2, '.', '')}}</label></td>
							</tr>
							<tr class="details">
								<td colspan="{{$colspan}}" class="text-right"><b>GST Amount </b></td>
								<td class="text-right"><label id="gstAmt">{{number_format((float)$data->gst_amount, 2, '.', '')}}</label></td>
							</tr>
							<tr class="details">
								<td colspan="{{$colspan}}" class="text-right"><b>Total Amount </b></td>
								<td class="text-right"><label id="netAmt">{{number_format((float)$data->net_amount, 2, '.', '')}}</label></td>
							</tr>
							@php
								$roundOff 	= 0; 
								$roundOff 	= ($data->net_amount-round($data->net_amount));
								$roundOff 	= ($roundOff > 0)?$roundOff:0;
								$net_amount = $data->net_amount;
							@endphp
							<tr class="details">
								<td colspan="{{$colspan}}" class="text-right"><b>Net Amount</b></td>
								<td class="text-right"><label id="totalAmt"> {{number_format($net_amount, 2, '.', '')}}</label></td>
							</tr>
							<!-- <tr class="details">
								<td colspan="{{$colspan}}" class="text-right"><b>Round Of Amount</b></td>
								<td class="text-right">{{number_format((float)$roundOff, 2, '.', '')}}</td>
							</tr> -->
							<tr class="details">
								<td colspan="{{$colspan}}" class="text-left"><b>Amount Chargeable (In Words) :</b> {{getIndianCurrency($net_amount)}}</td>
							</tr>
						@endisset
					</tbody>
					</table>
				</div>
				</fieldset>
			</div>
		</div>
		@if(!empty($data->terms_condition))
		<div class="row">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">Terms and Condition</legend>
				<div class="row">
					<div class="col-md-12">
						{!! $data->terms_condition !!}
					</div>
				</div>
			</fieldset>
		</div>
		@endif
	</div>
	<div class="modal-footer">
		<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
	</div>
</form>
<script>
	function calculatePOAmt(){
		$("[id^='qty_']").each(function() {
			var id = $(this).attr('id');
			//console.log(id);
			id = id.replace("qty_",'');
			console.log("id"+id)
			var qty = $('#qty_'+id).val();
			qtyRateChange(qty,id);
		});
	}

	function checkItem(_this,key)
	{
		var item 		= $(_this).attr('item_id');
		var checked 	= $(_this).prop('checked');
		var count  		= $(":checkbox:checked").length;

		if(checked) {
			var qty = $('#qty_'+key).val();
			console.log("count"+count);
			qtyRateChange(qty,key,count);
		} else {
			console.log("count"+count);
			qtyRateChange(qty,key,count);
		}
	}
	calculatePOAmt();
	function qtyRateChange(val, i,count=0) {
		
		var rate 	= parseFloat($('#rate_' + i).text() ? $('#rate_' + i).text() : 0)
		var qty 	= parseFloat($('#qty_' + i).text() ? $('#qty_' + i).text() : 0)
		var igst 	= $.isNumeric($('#igst_' + i).text()) ? parseFloat($('#igst_' + i).text()) : 0
		var cgst 	= $.isNumeric($('#cgst_' + i).text()) ? parseFloat($('#cgst_' + i).text()) : 0
		var sgst 	= $.isNumeric($('#sgst_' + i).text()) ? parseFloat($('#sgst_' + i).text()) : 0
		
		var adv_type = $('#adv_type').val()
		var itemsLength;
		// console.log("rate"+rate);
		// console.log("qty"+qty);
		if(count == 0){
			itemsLength = $('.item-body').find('tr').length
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
			var net = gst + gross
			var grossAmt = 0
			var gstAmt = 0
			var netAmt = 0
			var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			console.log('discountAmt'+discountAmt)
			console.log('advance'+advance)
			$('#gross_' + i).text(gross.toFixed(2))
			$('#gst_' + i).text(gst.toFixed(2))
			$('#net_' + i).text(net.toFixed(2))
			for (let index = 0; index < itemsLength; index++) {
				grossAmt = grossAmt + parseFloat($('#gross_' + index).text() ? $('#gross_' + index).text() : 0)
				gstAmt = gstAmt + parseFloat($('#gst_' + index).text() ? $('#gst_' + index).text() : 0)
				netAmt = netAmt + parseFloat($('#net_' + index).text() ? $('#net_' + index).text() : 0)
			}
			$('#grossAmt').html(grossAmt.toFixed(2))
			$('#gstAmt').html(gstAmt.toFixed(2))
			$('#netAmt').html((netAmt - discountAmt).toFixed(2))
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))

		}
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
					$('#blank_td').attr('colspan','2');
				@else
					$('#blank_td').removeAttr('colspan','4');
					$('#blank_td').attr('colspan','1');
				@endif
			} else {
				$('.adv_detail_view').hide();
				$('#adv_type').hide();
				$('#adv_amt').hide();
				@if($data["same_state_flag"])
					$('#blank_td').removeAttr('colspan','2');
					$('#blank_td').attr('colspan','5');
				@else
					$('#blank_td').removeAttr('colspan','1');
					$('#blank_td').attr('colspan','4');
				@endif
				
				$('#adv_type').prop('required', false);
				$('#adv_amt').prop('required', false);
				$('#adv_amt').val('');
			}
		});
		$('input[name="is_advance"]').trigger('change');

		$('#discount').keyup(function(e) {
			var netAmt = 0
			var grossAmt =parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt =parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount = parseFloat(($(this).val()) ? $(this).val() : 0)
			var adv_type = $('#adv_type').val();
			var adv_amt;
			var netAdvAmt=0;
			var itemsLength = $('.item-body').find('tr').length
			netAmt = (grossAmt+gstAmt)-discount;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			netAdvAmt = netAmt - adv_amt;
			if(discount > grossAmt){
				MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
				$(this).val(
					function(index, value){
						return value.substr(0, value.length - 1);
				});
				netAmt		= (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
				netAdvAmt 	= netAmt - adv_amt
			}
			$('#advAmt').html(adv_amt);
			$('#netAmt').html((netAmt).toFixed(2))
			$('#totalAmt').html((netAdvAmt).toFixed(2))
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
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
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
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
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
			
		});

		
	});
</script>