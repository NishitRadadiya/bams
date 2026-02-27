<a type='button' title='Vendor Branch Edit' data-toggle="tooltip" class='btn-edit' href="{{ route('vendor.branch.edit',['id'=>encode($row->id)])}}"><i class='fa fa-edit fa-1_3x'></i></a>
@if(isset($row->branch_status) && ($row->branch_status == 'on'))
	<a type="button" title="Vendor Branch Change Status" data-toggle="tooltip" data-value="{{$row->id}}"  class="btn-delete" href="javascript:void(0)"><i class="fa fa-trash fa-1_3x"></i></a>
@endif
