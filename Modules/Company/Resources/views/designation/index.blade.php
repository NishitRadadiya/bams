@extends('company::layouts/layout')

@section('title', 'Designation')
<style>
.tooltips {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltips .tooltiptext {
  visibility: hidden;
  background-color: #f3f2f7;
  color: #fff;
  text-align: center;
  font-weight: 600;
  border-radius: 6px;
  position: absolute;
  z-index: 1;
  top: -5px;
  left: 100%;
  opacity: 0;
  transition: opacity 0.3s;
}

.tooltips .tooltiptext::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: #555 transparent transparent transparent;
}

.tooltips:hover .tooltiptext {
  visibility: visible;
  opacity: 1;
}
span.tooltiptext tr td {
	white-space: pre;
}
</style>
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
									<x-input lable="Designation" name="name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="ho_approval">Department</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Department" name="department_id">
										<option value="">Select Department</option>
										@foreach ($departments as $department)
											<option value="{{ $department['id'] }}">{{ $department['name'] }}</option>
										@endforeach
									</select>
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
						<div class="col-md-6 pull-left">
							<h4 class="card-title"><strong>Designation List</strong></h4>
						</div>
						<div class="col-md-6">
							<div class="col-md-12 pb-1 text-end">
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-addNewDesignationModal" data-bs-toggle="modal" data-bs-target="#DesignationModal">
									<i class="fa fa-plus"></i> Add Designation
								</button> 
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Name</th>
									<th>Department</th>
									<th>Reporting Designation</th>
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

	<!-- add and edit new Designation modal -->
	<div class="modal fade" id="DesignationModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center maintitle"></p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<form id="designation-form" action="" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="id">
						<div class="col-12">
							<x-input name="name" id="name" lable="Name"></x-input>
						</div>
						<div class="col-12">
							<x-select name="department_id" lable="Department">
								<option value="">Select Department</option>
								@foreach ($departments as $department)
									<option value="{{ $department['id'] }}">{{ $department['name'] }}</option>
								@endforeach
							</x-select>
						</div>
						<div class="col-12">
							<label class="form-label">Reporting Designation</label>
							<select class="form-control select2" multiple="multiple" data-allow-clear="true" name="reporting_designation_id[]" id="reporting_designation_id">
							</select>
						</div>
						<div class="col-12 text-center">
							<button type="button" class="btn btn-primary me-1 mt-2" onclick="storeDesignation();">Save Changes</button>
							<button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal"
								aria-label="Close">
								Cancel
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- end -->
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
				ajax: {
					url: "{{ route('company.designation.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.name 			= $('input[name=name]').val(),
						d.department_id = $('select[name=department_id]').val()
					}
				},
				columns: [	{ data: 'id', name: 'id' },
							{ data: 'name', name: 'name' },
							{ data: 'department', name: 'department' },
							{ data: 'reporting_to', name: 'reporting_to', width: "20%" },
							{ data: 'status', name: 'status' },
							{ data: 'action', name: 'action', orderable: false, searchable: false }
				],
			});
			$(document).on('click', '.btn-search', function() {
				table.draw();
			});
			$("#search_form").submit(function(e){
				e.preventDefault();
				table.draw();
				return false;
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=name]').val('');
				$('select[name=department_id]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
				table.draw()
			});
			$(document).on('click', '.btn-addNewDesignationModal', function() {
				$('p.maintitle').text('Add Designation');
				validator = $("form#designation-form").validate();
				validator.resetForm();
				$("#designation-form")[0].reset();
				$("#designation-form > input[name=id]").val('');
				$("form#designation-form").find('select').val('').trigger('change');
				$("input ,select ,textarea").removeClass("error");
				$("#DesignationModal").modal('show');
			});

			$('#reporting_designation_id').select2({
				tags: true,
				ajax: {
					url: "{{ route('company.designation.dropdown') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {terms: params.term}
						return query;
					},
					processResults: function(data) {
						var response 	= $.map(data, function (designationData) {
							designationData.id 		= designationData.id;
							designationData.text 	= designationData.name;
							return designationData;
						});
						return {
							results: response
						}
					}
				}
			});
			
			$(document).on('click', '.btn-edit', function(e) {
				$('p.maintitle').text('Edit Designation');
				validator = $("form#designation-form").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.designation-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
				}, function(response) {
					let row=response.data;
					$('#designation-form input[name="id"]').val(row.id);
					$('#designation-form input[name="name"]').val(row.name);
					$('#designation-form select[name="department_id"] option[value="' + row.department_id + '"]')
						.prop('selected', true).change();
					var PreSelectedDesignations 	= $('#reporting_designation_id');
					var selectedValues 	 			= new Array();
					PreSelectedDesignations.empty().html('');
					$.each(row.reporting_to, function(key, uname) {
						var option = new Option(uname.reporting_designation,uname.id, true, true);
						PreSelectedDesignations.append(option).trigger('change');
					});
				});
				$("#DesignationModal").modal('show');
			});
		});
		function storeDesignation() {
			var valid = $("#designation-form").valid();
			if(valid) {
				var data = $('#designation-form').serialize();
				$.ajax({
					headers: {
				        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				    },
					method: 'POST',
					url: "{{ route('company.designation-store') }}",
					data: data,
				}).done(function (data, textStatus, jqXHR) {
				    if(data.status) {
				    	$("#DesignationModal").modal('hide');
 						MyApp.alert({type:'success',message:data.msg});
				    	$('.datatable').DataTable().draw();
				    }
				})
				.fail(function (jqXHR, textStatus, errorThrown) {
					MyApp.alert({type:'error',message:jqXHR.responseJSON.errors});
					return false;
				});
			}
		}
	</script>
@endpush
