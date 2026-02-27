<a type='button' title='Vendor Invoice Detail' data-toggle="tooltip" class='btn-edit' href="{{ route('company.po.invoice.detail',['id'=>encode($row['id'])]) }}" target="_blank"><i class="fas fa-file-invoice fa-1_3x"></i></a>
@isset($row['is_approve'])
	@if ($row['is_approve']==1)
		<?php
			//echo '<a title="View Vendor PO Details" data-toggle="tooltip" href="'.url('api/company/invoice-pdf')."/".encode($row['id']).'" target="_blank" class="text-primary text-center view-details text-sm" data-title="'.__('company::invoice.invoice_no').'# '.$row->invoice_no.'"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>';
		?>
	@endif	
@endisset
@isset($row['isEdit'])
	@if ($row['isEdit']==1)
		<a type="button" title="Vendor Invoice Detail" data-toggle="tooltip" class="btn-edit" href="{{ route('company.po.invoice-edit',['invoice_id'=>encode($row['id'])]) }}" target="_blank"><i class="fas fa-edit fa-1_3x"></i></a>
	@endif
@endisset

 {{-- Added By Nishit 17-12-24 --}}
 @CompanyRole(2072)
<a type="button" title="Vendor Invoice Date Change" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	id="btn-vendor-invoice-date-change"   href="javascript:void(0)"><i
		class="fa fa-calendar fa-1_3x"></i></a>
@endCompanyRole

@CompanyRole(2073)
@if (isset($row->status) && $row->status == 0)
<a type="button" title="Chnage Invoice Status" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	id="btn-invoice-change-status"  data-title="Pending" class="btn-delete" href="javascript:void(0)">
	<i class="fa fa-check-circle fa-1_3x"></i> </a>
@elseif(isset($row->status) && $row->status == 2)	
<a type="button" title="Chnage Invoice Status" data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	id="btn-invoice-change-status"  data-title="Rejected" class="btn-delete" href="javascript:void(0)">
	<i class="fa fa-check-circle fa-1_3x"></i> </a>
@else
   <a type="button" title="Invoice Change Status " data-toggle="tooltip" data-value="{{ encode($row->id) }}"
	id="btn-invoice-change-status" data-title="Active" class="btn-delete" href="javascript:void(0)">
	<i class="fa fa-times-circle fa-1_3x"></i></a>
@endif
@endCompanyRole
