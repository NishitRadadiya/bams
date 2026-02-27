<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Quotation</title>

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
				max-width: 1000px;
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
				padding: 5px;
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

			@media only screen and (max-width: 600px) {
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

	<body >
		<div class="invoice-box">
			<table cellpadding="0" cellspacing="0">
				<tr class="top" style="height:100px">
					<td colspan="10">
						<table>
							<tr>
								<td class="title" width="450px">
								</td>
								<td>
									<td class="text-left">
										<b>{{$data->vendor_name}}</b><br />
										{{$data->vendor_address}},<br />
										{{$data->vendor_mobile}},
										<br/>
										@if(!empty($data->vendor_gst_no))<b>GSTIN -</b> {{$data->vendor_gst_no}} @endif
										@if(!empty($data->vendor_cin_no))<b>CIN -</b> {{$data->vendor_cin_no}} @endif
									</td>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr class="heading" style="margin-bottom: 15px;">
					<td colspan="10" style="text-align: center; font-size: 15px;background: none;border-width: 1px;">Quotation</td>
				</tr>
				<tr class="vendor">
					<td colspan="9" style="text-align: left;border: 1px solid #ddd;">
						<b><u>Company Name and Address</u></b><br/>
						<strong>{{$data->company_name}}</strong>
						<!-- <p>{{$data->branch_address}},</p>
						<p>{{$data->branch_city_name}}-{{$data->branch_zipcode}},{{$data->branch_state_name}}, {{$data->branch_country_name}}</p> -->
						<p><strong>Billing Address - </strong>{{$data->branch_address}}</p>
						<p><strong>Shipping Address - </strong>{{$data->shipping_address}},</p>
						<p><b>GST No  :</b>{{$data->branch_gst_no}} {{$data->branch_cin_no}}</p>
					</td>
					<td colspan="1" style="text-align: left">
						<p><b>Quotation Date &emsp; : &nbsp;</b>{{ date('d-M-Y',strtotime($data->created_at))}}</p>
						<p><b>Quotation No &emsp;: &nbsp; </b>{{$data->quotation_no}}</p>
					</td>
				</tr>

				<tr style="width: 100%">
					<td colspan="10" style="padding: 0">
						<table cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
							<tr  class="heading">
								<td>No.</td>
								<td>Item Description</td>
								<td>HSN/SAC Code</td>
								<td>QTY</td>
								<td>RATE</td>
								<td>UOM</td>
								<td>Gross Amt.</td>
								@if($data->same_state_flag=='1')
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
							@isset($data->itemData)
								@php
									$row=1;
								@endphp
								@foreach ($data->itemData as $item)
								<tr class="details">
									<td>{{$row}}</td>
									<td style="text-align: center">{{$item->product_title}}<br/><small>{{$item->description}}</small></td>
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
								@php
									$row++;
								@endphp
								@endforeach

							@endisset
						</table>
					</td>
				</tr>
				<tr class="details">
					<td colspan="9" class="text-right"><b>Gross Amount </b></td>
					<td class="amount">{{number_format((float)$data->gross_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9" class="text-right"><b>GST Amount </b></td>
					<td class="amount">{{number_format((float)$data->gst_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9"  class="text-right"><b>Discount Amount </b></td>
					<td class="amount">{{number_format((float)$data->discount_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9"  class="text-right"><b>Total Amount </b></td>
					<td class="amount">{{number_format((float)$data->net_amount, 2, '.', '')}}</td>
				</tr>

				<tr class="details">
					<td colspan="9" class="text-right"><b>Net Amount</b></td>
					<td class="amount"><b> {{number_format(round($data->net_amount),2)}}</b></td>
				</tr>
				<tr class="details">
					<td colspan="10" style="text-align:left"><b>Amount Chargable (In Words) :</b> {{getIndianCurrency(round($data->net_amount))}}</td>
				</tr>
				<tr class="details" style="border-bottom: none;">
					<td colspan="10" style="height: 100px;border-bottom: none;">
						<u><b>Terms & Condition</b></u>
						{!! $data['terms_condition'] !!}

					</td>
				</tr>
				<!-- <tr class="details" style="border-bottom: none;">
					<td colspan="10" style="padding: 0">
						<table width="" cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
							<tr>
								<td style="height: 100px;border-left: none;border-top:none;border-bottom: none;border-right: none;" colspan="4"> <b>{{$data->vendor_name}}</b></td>
							</tr>
						</table>
					</td>
				</tr> -->
			</table>
		</div>
	</body>
</html>
