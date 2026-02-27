@extends('company::layouts/layout')

@section('title', 'User')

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
							<div class="col-md-2">
								<label class="form-label" for="fp-range">Identification No:</label>
								<input type="text" class="form-control" name="identification_no" id="identification_no" />
							</div>
							<div class="col-md-2">
								<label class="form-label" for="fp-range">Pettycash Date:</label>
								<input type="text" id="fp-range" class="form-control flatpickr-range" name="pettycash_date"/>
							</div>
							<div class="col-md-2">
								<x-select name="created_by" lable="CREATER" :required="false">
									<option value="">Select User</option>
									@if(!empty($users))
										@foreach ($users as $user)
											<option value="{{$user['companyuserid']}}">{{$user['firstname'].' '.$user['lastname']}}</option>
										@endforeach;
									@endif;
								</x-select>
							</div>
							<div class="col-md-2">
								<x-select name="status" lable="Status" :required="false">
									<option value="">Select Status</option>
									<option value="0">Pending</option>
									<option value="1">Approved</option>
									<option value="2">Rejected</option>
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
							<h4 class="card-title"><strong>Pettycash List</strong></h4>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="pettycash-list" class="datatables-basic datatable table" >
							<thead>
								<tr>
									<th>#</th>
									<th>Identification No</th>
									<th>Pettycash Date</th>
									<th>Total Amount</th>
									<th>Created By</th>
									<th>Start Date</th>
									<th>End Date</th>
									<th>Status</th>
									<th>Approved By</th>
									<th>Approved Date</th>
									<th>Accounting Status</th>
									<th>Accounting By</th>
									<th>Accounting Date</th>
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
	<!-- /modal starts -->
	<div class="modal fade" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
	<div class="modal fade text-start" id="addExpenseModal" tabindex="-1" aria-labelledby="myModalLabel33" style="display: none;" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<form name="addExpense" id="addExpense" action="" enctype="multipart/form-data" method="POST">
			<input type="hidden" id="id" name="id" value="" />
			<input type="hidden" id="oldamount" name="oldamount" value="" />
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel33">{{ __('company::vendor.edit_expense') }}</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row text-end my-2">
						<div class="col-md-3 text-start">
							<div class="mb-1">
								<label class="form-label" for="date"> <span class="text-danger">*</span>Expense Date (From to To)</label>
								<input type="text" id="fp-range" class="form-control flatpickr-range" name="expense_date" required />
								<span class="text-danger visible">{{ $errors->first('date') }}</span>
							</div>
						</div>
						<div class="col-md-7">
						</div>
						<div class="col-md-2">
							<button id="add_more" class="btn btn-icon btn-primary" type="button" data-child="0">
								<i data-feather="plus" class="me-25"></i>&nbsp;<span>Add More</span>
							</button>
						</div>
					</div>
					<div class="row table-responsive" id="item_detail">
						<table class="table m-0 p-0 table-bordered" id="">
							<thead>
								<th width="10%" style="white-space: nowrap;" class="text-center">Expense Type</th>
								<th width="10%" style="white-space: nowrap;" class="text-center">Expense</th>
								<th width="5%" class="text-center"><span class="text-danger">*</span>Amount</th>
								<th width="12%" class="text-center"><span class="text-danger">*</span>Expense Doc</th>
								<th width="8%" class="text-center">Media</th>
								<th width="5%" class="text-center"></th>
							</thead>
							<tbody class="item-body">
							</tbody>
						</table>
					</div>
				</div>
				<div class="modal-footer">
					<div class="text-center">
						<button type="submit" id="btn-save" class="btn btn-primary waves-effect waves-float waves-light">Submit</button>
					</div>
				</div>
			</div>
			</form>
		</div>
	</div>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
