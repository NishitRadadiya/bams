<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
  		<th>Bill Date</th>
		<th>Bill Type</th>
		<th>Vendor Name</th>
		<th>Vendor Code</th>
		<th>Bill No</th>
		<th>Balance Amount</th>
		<th>MRF Name</th>
	</tr>
@if(isset($data) && !empty($data))
	@foreach($data as $raw)
    <tr>
    	<td align="center">{{date('Y-m-d',strtotime($raw['bill_date']))}}</td>
        <td align="center">{{$raw['bill_type']}}</td>
        <td align="center">{{$raw['vendor_name']}}</td>
        <td align="center">{{$raw['vendor_code']}}</td>
        <td align="center">{{$raw['bill_no']}}</td>
        <td align="center">{{$raw['balance_amount']}}</td>
        <td align="center">{{$raw['mrf_name']}}</td>
    </tr>
	@endforeach
@endif
</table>