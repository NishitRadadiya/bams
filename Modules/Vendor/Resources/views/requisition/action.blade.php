@if(($isEditable == 1) && ($row['is_approve'] == 1) )
	@if(!empty($quotation_id))
		<a type='button' data-toggle='tooltip' title='Generate Quotation' class='btn-edit' data-id="{{$po_quotation_id}}" href="{{ 
		route('vendor.users.quotation.create',['requisition_id'=>encode($row['id']),'quotation_id'=>encode($quotation_id)])}}"><i class='fas fa-file-alt fa-1_3x'></i></a>
	@else
		<a type='button' data-toggle='tooltip' title='Generate Quotation' class='btn-edit' href="{{ 
		route('vendor.users.quotation.create',['requisition_id'=>encode($row['id'])])}}"><i class='fas fa-file-alt fa-1_3x'></i></a>
	@endif
@endif
