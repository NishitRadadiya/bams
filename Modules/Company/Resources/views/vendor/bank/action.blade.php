@CompanyRole(2052)
<a type='button' title='Vendor Bank Edit' data-toggle="tooltip" class='btn-edit' href="{{ route('company.vendor.bank.edit',['id'=>encode($row->id)])}}"><i class='fa fa-edit fa-1_3x'></i></a>
@endCompanyRole

@if(isset($row->status) && ($row->status == 1))
	<a type="button" title="Vendor Change Status" data-toggle="tooltip" id="btn-change-status" data-value="{{encode($row->id)}}" data-status="0" data-title="Inactive" class="btn-delete" ><i class="fa fa-times-circle fa-1_3x"></i></a>
@else
	<a type="button" title="Vendor Change Status" data-toggle="tooltip" id="btn-change-status" data-value="{{encode($row->id)}}" data-status="1" data-title="Active" class="btn-delete" ><i class="fa fa-check-circle fa-1_3x"></i></a>
@endif

