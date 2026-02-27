<table class="table">
	<thead>
	<tr>
		<th scope="col">#</th>
		<th scope="col">PO Number</th>
		<th scope="col">Status</th>
		<th scope="col">Created By</th>
		<th scope="col">Created Date</th>
		<th scope="col">Last Action By</th>
		<th scope="col">Last Action On</th>
		<th scope="col">Gross Amount</th>
	</tr>
	</thead>
	<tbody>
	@if(!empty($data))
		@foreach ($data as $PoData)
		<tr>
			<th scope="row">{{$PoData['id']}}</th>
			<td>
			<div class="tooltips"><a data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{ route('company.users.po.view-po',['id'=>encode($PoData['id'])]) }}"  data-title="{{'PO No.#'.$PoData['po_number']}}"><b class="text-sm">{{$PoData['po_number']}}</b></a></div>
			</td>
			<td>
				<?php 
				$c_status_name 	= '';
				$status_name 	= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				if (isset($PoData['is_capex_approve']) && ($PoData['is_approve'] == 1) && ($PoData['is_capex_approve'] == 0) && ($PoData['cost_type'] == CAPEX_PARAMETER)) {
					$c_status_name  = "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Capex Approve Pending'>Capex Approve Pending</span>";
				}
				if($PoData['is_checked'] == 2 || ($PoData['is_verify'] == 2) || ($PoData['is_approve'] == 2) || ($PoData['is_capex_approve'] == 2 || $PoData['is_ho_approve'] == 2)) {
					$status_name    = "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
				} else if(isset($PoData['is_completed']) && $PoData['is_completed'] == 1){
					$status_name    = "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Completed'>COM</span>";
				} else if( isset($PoData['is_close']) && $PoData['is_close'] == 1) {
					$status_name    = "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
				} else if( isset($PoData['status_name']) && $PoData['status_name'] == 6) {
					$status_name    = "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Expired'>Ex</span>";
				} else if( isset($PoData['status_name']) && $PoData['status_name'] == 7) {
					$status_name    = "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Extended'>Extended</span>";
				} else if(isset($PoData['is_expired']) && $PoData['is_expired'] == 1 && $PoData['invoiceGenerateFlag'] != 1){
					$status_name    = "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Expired'>Ex</span>";
				} else if (isset($PoData['is_approve']) && ($PoData['is_approve'] == 1)) {
					$status_name    = "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
				} else if( isset($PoData['is_verify']) && $PoData['is_verify'] == 1) {
					$status_name    = "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
				} else if( isset($PoData['is_checked']) && $PoData['is_checked'] == 1) {
					$status_name    = "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
				}
				echo  $status_name.' '.$c_status_name; ?>
			</td>
			<td>{{$PoData['create_by_name']}}</td>
			<td>{{$PoData['created_date']}}</td>
			<td>
				<?php
				$status_by = $PoData['create_by_name'];
				if($PoData['is_checked'] == 2 || ($PoData['is_verify'] == 2) || ($PoData['is_approve'] == 2) || ($PoData['is_capex_approve'] == 2)) {
					if ($PoData['is_checked'] == 2) {
						$status_by = $PoData['checked_by_name'];
					} else if ($PoData['is_verify'] == 2) {
						$status_by = $PoData['verified_by_name'];
					} else if ($PoData['is_approve'] == 2) {
						$status_by = $PoData['approved_by_name'];
					}  else if($PoData['is_capex_approve'] == 2) {
						$status_by = $PoData['capex_approved_by_name'];
					}
				} else if (isset($PoData['is_capex_approve']) && ($PoData['is_capex_approve'] == 1)) {
					$status_by = $PoData['capex_approved_by_name'];
				} else if (isset($PoData['is_approve']) && ($PoData['is_approve'] == 1)) {
					$status_by = $PoData['approved_by_name'];
				} else if( isset($PoData['is_close']) && $PoData['is_close'] == 1) {
					$status_by = $PoData['approved_by_name'];
				} else if( isset($PoData['is_verify']) && $PoData['is_verify'] == 1) {
					$status_by = $PoData['verified_by_name'];
				} else if( isset($PoData['is_checked']) && $PoData['is_checked'] == 1) {
					$status_by = $PoData['checked_by_name'];
				}
				echo $status_by; ?>
			</td>
			<td>
				<?php 
				$status_at = "-";
				if($PoData['created_at'] != "0000-00-00 00:00:00" && !empty($PoData['created_at'])) {
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['created_at']));
				}
				if($PoData['is_checked'] == 2 || ($PoData['is_verify'] == 2) || ($PoData['is_approve'] == 2) || ($PoData['is_capex_approve'] == 2)) {
					if ($PoData['is_checked'] == 2) {
						if($PoData['checked_at'] != "0000-00-00 00:00:00" && !empty($PoData['checked_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['checked_at']));
						}
					} else if ($PoData['is_verify'] == 2) {
						if($PoData['verify_at'] != "0000-00-00 00:00:00" && !empty($PoData['verify_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['verify_at']));
						}
					} else if ($PoData['is_approve'] == 2) {
						if($PoData['approved_at'] != "0000-00-00 00:00:00" && !empty($PoData['approved_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['approved_at']));
						}
					} else if ($PoData['is_capex_approve'] == 2) {
						if($PoData['capex_approved_at'] != "0000-00-00 00:00:00" && !empty($PoData['capex_approved_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['capex_approved_at']));
						}
					}
				} else if (isset($PoData['is_capex_approve']) && ($PoData['is_capex_approve'] == 1)) {
					if($PoData['capex_approved_at'] != "0000-00-00 00:00:00" && !empty($PoData['capex_approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['approved_at']));
					}
				} else if (isset($PoData['is_approve']) && ($PoData['is_approve'] == 1)) {
					if($PoData['approved_at'] != "0000-00-00 00:00:00" && !empty($PoData['approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['approved_at']));
					}
				} else if( isset($PoData['is_close']) && $PoData['is_close'] == 1) {
					if($PoData['approved_at'] != "0000-00-00 00:00:00" && !empty($PoData['approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['approved_at']));
					}
				} else if( isset($PoData['is_verify']) && $PoData['is_verify'] == 1) {
					if($PoData['verify_at'] != "0000-00-00 00:00:00" && !empty($PoData['verify_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['verify_at']));
					}
				} else if( isset($PoData['is_checked']) && $PoData['is_checked'] == 1) {
					if($PoData['checked_at'] != "0000-00-00 00:00:00" && !empty($PoData['checked_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($PoData['checked_at']));
					}
				}
				echo $status_at; ?>
			</td>
			<td>{{$PoData['gross_amount']}}</td>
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