@extends('company::layouts/layout')

@section('title', 'Company Projects')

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
									<label class="form-label" for="ho_approval">Project Category</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Project Category" name="para_category_id">
										<option value="">Select Project Category</option>
										@foreach ($ProjectCategories as $ProjectCategory)
											<option value="{{ $ProjectCategory['para_id'] }}">{{ $ProjectCategory['para_value'] }}</option>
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
							<h4 class="card-title"><strong>Company Project List</strong></h4>
						</div>
						<div class="col-md-6">
							<div class="col-md-12 pb-1 text-end">
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-AddEditModal" data-bs-toggle="modal" data-bs-target="#AddEditModal">
									<i class="fa fa-plus"></i> Add New Project
								</button> 
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Category</th>
									<th>Title</th>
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

	<!-- add and edit new Role modal -->
	<div class="modal fade" id="AddEditModal" tabindex="-1" aria-labelledby="addNewAddressTitle" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center maintitle"></p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<form id="AddEdit-form" action="" method="POST" autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="id">
						<div class="col-12">
							<x-input name="project_title" id="project_title" lable="Project Title"></x-input>
						</div>
						<div class="col-12">
							<label class="form-label" for="ho_approval">Project Category</label>
							<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Project Category" name="para_category_id">
								<option value="">Select Project Category</option>
								@foreach ($ProjectCategories as $ProjectCategory)
									<option value="{{ $ProjectCategory['para_id'] }}">{{ $ProjectCategory['para_value'] }}</option>
								@endforeach
							</select>
						</div>
						<div class="col-12">
							<label class="form-label" for="ho_approval">Status</label>
							<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Status" name="para_status_id">
								<option value="">Select Status</option>
								@foreach ($ProjectStatus as $Status)
									<option value="{{ $Status['para_id'] }}">{{ $Status['para_value'] }}</option>
								@endforeach
							</select>
						</div>
						<div class="col-12 text-center">
							<button type="button" class="btn btn-primary me-1 mt-2" onclick="javascript:saveRecord()">Save Changes</button>
							<button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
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
			var table = $('.datatable').DataTable({	"order": [[ 0, "desc" ]],
													processing: true,
													serverSide: true,
													"searching": false,
													dom: '<"top"li>rt<"bottom"fp><"clear">',
													ajax: {
														url: "{{ route('company.company-projects.list') }}",
														headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
														type: "POST",
														data: function(d) {
															d.para_category_id = $('select[name=para_category_id]').val()
														}
													},
													columns: [	{ data: 'id', name: 'id' },
																{ data: 'ProjectCategory', name: 'ProjectCategory' },
																{ data: 'project_title', name: 'Title' },
																{ data: 'status', name: 'status' },
																{ data: 'action', name: 'action', orderable: false, searchable: false }
													]});
			$(document).on('click', '.btn-search', function() {
				table.draw();
			});
			$("#search_form").submit(function(e){
				e.preventDefault();
				table.draw();
				return false;
			});
			$(document).on('click', '.btn-reset', function() {
				$('select[name=para_category_id]').val(null).trigger('change').select2();
				table.draw()
			});
			$(document).on('click', '.btn-AddEditModal', function() {
				$('p.maintitle').text('Add New Project');
				validator = $("form#AddEdit-form").validate();
				validator.resetForm();
				$("#AddEdit-form")[0].reset();
				$("#AddEdit-form > input[name=id]").val('');
				$("form#AddEdit-form").find('select').val('').trigger('change');
				$("input ,select ,textarea").removeClass("error");
				$("#AddEditModal").modal('show');
			});
			$(document).on('click', '.btn-edit', function(e) {
				$('p.maintitle').text('Edit Company Project');
				validator = $("form#AddEdit-form").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.company-projects-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
				}, function(response) {
					let row=response.data;
					$('#AddEdit-form input[name="id"]').val(row.id);
					$('#AddEdit-form input[name="project_title"]').val(row.project_title);
					$('#AddEdit-form select[name="para_category_id"]').val(row.para_category_id).trigger('change').select2();
					$('#AddEdit-form select[name="para_status_id"]').val(row.para_status_id).trigger('change').select2();
				});
				$("#AddEditModal").modal('show');
			});
		});
		function saveRecord() {
			var valid = $("#AddEdit-form").valid();
			if(valid) {
				var data = $('#AddEdit-form').serialize();
				$.ajax({
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					method: 'POST',
					url: "{{ route('company.company-projects-store') }}",
					data: data,
				}).done(function (data, textStatus, jqXHR) {
				    if(data.status) {
				    	$("#AddEditModal").modal('hide');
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
