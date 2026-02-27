<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
		<th>Inv. Ref. No.</th>
		<th>Inv. No.</th>
		<th>Inv. Date</th>
		<th>Expense Type</th>
		<th>Vendor Code</th>
		<th>Vendor Name</th>
		<th>Location</th>
		<th>Department</th>
		<th>Gross Amt.</th>
		<th>GST Amt.</th>
		<th>Net Amt.</th>
		<th>Audited By</th>
		<th>Verified By</th>
		<th>Approved By</th>
		<th>Accounting By</th>
		<th>Accounting At</th>
	</tr>
@if(isset($data) && !empty($data))
	@foreach($data as $raw)
    <tr>
        <td align="center">{{$raw['invoice_reference_no']}}</td>
        <td align="center">{{$raw['invoice_no']}}</td>
        <td align="center">{{$raw['invoice_date']}}</td>
        <td align="center">{{$raw['expense_type']}}</td>
        <td align="center">{{$raw['vendor_code']}}</td>
		<td align="center">{{$raw['vendor_name']}}</td>
        <td align="center">{{$raw['location']}}</td>
        <td align="center">{{$raw['department_name']}}</td>
        <td align="center">{{$raw['gross_amount']}}</td>
        <td align="center">{{$raw['gst_amount']}}</td>
        <td align="center">{{$raw['net_amount']}}</td>
        <td align="center">{{$raw['audited_by_name']}}</td>
        <td align="center">{{$raw['verified_by_name']}}</td>
        <td align="center">{{$raw['approved_by_name']}}</td>
        <td align="center">{{$raw['accounting_by_name']}}</td>
        <td align="center">{{$raw['accounting_at']}}</td>
    </tr>
	@endforeach
@endif
</table>