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
		<th>Expense Type</th> 
		<th>Gross Amount</th>
		<th>Gst Amount</th>
		<th>Discount Amount</th>
		<th>Net Amount</th>
		<th>Status</th>
		<th>Approved By Name</th>
		<th>Approved At</th>
		<th>Location</th>
		<th>Department</th>
		<th>Class</th>
		<th>Accounting Status</th>
		<th>Accounting Done By</th>
		<th>Accounting Date Time</th>
		<th>Payment Status</th>
		<th>Created By</th>
		<th>Created At</th>
		<th>Checked By</th>
		<th>Checked At</th>
		<th>Verify By</th>
		<th>Verify At</th>
		<th>Ho Approve By</th>
		<th>Ho Approve At</th>
		<th>Audited By</th>
		<th>Audited At</th>
		<th>Branch Name</th>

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

	$cost_type = 	$raw['cost_type'];

	if($cost_type == CAPEX_PARAMETER){
		$cost_type_name = "CAPEX";
	}
	if($cost_type == OPEX_PARAMETER){
		$cost_type_name = "OPEX";
	}
?>
    <tr>
		<td>{{$raw['invoice_reference_no']}}</td>
        <td>{{$raw['invoice_no']}}</td>
        <td>{{$raw['invoice_date']}}</td>
        <td>{{$raw['po_number']}}</td>
        <td>{{$raw['vendor_code']}}</td>
		<td>{{$raw['vendor_name']}}</td>
		<td>{{$raw['status_of_accounting']}}</td>
		<td><?php echo $cost_type_name; ?></td>
		<td>{{$raw['invoice_gross_amount']}}</td>
		<td>{{$raw['invoice_gst_amount']}}</td>
		<td>{{$raw['invoice_discount_amount']}}</td>
		<td>{{$raw['invoice_net_amount']}}</td>
		<td><?php echo $status; ?></td>
		<td>{{$raw['approved_by_name']}}</td>
		<td>{{$raw['approve_at']}}</td>
		<td>{{$raw['shipping_branch_name']}}</td>
		<td>{{$raw['net_suit_department']}}</td>
		<td>{{$raw['net_suit_class']}}</td>
		<td>{{$raw['status_of_accounting']}}</td>
		<td>{{$raw['accounting_by_name']}}</td>
		<td>{{$raw['accounting_at']}}</td>
		<td>{{$raw['payment_status_name']}}</td>
		<td>{{$raw['create_by_name']}}</td>
		<td>{{$raw['created_at']}}</td>
		<td>{{$raw['checked_by_name']}}</td>
		<td>{{$raw['checked_at']}}</td>
		<td>{{$raw['verified_by_name']}}</td>
		<td>{{$raw['verify_at']}}</td>
		<td>{{$raw['ho_approver_name']}}</td>
		<td>{{$raw['ho_approve_at']}}</td>
		<td>{{$raw['audited_by_name']}}</td>
		<td>{{$raw['audited_at']}}</td>
		<td>{{$raw['branch_name']}}</td>
    </tr>
@endforeach
@endif
</table>