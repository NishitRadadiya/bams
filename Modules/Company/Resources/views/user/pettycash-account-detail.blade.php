@extends('company::layouts/layout')

@section('title', 'Pettycash User')

@section('content')
	<div class="col-12 pb-1 text-right">
		<a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
	</div>
	<div class="card">
		<div class="card-body filter-body">
			<div class="row">
				<div class="row">
					<form action="" id="search_form" method="post" autocomplete="off">
						@csrf
						<div class="row">
							<div class="col-md-3">
								<x-select name="payment_method" id="payment_method" lable="Payment Method" :required="false">
									<option value="">Select Payment Method</option>
									@if(!empty($payment_methods))
										@foreach ($payment_methods as $payment_method)
											<option value="{{$payment_method['para_id']}}">{{$payment_method['para_value']}}</option>
										@endforeach
									@endif
								</x-select>
							</div>
							<div class="col-md-3">
								<x-input lable="Reference No" name="reference_no" id="reference_no" :required="false"></x-input>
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
							<h4 class="card-title"><strong>User Expense Detail</strong></h4>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="expense-list" class="datatables-basic datatable table" >
							<thead>
								<tr>
									<th>#</th>
									<th>Name</th>
									<th>Amount</th>
									<th>Payment Type</th>
									<th>Txn. Reference No</th>
									<th>Document</th>
									<th>Added By</th>
									<th>Added At</th>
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
			$('#status').select2();
			var table = $('#expense-list').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.user.account.balance') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						d.payment_method 		= $('#payment_method').val(),
						d.reference_no 			= $('#reference_no').val(),
						d.user_id 				= '{{$user_id}}'
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'username', name: 'username' },
					{ data: 'amount', name: 'amount' },
					{ data: 'payment_method', name: 'payment_method' },
					{ data: 'reference_no', name: 'reference_no' },
					{ data: 'image_url', name: 'image_url' },
					{ data: 'created_by_name', name: 'created_by_name' },
					{ data: 'created_at', name: 'created_at' },
				],
				columnDefs: [{"defaultContent": "-","targets": "_all"}]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw();
			});

			$(document).on('click', '.btn-reset', function() {
				$('select[name=payment_method]').val(null).trigger('change').select2();
				$('select[name=payment_method]').find('option').removeAttr('selected');
				$('input[name=reference_no]').val('');
				table.draw();
			});
		});
	</script>
@endpush