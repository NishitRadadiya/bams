@extends('company::layouts/layout')

@section('title', 'State')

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
									<x-input lable="State" name="name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="ho_approval">Country</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Country" name="country_id">
										<option value="">Select Country</option>
										@foreach ($countries as $country)
											<option value="{{ $country['country_id'] }}">{{ $country['country_name'] }}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-2">
									<x-select lable="Status" name="status" :required="false">
										<option value="">select option</option>
										<option value="A">Active</option>
										<option value="I">Inactive</option>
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
						<div class="col-md-6 pull-left">
							<h4 class="card-title"><strong>State List</strong></h4>
						</div>
						<div class="col-md-6">
							<div class="col-md-12 pb-1 text-end">
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-addNewStateModal" data-bs-toggle="modal" data-bs-target="#StateModal">
									<i class="fa fa-plus"></i> Create State 
								</button> 
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>State</th>
									<th>Country</th>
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

	<!-- add and edit new City modal -->
	<div class="modal fade" id="StateModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center maintitle"></p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<form id="state-form" action="" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="id">
						<div class="col-12">
							<x-input name="state_name" id="state_name" lable="State"></x-input>
						</div>
						
                        <div class="col-12">
							<x-select name="country_id" lable="Country">
								<option value="">Select Country</option>
								@foreach ($countries as $country)
									<option value="{{ $country['country_id'] }}">{{ $country['country_name'] }}</option>
								@endforeach
							</x-select>
						</div>
						<div class="col-12">
							<x-select name="status" lable="Status">
								<option value="A">Active</option>
								<option value="I">InActive</option>
							</x-select>
						</div>
						<div class="col-12 text-center">
							<button type="button" class="btn btn-primary me-1 mt-2" onclick="storeState();">Save Changes</button>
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
					url: "{{ route('company.state.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.name 			= $('input[name=name]').val(),
						d.country_id = $('select[name=country_id]').val(),
						d.status = $('select[name=status]').val()
					}
				},
				columns: [	{ data: 'state_id', name: 'state_id' },
							{ data: 'state_name', name: 'state_name' },
                            { data: 'country_name', name: 'country_name' },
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
				$('select[name=country_id]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
                
				table.draw()
			});
			$(document).on('click', '.btn-addNewStateModal', function() {
				$('p.maintitle').text('Add City');
				validator = $("form#state-form").validate();x
				validator.resetForm();
				$("#state-form")[0].reset();
				$("#state-form > input[name=id]").val('');
				$("form#state-form").find('select').val('').trigger('change');
				$("input ,select ,textarea").removeClass("error");
				$("#StateModal").modal('show');
			});
			
			$(document).on('click', '.btn-edit', function(e) {
				$('p.maintitle').text('Edit State');
				validator = $("form#state-form").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.state-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
                   
				}, function(response) {
					let row=response.data;

					$('#state-form input[name="id"]').val(row.state_id);
					$('#state-form input[name="state_name"]').val(row.state_name);
                    $('#state-form select[name="country_id"] option[value="' + row.country_id + '"]')
                    .prop('selected', true).change();
				});
				$("#StateModal").modal('show');
			});
		});
		function storeState() {
			var valid = $("#state-form").valid();
			if(valid) {
				var data = $('#state-form').serialize();
				$.ajax({
					headers: {
				        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				    },
					method: 'POST',
					url: "{{ route('company.state-store') }}",
					data: data,
				}).done(function (data, textStatus, jqXHR) {
				    if(data.status) {
				    	$("#StateModal").modal('hide');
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
