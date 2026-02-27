@extends('vendor::layouts/layout')

@section('title', 'GRN')

@section('content')
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="row">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<div class="row">
							<div class="col-md-2">
								<x-input lable="GRN No." name="grn_no" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Po No." name="po_no" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-select name="status" lable="Status" :required="false">
									<option value="">Select Status</option>
									<option value="1">Active</option>
									<option value="-1">Inactive</option>
								</x-select>
							</div>
							<div class="col-md-12 text-center">
								<button type="button" class="btn btn-sm btn-search btn-primary">
									<i class="fa fa-search"></i>
								</button>
								<button type="reset" class="btn btn-sm btn-reset btn-primary">
									<i class="fa fa-refresh"></i>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<section id="basic-datatable">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<div class="col-md-6 pull-left">
							<h6><strong>GRN List</strong></h6>
						</div>
						<div class="col-md-6 pull-right">
							<!-- <a href="{{ route('company.user.userpage') }}" class="btn btn-sm btn-primary float-end waves-effect">
								<i class="fa fa-plus"></i>&nbsp;Add New User
							</a> -->
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="grn-list" class="datatables-basic datatable table" >
							<thead>
								<tr>
									<th>#</th>
									<th>GRN No.</th>
									<th>Po No.</th>
									<th>Created By</th>
									<th>Date</th>
									<th>Status</th>
									<!-- <th>ACTION</th> -->
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
			<div class="modal fade" id="openmaterialViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-lg">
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
			<div class="modal fade" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="requisition_title"></h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
@push('page-js')
	<script type="text/javascript">
		$(function() {
			$('#status').select2();
			var table = $('#grn-list').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('vendor.po.grn.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						d.grnno 			= $('input[name=grn_no]').val(),
						d.pono 				= $('input[name=po_no]').val(),
						d.status 			= $('select[name=status] option:selected').val()
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'grn_code', name: 'grn_code' },
					{ data: 'po_number', name: 'po_number' },
					{ data: 'created_by_name', name: 'created_by_name' },
					{ data: 'created_at', name: 'created_at' },
					{ data: 'status', name: 'status' },
					//{ data: 'action', name: 'action', orderable: false, searchable: false }
				],
				columnDefs: [{
					"defaultContent": "-",
					"targets": "_all"
				}]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw();
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=grn_no]').val('');
				$('input[name=po_no]').val('');
				$('select[name=status]').val(null).trigger('change').select2();
				table.draw()
			});
		});
		function viewmaterialDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openmaterialViewModal').find('.modal-title').html(title);
			$("#openmaterialViewModal").find('.modal-body').html("");
			$("#openmaterialViewModal").find('.modal-body').load(dataURL,function(){
				$('#openmaterialViewModal').modal("show");
			});
			return true;
		}
		function viewDetails(_this,po_id)
		{
			if(po_id && po_id != ''){
				var dataURL = "{{route('vendor.po.get-by-id')}}"+"/"+po_id;
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
			} else {
				var dataURL 		= $(_this).attr('data-url');
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
				var po_id 			= $(_this).attr('data-id');
			}
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				viewQueryGenerateList(po_id);
				$('#openViewModal').modal("show");
			});
			return true;
		}
	</script>
@endpush
