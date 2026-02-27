<a type='button' title='Vendor Invoice Detail' data-toggle="tooltip" class='btn-edit' href="{{ route('company.po.invoice.detail',['id'=>encode($row['id'])]) }}" target="_blank"><i class="fas fa-file-invoice fa-1_3x"></i></a>

@if(isset($row['hard_copy_received']) && empty($row['hard_copy_received']) && $row['status_name'] == 1 && $row['is_approve'] == 1)
	<a type='button' title='Hard Copy Received' data-toggle="tooltip" class='btn-edit' href="#" onclick="DocumentReceived(this,{{$row['id']}})"><i class="fas fa-solid fa-copy"></i></a>
	
@endif


@isset($row['accounting_status'])
	@if ($row['accounting_status'] == 0 && $row['status_name'] == 1 && $row['is_approve'] == 1)
		<?php
			echo '<a title="Invoice Accounting" data-toggle="tooltip" href="'.route('company.po.invoice.accounting.details',array(encode($row['id']))).'" target="_blank" class="text-primary text-center view-details text-sm" data-title="'.__('company::invoice.invoice_no').'# '.$row->invoice_no.'"><i class="fa fas fa-book" aria-hidden="true"></i></a>';
		?>
		<!-- @if($row['can_reject_invoice'] == 1)
			<a type='button' title='Reject Invoice' data-toggle="tooltip" class='btn-edit' href="#" onclick="RejectInvoiceFromAccounting(this,{{$row['id']}})"><i class="fas fa-solid fa-times"></i></a>
		@endif -->
	@endif
@endisset