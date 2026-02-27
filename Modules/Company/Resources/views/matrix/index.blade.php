@extends('company::layouts/layout')

@section('title', 'Matrix')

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
									<x-input lable="Employee Code" name="empcode" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="Employee Name" name="empname" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="procurement_type">Procurement Type</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Procurement Type" name="procurement_type">
										<option value="" >Select Option</option>
										@if(!empty($CostTypeList))
											@foreach($CostTypeList as $key=>$value)
												@if($value["para_id"] != ALL_PARAMETER)
													<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
												@endif
											@endforeach
										@endif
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
							<h4 class="card-title"><strong>Matrix List</strong></h4>
						</div>
						<div class="col-md-6">
							<div class="col-md-12 pb-1 text-end">
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-addNewMatrixModal" data-bs-toggle="modal" data-bs-target="#MatrixModal">
									<i class="fa fa-plus"></i> Add Matrix
								</button> 
							</div>
						</div>
					</div>
					<div class="card-body overflow	-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Employee Code</th>
									<th>Employee Name</th>
									<th>Procurement Type</th>
									<th>Price Limit</th>
									<th>Created By</th>
									<th>Updated By</th>
									<th>Created Date</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- add and edit new Matrix modal -->
	<div class="modal fade" id="MatrixModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center maintitle"></p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<form id="matrix-form" action="" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="id">
						<div class="col-12">
							<label class="form-label" for="user_id"><span class="text-danger">*</span>Company User</label>
							<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Company User" name="user_id" required>
								<option value="">Select Company User</option>
								@foreach ($users as $user)
									<option value="{{ $user['companyuserid'] }}">{{$user['firstname'].' '.$user['lastname']}}</option>
								@endforeach
							</select>
						</div>
						<div class="col-12">
							<span class="text-danger">*</span>
							<label class="form-label" for="procurement_type">Procurement Type</label>
							<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Procurement Type" name="procurement_type" required>
								<option value="" >Select Option</option>
								@if(!empty($CostTypeList))
									@foreach($CostTypeList as $key=>$value)
										@if($value["para_id"] != ALL_PARAMETER)
											<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
										@endif
									@endforeach
								@endif
							</select>
						</div>
						<div class="col-12">
							<div class="row">
								<div class="col-md-6">
									<x-input type="number" name="price_limit" id="price_limit" lable="Price Limit" :required="true"></x-input>
								</div>
								<div class="col-md-6">
									<div style="padding-top: 30px;padding-left: 40px;">
										<label class="form-label" for="no_limit">No Limit</label>
										<input type="checkbox" name="no_limit" id="no_limit" class="form-check-input">
									</div>
								</div>
							</div>
						</div>
						<div class="col-12 text-center">
							<button type="button" class="btn btn-primary me-1 mt-2" onclick="storeMatrix();">Save Changes</button>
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
			$(document).find('#no_limit').on('change', function() {
				if ($(this).is(':checked')) {
					$('#price_limit').val('');
					$('label#price_limit-error').hide();
					$('#price_limit').removeClass('error');
					$('#price_limit').attr('disabled', 'disabled');
				} else {
					$('#price_limit').removeAttr('disabled');
				}
			});
			var table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.matrix.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.empcode 			= $('input[name=empcode]').val(),
						d.empname 			= $('input[name=empname]').val(),
						d.procurement_type 	= $('select[name=procurement_type]').val()
					}
				},
				columns: [	{ data: 'id', name: 'id' },
							{ data: 'user_emp_code', name: 'user_emp_code' },
							{ data: 'user_name', name: 'user_name' },
							{ data: 'procurement_type', name: 'procurement_type' },
							{ data: 'price_limit', name: 'price_limit' },
							{ data: 'created_by_name', name: 'created_by_name' },
							{ data: 'updated_by_name', name: 'updated_by_name' },
							{ data: 'created_date', name: 'created_date' },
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
				$('input[name=empcode]').val('');
				$('input[name=empname]').val('');
				$('select[name=procurement_type]').val(null).trigger('change').select2();
				table.draw()
			});
			$(document).on('click', '.btn-addNewMatrixModal', function() {
				$('p.maintitle').text('Add Matrix');
				validator = $("form#matrix-form").validate();
				validator.resetForm();
				$("#matrix-form")[0].reset();
				$("#matrix-form > input[name=id]").val('');
				$("form#matrix-form").find('select').val('').trigger('change');
				$("input ,select ,textarea").removeClass("error");
				$("#matrix-form > input[name=price_limit]").removeAttr('disabled');
				$("#MatrixModal").modal('show');
			});
			
			$(document).on('click', '.btn-edit', function(e) {
				$('p.maintitle').text('Edit Matrix');
				validator = $("form#matrix-form").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.matrix-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
				}, function(response) {
					let row=response.data;
					$('#matrix-form input[name="id"]').val(row.id);
					$('#matrix-form input[name="price_limit"]').val(row.price_limit);
					$('#matrix-form select[name="procurement_type"] option[value="' + row.procurement_type + '"]')
					 	.prop('selected', true).change();
					$('#matrix-form select[name="user_id"] option[value="' + row.user_id + '"]')
						.prop('selected', true).change();
					if(row.price_limit=='NA'){
						$('#price_limit').val('');
						$('#price_limit').attr('disabled', 'disabled');
						$('#matrix-form input[type="checkbox"]').prop('checked', true);
					}
				});
				$("#MatrixModal").modal('show');
			});
		});
		function storeMatrix() {
			var valid = $("#matrix-form").valid();
			if(valid) {
				var data = $('#matrix-form').serialize();
				$.ajax({
					headers: {
				        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				    },
					method: 'POST',
					url: "{{ route('company.matrix-store') }}",
					data: data,
				}).done(function (data, textStatus, jqXHR) {
				    if(data.status) {
				    	$("#MatrixModal").modal('hide');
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
		MyApp.Delete({
			url: '{{ route("company.matrix.delete") }} '
		}, function(response) {
			$('.datatable').DataTable().draw();
		});
	</script>
@endpush
