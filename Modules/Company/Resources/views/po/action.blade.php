{{-- {{dd(url()->current())}} --}}
@if ($row['is_edit'])
	@CompanyRole(2020)
		<a type='button' data-toggle='tooltip' title='Vendor PO Edit' class='text-primary text-center view-details text-sm btn-edit' href="{{ route('company.po.edit',['id'=>encode($row['id'])])}}"><i class='fa fa-edit fa-1_3x'></i></a>
	@endCompanyRole
@elseif(isset($row['is_open_po']) && $row['is_open_po'] == 1 && $row['is_amend'] == 1)
	<a type='button' data-toggle='tooltip' title='Amend Item' class='text-primary text-center view-details text-sm btn-edit' href="{{ route('company.po.amend',['id'=>encode($row['id'])])}}"><i class="fas fa-cart-plus fa-1_3x"></i></a>
@endif
@isset($row['is_approve'])
	@if ($row['is_approve']==1 && $row['is_close']!=1 && ($row['invoiceGenerateFlag'] == true) && ($row['cost_type'] == OPEX_PARAMETER))		
		<a type='button' data-toggle='tooltip' title='Add Invoice' class='text-primary text-center view-details text-sm btn-edit' href="{{ route('company.po.invoice-create',['invoice_id'=>encode($row->id)]) }}"><i class="fas fa-file-invoice fa-1_3x"></i></a>
	@elseif ($row['is_approve']==1 && $row['is_close']!=1 && ($row['invoiceGenerateFlag'] == true) && ($row['cost_type'] == CAPEX_PARAMETER))
		<a type='button' data-toggle='tooltip' title='Add Invoice' class='text-primary text-center view-details text-sm btn-edit' href="{{ route('company.po.grn-invoice-create',['invoice_id'=>encode($row->id)]) }}"><i class="fas fa-file-invoice fa-1_3x"></i></a>
	@endif
	@if (isset($row['po_pdf_url']) && !empty($row['po_pdf_url']))
		<a title="View PO PDF" data-toggle='tooltip' href="{{ url('api/company/po-pdf')}}/{{ encode($row['id']) }}" target="_blank" class="text-primary text-center view-details text-sm" data-title="{{__('company::po.po_number')}}# {{$row->po_number}}"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
	@endif
@endisset
@if(isset($row['close_flag']) && ($row['close_flag']))
	<a title="PO Close" data-toggle='tooltip' class="text-primary text-center view-details text-sm btn-edit" onclick="poClose(this)" data-title="PO No. # {{$row->po_number}}" data-id="{{encode($row['id'])}}"><i class="fa fa-window-close" aria-hidden="true"></i></a>
@endif
@if(isset($row['view_query_flag']) && ($row['view_query_flag']))
	<a title=" Add/ view Query" data-toggle='tooltip' href="javascript:;" class="text-primary text-center view-details text-sm btn-edit" onclick="viewDetails(this)" data-url="{{ route('company.po.query-generate-view',['id'=>encode($row->id)]) }}" data-title="PO No. # {{$row->po_number}}" data-id="{{encode($row['id'])}}"><i class="fa fa-question-circle" aria-hidden="true"></i></a>
@endif
@if((isset($row['is_material_received_flag']) && $row['is_material_received_flag'] == 1) && (isset($row['po_accepted']) && $row['po_accepted'] == 1))
	<a title="Add GRN" data-toggle='tooltip' class="text-primary text-center view-details text-sm btn-show" onclick="viewmaterialDetails(this)" data-url="{{ route('company.po.material-receive-view',['id'=>encode($row->id)]) }}" data-title="PO No. # {{$row->po_number}}" data-id="{{encode($row['id'])}}"><i class="fas fa-box"></i></i></a>
@endif
<a title="View PO Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{ route('company.users.po.view-po',['id'=>encode($row->id)]) }}" data-toggle='tooltip' data-title="{{__('company::vendor_po.po_no') }}# {{ $row->po_number }}"><i class='fa fa-eye fa-1_3x'></i></a>
@if((isset($row['sync_lr_status']) && $row['sync_lr_status'] == 0) && $row['lr_record_id'] > 0)
<a type='button' href="javascript:void(0)" title='Update LR Status' data-toggle='tooltip' onclick="synclrStatus(this)" data-title="PO No. # {{$row->po_number}}" data-id="{{encode($row['id'])}}"><i class="fas fa-solid fa-check-double"></i></a>
@endif

<!-- Added By Jaimin Parikh -->

<a type='button' data-toggle='tooltip' title='Vendor Send Notification' class='text-primary text-center view-details text-sm btn-edit' href="{{ route('company.po.sendPushNotification',["po_data_id"=>encode($row->id),"po_number" =>encode($row->po_number),"next_approver_name"=>encode($row->next_approver),"next_approver_id"=>encode($row->next_approver_id)])}}"><i class='fa fa-bell fa-1_3x'></i> </a>

 {{-- Added By Nishit 13-12-24 --}}
 @CompanyRole(2056)
 @if (isset($row->status) && $row->status == 0)
 <a type="button" title="Change Po Status" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	 id="btn-po-change-status"  data-title="Pending" class="btn-delete" href="javascript:void(0)">
	 <i class="fa fa-check-circle fa-1_3x"></i> </a>
@elseif(isset($row->status) && $row->status == 1)	
	 <a type="button" title="Change Po Status" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
		id="btn-po-change-status"  data-title="Pending" class="btn-delete" href="javascript:void(0)">
		<i class="fa fa-check-circle fa-1_3x"></i> </a>	 
 @elseif(isset($row->status) && $row->status == 2)	
 <a type="button" title="Change Po Status" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	 id="btn-po-change-status"  data-title="Rejected" class="btn-delete" href="javascript:void(0)">
	 <i class="fa fa-check-circle fa-1_3x"></i> </a>
 @else
	<a type="button" title="Change Po Status " data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	 id="btn-po-change-status" data-title="Pending" class="btn-delete" href="javascript:void(0)">
	 <i class="fa fa-times-circle fa-1_3x"></i></a>
@endif
@endCompanyRole


 {{-- Added By Nishit 17-12-24 --}}
 @CompanyRole(2057)
 <a type="button" title="Vendor Po Extend Day" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	 id="btn-vendor-po-extend-day"   href="javascript:void(0)"><i
		 class="fa fa-calendar fa-1_3x"></i></a>
 @endCompanyRole
 

@CompanyRole(2058)
@if (isset($row->is_open_po) && $row->is_open_po == 1)
<a type="button" title="Vendor Is Open Po" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	id="btn-is-open-po"  data-title="NO" class="btn-delete" href="javascript:void(0)"><i
		class="fa fa-solid fa-unlock fa-1_3x"></i></a>
@else
<a type="button" title="Vendor Is Open Po" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	id="btn-is-open-po" data-title="Yes" class="btn-delete" href="javascript:void(0)"><i
		class="fa fa-solid fa-lock fa-1_3x"></i></a>
@endif
@endCompanyRole


{{-- @php
    $currentRoute = request()->route()->getName();
@endphp
@if($currentRoute === 'company.po.dashboard')
<a title="View PO Details" id="po-dashboard" data-value="{{ encode($row->id) }}" data-toggle='tooltip' class="text-primary text-center view-details text-sm" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
@endif --}}


{{-- <a title="View PO Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{ route('company.users.po.view-po',['id'=>encode($row->id)]) }}" data-toggle='tooltip' data-title="{{__('company::vendor_po.po_no') }}# {{ $row->po_number }}"><i class='fa fa-eye fa-1_3x'></i></a> --}}

