<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");

// dd($data);
?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
	  	<th>Quotation Number</th>
		<th>Requisition No</th>
		<th>Requisition Title</th> 
		<th>Company Branch Title</th>
		<th>Vendor Name</th> 
		<th>Vendor Branch Title</th>
		<th>Created By Name</th>
		<th>Created At</th>
		<th>Updated By Name</th>
		<th>Updated At</th>
		
	</tr>
	@if(isset($data) && !empty($data))
@foreach($data as $raw)

    <tr>
		<td>{{$raw['quotation_no']}}</td>
        <td>{{$raw['requisition_no']}}</td>
        <td>{{$raw['requisition_title']}}</td>
        <td>{{$raw['company_branch_title']}}</td>
		<td>{{$raw['vendor_name']}}</td>
		<td>{{$raw['vendor_branch_title']}}</td>
		<td>{{$raw['created_by_name']}}</td>
		<td>{{$raw['created_at']}}</td>
		<td>{{$raw['updated_by_name']}}</td>
        <td>{{$raw['updated_at']}}</td>
        
    
    </tr>
@endforeach
@endif
</table>