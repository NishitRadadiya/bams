<?php 
	$ext_url 	= array("png", "jpg", "gif");
?>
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
				<table class="table table-bordered">
				<thead>
					<th>No.</th>
					<th>Item/Service</th>
					<th>HSN/SAC Code</th>
					<th>QTY</th>
					<th>RATE</th>
					<th>UOM</th>
					<th>Gross Amt.</th>
					@if(isset($data->regional_segment) && $data->regional_segment != 2)
						@if($data->same_state_flag=='1')
							<th>SGST(%)</th>
							<th>CGST(%)</th>
						@else
							<th>IGST(%)</th>
						@endif
						<th>GST Amt.</th>
					@endif
					<th>Net Amt.</th>
				</thead>
				<tbody id="contacts_data">
					@isset($data->itemData)
						@foreach ($data->itemData as $RowID=>$item)
						<tr class="details">
							<td>{{$RowID+1}}</td>
							<td>{{$item->product_title}}<br><small>{{$item->description}}</small></td>
							<td class="text-center">{{$item->hsn_code}}</td>
							<td class="text-center">{{$item->qty}}</td>
							<td class="text-right">{{$item->rate}}</td>
							<td class="text-center">{{$item->uom_name}}</td>
							<td class="text-right">{{number_format((float)$item->gross_amount, 2, '.', '')}}</td>
							@if(isset($data->regional_segment) && $data->regional_segment != 2)
								@if($item->same_state_flag=='1')
									<td class="text-center">@if(!empty($item->sgst)) {{ $item->sgst }} @else {{ 'NA' }} @endif</td>
									<td class="text-center">@if(!empty($item->cgst)) {{ $item->cgst }} @else {{ 'NA' }} @endif</td>
								@else
									<td class="text-center">@if(!empty($item->igst)) {{ $item->igst }} @else {{ 'NA' }} @endif</td>
								@endif
								<td class="text-right">@if(!empty($item->gst_amount)) {{ number_format((float)$item->gst_amount, 2, '.', '') }} @else {{ 'NA' }} @endif</td>
							@endif
							<td class="text-right">{{number_format((float)$item->net_amount, 2, '.', '')}}</td>
						</tr>
						@endforeach
						@php
							$colspan = (isset($data->regional_segment) && $data->regional_segment == 2) ? 8 : (($item->same_state_flag=='1')?11:10);
						@endphp
						<tr class="details">
							<td colspan="{{$colspan-1}}" class="text-right"><b>Gross Amount</b></td>
							<td class="text-right">{{number_format((float)$data->gross_amount, 2, '.', '')}}</td>
						</tr>
						@if(isset($data->regional_segment) && $data->regional_segment != 2)
							<tr class="details">
								<td colspan="{{$colspan-1}}" class="text-right"><b>GST Amount </b></td>
								<td class="text-right">{{number_format((float)$data->gst_amount, 2, '.', '')}}</td>
							</tr>
						@endif
						<tr class="details">
							<td colspan="{{$colspan-1}}" class="text-right"><b>Discount Amount </b></td>
							<td class="text-right">{{number_format((float)$data->discount_amount, 2, '.', '')}}</td>
						</tr>
						<tr class="details">
							<td colspan="{{$colspan-1}}" class="text-right"><b>Total Amount </b></td>
							<td class="text-right">{{number_format((float)$data->net_amount, 2, '.', '')}}</td>
						</tr>
						@php
							$roundOff 	= 0; 
							$roundOff 	= ($data->net_amount-round($data->net_amount));
							$roundOff 	= ($roundOff > 0)?$roundOff:0;
							$net_amount = $data->net_amount;
						@endphp
						<tr class="details">
							<td colspan="{{$colspan-1}}" class="text-right"><b>Net Amount</b></td>
							<td class="text-right">{{number_format($net_amount, 2, '.', '')}}</td>
						</tr>
						<tr class="details">
							<td colspan="{{$colspan}}" class="text-left"><b>Amount Chargeable (In Words) :</b> {{getIndianCurrency($net_amount)}}</td>
						</tr>
					@endisset
				</tbody>
				</table>
			</fieldset>
		</div>
	</div>
</div>
<div class="modal-footer">
	<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
</div>