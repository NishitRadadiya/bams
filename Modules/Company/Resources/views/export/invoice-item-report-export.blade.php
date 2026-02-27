<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");
?>
 <br>
 <table style="width:100%" border='1'>
	<tr>
		<th>Vendor Name</th>	
		<th>Vendor Address</th>
		<th>Item</th>
		<th>Description</th>
		<th>HSN Code</th>
		<th>UOM</th>
		<th>QTY</th>
		<th>Rate</th>
		<th>Invoice Number</th>
		<th>Invoice Date</th>
		<th>CGST</th>
		<th>CGST Amount</th>
		<th>IGST</th>
		<th>IGST Amount</th>	
		<th>SGST</th>
		<th>SGST Amount</th>
		<th>Gross Amount</th>	
		<th>GST Amount</th>
		<th>NET Amount</th>
		<th>Cost Type</th>
		<th>Status</th>
	</tr>
@if(isset($data) && !empty($data))
	@foreach($data as $raw)
	<tr>
		<td align="center">{{$raw['Vendor_Name']}}</td>
		<td align="center">{{$raw['vendor_address']}}</td>
		<td align="center">{{$raw['title']}}</td>
		<td align="center">{{$raw['description']}}</td>
		<td align="center">{{$raw['hsn_code']}}</td>
		<td align="center">{{$raw['uom']}}</td>
		<td align="center">{{$raw['qty']}}</td>
		<td align="center">{{$raw['rate']}}</td>
		<td align="center">{{$raw['Invoice_Number']}}</td>
		<td align="center">{{$raw['Invoice_Date']}}</td>
		<td align="center">{{$raw['cgst']}}</td>
		<td align="center">{{$raw['cgst_amount']}}</td>
		<td align="center">{{$raw['igst']}}</td>
		<td align="center">{{$raw['igst_amount']}}</td>
		<td align="center">{{$raw['sgst']}}</td>
		<td align="center">{{$raw['sgst_amount']}}</td>
		<td align="center">{{$raw['gross_amount']}}</td>
		<td align="center">{{$raw['gst_amount']}}</td>
		<td align="center">{{$raw['net_amount']}}</td>
		<td align="center">{{$raw['para_value']}}</td>
		<td align="center">{{$raw['Status']}}</td>
	</tr>
	@endforeach
@endif
</table>