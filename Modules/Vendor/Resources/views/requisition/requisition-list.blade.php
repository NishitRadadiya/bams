@extends('vendor::layouts/layout')

@section('title', 'Requisition')

@section('content')
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="row">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<div class="row">
							<div class="col-md-2">
								<x-input lable="{{ __('vendor::requisition.requisition_no') }}" name="requisition_no" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="{{ __('vendor::requisition.requisition_title') }}" name="requisition_title" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<label class="form-label" for="fp-range">{{ __('vendor::requisition.date') }}</label>
								<input type="text" id="fp-range" class="form-control flatpickr-range" name="requisition_datepicker"/>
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
							<h6>{{ __('vendor::requisition.requisition_list') }}</h6>
							<span><strong>{{ __('message.QUOTATION_HINT') }}</strong></span>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="requisition-list" class="datatables-basic datatable table">
						<thead>
							<tr>
								<th>#</th>
								<th>{{ __('vendor::requisition.requisition_no') }}</th>
								<th>{{ __('vendor::requisition.requisition_title') }}</th>
								<th>{{ __('vendor::requisition.requisition_branch_title') }}</th>
								<th>{{ __('vendor::requisition.requisition_last_action_on') }}</th>
								<th>ACTION</th>
							</tr>
						</thead>
						</table>
					</div>
				</div>
			</div>
			<div class="modal fade" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="requisition_title"></h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
						</div>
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
		var table;
		var user_type 	= "{{ $user_type }}";
		var url 		= ({{ $user_type }} == <?php echo VENDOR_TYPE ?>)?"{{ route('vendor.get-requisition-data') }}" : "{{ route('company.users.requsition.get-requisition-data') }}";
		$(function() {
			table = $('#requisition-list').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				"lengthMenu": [10, 25, 50, 100],
				ajax: {
					url: url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data: function(d) {
						var requisition_datepicker 	= $('input[name=requisition_datepicker]').val();
						var start_date 				= requisition_datepicker.split("to")[0];
						var end_date 				= requisition_datepicker.split("to")[1];
						
						d.requisition_no 	= $('input[name=requisition_no]').val(),
						d.title = $('input[name=requisition_title]').val(),
						d.stage_name 		= 1,
						d.is_approval 		= 1,
						d.start_date 		= start_date,
						d.end_date 			= end_date
					}
				},
				columns: [
					{ data: 'id', name: 'id'},
					{ data: 'requisition_no', name: 'requisition_no'},
					{ data: 'title', name: 'title'},
					{ data: 'company_branch_title', name: 'company_branch_title'},
					{ data: 'status_at', name: 'status_at'},
					{ data: 'action', name: 'action', orderable: false, searchable: false}
				],

			});
			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=requisition_no]').val('');
				$('input[name=requisition_title]').val('');
				$('select[name=date_status]').val(null).trigger('change').select2();
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw()
			});
		});

		function modalForm(_this) {
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#openViewModal').find('#requisition_title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
			});			
		}

	</script>
@endpush
