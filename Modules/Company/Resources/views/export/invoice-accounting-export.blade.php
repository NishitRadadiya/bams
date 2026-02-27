<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");

// dd($data);
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
	  	<th>Reference No.</th>
	  	<th>Invoice No.</th>
		<th>Vendor Name</th>
		<th>Date</th> 
		<th>Memo</th>
		<th>Approval status</th>
		<th>Next Approver</th>
		<th>Vendor Invoice Date</th>
		<th>Department</th>
		<th>Class</th>
		<th>Location</th>
		<th>Place of Supply</th>
		<th>Next approval role</th>
		<th>Category</th>
		<th>Account</th> 
		<th>Amount</th>
		<th>Memo</th>
		<th>Department</th>
		<th>Class</th>
		<th>Location</th>
		<th>INDIA TAX SECTION CODE</th>
		<th>INDIA TAX HSN OR SAC CODE</th>
		<th>INDIA TAX NATURE</th>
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
?>
    <tr>
		<td>{{$raw['invoice_reference_no']}}</td>
        <td>{{$raw['invoice_no']}}</td>
		<td>{{$raw['vendor_name']}}</td>
		<td>{{$raw['invoice_date']}}</td>
		<td></td>
		<td><?php echo $status; ?></td>
		<td></td>
        <td>{{$raw['invoice_date']}}</td>
        <td>{{$raw['net_suit_department']}}</td>
		<td>{{$raw['net_suit_class']}}</td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
		<td>{{$raw['net_amount']}}</td>
		<!-- <td>{{$raw['qty'] * $raw['rate']}}</td> -->
		<td></td>
		<td>{{$raw['net_suit_department']}}</td>
		<td>{{$raw['net_suit_class']}}</td>
		<td></td>
		<td></td>
		<td>{{$raw['hsn_code']}}</td>
		<td></td>
    </tr>
@endforeach
@endif
</table>