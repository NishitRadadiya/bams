{{-- @isset($row)
@if($row['id'] == 16865)
		<a type='button' title='Add Invoice' data-toggle='tooltip' class='btn-edit' href="{{ route('vendor.po.grn-invoice-create',['invoice_id'=>encode($row->id)]) }}"><i class="fas fa-file-invoice fa-1_3x"></i></a>

@endif
@endisset --}}
@isset($row['is_approve'])
	
	@if ($row['is_approve']==1 && ($row['invoiceGenerateFlag'] == true) && $row['cost_type'] == OPEX_PARAMETER)
		<a type='button' title='Add Invoice' data-toggle='tooltip' class='btn-edit' href="{{ route('vendor.po.invoice-create',['invoice_id'=>encode($row->id)]) }}"><i class="fas fa-file-invoice fa-1_3x"></i></a>
	@elseif ($row['is_approve']==1 && ($row['invoiceGenerateFlag'] == true) && $row['cost_type'] == CAPEX_PARAMETER && $row['lr_record_id'] == 0)
		<a type='button' title='Add Invoice' data-toggle='tooltip' class='btn-edit' href="{{ route('vendor.po.grn-invoice-create',['invoice_id'=>encode($row->id)]) }}"><i class="fas fa-file-invoice fa-1_3x"></i></a>
	@elseif ($row['is_approve']!=0 && $row['is_approve']==1 && $row['acknowledgementFlag'] == 1)
		<a type='button' href="javascript:void(0)" title='Acknowledge PO' data-toggle='tooltip' onclick="poAcceptance(this)" data-title="PO No. # {{$row->po_number}}" data-id="{{encode($row['id'])}}"><i class="fas fa-solid fa-check-double"></i></a>
	@endif
	@if ($row['is_approve']==1)
		<a title="View PO Details" data-toggle='tooltip' href="{{ url('api/company/po-pdf')}}/{{ encode($row['id']) }}" target="_blank" class="text-primary text-center view-details text-sm" data-title="{{__('company::po.po_number')}}# {{$row->po_number}}"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
	@endif
@endisset
@if(isset($row['view_query_flag_vendor']) && ($row['view_query_flag_vendor']))
	<a title="Add/ view Query" data-toggle='tooltip' href="javascript:;" class="btn-edit" onclick="viewDetails(this)" data-url="{{ route('vendor.po.query-generate-view',['id'=>encode($row->id)]) }}" data-title="PO No. # {{$row->po_number}}" data-id="{{encode($row['id'])}}"><i class="fa fa-question-circle" aria-hidden="true"></i></a>
@endif
