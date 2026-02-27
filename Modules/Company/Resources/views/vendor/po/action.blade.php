@CompanyRole(2003)
<a type='button' title='Vendor PO Edit' class='btn-edit' href="{{ route('company.vendor.edit',['id'=>$row->id])}}"><i class='fa fa-edit fa-1_3x'></i></a>
@endCompanyRole
@CompanyRole(2004)
<a type="button" title="Vendor PO Change Status" data-value="{{$row->id}}"  class="btn-delete" href="javascript:void(0)"><i class="fa fa-trash fa-1_3x"></i></a>
@endCompanyRole
