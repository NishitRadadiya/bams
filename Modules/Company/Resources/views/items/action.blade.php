@isset($row->is_approve)
@if ($row->is_approve==0)
	@CompanyRole(6004)
	<a type='button' 1title='Item Update' data-value="{{$row->id}}" data-toggle="tooltip" href="javascript:void(0)" class='btn-edit'><i class='fa fa-edit fa-1_3x'></i></a>
	
	@endCompanyRole
@endif
@endisset
@CompanyRole(6004)
@if(isset($row->status) && ($row->status == 1))
	<a type="button" title="Item Change Status" data-value="{{encode($row->id)}}" data-toggle="tooltip" id="btn-change-status" class="btn-link" href="javascript:void(0)"><i class="fa fa-times-circle fa-1_3x"></i></a>
@else
	<a type="button" title="Item Change Status" data-value="{{encode($row->id)}}" data-toggle="tooltip" id="btn-change-status" class="btn-link" href="javascript:void(0)"><i class="fa fa-check-circle fa-1_3x"></i></a>
@endif
@endCompanyRole
<a class="pandding-approval point-cursor btn-link" data-row="{{ encode($row->id) }}" data-toggle="tooltip" title="Approve"><i class="fa fa-eye fa-1_3x"></i></span>
