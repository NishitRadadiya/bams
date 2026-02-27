<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Company-User-Details.xlsx");
?>
<table style="width:100%" border="1">
<tr>
	<th>Name</th>
	<th>Employee Code</th>
	<th>Username</th>
	<th>Email</th>
	<th>Mobile</th>
	<th>City</th>
	<th>Role</th>
	<th>Reporting Person</th>
	<th>Price Approval Limit</th>
	<th>Status</th>
	<th>Created At</th>
	<th>Updated At</th>
	<th>Last Login At</th>
	<th>Last Inactive At</th>
</tr>
@if(isset($data) && !empty($data))
	@foreach($data as $raw)
		<tr>
			<td>{{$raw['name']}}</td>
			<td>{{$raw['orange_hrms_code']}}</td>
			<td>{{$raw['username']}}</td>
			<td>{{$raw['email']}}</td>
			<td>{{$raw['mobile']}}</td>
			<td>{{$raw['city_name']}}</td>
			<td>{{$raw['User_Role']}}</td>
			<td>{{$raw['reporting_person']}}</td>
			<td>{!! ((isset($raw['price_limit']) && !empty($raw['price_limit']))?$raw['price_limit']:"-") !!}</td>
			<td>{{$raw['status']}}</td>
			<td>{{$raw['created_at']}}</td>
			<td>{{$raw['updated_at']}}</td>
			<td>{{$raw['last_login_at']}}</td>
			<td>{{$raw['last_inactive_at']}}</td>
		</tr>
	@endforeach
@endif
</table>