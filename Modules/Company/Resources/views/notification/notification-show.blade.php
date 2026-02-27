@extends('company::layouts/layout')

@section('title', 'Notification')

@section('content')

<section id="basic-datatable">
	<div class="card"><br/>
		<div class="card-header">
			<h6>All Notification</h6>
		</div>
		<div class="col-12">
			<div class="card-body overflow-auto">
				<div class="row">
					<table class="datatables-basic datatable table">
						<thead>
							<tr>
								<th>#</th>
								<th>Title</th>
								<th>Message</th>
								<th>Created At</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /modal starts -->
<div class="modal fade" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
			</div>
		</div>
	</div>
</div>
<!-- /modal ends -->
	
@endsection
	
@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(function() {
			;
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				//"lengthMenu": [10, 25, 50, 100],
				ajax: {
					url: "{{ route('company.users.all-notification') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",					
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'title', name: 'title' },
					{ data: 'message', name: 'message' },
					{ data: 'created_at', name: 'created_date' },
				]
			});			
		});

		function viewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});
			return true;
		}
	</script>
@endpush
