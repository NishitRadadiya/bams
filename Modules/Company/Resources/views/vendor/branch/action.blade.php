<a type='button' title='Vendor Branch Edit' data-toggle="tooltip" class='btn-edit' href="{{ route('company.vendor.branch.edit',['id'=>encode($row->id)])}}"><i class='fa fa-edit fa-1_3x'></i></a>
<!-- <a type="button" title="Vendor Branch Change Status" data-toggle="tooltip" data-value="{{$row->id}}"  class="btn-delete" href="javascript:void(0)"><i class="fa fa-trash fa-1_3x"></i></a> -->

@if(isset($row->is_active) && ($row->is_active == 1))
	<a type="button" title="Vendor Change Status" data-toggle="tooltip" id="btn-change-status"  data-value="{{encode($row->id)}}"  data-title="Inactive" class="btn-delete" ><i class="fa fa-times-circle fa-1_3x"></i></a>
@else
	<a type="button" title="Vendor Change Status" data-toggle="tooltip" id="btn-change-status" data-value="{{encode($row->id)}}" data-title="Active" class="btn-delete" ><i class="fa fa-check-circle fa-1_3x"></i></a>
@endif

