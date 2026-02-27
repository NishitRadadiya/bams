<?php 
	echo '<a title="View Quotation Details" data-toggle="tooltip" href="'.url('api/company/quotation-pdf')."/".encode($row['id']).'" target="_blank" class="text-primary text-center view-details text-sm" data-title="'.__('company::quotation.quotation_no').'# '.$row->quotation_no.'"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>';
	
?>