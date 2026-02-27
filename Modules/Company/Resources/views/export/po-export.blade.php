<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");

// dd($data);
?>
 <br>
 <table style="width:100%" border='1'>
	<tr>
		<th>Po Number</th> 
		<th>Vendor Code</th>
		<th>Vendor Name</th> 
		<th>Gross Amount</th>
		<th>Gst Amount</th>
		<th>Discount Amount</th>
		<th>Net Amount</th>
		<th>Status</th>
		<th>Created By</th>
		<th>Created At</th>
		<th>Approved By Name</th>
		<th>Approved At</th>
		<th>Checked By Name</th>
		<th>Checked At</th>
		<th>Verified By Name</th>
		<th>Verified At</th>
		<th>Ho Approve By Name</th>
		<th>Ho Approve At</th>
		<th>Close By Name</th>
		<th>Close At</th>
		<th>Capex Approved By Name</th>
		<th>Capex Approved  At</th> 
		<th>Branch Name</th> 

	</tr>
	@if(isset($data['result']) && !empty($data['result']))
		@foreach($data['result'] as $raw)
		<?php $status_name = (isset($raw['status_name']) ? $raw['status_name'] : 0);
				$status = '';
			if(isset($raw['is_completed']) && $raw['is_completed'] == 1){ $status = "Completed"; }
			else if(isset($raw['is_close']) && $raw['is_close'] == 1){ $status = "Closed"; }
			else if($status_name == 0) { $status = "Pending"; }
			else if($status_name == 1) { $status = "Approved"; }
			else if($status_name == 2) { $status = "Rejected"; }
			else if($status_name == 3) { $status = "Closed"; }
			else if($status_name == 4) { $status = "Checked"; }
			else if($status_name == 5) { $status = "Verified"; }
			else if($status_name == 6) { $status = "Expired"; }
			else if($status_name == 7) { $status = "Extended"; }
			$created_at 			= (isset($raw['created_at']) && !empty($raw['created_at']) && ($raw['created_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['created_at'])) : "";
			$approved_at 			= (isset($raw['approved_at']) && !empty($raw['approved_at']) && ($raw['approved_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['approved_at'])) : "";
			$checked_at 			= (isset($raw['checked_at']) && !empty($raw['checked_at']) && ($raw['checked_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['checked_at'])) : "";
			$verify_at 				= (isset($raw['verify_at']) && !empty($raw['verify_at']) && ($raw['verify_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['verify_at'])) : "";
			$ho_approve_at 			= (isset($raw['ho_approve_at']) && !empty($raw['ho_approve_at']) && ($raw['ho_approve_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['ho_approve_at'])) : "";
			$closed_at 				= (isset($raw['closed_at']) && !empty($raw['closed_at']) && ($raw['closed_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['closed_at'])) : "";
			$capex_approved_at 		= (isset($raw['capex_approved_at']) && !empty($raw['capex_approved_at']) && ($raw['capex_approved_at'] != "0000-00-00 00:00:00")) ? date(LIST_DATE_FORMAT,strtotime($raw['capex_approved_at'])) : "";


		?>
		<tr>
			<td>{{$raw['po_number']}}</td>
			<td>{{$raw['vendor_code']}}</td>
			<td>{{$raw['name']}}</td>
			<td>{{$raw['gross_amount']}}</td>
			<td>{{$raw['gst_amount']}}</td>
			<td>{{$raw['discount_amount']}}</td>
			<td>{{$raw['net_amount']}}</td>
			<td>{{$status}}</td>
			<td>{{$raw['create_by_name']}}</td>
			<td>{{$created_at}}</td>
			<td>{{$raw['approved_by_name']}}</td>
			<td>{{$approved_at}}</td>
			<td>{{$raw['checked_by_name']}}</td>
			<td>{{$checked_at}}</td>
			<td>{{$raw['verified_by_name']}}</td>
			<td>{{$verify_at}}</td>
			<td>{{$raw['ho_approver_name']}}</td>
			<td>{{$ho_approve_at}}</td>
			<td>{{$raw['closed_by_name']}}</td>
			<td>{{$closed_at}}</td>
			<td>{{$raw['capex_approved_by_name']}}</td>
			<td>{{$capex_approved_at}}</td>
			<td>{{$raw['branch_name']}}</td>

		</tr>
		@endforeach
	@endif
</table>