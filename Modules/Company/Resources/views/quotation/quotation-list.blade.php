@extends('company::layouts/layout')

@section('title', 'Quotation')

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
								<div class="col-md-2">
									<x-input lable="{{ __('company::quotation.quotation_no') }}" name="quotation_no" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::quotation.requisition_no') }}" name="requisition_no" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::quotation.vendor_name') }}" name="vendor_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="shipping_address_id">Ship To</label>
									<select class="form-control" name="shipping_address_id" id="shipping_address_id">
									</select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">{{ __('company::quotation.date') }}</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="quotation_datepicker"/>
								</div>
								<div class="col-md-2 p-t-25">
									<button type="button" class="btn btn-sm btn-search btn-primary">
										<i class="fa fa-search"></i>
									</button>
									<button type="reset" class="btn btn-sm btn-reset btn-primary">
										<i class="fa fa-refresh"></i>
									</button>
									<button type="button" class="btn btn-sm btn-export btn-primary">
										<i class="fa fa-file-excel-o" aria-hidden="true"></i>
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
						<h4 class="card-title"><strong>Quotation List<strong></h4>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Q-NO</th>
									<th>REQ. NO</th>
									<th>REQ. TITLE</th>
									<th>COMPANY BRANCH</th>
									<th>VENDOR</th>
									<th>VENDOR BRANCH</th>
									<th>CREATED BY</th>
									<th>CREATED AT</th>
									<th>UPDATED AT</th>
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
	<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
				searching: false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.users.quotation.get-quotation-data') }}",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: function(d) {
						var quotation_datepicker 	= $('input[name=quotation_datepicker]').val();
						var start_date 				= quotation_datepicker.split("to")[0];
						var end_date 				= quotation_datepicker.split("to")[1];
						
						d.quotation_no 				= $('input[name=quotation_no]').val(),
						d.requisition_no 			= $('input[name=requisition_no]').val(),
						d.vendor_name 				= $('input[name=vendor_name]').val(),
						d.shipping_address_id 		= $('select[name=shipping_address_id] option:selected').val(),
						d.start_date 				= start_date,
						d.end_date 					= end_date					
					}
				},
				columns: [
					{ data: 'id', name: 'id'},
					{ data: 'quotation_no', name: 'quotation_no'},
					{ data: 'requisition_no', name: 'requisition_no'},
					{ data: 'requisition_title', name: 'requisition_title'},
					{ data: 'company_branch_title', name: 'company_branch_title'},
					{ data: 'vendor_name', name: 'vendor_name'},
					{ data: 'vendor_branch_title', name: 'vendor_branch_title'},
					{ data: 'vendor_name', name: 'vendor_name'},
					{ data: 'create_date', name: 'create_date'},
					{ data: 'update_date', name: 'update_date'},
					{ data: 'action', name: 'action', orderable: false, searchable: false},
				],

			});
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-export', function() {
				
				var quotation_datepicker = $('input[name=quotation_datepicker]').val();
				var start_date = quotation_datepicker.split("to")[0];
				var end_date = quotation_datepicker.split("to")[1];
				var url 		=  "{{ route('company.users.quotation.get-quotation-export') }}";

				var quotation_no 				= $('input[name=quotation_no]').val();
				var requisition_no 			= $('input[name=requisition_no]').val();
				var vendor_name 			= $('input[name=vendor_name]').val();
				var shipping_address_id 	= $('select[name=shipping_address_id] option:selected').val();
				var start_date 				= start_date;
				var end_date 				= end_date;
				
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						quotation_no 		: quotation_no,
						requisition_no 		: requisition_no,
						vendor_name 	: vendor_name,
						start_date 		: start_date,
						end_date 		: end_date
					},
					beforeSend: function () {
						$('.btn-export').prop('disabled', true);
						spinner.show();
						$(this).css({ 'opacity': '0.3' });
					},
					complete: function () {
						spinner.hide();
						$(this).css({ 'opacity': 'unset' });
					},
                    success: function(success) {
                    	var a = document.createElement("a");
						a.href = success.file; 
						a.download = success.name;
						document.body.appendChild(a);
						a.click();
						a.remove();
						$('.btn-export').prop("disabled", false);
                	},
					error:function(success) {
						$('.btn-export').prop("disabled", false);
					}
				});
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=quotation_no]').val('');
				$('input[name=requisition_no]').val('');
				$('input[name=vendor_name]').val('');
				$('select[name=shipping_address_id]').val('').change();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
			$(".view-details").click(function(){
				var dataURL 		= $(this).attr('data-url');
				var dataServiceType = $(this).attr('data-service-type');
				var title 			= $(this).attr('data-title');
				$('#openViewModal').find('.modal-title').html(title);
				$("#openViewModal").find('.modal-body').html("");
				$("#openViewModal").find('.modal-body').load(dataURL,function(){
					$('#openViewModal').modal("show");
				});
			});
			$('#shipping_address_id').select2({
				ajax: {
					url: "{{ route('company.autoComplateCompanyBranch') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(params) {
						var query = {terms: params.term,is_billing:0}
						return query;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(e) {
								return {
									text: e.ho_name,
									id: e.id,
								}
							})
						}
					}
				}
			});
		});
		function viewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});
			return true;
		}
	</script>
@endpush
