@extends('company::layouts/layout')

@section('title', 'Vendor')

@section('content')
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="col-12">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">

						<div class="card card-body">
							<div class="row">
								<div class="col-md-3">
									<div class="mb-1">
										<label class="form-label" for="#status">Status</label>
										<div class="position-relative"><select class="select2 form-select" data-allow-clear="true" data-placeholder="Select Status" name="status" id="status" tabindex="0" aria-hidden="false">
											<option value="">select option</option>
											<option value="1">Used</option>
											<option value="0">Not Used</option>
										</select></div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="mb-1">
										<label class="form-label" for="Keyword">Keyword</label>
										<input type="text" class="form-control " id="keyword" name="keyword">
									</div>
								</div>
								<div class="col-md-3">
									<label class="form-label" for="fp-range">Date</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="reference_generate_datepicker"/>
								</div>
								<div class="col-md-2 p-t-25">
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
							<h4 class="card-title"><strong>Reference Number List</strong></h4>
						</div>
						<div class="col-md-6 pull-right">
							@CompanyRole(2011)
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect" data-bs-toggle="modal" data-bs-target="#generateReferenceModal">
									Generate Reference No.
								</button>
							@endCompanyRole
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>VENDOR NAME</th>
									<th>MOBILE</th>
									<th>REFERENCE NO</th>
									<th>PAYMENT TERM</th>
									<th>STATUS</th>
									<th>CREATED BY</th>
									<th>CREATED AT</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
	@include('company::vendor.generate-reference-num')
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.vendor.get-reference-no') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					type: "POST",
					data: function(d) {
						var ref_gen_date= $('input[name=reference_generate_datepicker]').val();
						var start_date 	= ref_gen_date.split("to")[0];
						var end_date 	= ref_gen_date.split("to")[1];
						d.keyword 		= $('input[name=keyword]').val(),
						d.status 		= $('select[name=status] option:selected').val(),
						d.start_date 	= start_date,
						d.end_date 		= end_date
					}
				},
				columns: [
					{ data: 'id', name: 'id'},
					{ data: 'vendor_name', name: 'vendor_name'},
					{ data: 'mobile', name: 'mobile'},
					{ data: 'reference_no', name: 'reference_no'},
					{ data: 'payment_terms_name', name: 'payment_terms'},
					{ data: 'status', name: 'status' },
					{ data: 'created_by_name', name: 'created_by_name', },
					{ data: 'created_at', name: 'created_at', }
				],

			});
			$(document).on('click', '.btn-search', function() {
				table.draw();
			});
			$(document).on('click', '.btn-reset', function() {
				$('#status').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw();
			});

			$(function() {
				$("form#generateReferenceNo").submit(function(event){
					event.preventDefault();
					$.ajax({
						type: "POST",
						url: '{{route("company.vendor.sendReferenceNo")}}',
						data: $(this).serialize(),
						success: function (response) {
							if (response.code == <?php echo SUCCESS ?>) {
								$('#generateReferenceModal').modal('toggle');
								MyApp.alert({type:response.type,message:response.msg})
								$("form#generateReferenceNo")[0].reset();
								// $('#custom_toast').addClass('show')
								// $('#custom_toast_title').html(response.msg);
								// $('#success_toast_icon').removeClass('d-none');
								// $('#failed_toast_icon').addClass('d-none');
								// $('#generateReferenceNo').hide();
								table.draw();
							} else {
								$('#generateReferenceModal').modal('toggle');
								MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
								$("form#generateReferenceNo")[0].reset();
								// $('#custom_toast').addClass('show')
								// $('#custom_toast_title').html(response.msg);
								// $('#failed_toast_icon').removeClass('d-none');
								// $('#success_toast_icon').addClass('d-none');
							}
						},
						error: function (errorResponse) {
							var i =0
							$.each(errorResponse.responseJSON.msg, function( index, value ) {
								$("#"+index+"_msg").html(value);
								$("#"+index+"_msg").css("color","#ff0000");
								i++;
							});
						}
					});
				});
			});

		});

	</script>
@endpush
