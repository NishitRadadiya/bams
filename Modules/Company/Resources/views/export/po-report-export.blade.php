<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");
?>
 <br>
<table style="width:100%" border='1'>
	<tr>
		<th>Vendor Code</th>
		<th>Vendor Name</th>
		<th>No of Purchase Order</th>
		<th>Gross Amt.</th>
	</tr>
@if(isset($data) && !empty($data))
	@foreach($data as $raw)
	<tr>
		<td align="center">{{$raw['vendor_code']}}</td>
		<td align="center">{{$raw['vendor_name']}}</td>
		<td align="center">{{$raw['no_of_po']}}</td>
		<td align="left">{{$raw['gross_amount']}}</td>
	</tr>
	@endforeach
@endif
</table>