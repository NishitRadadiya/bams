@if(isset($row->is_approved) && ($row->is_approved !=1)  && $row->regional_segment == 1)
<a title="Send Vendor Registration Link" data-toggle="tooltip" data-email="{{$row->email}}" data-id="{{encode($row->id)}}" class="btn-send-mail" href="javascript:void(0)"><i class="fa fa-paper-plane fa-1_3x"></i></a>
@endif
@if((isset($row->is_approved) && ((!$row->is_approved) || ($row->is_approved == 2)) && ($created_by == $user_id)) || $row->isVendorDetailEdit == true)
@CompanyRole(2003)
<a type='button' title='Vendor Update' data-toggle="tooltip" class='btn-edit' href="{{ route('company.vendor.edit',['id'=>encode($row->id)])}}"><i class='fa fa-edit fa-1_3x'></i></a>
@endCompanyRole
@endif
@CompanyRole(2028)
@if(isset($row->status) && ($row->status == 1))
	<a type="button" title="Vendor Change Status" data-toggle="tooltip" data-value="{{encode($row->id)}}" id="btn-change-status" data-title="Inactive" class="btn-delete" href="javascript:void(0)"><i class="fa fa-times-circle fa-1_3x"></i></a>
@else
	<a type="button" title="Vendor Change Status" data-toggle="tooltip" data-value="{{encode($row->id)}}" id="btn-change-status" data-title="Active" class="btn-delete" href="javascript:void(0)"><i class="fa fa-check-circle fa-1_3x"></i></a>
@endif
@endCompanyRole
@CompanyRole(2038)
	@if(isset($row->is_approved) && ($row->is_approved ==1))
		@if(isset($row->can_invoice_generate) && ($row->can_invoice_generate == 1))
			<a type='button' title='Disable Direct Invoice' data-toggle="tooltip" data-value="{{encode($row->id)}}" data-title="No" id="btn-can-invoice-generate" class='btn-can-invoice-generate' href="javascript:void(0)"><i class='fa fa-thumbs-down fa-1_3x'></i></a>
		@else
			<a type='button' title='Enable Direct Invoice' data-toggle="tooltip" data-value="{{encode($row->id)}}" data-title="Yes" id="btn-can-invoice-generate" class='btn-can-invoice-generate' href="javascript:void(0)"><i class='fa fa-thumbs-up fa-1_3x'></i></a>
		@endif
	@endif
@endCompanyRole

  {{-- Start Added By Nishit Radadiya --}}
  @CompanyRole(2053)
  <a title="Update Mobile Number" data-toggle="tooltip" data-mobile="{{ $row->mobile }}"
	  data-value="{{ encode($row->mobile) }}" href="javascript:void(0)" class="change-mobile-btn"
	  data-id="{{ $row->id }}">
	  <i class="fa fa-mobile fa-1_3x"></i>
  </a>
  @endCompanyRole


  @CompanyRole(2054)
  <a title="Change Password" data-toggle="tooltip" data-password="{{ $row->password }}"
	  data-value="{{ encode($row->password) }}" href="javascript:void(0)" class="change-password-btn"
	  data-id="{{ $row->id }}">
      <i class="fa fa-key" aria-hidden="true"></i>
  </a>
  @endCompanyRole

  {{-- End Added By Nishit Radadiya --}}
  {{-- Added By Jaimin To Send Vendor Data To Oracle @since 21-08-2025 --}}
@CompanyRole(2062)
    <a title="Send To Oracle" data-toggle="tooltip" data-password="{{ $row->id }}"
        data-value="{{ encode($row->id) }}" href="javascript:void(0)" class="send-to-oracle-btn"
        data-id="{{ $row->id }}">
        <i class="fa fa-send" aria-hidden="true"></i>
    </a>
@endCompanyRole
{{-- Added By Jaimin To Send Vendor Data To Oracle @since 21-08-2025 --}}