<table class="table">
	<thead>
		<tr>
			<th scope="col">#</th>
			<th scope="col">Invoice Number</th>
			<th scope="col">Status</th>
			<th scope="col">Created By</th>
			<th scope="col">Created Date</th>
			<th scope="col">Last Action By</th>
			<th scope="col">Last Action Date</th>
			<th scope="col">Gross Amount</th>
		</tr>
	</thead>
	<tbody>
		@if(!empty($data))
			@foreach ($data as $InvoiceData)
				<tr>
					<th scope="row">{{$InvoiceData['id']}}</th>
					<td>
						<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="{{route('company.po.invoice.detail',['id'=>encode($InvoiceData['id'])])}}" target="_blank" ><b class="text-sm">{{$InvoiceData['invoice_reference_no']}}</b>
						</a>
					</td>
					<td>
						<?php
						$status_name    = "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
						if ($InvoiceData['is_checked'] == 2 || $InvoiceData['is_ho_approve'] == 2 || ($InvoiceData['is_verify'] == 2) || ($InvoiceData['is_approve'] == 2) || ($InvoiceData['is_audited'] == 2) || ($InvoiceData['accounting_status'] == 2)) {
							$status_name    = "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
						} else if (isset($InvoiceData['is_approve']) && ($InvoiceData['is_approve'] == 1)) {
							$status_name    = "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
						}  else if( isset($InvoiceData['is_closed']) && $InvoiceData['is_closed'] == 1) {
							$status_name    = "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
						} else if( isset($InvoiceData['is_verify']) && $InvoiceData['is_verify'] == 1) {
							$status_name    = "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
						} else if( isset($InvoiceData['is_checked']) && $InvoiceData['is_checked'] == 1) {
							$status_name    = "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
						}
						echo $status_name; ?>
					</td>
					<td>{{$InvoiceData['create_by_name']}}</td>
					<td>{{$InvoiceData['created_date']}}</td>
					<td>
						<?php
						$status_by 			= $InvoiceData['create_by_name'];
						if (isset($InvoiceData['is_approve']) && ($InvoiceData['is_approve'] == 1)) {
							$status_by 		= $InvoiceData['approved_by_name'];
						} else if($InvoiceData['is_checked'] == 2 || ($InvoiceData['is_verify'] == 2) || ($InvoiceData['is_approve'] == 2)) {
							if ($InvoiceData['is_checked'] == 2) {
								$status_by 	= $InvoiceData['checked_by_name'];
							} else if ($InvoiceData['is_verify'] == 2) {
								$status_by 	= $InvoiceData['verified_by_name'];
							} else if ($InvoiceData['is_approve'] == 2) {
								$status_by 	= $InvoiceData['approved_by_name'];
							}
						}  else if( isset($InvoiceData['is_closed']) && $InvoiceData['is_closed'] == 1) {
							$status_by 		= $InvoiceData['approved_by_name'];
						} else if( isset($InvoiceData['is_verify']) && $InvoiceData['is_verify'] == 1) {
							$status_by 		= $InvoiceData['verified_by_name'];
						} else if( isset($InvoiceData['is_checked']) && $InvoiceData['is_checked'] == 1) {
							$status_by 		= $InvoiceData['checked_by_name'];
						}
						echo $status_by;
						?>
					</td>
					<td>
						<?php
						$status_at 				= "-";
						if($InvoiceData['created_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['created_at'])) {
							$status_at 			= date(LIST_DATE_FORMAT,strtotime($InvoiceData['created_at']));
						}
						if (isset($InvoiceData['is_approve']) && ($InvoiceData['is_approve'] == 1)) {
							if($InvoiceData['approve_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['approve_at'])) {
								$status_at 		= date(LIST_DATE_FORMAT,strtotime($InvoiceData['approve_at']));
							}
						} else if($InvoiceData['is_checked'] == 2 || ($InvoiceData['is_verify'] == 2) || ($InvoiceData['is_approve'] == 2)) {
							if ($InvoiceData['is_checked'] == 2) {
								if($InvoiceData['checked_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['checked_at'])) {
									$status_at 	= date(LIST_DATE_FORMAT,strtotime($InvoiceData['checked_at']));
								}
							} else if ($InvoiceData['is_verify'] == 2) {
								if($InvoiceData['verify_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['verify_at'])) {
									$status_at 	= date(LIST_DATE_FORMAT,strtotime($InvoiceData['verify_at']));
								}
							} else if ($InvoiceData['is_approve'] == 2) {
								if($InvoiceData['approve_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['approve_at'])) {
									$status_at 	= date(LIST_DATE_FORMAT,strtotime($InvoiceData['approve_at']));
								}
							}
						}  else if( isset($InvoiceData['is_closed']) && $InvoiceData['is_closed'] == 1) {
							if($InvoiceData['approve_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['approve_at'])) {
								$status_at 		= date(LIST_DATE_FORMAT,strtotime($InvoiceData['approve_at']));
							}
						} else if( isset($InvoiceData['is_verify']) && $InvoiceData['is_verify'] == 1) {
							if($InvoiceData['verify_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['verify_at'])) {
								$status_at 		= date(LIST_DATE_FORMAT,strtotime($InvoiceData['verify_at']));
							}
						} else if( isset($InvoiceData['is_checked']) && $InvoiceData['is_checked'] == 1) {
							if($InvoiceData['checked_at'] != "0000-00-00 00:00:00" && !empty($InvoiceData['checked_at'])) {
								$status_at 		= date(LIST_DATE_FORMAT,strtotime($InvoiceData['checked_at']));
							}
						}
						echo $status_at;
						?>
					</td>
					<td>{{$InvoiceData['gross_amount']}}</td>
				</tr>
			@endforeach
			<tr style="background-color:#d7d7f4;">
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td align="right">Total Gross Amount :</td>
				<th id="total_gross"></th>
			</tr>
		@endif
	</tbody>
</table>