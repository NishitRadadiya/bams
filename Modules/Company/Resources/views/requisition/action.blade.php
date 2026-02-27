
@if($row['created_by'] == $user_id && $row['status'] == 0)
	<a type='button' data-toggle='tooltip' title='Requisiton Update' class='btn-edit' href="{{ 
	route('company.users.requsition.edit',['requisition_id'=>encode($row['id'])])}}"><i class='fa fa-edit fa-1_3x'></i></a>
@endif

@if($isEditable)
	@if($row['is_approve'] == 1 && $row['created_by'] == $user_id)
	<!-- 	<a type='button' title='PO Generate' class='btn-edit' href="{{ 
	route('company.users.quotation.quotation-detail-view',['requisition_id'=>encode($row['id'])])}}"><i class='fas fa-money-check fa-1_3x'></i></a> -->
	<a type='button' data-toggle='tooltip' title='PO Generate' class='btn-edit' href="{{ 
	route('company.users.quotation.quotation-detail-viewV2',['requisition_id'=>encode($row['id'])])}}"><i class='fas fa-money-check fa-1_3x'></i></a>
	@endif
@endif
