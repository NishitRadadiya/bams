@extends('company::layouts/layout')

@section('title', 'Parameter')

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
						<input type="hidden" name="company_id"
							value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">

						<div class="card card-body">
							<div class="row">
								<div class="col-md-2">
									<x-select lable="{{ __('admin::locale.parameter_type') }}" name="parameter_type"
										:required="false">
										<option value="">-- select --</option>
										@foreach ($pera_parent_list as $list)
											<option value="{{ $list->para_id }}">{{ $list->para_value }}</option>
										@endforeach
									</x-select>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('admin::locale.parameter_value') }}" name="value"
										:required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('admin::locale.parameter_desc') }}" name="parameter_desc"
										:required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="param_datepicker"/>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('admin::company.status') }}" name="status" :required="false">
										<option value="">select option</option>
										<option value="A">Active</option>
										<option value="D">Inactive</option>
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
						<h6>Parameter List</h6>
					</div>
					@CompanyRole(4002)
					<div class="col-md-12 pb-1 text-end">
						<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-add-new-item" data-bs-toggle="modal" data-bs-target="#addNewParameterModal">
							<i class="fa fa-plus"></i> Add new Parameter
						</button>
						<div></div>
						<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-add-new-item" data-bs-toggle="modal" data-bs-target="#addNewParameterModal">
							<i class="fa fa-plus"></i> Add new Perent Parameter
						</button> 
					</div>
					@endCompanyRole
					<div class="card-body overflow-auto">
					<legend><small class="d-flex justify-content-end" style="padding-right: 20px;"><span class="badge badge-glow bg-success">A</span>&nbsp;&nbsp;Active&nbsp;&nbsp;<span class="badge badge-glow bg-danger">I</span>&nbsp;&nbsp;Inactive</small></legend>
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>TYPE</th>
									<th>Value</th>
									<th>Description</th>
									<th>Tech Description</th>
									<th>Create By/Date</th>
									<th>Updated By/Date</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- add new address modal -->
	<div class="modal fade" id="addNewParameterModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center">Add Parameter</p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					

					<form action="{{ route('company.parameter.store') }}" id="add-parameterForm" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<div class="col-12 div_para_parent_id">
							<x-select name="para_parent_id" :required="false"
								lable="{{ __('admin::locale.parameter_type') }}">
								<option value="">-- select --</option>
								@foreach ($pera_parent_list as $list)
									<option value="{{ $list->para_id }}">{{ $list->para_value }}</option>
								@endforeach
							</x-select>
						</div>
						<div class="col-6">
							<x-input name="para_value" lable="{{ __('admin::locale.parameter_value') }}"></x-input>
						</div>
						<div class="col-6">
							<x-input name="para_sort_order" type="number" min="0"
								lable="{{ __('admin::locale.parameter_short_order') }}" data-numberonly></x-input>
						</div>
						<div class="col-12">
							<label class="form-label">{{ __('admin::locale.parameter_desc') }}</label>
							<textarea name="para_desc" class="form-control" required></textarea>
						</div>

						<div class="col-12">
							<label class="form-label">{{ __('admin::locale.parameter_tech_desc') }}</label>
							<textarea name="para_tech_desc" class="form-control" required></textarea>
						</div>
						<div class="col-12">
							<x-select name="status" lable="{{ __('admin::locale.parameter_status') }}">
								<option value="A">Active</option>
								<option value="D">Deactive</option>
							</x-select>
						</div>

						<div class="col-12 text-center">
							<button type="submit" class="btn btn-primary me-1 mt-2">Save Changes</button>
							<button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal"
								aria-label="Close">
								Cancle
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- / add new address modal -->
	<!-- add new edit modal -->
	<div class="modal fade" id="editParameterModal" tabindex="-1" aria-labelledby="editParameterTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<p class="address-subtitle text-center mb-2 pb-75">Update Parameter</p>

					<form id="edit-form" action="{{ route('company.parameter.update') }}" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="para_id">
						<div class="col-12 div_para_parent_id">
							<x-select name="para_parent_id" :required="false"
								lable="{{ __('admin::locale.parameter_type') }}">
							</x-select>
						</div>
						<div class="col-6">
							<x-input name="para_value" lable="{{ __('admin::locale.parameter_value') }}"></x-input>
						</div>
						<div class="col-6">
							<x-input name="para_sort_order" type="number" min="0"
								lable="{{ __('admin::locale.parameter_short_order') }}"></x-input>
						</div>
						<div class="col-12">
							<label class="form-label">{{ __('admin::locale.parameter_desc') }}</label>
							<textarea name="para_desc" class="form-control" required></textarea>
						</div>

						<div class="col-12">
							<label class="form-label">{{ __('admin::locale.parameter_tech_desc') }}</label>
							<textarea name="para_tech_desc" class="form-control" required></textarea>
						</div>
						<div class="col-12">
							<x-select name="status" lable="{{ __('admin::locale.parameter_status') }}">
								<option value="A">Active</option>
								<option value="D">Deactive</option>
							</x-select>
						</div>

						<div class="col-12 text-center">
							<button type="submit" class="btn btn-primary me-1 mt-2">Save Changes</button>
							<button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal"
								aria-label="Close">
								Cancle
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- / add new address modal -->
@endsection

