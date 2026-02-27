@CompanyRole(2020)
	@if(isset($row['status']) && ($row['status'] == 0 || $row['status'] == 3 || $row['status'] == 2))
		<!-- <a title="Upload Payment Sheet" data-toggle="tooltip" data-id="{{encode($row['id'])}}" class="btn-upload-sheet" href="javascript:void(0)"><i class="fa fa-regular fa-upload"></i></a> -->
	@endif

		<a title="View Transaction" data-toggle="tooltip"  onClick="viewTransactionDetails(<?php echo $row['id'];?>)" href="javascript:void(0)"><i class="fa fa-eye"></i></a>
	
@endCompanyRole
@if(isset($row['status']) && ($row['status'] == 1 || $row['status'] == 2 || $row['status'] == 3))
		<a title="Download CSV File" data-toggle='tooltip' href="{{url('storage/'.$row['file_path'].$row['file_name'])}}" target="_blank" class="text-primary text-center view-details text-sm" data-title="View"><i class="fa fa-download" aria-hidden="true"></i></a>
	@endif