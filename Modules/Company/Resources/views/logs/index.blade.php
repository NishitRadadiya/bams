@extends('company::layouts/layout')

@section('title', 'Logs')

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
								<x-input lable="Action By" name="action_by" :required="false">
								</x-input>
							</div>
							<div class="col-md-3">
								<x-select lable="User Type" name="user_type" :required="false">
									<option value=''></option>
									<option value="{{COMPANY_USER_TYPE}}">Company</option>
									<option value="{{VENDOR_TYPE}}">Vendor</option>
								</x-select>
							</div>
							<div class="col-md-3">
								<x-select lable="Request From" name="request_from" :required="false">
									<option value=''></option>
									<option value="1">Web</option>
									<option value="0">Mobile</option>
								</x-select>
							</div>
							<div class="col-md-3">
								<x-select lable="Action" name="action" :required="false">
									<option value=""></option>
									@foreach($actions as $action_id=>$action_title)
									<option value="{{$action_id}}">{{$action_title}}</option>
									@endforeach;
								</x-select>
							</div>
							<div class="col-md-3">
								<label class="form-label" for="fp-range">{{ __('company::vendor_po.date') }}</label>
								<input type="text" id="fp-range" class="form-control flatpickr-range" name="log_datepicker" />
							</div>
							<div class="col-md-3 p-t-25">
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
					<div class="col-md-6 pull-left">
						<h4 class="card-title"><strong>Log List</strong></h4>
					</div>
				</div>
				<div class="card-body overflow-auto">
					<table class="datatables-basic datatable table">
						<thead>
							<tr>
								<th>#</th>
								<th>ip</th>
								<th>request from</th>
								<th>action by</th>
								<th>action</th>
								<th>action value</th>
								<th>remark</th>
								<th>log date</th>
							</tr>
						</thead>
					</table>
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
	$(".filter-body").css("display", "none");
	$(document).on('click', '.filter', function() {
		$(".filter-body").slideToggle("slow");
	});
	$(function() {
		var table = $('.datatable').DataTable({
			"order": [
				[0, "desc"]
			],
			processing: true,
			serverSide: true,
			"searching": false,
			dom: '<"top"li>rt<"bottom"fp><"clear">',
			ajax: {
				url: "{{ route('company.logs.list') }}",
				headers: {
					'X-CSRF-TOKEN': $('input[name="_token"]').val()
				},
				type: "POST",
				data: function(d) {
					var logdate_data = $('input[name=log_datepicker]').val();
					var start_date = logdate_data.split("to")[0];
					var end_date = logdate_data.split("to")[1];
					d.action_by = $('input[name=action_by]').val(),
						d.user_type = $('select[name=user_type] option:selected').val(),
						d.request_from = $('select[name=request_from] option:selected').val(),
						d.action = $('select[name=action] option:selected').val(),
						d.start_date = start_date,
						d.end_date = end_date
				}
			},
			columns: [{
					data: 'log_id',
					name: 'log_id'
				},
				{
					data: 'log_ip',
					name: 'log_ip'
				},
				{
					data: 'request_from',
					name: 'request_from'
				},
				{
					data: 'requested_by',
					name: 'requested_by',
				},
				{
					data: 'action',
					name: 'action',
				},
				{
					data: 'action_value_name',
					name: 'action_value_name'
				},
				{
					data: 'remark',
					name: 'remark'
				},
				{
					data: 'log_date',
					name: 'log_date'
				}
			],
		});
		$(document).on('click', '.btn-search', function() {
			table.draw();
		});
		$("#search_form").submit(function(e) {
			e.preventDefault();
			table.draw();
			return false;
		});
		$(document).on('click', '.btn-reset', function() {
			$('input[name=action_by]').val('');
			$('select[name=user_type]').val(null).trigger('change').select2();
			$('select[name=request_from]').val(null).trigger('change').select2();
			$('select[name=action]').val(null).trigger('change').select2();
			$('select[name=log_datepicker]').val(null).trigger('change').select2();
			table.draw()
		});
	});
	$(document).on('click', '.btn-export', function() {

		var logdate_data 	= $('input[name=log_datepicker]').val();
		var start_date 		= logdate_data.split("to")[0];
		var end_date 		= logdate_data.split("to")[1];
		var url 			= "{{ route('company.log.export') }}";
		var action_by 		= $('input[name=action_by]').val();
		var user_type 		= $('select[name=user_type] option:selected').val();
		var request_from 	= $('select[name=request_from] option:selected').val();
		var action 			= $('select[name=action] option:selected').val();
		$.ajax({
			url: url,
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			type: "POST",
			data: {
				action_by		: action_by,
				user_type		: user_type,
				request_from	: request_from,
				action			: action,
				start_date 		: start_date,
				end_date 		: end_date 
			},
			beforeSend: function() {
				$('.btn-export').prop('disabled', true);
				spinner.show();
				$(this).css({
					'opacity': '0.3'
				});
			},
			complete: function() {
				spinner.hide();
				$(this).css({
					'opacity': 'unset'
				});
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
			error: function(success) {
				$('.btn-export').prop("disabled", false);
			}
		});
	});
</script>
@endpush