@include('company::layouts.panels.datatable')

@include('admin::layouts.panels.pickers')

@include('company::layouts.panels.formvalidation')
@push('page-js')
	<script type="text/javascript">
		$(".filter-body").css("display", "none");
	   	$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			$('#status').select2();
			var table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.parameter.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var item_data 		= $('input[name=param_datepicker]').val();
						var start_date 		= item_data.split("to")[0];
						var end_date 		= item_data.split("to")[1];
						d.parameter_type 	= $('select[name=parameter_type] option:selected').val(),
						d.value 			= $('input[name=value]').val(),
						d.parameter_desc 	= $('input[name=parameter_desc]').val(),
						d.start_date 		= start_date,
						d.end_date 			= end_date,
						d.status 			= $('select[name=status] option:selected').val()
					}
				},
				columns: [
					{ data: 'para_id', name: 'para_id' },
					{ data: 'para_parent_name', name: 'para_parent_name' },
					{ data: 'para_value', name: 'para_value' },
					{ data: 'para_desc', name: 'para_desc' },
					{ data: 'para_tech_desc', name: 'para_tech_desc' },
					{ data: 'create_by_wit_date', name: 'create_by_wit_date' },
					{ data: 'update_by_with_date', name: 'update_by_with_date' },
					{ data: 'status', name: 'status' },
					{ data: 'action', name: 'action', orderable: false, searchable: false }
				],
				columnDefs: [{
					"defaultContent": "-",
					"targets": "_all"
				}]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=parameter_desc]').val('');
				$('input[name=value]').val('');
				$('select[name=parameter_type]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw();
			});

			$(document).on('click', '.btn-addnewparameter', function() {
				validator = $("form#add-parameterForm").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				$('#addNewParameterModal .div_para_parent_id').hide();
				$('#addNewParameterModal #para_parent_id').prop('disabled', true);
				$("#addNewParameterModal").modal('show');
			});
			$(document).on('click', '.btn-addnewparentparameter', function() {
				validator = $("form#add-parameterForm").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				$('#addNewParameterModal .div_para_parent_id').show();
				$('#addNewParameterModal #para_parent_id').prop('disabled', false);
				$('#addNewParameterModal .div_para_parent_id').find('select').attr('required', 'required');
				$('#para_parent_id').select2();
				$("#addNewParameterModal").modal('show');
			});


			$('#start_date').flatpickr({
				altInput: true,
				altFormat: "F j, Y",
				dateFormat: "Y-m-d",
				allowInput: false,
			});
			$('#end_date').flatpickr({
				altInput: true,
				altFormat: "F j, Y",
				dateFormat: "Y-m-d",
				allowInput: false,
			});

			$("#status").select2();

			$(document).on('click', '.btn-edit', function(e) {

				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.parameter-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
				}, function(response) {
					let row=response.data;
					$('.div_para_parent_id').hide();
					if (row.para_parent_id > 0) {
						$('.div_para_parent_id').show();
						console.log(row.para_parent_id);
						MyApp.Ajax({
							url: "{{ route('company.para.paranet.list')}}",
							method:'POST'
						}, function(res) {
							console.log(res);
							MyApp.SelectSkaleton({
								data: res,
								Target: '#edit-form select[name="para_parent_id"]'
							});
							$('#edit-form select[name="para_parent_id"]').select2();
						});
					}

					$('#edit-form input[name="para_id"]').val(row.para_id);
					$('#edit-form select[name="para_parent_id"] option[value="' + row
						.para_parent_id + '"]').prop('selected', true).change();
					$('#edit-form input[name="para_value"]').val(row.para_value);
					$('#edit-form input[name="para_sort_order"]').val(row.para_sort_order);
					$('#edit-form textarea[name="para_desc"]').val(row.para_desc);
					$('#edit-form textarea[name="para_tech_desc"]').val(row.para_tech_desc);
					$('#edit-form select[name="status"] option[value="' + row.status + '"]')
						.prop('selected', true).change();
				});
				$("#editParameterModal").modal('show');
			});

			MyApp.Delete({
				url: '{{ route('company.parameter.destroy') }} '
			}, function(response) {
				table.ajax.reload();
			});
		});
	</script>
@endpush
