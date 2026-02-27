<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");

// dd($data);
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
	  	<th>Invoice Number</th>
		<th>Vendor/Party Invoice No</th>
		<th>Vendor Invoice Date</th>
		<th>Po Number</th> 
		<th>Vendor Code</th>
		<th>Vendor Name</th> 
		<th>Vendor Category</th> 
		<th>Gross Amount</th>
		<th>GST Amount</th>
		<th>Net Amount</th>
		<th>Remaining Amount</th>
		<th>Payment Due Date</th>
		<th>Payment Status</th>
		<th>Invoice Status</th>
		<th>Approved By Name</th>
		<th>Approved At</th>
		<th>Next Action By</th>
		<th>Bill To</th>
		<th>Ship To</th>
		<th>Department</th>
		<th>Class</th>
		<th>Accounting Status</th>
		<th>Accounting Done By</th>
		<th>Accounting Date Time</th>
		<th>Created At</th>
	</tr>
	@if(isset($data) && !empty($data))
@foreach($data as $raw)
<?php $status_name = $raw['status_name'];
	if($status_name == 0)
	{
		$status = "Pending";
	}
	if($status_name == 1)
	{
		$status = "Approve";
	}
	if($status_name == 2)
	{
		$status = "Reject";
	}
	if($status_name == 3)
	{
		$status = "Close";
	}
	if($status_name == 4)
	{
		$status = "Check";
	}
	if($status_name == 5)
	{
		$status = "Verify";
	}
	if($raw['accounting_status'] == 0)
	{
		$accounting_status = "Pending";
	} else if($raw['accounting_status'] == 1){
		$accounting_status = "In Progress";
	} else if($raw['accounting_status'] == 2){
		$accounting_status = "Done";
	} else {
		$accounting_status = "";
	}
	if($raw['payment_status'] == 0)
	{
		$payment_status = "Pending";
	} else if($raw['payment_status'] == 1){
		$payment_status = "Partial";
	} else if($raw['payment_status'] == 2){
		$payment_status = "Done";
	} else {
		$payment_status = "";
	}
?>
    <tr>
		<td>{{$raw['invoice_reference_no']}}</td>
        <td>{{$raw['invoice_no']}}</td>
        <td>{{$raw['invoice_date']}}</td>
        <td>{{$raw['po_number']}}</td>
        <td>{{$raw['vendor_code']}}</td>
		<td>{{$raw['vendor_name']}}</td>
		<td>{{$raw['ons_category_name']}}</td>
		<td>{{$raw['invoice_gross_amount']}}</td>
		<td>{{$raw['invoice_gst_amount']}}</td>
		<td>{{($raw['invoice_net_amount'])}}</td>
		<td>{{($raw['invoice_net_amount'] - $raw['total_paid_amt'])}}</td>
		<td>{{$raw['payment_date']}}</td>
		<td>{{$payment_status}}</td>
		<td><?php echo $status; ?></td>
		<td>{{$raw['approved_by_name']}}</td>
		<td>{{$raw['approve_at']}}</td>
		<td>{{$raw['next_approver']}}</td>
		<td>{{$raw['branch_name']}}</td>
		<td>{{$raw['location']}}</td>
		<td>{{$raw['class_name']}}</td>
		<td>{{$raw['department_name']}}</td>
		<td>{{$accounting_status}}</td>
		<td>{{$raw['accounting_by_name']}}</td>
		<td>{{$raw['accounting_at']}}</td>
		<td>{{$raw['created_at']}}</td>
    </tr>
@endforeach
@endif
</table>