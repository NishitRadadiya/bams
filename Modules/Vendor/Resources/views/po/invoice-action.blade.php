<a type='button' title='Vendor Invoice Detail' data-toggle="tooltip" class='btn-edit' href="{{ route('vendor.po.invoice.detail',['id'=>encode($row['id'])]) }}" target="_blank"><i class="fas fa-file-invoice fa-1_3x"></i></a>
@isset($row['is_approve'])
	@if ($row['is_approve']==1)
		<?php
			//echo '<a title="View Invoice Detail" data-toggle="tooltip" href="'.url('api/company/invoice-pdf')."/".encode($row['id']).'" target="_blank" class="text-primary text-center view-details text-sm"><i class="fa fa-file-pdf-o"></i></a>';
		?>
	@endif
@endisset
@isset($row['isEdit'])
	@if ($row['isEdit']==1)
		<a type="button" title="Invoice Edit" data-toggle="tooltip" class="btn-edit" href="{{ route('vendor.po.invoice-edit',['invoice_id'=>encode($row['id'])]) }}" target="_blank"><i class="fas fa-edit fa-1_3x"></i></a>
	@endif
@endisset