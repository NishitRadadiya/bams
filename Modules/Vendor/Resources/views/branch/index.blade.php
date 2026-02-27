@extends('vendor::layouts/layout')

@section('title', 'Vendor Branch')

@section('content')
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-12">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(VENDOR_GUARD_WEB)->user()->company_id }}">

						<div class="card card-body">
							<div class="row">
								<div class="col-md-3">
									<x-input lable="{{ __('vendor::branch.ho_name') }}" name="ho_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('vendor::branch.address') }}" name="address" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('vendor::branch.city') }}" name="city" :required="false"></x-select>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('vendor::branch.state') }}" name="state" :required="false"></x-select>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('vendor::branch.gst_no') }}" name="gst_no" :required="false"></x-input>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('vendor::branch.status') }}" name="status" :required="false">
										<option value="">select option</option>
										<option value="1">Active</option>
										<option value="0">Inactive</option>
									</x-select>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('vendor::branch.is_head_qtr') }}" name="is_head_qtr" :required="false">
										<option value="">select option</option>
										<option value="1">Yes</option>
										<option value="0">No</option>
									</x-select>
								</div>
							</div>
							<div class="row">
								<div class="col-12 pb-1 text-center">
									<button type="button" class="btn btn-sm btn-search btn-primary">
										<i class="fa fa-search"></i>
									</button>
									<button type="reset" class="btn btn-sm btn-reset btn-primary">
										<i class="fa fa-refresh"></i>
									</button>
								</div>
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
						<div class="row col-md-12">
							<div class="col-md-6">
								<h4 class="card-title"><strong>Branch List</strong></h4>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-6">
										<legend><small class="d-flex justify-content-end" style="padding-right: 20px;"><span class="badge badge-glow bg-success">A</span>&nbsp;&nbsp;Active&nbsp;&nbsp;<span class="badge badge-glow bg-danger">I</span>&nbsp;&nbsp;Inactive</small></legend>
									</div>
									<div class="col-md-6">
										<a href="{{ route('vendor.branch.create') }}" class="btn btn-sm btn-primary float-end waves-effect"><i class="fa fa-plus"></i> Add New Branch</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>HO NAME</th>
									<th>ADDRESS</th>
									<th>CITY</th>
									<th>STATE / COUNTRY</th>
									<th>status</th>
									<th>ACTION</th>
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
		$(function() {
			var table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('vendor.branch.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('input[name="_token"]').val()
					},
					type: "POST",
					data: function(d) {
						d.ho_name = $('input[name=ho_name]').val(),
						d.address = $('input[name=address]').val(),
						d.city = $('select[name=city]').val(),
						d.state = $('select[name=state]').val(),
						d.gst_no = $('input[name=gst_no]').val(),
						d.status = $('select[name=status] option:selected').val(),
						d.is_head_qtr = $('select[name=is_head_qtr] option:selected').val()
					}
				},
				columns: [  
							{ data: 'id', name: 'id' },
							{ data: 'ho_name', name: 'ho_name' },
							{ data: 'address', name: 'address' },
							{ data: 'city_name', name: 'city_name', },
							{ data: 'state_country', name: 'state_country', },
							{ data: 'is_active', name: 'is_active' },
							{ data: 'action', name: 'action', orderable: false, searchable: false },
						]
			});

			$('#city').select2({
				ajax: {
					url: "{{ route('admin.city.byname') }}",
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {
							city: params.term
						}
						return query;
					},
					processResults: function(data) {
						console.log(data);
						return {
							results: $.map(data.data, function(city) {
								return {
									text: city.city,
									id: city.city_id
								}
							})
						}
					},
					cache: true
				},
				minimumInputLength: 1,
				allowClear: true,
			});

			$('#state').select2({
				ajax: {
					url: "{{ route('admin.state.byname') }}",
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {
							state: params.term
						}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data.data, function(state) {
								return {
									text: state.state_name,
									id: state.state_id
								}
							})
						}
					},
					cache: true
				},
				minimumInputLength: 1,
				allowClear: true,
			});

			function viewDetails(_this)
			{
				var dataURL         = $(_this).attr('data-url');
				var dataServiceType = $(_this).attr('data-service-type');
				var title           = $(_this).attr('data-title');
				$('#openViewModal').find('.modal-title').html(title);
				$("#openViewModal").find('.modal-body').html("");
				$("#openViewModal").find('.modal-body').load(dataURL,function(){
					$('#openViewModal').modal("show");
				});
				return true;
			}

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('#search_form')[0].reset();
				$('.select2').val(null).change();
				table.draw();
			});

			MyApp.Delete({
				url: "{{ route('vendor.branch.destroy') }}"
			}, function(response) {
				table.ajax.reload();
			});
		});
	</script>
@endpush
