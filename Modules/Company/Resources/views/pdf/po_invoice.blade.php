<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Invoice</title>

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
		<?php //dd($data); ?>
		<div class="invoice-box">
			<table cellpadding="0" cellspacing="0">
				<tr class="top" style="height:100px">
					<td colspan="10">
						<table>
							<tr>
								<td class="title" width="460px">
									<!-- <img src="{{ NEPRA_LOGO }}" style="width: 50%; max-width: 90px" /> -->
								</td>

								<td>
									<td class="text-left">
										<b>{{$data->company_name}}</b><br />
										{{$data->branch_address}},<br />
										{{-- Near B.D Rao Hall,<br /> --}}
										{{$data->branch_city_name}}-{{$data->branch_zipcode}},{{$data->branch_state_name}}, {{$data->branch_country_name}}<br/>
										<b>GSTIN/UIN -</b> &emsp;{{$data->branch_gst_no}} {{$data->branch_cin_no}}
									</td>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr class="heading" style="margin-bottom: 15px;">
					<td colspan="10" style="text-align: center; font-size: 15px;background: none;border-width: 1px;">Invoice</td>
				</tr>
				<tr class="vendor">
					<td colspan="9" style="text-align: left;border: 1px solid #ddd;">
						<b><u>Vendor's Name and Address</u></b><br/>
						<strong>{{$data->vendor_name}}</strong>
						<p><b>Billing Address - </b>{{$data->vendor_branch_address}}</p>
						<p><b>Shipping Address - </b>{{$data->shipping_address}}</p>
						<p><b>Contact :</b> {{$data->vendor_mobile}}</p>
						<p><b>GST No  :</b>{{$data->vendor_gst_no}}</p>
					</td>
					<td colspan="1" style="text-align: left">
						<p><b>Invoice Date &emsp; : &nbsp;</b>{{ date('d-M-Y',strtotime($data->invoice_date))}}</p>
						<p><b>Invoice No.&emsp;: &nbsp;</b> {{$data->invoice_reference_no}}</p>
						<p><b>Vendor/Party Invoice No.&emsp;: &nbsp;</b> {{$data->invoice_no}}</p>
					</td>
				</tr>
				<tr style="width: 100%">
					<td colspan="10" style="padding: 0">
						<table cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
							<tr class="heading">
								<td>No.</td>
								<td style="text-align: center">Description</td>
								<td style="text-align: center">HSN/SAC Code</td>
								<td style="text-align: right">QTY</td>
								<td style="text-align: right">RATE</td>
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
							@if(!empty($data->InvoiceItem))
								@php
									$row=1;
								@endphp
								@foreach ($data->InvoiceItem as $item)
								<tr class="details">
									<td>{{$row}}</td>
									<td style="text-align: center">{{$item->title}}<br/><small>{{$item->description}}</small></td>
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
					<td colspan="10">&nbsp;</td>
				</tr>
				<tr class="details">
					<td colspan="9" class="text-right"><b>Gross Amount </b></td>
					<td class="amount">{{number_format((float)$data->invoice_gross_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9" class="text-right"><b>GST Amount </b></td>
					<td class="amount">{{number_format((float)$data->invoice_gst_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9"  class="text-right"><b>Total Amount</b></td>
					<td class="amount">{{number_format((float)$data->invoice_net_amount, 2, '.', '')}}</td>
				</tr>
				<tr class="details">
					<td colspan="9"  class="text-right"><b>Advance Amount </b></td>
					<td class="amount">{{number_format((float)$data->invoice_advance_amount, 2, '.', '')}}</td>
				</tr>
				

				<tr class="details">
					<td colspan="9" class="text-right"><b>Net Amount</b></td>
					<td class="amount"><b> {{number_format($data->total_amount,2)}}</b></td>
				</tr>
				<tr class="details">
					<td colspan="10" style="text-align:left"><b>Amount Chargable (In Words) : </b>{{getIndianCurrency($data->total_amount)}}</td>
				</tr>
				<tr class="details">
					<td colspan="10">&nbsp;</td>
				</tr>
				<tr class="details">
					<td colspan="10">&nbsp;</td>
				</tr>
				<tr class="details" style="border-bottom: none;">
					<td colspan="10" style="height: 100px;border-bottom: none;"><u><b>Terms & Condition</b></u></td>

				</tr>
				<tr class="details" style="border-bottom: none;">

					<td colspan="9" style="padding: 0">
						<table width="75%" cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
							<tr>
								<td style="height: 100px;text-align: center;border-left: none;border-top:none;border-bottom: none;" colspan="2"><b>Prepared By&nbsp;</b><br/> {{ $data['create_by_name']}}</td>
								@if(!empty($data['checked_by_name']))
									<td style="border: 1px;height: 100px;text-align: center;border-top:none;border-bottom: none;" colspan="3"><b>Checked By&nbsp;</b><br/> {{$data['checked_by_name']}} </td>
								@endif
								@if(!empty($data['verify_by_name']))
									<td style="border: 1px;height: 100px;text-align: center;border-top:none;border-bottom: none;" colspan="3">
										<b>Verified By&nbsp;</b><br/>
										{{$data['verify_by_name']}} </td>
								@endif
								<td style="border: 1px;height: 100px;text-align: center;border-top:none;border-bottom: none;border-right: none;" colspan="3">
									<b>Approved By&nbsp;</b><br/>{{ $data['approve_by_name']}}
								</td>
							</tr>
						</table>
					</td>
					<td style="padding: 0">
						<table width="25%" cellpadding="0" cellspacing="0" style="padding: 0;margin: 0">
							<tr>
								<td style="height: 100px;border-left: none;border-top:none;border-bottom: none;border-right: none;" colspan="4"> <b>For Nepra Resource Management Pvt. Ltd</b></td>
							</tr>
						</table>
					</td>
					
					{{-- <td style="border: none;height: 100px;border-top: none;border-bottom: none">&nbsp;</td> --}}
					
				</tr>
				<tr class="details" style="border-top: none;">
					<td colspan="10" style="border-top:none">&nbsp;</td>
				</tr>
				<tr class="details">
					<td colspan="10" style="border-top:none;text-align: center;font-size: 10px;">
						<b>Registerd Office:</b>
						{{$data['com_register_office']}}<br/>
						GSTIN/UIN - {{ $data['com_register_gst_no'] }}
					</td>
				</tr>
			</table>
		</div>
	</body>
</html>
