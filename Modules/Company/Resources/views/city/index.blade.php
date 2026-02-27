@extends('company::layouts/layout')

@section('title', 'City')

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
									<x-input lable="City" name="name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="ho_approval">State</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select State" name="state_id">
										<option value="">Select State</option>
										@foreach ($states as $state)
											<option value="{{ $state['state_id'] }}">{{ $state['state_name'] }}</option>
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
							<h4 class="card-title"><strong>City List</strong></h4>
						</div>
						<div class="col-md-6">
							<div class="col-md-12 pb-1 text-end">
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-addNewCityModal" data-bs-toggle="modal" data-bs-target="#CityModal">
									<i class="fa fa-plus"></i> Add City
								</button> 
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>City</th>
									<th>State</th>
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
	<div class="modal fade" id="CityModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header bg-transparent">
					<p class="address-subtitle text-center maintitle"></p>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body pb-5 px-sm-4 mx-50">
					<form id="city-form" action="" method="POST"
						autocomplete="off" class="row gy-1 gx-2 form-validation">
						@csrf
						<input type="hidden" name="id">
						<div class="col-12">
							<x-input name="city" id="city" lable="City"></x-input>
						</div>
						
                        <div class="col-12">
							<x-select name="state_id" lable="State">
								<option value="">Select State</option>
								@foreach ($states as $state)
									<option value="{{ $state['state_id'] }}">{{ $state['state_name'] }}</option>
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
							<button type="button" class="btn btn-primary me-1 mt-2" onclick="storeCity();">Save Changes</button>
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
					url: "{{ route('company.city.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.name 			= $('input[name=name]').val(),
						d.state_id = $('select[name=state_id]').val(),
						d.status = $('select[name=status]').val()
					}
				},
				columns: [	{ data: 'city_id', name: 'city_id' },
							{ data: 'city', name: 'city' },
							{ data: 'state', name: 'state' },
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
				$('select[name=state_id]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
                
				table.draw()
			});
			$(document).on('click', '.btn-addNewCityModal', function() {
				$('p.maintitle').text('Add City');
				validator = $("form#city-form").validate();x
				validator.resetForm();
				$("#city-form")[0].reset();
				$("#city-form > input[name=id]").val('');
				$("form#city-form").find('select').val('').trigger('change');
				$("input ,select ,textarea").removeClass("error");
				$("#CityModal").modal('show');
			});
			
			$(document).on('click', '.btn-edit', function(e) {
				$('p.maintitle').text('Edit City');
				validator = $("form#city-form").validate();
				validator.resetForm();
				$("input ,select ,textarea").removeClass("error");
				MyApp.Ajax({
					method: 'POST',
					url: "{{ route('company.city-show') }}",
					arg: {
						id: ($(this).val() != null) ? $(this).val() : null,
					}
                   
				}, function(response) {
					let row=response.data;

					$('#city-form input[name="id"]').val(row.city_id);
					$('#city-form input[name="city"]').val(row.city);
					$('#city-form input[name="state"]').val(row.state);
                    $('#city-form select[name="state_id"] option[value="' + row.state_id + '"]')
                    .prop('selected', true).change();
				});
				$("#CityModal").modal('show');
			});
		});
		function storeCity() {
			var valid = $("#city-form").valid();
			if(valid) {
				var data = $('#city-form').serialize();
				$.ajax({
					headers: {
				        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				    },
					method: 'POST',
					url: "{{ route('company.city-store') }}",
					data: data,
				}).done(function (data, textStatus, jqXHR) {
				    if(data.status) {
				    	$("#CityModal").modal('hide');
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