@push('page-js')
<style type="text/css">
#addExpenseModal > .modal-dialog {
  	max-width: 70% !important;
}
.bigdrop {
	min-width: 17% !important;
}
</style>
<script type="text/javascript">
	$(".filter-body").css("display", "none");
	$(document).on('click', '.filter', function() {
		$(".filter-body").slideToggle("slow");
	});

	function expense(_this, i) {
		var val = $(_this).val();
		if(val==5) {
			$('#expense'+i).removeAttr('disabled');
		} else {
			$('#expense'+i).val('');
			$('label#expense'+i+'-error').hide();
			$('#expense'+i).removeClass('error');
			$('#expense'+i).attr('disabled', 'disabled');
		}
	}
	function editPettycase(id) {
		$.ajax({
			type: "POST",
			url: "{{ route('company.user.pettycash.detail') }}",
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			data: {'id': id},
			success: function(result) {
				var date = result.start_date+' to '+result.end_date;
				if(result.start_date==result.end_date) {
					var date = result.start_date;
				}
				$('input[name="id"]').val(id);
				$('input[name="expense_date"]').val(date);
				$('input[name="oldamount"]').val(result.total_amount);
				var html = '';
				var i = 0;
				if(result.data && result.data.length > 0) {
					$.each(result.data, function( 	index, value ) {
						var expenses 		= value.expenses;
						var media_data 		= value.media_data;
						html 	+= `<tr class="item_data${i}" id="item_data">
							<td class="p-1" style="white-space: nowrap;">
								<div class="mb-1">
									<input type="hidden" name="item[${i}][id]" value="${value.id}" />
									<select required="" class="form-control expense_id" data-allow-clear="false" data-placeholder="Select Expense Type" name="item[${i}][expense_id]" id="expense_id${i}" onchange="return expense(this, ${i});">`;
									for (let i = 0; i < expenses.length; i++) {
										var selected = (value.expense_id==expenses[i].expense_id)?'selected':'';
										html 	+= `<option value="${expenses[i].expense_id}" ${selected}>${expenses[i].expense_name}</option>`;
									}
									html 	+= `</select>
									<span class="text-danger custom" id="expense_type_msg"></span>
									<span class="finalize_msg"></span>
								</div>
							</td>
							<td class="text-center">
								<div class="mb-1">`
									var disabled = (value.other_expense==='')?'disabled':'';
									html 	+= `<input required type="text" name="item[${i}][expense]" id="expense${i}" lable="Expense" minlength="1" class="form-control newexpense" value="${value.other_expense}" ${disabled}></input>
									<span class="text-danger custom" id="expense_msg"></span>
								</div>
							</td>
							<td class="text-center">
								<div class="mb-1">
									<input type="number" required name="item[${i}][amount]" lable="Amount" minlength="1" class="form-control" value="${value.amount}"></input>
								</div>
							</td>
							<td class="text-center">
								<div class="mb-1">
									<input type="file" name="item[${i}][expense_docs][]" id="expense_docs_${i}" lable="Expense Doc" class="form-control" accept="image/*, application/pdf, application/vnd.ms-excel" multiple></input>
								</div>
							</td>
							<td class="text-center">
								<div class="mb-1">`;
									for (let i = 0; i < media_data.length; i++) {
										html 	+= 	`<a href="${media_data[i].url}" target="_blank"><i class="fa fa-file" aria-hidden="true" ></i></a> &nbsp;`
									}
								html += `</div>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-id="${value.id}" data-amount="${value.amount}" data-delete="${i}"><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
							</td>
						</tr>`;
						i++;
					});
				}
				$('.item-body').html(html);
				$('.expense_id').select2({ width:'element', dropdownCssClass : 'bigdrop', tags: true });
				$('#addExpenseModal').modal("show");
			},
			error: function (errorResponse) {
				var result = $.parseJSON(errorResponse.responseText);
				$.each(result.errors, function( index, value ) {
					MyApp.alert({ type: result.type, message: value })
				});
			}
		});
		return true;
	}

	function viewDetails(_this) {
		var dataURL 		= $(_this).attr('data-url');
		var title 			= $(_this).attr('data-title');
		var id 				= $(_this).attr('data-id');
		$('#openViewModal').find('.modal-title').html(title);
		$("#openViewModal").find('.modal-body').html("");
		$("#openViewModal").find('.modal-body').load(dataURL,function(){
			$('#openViewModal').modal("show");
		});
		return true;
	}

	$(function() {
		$(".flatpickr-range").flatpickr({
			mode: "range",
			maxDate: "today"
		});
		var addMoreCount = 0;
		$(document).find("#add_more").on('click', function() {
			addMoreCount++
			var i   = $(document).find('.delete_row').length + 1;
			html 	= `<tr class="item_data${i}" id="item_data">
					<td class="p-1" style="white-space: nowrap;">
						<div class="mb-1">
							<select required="" class="form-control expense_id" data-allow-clear="false" data-placeholder="Select Expense Type" name="item[${i}][expense_id]" id="expense_id${i}" onchange="return expense(this, ${i});">
							<option value=""></option>
							<?php foreach($expenses as $k=>$v) { ?>
								<option value="<?php echo $v->expense_id; ?>"><?php echo $v->expense_name; ?></option>
							<?php } ?>
							</select>
						</div>
						<span class="text-danger custom" id="expense_id"></span>
					</td>
					<td class="text-center">
						<div class="mb-1">
							<input required type="text" name="item[${i}][expense]" id="expense${i}" lable="Expense" minlength="1" class="form-control newexpense" disabled></input>
							<span class="text-danger custom" id="expense_msg"></span>
						</div>
					</td>
					<td class="text-center">
						<div class="mb-1">
							<input type="number" required name="item[${i}][amount]" lable="Amount" minlength="1" class="form-control"></input>
							<span class="text-danger custom" id="amount"></span>
						</div>
					</td>
					<td class="text-center">
						<div class="mb-1">
							<input type="file" required name="item[${i}][expense_docs][]" id="expense_docs_${i}" lable="Expense Doc" class="form-control" accept="image/*, application/pdf, application/vnd.ms-excel" multiple></input>
							<span class="text-danger custom" id="expense_docs"></span>
						</div>
					</td>
					<td class="text-center">
					</td>
					<td class="text-center">
						<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="${i}"><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
					</td>
				</tr>`;
			$(".item-body").append(html);
			$('#expense_id'+i).select2({ width:'element', dropdownCssClass : 'bigdrop', tags: true });
			i++;
			$(this).attr('data-child', i);
		});

		$('#addExpense').validate({
			errorPlacement: function(error, element) {
				error.appendTo( element.parent("div").find("span") );
			}
		});

		$("form#addExpense").submit(function(event){
			event.preventDefault();

			var valid = $('#addExpense').valid();
			if(!valid) {return false;} 

			var form = $('form#addExpense')[0]; // You need to use standard javascript object here
			var formData = new FormData(form);
			$.ajax({
				type: "POST",
				url: '{{route("company.save.expense")}}',
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				data: formData,
				cache: false,
                contentType: false,
                processData: false,
                beforeSend: function () {
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				complete: function () {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
				},
				success: function (response) {
					if (response.code == <?php echo SUCCESS ?>) {
						MyApp.alert({ type: response.type, message: response.msg })
						$('#addExpense')[0].reset();
						$("#addExpenseModal").modal('hide');
						$('#pettycash-list').DataTable().draw();
					} else {
						MyApp.alert({ type: response.type, message: response.msg })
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
		$(document).find('.item-body').on('click', '.delete_row', function() {
			var id     = $(this).attr('data-id');
			var expenseAmount = $(this).attr('data-amount');
			if(!id){
				$(this).closest('tr').remove();
				return false;
			}
			var length = $(document).find('.delete_row').length;
			if(length == 1) {
				MyApp.alert({ type: 'error', message: 'Atleast one expense required.' })
			} else {
				var confirmButtonText = 'Yes, Delete it!';
				var text = 'Are you sure you want to Delete this Expense?';
				var that = $(this).closest('tr');

				Swal.fire({
					title: 'Confirmation',
					text: text,
					//icon: 'warning',
					showCancelButton: true,
					confirmButtonText: confirmButtonText,
					customClass: {
						confirmButton: 'btn btn-primary',
						cancelButton: 'btn btn-outline-danger ms-1'
					},
					buttonsStyling: false,	
				}).then(function (result) {
					if(result.isConfirmed) {
						var oldAmount = $('input[name="oldamount"]').val();
						var amount = oldAmount - expenseAmount;
						$('input[name="oldamount"]').val(amount);
						$.ajax({
							type: "POST",
							url: "{{ route('company.user.deleteExpense') }}",
							headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
							data: {'id': id},
							success: function(response) {
								$('#pettycash-list').DataTable().draw();
								that.remove();
								MyApp.alert({ type: response.type, message: response.msg })
							},
				            error: function (errorResponse) {
				              var result = $.parseJSON(errorResponse.responseText);
				            
				              $.each(result.errors, function( index, value ) {
				                MyApp.alert({ type: result.type, message: value })
				              });
				            }
						});
					}
				});
			}
		});
		$('.btn-close').on('click',function(){
			$('form#addExpense')[0].reset();
			$('#fp-range')[0]._flatpickr.clear();
			$(".item-body").html('');
			$("#add_more").click();
		});

		$('#status').select2();
		var table = $('#pettycash-list').DataTable({
			"order": [[ 0, "desc" ]],
			processing: true,
			serverSide: true,
			"searching": false,
			dom: '<"top"li>rt<"bottom"fp><"clear">',
			ajax: {
				url: "{{ route('company.user.pettycash') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				data: function(d) {
					var pettycash_data 	= $('input[name=pettycash_date]').val();
					var start_date 		= pettycash_data.split("to")[0];
					var end_date 		= pettycash_data.split("to")[1];						
					d.web 				= 1,
					d.identification_no = $('input[name=identification_no]').val();
					d.status 			= $('select[name=status]').val(),
					d.created_by 		= $('select[name=created_by]').val(),
					d.start_date 		= start_date,
					d.end_date 			= end_date
				}
			},
			columns: [
				{ data: 'id', name: 'id' },
				{ data: 'identification_no', name: 'identification_no' },
				{ data: 'pettycash_date', name: 'pettycash_date' },
				{ data: 'amount', name: 'amount' },
				{ data: 'created_by_name', name: 'created_by_name' },
				{ data: 'start_date', name: 'start_date' },
				{ data: 'end_date', name: 'end_date' },
				{ data: 'status', name: 'status' },
				{ data: 'approved_by_name', name: 'approved_by_name' },
				{ data: 'approved_at', name: 'approved_at' },
				{ data: 'accounting_done', name: 'accounting_done' },
				{ data: 'accounting_by_name', name: 'accounting_by_name' },
				{ data: 'accounting_at', name: 'accounting_at' },
				{ data: 'action', name: 'action', orderable: false, searchable: false }
			],
			columnDefs: [{"defaultContent": "-","targets": "_all"}]
		});

		$(document).on('click', '.btn-search', function() {
			table.draw();
		});

		$(document).on('click', '.btn-reset', function() {
			$('input[name=identification_no]').val('');
			$('select[name=created_by]').val(null).trigger('change').select2();
			$('select[name=created_by]').find('option').removeAttr('selected');
			$('select[name=status]').val(null).trigger('change').select2();
			$('select[name=status]').find('option').removeAttr('selected');
			$('#fp-range')[0]._flatpickr.clear();
			table.draw();
		});
	});
</script>
@endpush