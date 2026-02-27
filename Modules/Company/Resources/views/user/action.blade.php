<a type='button' title='Vendor Branch Edit' data-toggle="tooltip" class='btn-edit' href="{{route('company.user.edit,['id'=>encode($row['companyuserid'])])}}"><i class='fa fa-edit fa-1_3x'></i></a>
<a type="button" title="Vendor Branch Change Status" data-toggle="tooltip" data-value="{{$row->id}}"  class="btn-delete" href="javascript:void(0)"><i class="fa fa-trash fa-1_3x"></i></a>
