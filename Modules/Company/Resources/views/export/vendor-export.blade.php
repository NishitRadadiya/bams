<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");

$approve_status = (isset($row['is_approvel']) && ($row['is_approvel']==1))
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
	  	<th>Vendor Name</th> 
		<th>Vendor Code</th>
		<th>Vendor Mobile</th>
		<th>Vendor Email</th>
		<th>City</th>
		<th>State</th>
		<th>Country</th>
		<th>Full Address</th>
		<th>PAN No.</th>
		<th>GST No.</th>
		<th>CIN No.</th>
		<th>Msme Type</th>
		<th>Msme No.</th>
		<th>Payment Terms</th>
		<th>ONS Code</th>
		<th>ONS Category</th>
		<th>Approve Status</th>
		<th>KYC Status</th>
		<th>GST Status</th>
		<th>Status</th>
		<th>Created By Name</th>
		<th>Created At</th>
		<th>Updated By Name</th>
		<th>Updated At</th>
		
	</tr>
	@if(isset($data) && !empty($data))
@foreach($data as $raw)

    <tr>
		<td>{{$raw['name']}}</td>
		<td>{{$raw['vendor_code']}}</td>
		<td>{{$raw['mobile']}}</td>
		<td>{{$raw['email']}}</td>
		<td>{{$raw['city_name']}}</td>
		<td>{{$raw['state_name']}}</td>
		<td>{{$raw['country_name']}}</td>
		<td>{{$raw['full_address']}}</td>
		<td>{{$raw['pan_no']}}</td>
		<td>{{$raw['gst_no']}}</td>
		<td>{{$raw['cin_no']}}</td>
		<td>{{$raw['msme_type_name']}}</td>
		<td>{{$raw['msme_no']}}</td>
		<td>{{$raw['payment_terms_name']}}</td>
		<td>{{$raw['ons_code']}}</td>
		<td>{{$raw['ons_category_name']}}</td>
		<td>{{$raw['approve_status_name']}}</td>
		<td>{{($raw['kyc_status'] == 1)?'Yes':'No'}}</td>
		<td>{{($raw['gst_registered'] == 1)?'Yes':'No'}}</td>
		<td>{{$raw['status_name']}}</td>
		<td>{{$raw['create_by_name']}}</td>
		<td>{{$raw['created_at']}}</td>
		<td>{{$raw['update_by_name']}}</td>
        <td>{{$raw['updated_at']}}</td>
        
    
    </tr>
@endforeach
@endif
</table>