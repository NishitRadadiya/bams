<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<title>PO Order</title>
		<style>
			.invoice-box table tr.vendor {
				border: 1px solid #ddd;
				text-align: left;
			}
			.amount {
				text-align: right;
			}
			.fullline table td {
				width: 100%;
				vertical-align: top;
			}

			.invoice-box {
/*				max-width: 1000px;*/
				margin: 0px;
				padding: 0px;
				border: 1px solid #eee;
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
				font-size: 11px;
				line-height: 15px;
				font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
				text-transform: capitalize;
				color: #555;
			}

			.invoice-box table {
				width: 100%;
				line-height: inherit;
				text-align: left;
			}

			.invoice-box table td {
				padding: 3px;
				vertical-align: top;
			}

			.invoice-box table tr td:nth-child(2) {
				text-align: right;
			}

			.invoice-box table tr.top table td {
				padding-bottom: 5px;
			}

			.invoice-box table tr.top table td.title {
				font-size: 45px;
				line-height: 45px;
				color: #333;
			}

			.invoice-box table tr.information table td {
				padding-bottom: 40px;
			}

			.invoice-box table tr.heading td {
				background: #eee;
				border: 1px solid #ddd;
				font-weight: bold;
				text-align: center;
			}

			.invoice-box table tr.details td {
				padding-bottom: 3px;
				border: 1px solid #ddd;
			}

			.invoice-box table tr.item td {
				border-bottom: 1px solid #eee;
			}

			.invoice-box table tr.item.last td {
				border-bottom: none;
			}

			.invoice-box table tr.total td:nth-child(2) {
				border-top: 2px solid #eee;

				font-weight: bold;
			}

			@media only screen and (max-width: auto) {
				.invoice-box table tr.top table td {
					width: 100%;
					display: block;
					text-align: center;
				}

				.invoice-box table tr.information table td {
					width: 100%;
					display: block;
					text-align: center;
				}
			}

			/** RTL **/
			.invoice-box.rtl {
				direction: rtl;
				font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;

			}

			.invoice-box.rtl table {
				text-align: right;
			}

			.invoice-box.rtl table tr td:nth-child(2) {
				text-align: left;
			}
			.text-right{
				text-align: right;
			}

		</style>
	</head>
	<body>
		<div class="invoice-box">
			<table cellpadding="0" cellspacing="0">
				<tr class="" style="height:auto">
					<td colspan="10">
						<table>
							<tr>
								<td class="text-left" >
									<b>{{$data["company_name"]}}</b><br />
									<p><strong>Billing Address:</strong> : {{nl2br($data["branch_address"])}},</p>
									@if(isset($data["branch_gst_no"])&&(!empty($data["branch_gst_no"]))) <p><b>GSTIN -</b>&emsp;{{$data["branch_gst_no"]}}@endif</p>
									@if(isset($data["branch_cin_no"])&&(!empty($data["branch_cin_no"]))) <b>CIN -</b>&emsp;{{$data["branch_cin_no"]}}@endif
									<p><strong>Shipping Address</strong>: {{nl2br($data["shipping_address"])}}</p>
								</td>
								<td class="title" width="200px">
									<img src="{{ NEPRA_LOGO }}" style="width: 50%; max-width: 90px"  />
								</td>
							</tr>
						</table>
					</td>
				</tr>
				<tr class="heading" style="margin-bottom: 15px;">
					<td colspan="10" style="text-align: center; font-size: 15px;background: none;border-width: 1px;">Purchase Order</td>
				</tr>
				<tr class="vendor">
					<td colspan="7" style="text-align: left;border: 1px solid #ddd;">
						<b><u>Vendor's Name and Address</u></b><br/>
						<strong> {{$data['name']}} </strong>
						<p>{{$data["vendor_branch_address"]}}</p>
						<p><b>Contact : </b>{{$data["mobile"]}}</p>
						<p><b>GST No  : </b>@if(isset($data["vendor_gst_no"]) && (!empty($data["vendor_gst_no"]))) {{$data["vendor_gst_no"]}} @else {{ "NA" }} @endif</p>
					</td>
					<td colspan="3" style="text-align: left">
						<p><b>P.O. Date &emsp;:&nbsp;</b><strong>{{ date('d-M-Y',strtotime($data['created_at']))}}</strong></p>
						<p><b>P.O. Number&emsp;:&nbsp;</b><strong>{{$data['po_number']}}</strong></p>
						<p><b>Payment Terms&emsp;:&nbsp;</b><strong>{!! (isset($data['payment_terms_name']) && !empty($data['payment_terms_name']))?$data['payment_terms_name']:"N/A" !!}</strong></p>
						<p><b>Expense Type&emsp;:&nbsp;</b><strong>{{(!empty($data['cost_type']) && $data['cost_type']==CAPEX_PARAMETER)?'CAPEX':'OPEX'}}</strong></p>
					</td>
				</tr>
			</table>	
			<table cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
				<tr  class="heading">
					<td>No.</td>
					<td>Description</td>
					<td>HSN/SAC Code</td>
					<td>QTY</td>
					<td>RATE</td>
					<td>UOM</td>
					<td>Gross Amt.</td>
					@if($data->same_state_flag)
					<td>SGST(%)</td>
					<td>SGST Amt.</td>
					<td>CGST(%)</td>
					<td>CGST Amt</td>
					@else
					<td>IGST(%)</td>
					<td>IGST Amt.</td>
					@endif
					<td>GST Amt.</td>
					<td>Net Amount</td>
				</tr>
				@if(isset($data['vendor_po_item']))
					@php
						$row=1;
					@endphp
					@php
						foreach($data['vendor_po_item'] as $item) {  @endphp
							<tr class="details">
								<td>{{$row}}</td>
								<td style="text-align:center;">{{$item->title}}<br/><small>{{$item->description}}</small></td>
								<td style="text-align: center">{{$item->hsn_code}}</td>
								<td style="text-align: right">{{$item->qty}}</td>
								<td style="text-align: right">{{$item->rate}}</td>
								<td>{{$item->uom_name}}</td>
								<td class="amount">{{number_format((float)$item->gross_amount, 2, '.', '')}}</td>
								@if($item->same_state_flag=='1')
								<td class="amount">{{$item->sgst}}</td>
								<td class="amount">{{number_format((float)$item->sgst_amount, 2, '.', '')}}</td>
								<td class="amount">{{$item->cgst}}</td>
								<td class="amount">{{number_format((float)$item->cgst_amount, 2, '.', '')}}</td>
								@else
								<td class="amount">{{$item->igst}}</td>
								<td class="amount">{{number_format((float)$item->igst_amount, 2, '.', '')}}</td>
								@endif
								<td class="amount">{{number_format((float)$item->gst_amount, 2, '.', '')}}</td>
								<td class="amount">{{number_format((float)$item->net_amount, 2, '.', '')}}</td>
							</tr>
					@php $row++;} @endphp
					@endphp								
				@endif
			</table>
			<table cellpadding="0" cellspacing="0">		
				<tr class="details">
					<td colspan="9" class="text-right"><b>Gross Amount </b></td>
					<td class="amount">{{number_format((float)$data->gross_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9" class="text-right"><b>GST Amount </b></td>
					<td class="amount">{{number_format((float)$data->gst_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9"  class="text-right"><b>Total Amount </b></td>
					<td class="amount">{{number_format((float)$data->net_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9"  class="text-right"><b>Advance  Amount </b></td>
					<td class="amount">{{number_format((float)$data->advance_amount, 2, '.', '')}}</td>
				</tr>
				<?php $total = ($data->net_amount - $data->advance_amount); ?>
				<tr class="details">
					<td colspan="9" class="text-right"><b>Net Amount</b></td>
					<td class="amount"><b> {{number_format($total,2)}}</b></td>
				</tr>
				<tr class="details">
					<td colspan="10" style="text-align:left"><b>Amount Chargable (In Words) : </b>{{getIndianCurrency($total)}}</td>
				</tr>
				<tr class="details">
					<td colspan="10" style="height: 100px;">
						<u><b>Terms & Condition</b></u>
						{!! $data->po_terms_condition !!}
					</td>
				</tr>
				@if(isset($user_type) && $user_type == COMPANY_USER_TYPE) 
					<tr class="details">
						<td colspan="10" style="padding: 0">
							<table width="100%" cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
								<tr>
									<td style="height: 100px;text-align: center;border-left: none;border-top:none;border-bottom: none;" colspan="2"><b>Prepared By&nbsp;</b><br/> {{ $data['create_by_name']}}</td>
									@if(!empty($data['checked_by_name']))
										<td style="border: 1px;height: 100px;text-align: center;border-top:none;border-bottom: none;" colspan="3"><b>Checked By&nbsp;</b><br/> {{$data['checked_by_name']}} </td>
									@endif
									@if(!empty($data['verify_by_name']))
										<td style="border:1px;height:100px;text-align:center;border-top:none;border-bottom:none;" colspan="3">
											<b>Verified By&nbsp;</b><br/>
											{{$data['verify_by_name']}} </td>
									@endif
									<td style="border: 1px;height: 100px;text-align:center;border-top:none;border-bottom:none;border-right:none;" colspan="3">
										<b>Approved By&nbsp;</b><br/>{{ $data['approve_by_name']}}
									</td>
								</tr>
							</table>
						</td>
					</tr>
				@endif
				<tr>
					<td colspan="7" style="font-size: 10px;">
						<b>Registerd Office:</b>
						{{$data['com_register_office']}}<br/>
					</td>
					<td colspan="3" class="text-right"><img src="{!! NRMPL_STAMP_SIGN !!}" alt="NRMPL STAMP" height="100" width="100" class="text-right"></td>
				</tr>
				<tr>
					<td colspan="10" style="border-top:none;text-align: center;font-size: 10px;">
						<p style=" text-transform: none;">This is a system generated document and does not require signature.</p>
					</td>
				</tr>
			</table>
		</div>
		@if(strtotime($data['created_at']) >= strtotime("2025-02-11 00:00:00"))
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_1')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_2')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_3')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_4')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_5')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_6')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_7')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_8')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_9')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_10')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_11')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_12')
		<div style="page-break-after: always" ></div>
		@include('company::pdf.append-po.page_13')
		@endif
	</body>
</html>
