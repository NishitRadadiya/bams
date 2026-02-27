@extends('company::layouts/layout')

@section('title', 'Department')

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
									<x-input lable="Department" name="name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="status">Status</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Status" name="status">
										<option value="">Select Status</option>
										<option value="0">Pending</option>
										<option value="1">Active</option>
									</select>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="ho_approval">HO Approval</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select HO Approval" name="ho_approval">
										<option value="">Select HO Approval</option>
										<option value="1">Yes</option>
										<option value="0">No</option>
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
							<h4 class="card-title"><strong>Department List</strong></h4>
						</div>
						<div class="col-md-6">
							<div class="col-md-12 pb-1 text-end">
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-addNewDepartmentModal" data-bs-toggle="modal" data-bs-target="#DepartmentModal">
									<i class="fa fa-plus"></i> Add Department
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
									<th>Status</th>
									<th>Ho Approval</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- add and edit new Department modal -->
	<div class="modal fade" id="DepartmentModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center maintitle"></p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<form id="department-form" action="" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="id">
						<div class="col-12">
							<x-input name="name" id="name" lable="Name"></x-input>
						</div>
						<div class="col-12">
							<x-select name="status" lable="Status">
								<option value="">Select Option:</option>
								<option value="1">Active</option>
								<option value="0">InActive</option>
							</x-select>
						</div>
						<div class="col-12">
							<x-select name="ho_approval" lable="HO Approval">
								<option value="">Select Option:</option>
								<option value="1">Yes</option>
								<option value="0">No</option>
							</x-select>
						</div>
						<div class="col-12 text-center">
							<button type="button" class="btn btn-primary me-1 mt-2" onclick="storeDepartment();">Save Changes</button>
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
		//$(".filter-body").css("display", "none");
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
					url: "{{ route('company.department.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.name 			= $('input[name=name]').val(),
						d.status 		= $('select[name=status]').val(),
						d.ho_approval 	= $('select[name=ho_approval]').val()
					}
				},
				columns: [	{ data: 'id', name: 'id' },
							{ data: 'name', name: 'name' },
							{ data: 'status', name: 'status' },
							{ data: 'ho_approval', name: 'ho_approval' },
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
				$('select[name=status]').val(null).trigger('change').select2();
				$('select[name=ho_approval]').val(null).trigger('change').select2();
				table.draw()
			});
			$(document).on('click', '.btn-addNewDepartmentModal', function() {
				$('p.maintitle').text('Add Department');
				validator = $("form#department-form").validate();
				validator.resetForm();
				$("#department-form")[0].reset();
				$("#department-form > input[name=id]").val('');
				$("form#department-form").find('select').val('').trigger('change');
				$("input ,select ,textarea").removeClass("error");
				$("#DepartmentModal").modal('show');
			});
			
			$(document).on('click', '.btn-edit', function(e) {
				$('p.maintitle').text('Edit Department');
				validator = $("form#department-form").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.department-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
				}, function(response) {
					let row=response.data;

					$('#department-form input[name="id"]').val(row.id);
					$('#department-form input[name="name"]').val(row.name);
					$('#department-form select[name="status"] option[value="' + row.status + '"]')
						.prop('selected', true).change();
					$('#department-form select[name="ho_approval"] option[value="' + row.ho_approval + '"]')
						.prop('selected', true).change();
				});
				$("#DepartmentModal").modal('show');
			});
		});
		function storeDepartment() {
			var valid = $("#department-form").valid();
			if(valid) {
				var data = $('#department-form').serialize();
				$.ajax({
					headers: {
				        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				    },
					method: 'POST',
					url: "{{ route('company.department-store') }}",
					data: data,
				}).done(function (data, textStatus, jqXHR) {
				    if(data.status) {
				    	$("#DepartmentModal").modal('hide');
 						MyApp.alert({type:'success',message:data.msg});
				    	$('.datatable').DataTable().draw();
				    }
				})
				.fail(function (jqXHR, textStatus, errorThrown) {
					MyApp.alert({type:'error',message:jqXHR.responseJSON.msg});
					return false;
				});
			}
		}
	</script>
@endpush
