<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");
?>
 <br>
 <table style="width:100%" border='1'>
	<tr>
		<th>Title</th>
		<th>Hsn Code</th>
		<th>sgst(%)</th> 
		<th>cgst(%)</th>
		<th>igst(%)</th> 
		<th>Approve By Name</th>
		<th>Approve Status</th>
		<th>Status</th>
		<th>Created At</th>
		<th>Updated By Name</th>
		<th>Updated At</th>
	</tr>
	@if(isset($data) && !empty($data))
		@foreach($data as $raw)
		<tr>
			<td>{{$raw['title']}}</td>
			<td>{{$raw['hsn_code']}}</td>
			<td>{{$raw['sgst']}}</td>
			<td>{{$raw['cgst']}}</td>
			<td>{{$raw['igst']}}</td>
			<td>{{$raw['approve_rejected_by_name']}}</td>
			<td>{{$raw['approve_status_name']}}</td>
			<td>{{$raw['status_name']}}</td>
			<td>{{$raw['created_at']}}</td>
			<td>{{$raw['updated_by_name']}}</td>
			<td>{{$raw['updated_at']}}</td>
		</tr>
		@endforeach
	@endif
</table>