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

@isset($row['invoice_accounting'])
	@if ($row['invoice_accounting'] == 1)
		<?php
			echo '<a title="Invoice Accounting" data-toggle="tooltip" href="'.route('company.po.invoice.accounting.details',array(encode($row['id']))).'" target="_blank" class="text-primary text-center view-details text-sm" data-title="'.__('company::invoice.invoice_no').'# '.$row->invoice_no.'"><i class="fa fas fa-book" aria-hidden="true"></i></a>';
		?>
	@endif
@endisset