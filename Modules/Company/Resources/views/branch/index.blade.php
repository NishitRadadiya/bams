@extends('company::layouts/layout')

@section('title', 'Branches')

@section('content')
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="col-12">
					 <form action="" id="search_form" method="post">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">
						<div class="card card-body">
							<div class="row">
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.ho_name') }}" name="ho_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.address') }}" name="address" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('admin::company.city') }}" name="city" :required="false"></x-select>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('admin::company.state') }}" name="state" :required="false"></x-select>
								</div>
								<div class="col-md-3">
									<x-input lable="{{ __('admin::company.gst_no') }}" name="gst_no" :required="false"></x-input>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('admin::company.status') }}" name="status" :required="false">
										{!! GetActiveStatusDropDown() !!}

									</x-select>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('admin::company.is_head_qtr') }}" name="is_head_qtr" :required="false">
										{!! GetHeadOfficeStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-3 p-t-25">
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
								<h4 class="card-title"><strong>Company Branch List</strong></h4>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-6">
										<legend><small class="d-flex justify-content-end" style="padding-right: 20px;"><span class="badge badge-glow bg-success">A</span>&nbsp;&nbsp;Active&nbsp;&nbsp;<span class="badge badge-glow bg-danger">I</span>&nbsp;&nbsp;Inactive&nbsp;&nbsp;<span class="badge badge-glow bg-success">Y</span>&nbsp;&nbsp;Yes&nbsp;&nbsp;<span class="badge badge-glow bg-danger">N</span>&nbsp;&nbsp;No</small></legend>
									</div>
									<div class="col-md-6">
										@CompanyRole(5002)
										<a href="{{ route('company.branch.create') }}" class="btn btn-sm btn-primary float-end waves-effect">
											<i class="fa fa-plus"></i>&nbsp;Add New Branch
										</a>
										@endCompanyRole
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
									<th>HO</th>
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
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		$(".filter-body").css("display", "none");
	   	$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			var table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.branch.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.ho_name 		= $('input[name=ho_name]').val(),
						d.address 		= $('input[name=address]').val(),
						d.city 			= $('select[name=city]').val(),
						d.state 		= $('select[name=state]').val(),
						d.gst_no 		= $('input[name=gst_no]').val(),
						d.status 		= $('select[name=status] option:selected').val(),
						d.is_head_qtr 	= $('select[name=is_head_qtr] option:selected').val()
					}
				},
				columns: [	{ data: 'id', name: 'id' },
							{ data: 'ho_name', name: 'ho_name' },
							{ data: 'address1', name: 'address1' },
							{ data: 'city_name', name: 'city_name', },
							{ data: 'state_country', name: 'state_country', },
							{ data: 'is_head_qtr', name: 'is_head_qtr' },
							{ data: 'is_active', name: 'is_active' },
							{ data: 'action', name: 'action', orderable: false, searchable: false },
				],
			});

			$('#city').select2({
				ajax: {
					url: "{{ route('admin.city.byname') }}",
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {city: params.term}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data.data, function(city) {
								return {text: city.city,id: city.city_id}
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
						var query = {state: params.term}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data.data, function(state) {
								return {text: state.state_name,id: state.state_id}
							})
						}
					},
					cache: true
				},
				minimumInputLength: 1,
				allowClear: true,
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=ho_name]').val('');
				$('input[name=address]').val('');
				$('input[name=gst_no]').val('');
				$('select[name=city]').val(null).trigger('change').select2();
				$('select[name=state]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
				$('select[name=is_head_qtr]').val(null).trigger('change').select2();
				table.draw()
			});
			MyApp.Delete({
				url:"{{ route('company.branch-destroy') }}"
			}, function(response) {
				table.ajax.reload();
			});
		});
	</script>
@endpush
