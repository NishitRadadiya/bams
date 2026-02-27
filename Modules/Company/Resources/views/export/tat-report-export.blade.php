<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");


?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
		<th>Invoice No</th>
		<th>Vendor Name</th>
		<th>Invoice Date</th>
		<th>INVOICE AMOUNT.</th>
		<th>Paid Amount</th>
		<th>Approve Date</th>
		<th>Approve By</th>
		<th>Accounting Date</th>
		<th>Accounting By</th>
		<th>PO Approve Vs Invoice Created</th>
		<th>Invoice Created Vs Approval Date</th>
		<th>Invoice Approval Vs Accounting Date</th>
		<th>Account Approval Date Vs Payment</th>
		<th>Invoice Created Vs Payment</th>
		<th>Invoice Date Vs Payment</th>
		<th>Vendor Payment Terms days Vs Payment</th>
		<th>Payment Date</th>
		<th>Payment Terms</th>
		<th>Payment By</th>
		<th>Payment Status</th>
	</tr>
	@if(isset($data) && !empty($data))
@foreach($data as $raw)
<?php 
	$payment_status = $raw['payment_status'];
	if($payment_status == 1)
	{
		$status = "Partial Paid";
	}
	if($payment_status == 2)
	{
		$status = "Done";
	}
?>
    <tr>
        <td align="center">{{$raw['invoice_reference_no']}}</td>
        <td align="center">{{$raw['vendor_name']}}</td>
        <td align="center">{{$raw['invoice_date']}}</td>
        <td align="center">{{$raw['net_amount']}}</td>
		<td align="center">{{$raw['total_paid_amt']}}</td>
        <td align="center">{{$raw['approve_at']}}</td>
        <td align="center">{{$raw['approved_by_name']}}</td>
        <td align="center">{{$raw['accounting_at']}}</td>
        <td align="center">{{$raw['accounting_by_name']}}</td>
        <td align="center">{{$raw['po_to_invoice_days']}}</td>
        <td align="center">{{$raw['invoice_to_approve_days']}}</td>
        <td align="center">{{$raw['invoice_to_accounting_days']}}</td>
        <td align="center">{{$raw['invoice_to_payment_days']}}</td>
        <td align="center">{{$raw['accounting_approve_to_payment_days']}}</td>
        <td align="center">{{$raw['invoice_create_to_payment_days']}}</td>
        <td align="center">{{$raw['payment_terms_days_to_payment_days']}}</td>
    	<td align="center">{{$raw['invoice_payment_date']}}</td>
        <td align="center">{{$raw['payment_terms_name']}}</td>
        <td align="center">{{$raw['payment_by_name']}}</td>
        <td align="center">{{$status}}</td>
    </tr>
@endforeach
@endif
</table>