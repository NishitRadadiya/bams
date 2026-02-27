<?php 
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Customer.xlsx");


?>
 <br>
 <table style="width:100%" border='1'>
  	<tr>
		<th>Requisition No</th>
		<th>Title</th> 
		<th>Branch Title</th>
		<th>Exp. Type</th> 
		<th>Status</th>
		<th>Created Name</th>
		<th>Created At</th>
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
        <td>{{$raw['requisition_no']}}</td>
        <td>{{$raw['title']}}</td>
        <td>{{$raw['company_branch_title']}}</td>
		<td>{{$raw['cost_type_name']}}</td>
        <td><?php echo $status; ?></td>
        <td>{{$raw['created_by_name']}}</td>
        <td>{{$raw['created_at']}}</td>
        
    
    </tr>
@endforeach
@endif
</table>