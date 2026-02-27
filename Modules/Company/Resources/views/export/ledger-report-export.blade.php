<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");

// dd($data);
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
		<th>Vendor Name</th> 
		<th>Location: Name</th>
		<th>Transaction Type</th>
		<th>Customer Category: Name</th>
		<th>Date</th>
	  	<th>Document Number</th>
		<th>P.O. No.</th> 
		<th>Amount (Gross) </th>
		<th>Open Balance</th>
		<th>Terms: Days Till Net Due</th>
		<th>Due Date</th>
		<th>REMARKS</th>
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

	$payment_date = strtotime($raw['payment_date']);
	$today = strtotime(date('Y-m-d'));
	if($payment_date >= $today){
	    $due = "Due";
	} else {
		$due = "Overdue";
	}
	$accounting_date = '';
	if(!empty($raw['accounting_at']) && $raw['accounting_at'] != NULL){
		$accounting_date = date('Y-m-d', strtotime($raw['accounting_at']));
	}
?>
    <tr>
		<td>{{$raw['ons_code'].'-'.$raw['vendor_name']}}</td>
		<td>{{$raw['location']}}</td>
		<td>Invoice</td>
		<td>{{$raw['ons_category_name']}}</td>
		<td>{{$accounting_date}}</td>
        <td>{{$raw['invoice_no']}}</td>
        <td>{{$raw['po_number']}}</td>
		<td>{{$raw['invoice_gross_amount']}}</td>
		<td>{{ number_format($raw['remaining_amt'],2)}}</td>
		<td>{{$raw['payment_term_name']}}</td>
		<td>{{$raw['payment_date']}}</td>
		<td><?php echo $due; ?></td>
    </tr>
@endforeach
@endif
</table>