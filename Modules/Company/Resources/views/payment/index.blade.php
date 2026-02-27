@extends('company::layouts/layout')

@section('title', 'Payment')

@section('content')
<style>
	animation: blinker 1s linear infinite; 
	@keyframes blinker {
  50% {
    opacity: 0;
  }
}
</style>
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
								<x-select name="status" lable="Status" :required="false">
									<option value="">Select Status</option>
									<option value="0">Pending</option>
									<option value="3">Partial Payment</option>
									<option value="1">Done</option>
									<option value="2">Failed</option>
								</x-select>
							</div>
							<div class="col-md-12 text-center">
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
							<h4 class="card-title"><strong>Payment List</strong></h4>
						</div>
						<div class="col-md-6 pull-right">
							<a href="#" onclick="ShowPaymentUploadModel()" class="btn btn-sm btn-primary float-end waves-effect">
								<i class="fa fa-plus"></i>&nbsp;Upload Payment Status
							</a>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="payment-list" class="datatables-basic datatable table" >
							<thead>
								<tr>
									<th>#</th>
									<th>Uploaded At</th>
									<th>Total Amount</th>
									<th>Paid Amount</th>
									<th>Remaining Amount</th>
									<th>Status</th>
									<th>Created By</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
			<div class="modal fade" id="paymentUploadmodal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">
								Upload Payment Sheet
							</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
							<form enctype="multipart/form-data" id="payment_form" class="form-validation invoice-repeater">
								<div class="row overflow-auto pt-10">
									<div class="row">
										<div class="col-md-6">
											<input type="file" class="form-control" name="payment_sheet" id="file">
										</div>
									</div>
									<input type="hidden" name="payment_id" id="payment_id">
								</div>
								<div class="modal-footer">
									<button class="btn btn-success waves-effect waves-float waves-light" type="button" id="save_payment_sheet">Save</button>
									<button type="button" class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

			<!-- VIEW TRANSACTION DETAILS  -->
			<div class="modal fade" id="viewTransactionDetails" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">
								View Transaction
							</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="card-body overflow-auto">
						<table id="payment-transaction-list" class="datatables-basic datatable table" >
							<thead>
								<tr>
									<th>#</th>
									<th>Invoice No.</th>
									<th>Vendor Name</th>
									<th>ONS Paid Date</th>
									<th>ACCOUNT</th>
									<th>ONS Ref. ID</th>
									<th>Invoice Amt.</th>
									<th>Paid Amt.</th>
									<th>Status</th>
									<th>Remark</th>
									<th>UTR Ref.</th>
									
								</tr>
							</thead>
						</table>
					</div>
					</div>
				</div>
			</div>

			<!-- VIEW TRANSACTION DETAILS  -->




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
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		$(function() {
			$('#status').select2();
			var table = $('#payment-list').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.invoice.payment.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						d.status 			= $('select[name=status] option:selected').val()
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'created_at', name: 'created_at' },
					{ data: 'total_invoice_amt', name: 'total_invoice_amt' },
					{ data: 'total_paid_amt', name: 'total_paid_amt' },
					{ data: 'total_remaining_amt', name: 'total_remaining_amt' },
					{ data: 'status', name: 'status' },
					{ data: 'created_by_name', name: 'created_by_name' },
					{ data: 'action', name: 'action' },
				],
				columnDefs: [{
					"defaultContent": "-",
					"targets": "_all"
				}]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw();
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=grn_no]').val('');
				$('input[name=po_no]').val('');
				$('select[name=status]').val(null).trigger('change').select2();
				table.draw()
			});

			$(document).on('click', '.btn-upload-sheet', function() {
				var id = $(this).attr("data-id");
				$("#payment_id").val(id);
				$('#paymentUploadmodal').modal('toggle');
			});

			$(document).on('click', '#save_payment_sheet', function() {
				var formData = new FormData($('#payment_form')[0]);
				$.ajax({
					type: "POST",
					url: "{{ route('company.payment.upload') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: formData,
					processData: false,
  					contentType: false,
					success: function(response) {
						$('#paymentUploadmodal').modal('hide');
						MyApp.alert({ type: response.type, message: response.msg })
						$('#file').val('');
						table.draw();
					},
					error: function (errorResponse) {
						MyApp.alert({type:'error',message:'Payment Failed.'});
						$('#file').val('');
						table.draw();
					}
				});
			});
		});
		function viewDetails(_this,po_id)
		{
			if(po_id && po_id != ''){
				var dataURL = "{{route('company.users.po.view-po')}}"+"/"+po_id;
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
			} else {
				var dataURL 		= $(_this).attr('data-url');
				var dataServiceType = $(_this).attr('data-service-type');
				var title 			= $(_this).attr('data-title');
				var po_id 			= $(_this).attr('data-id');
			}
			$('#openViewModal').find('.modal-title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				viewQueryGenerateList(po_id);
				$('#openViewModal').modal("show");
			});
			return true;
		}
		function ShowPaymentUploadModel(){
			$('#paymentUploadmodal').modal('show');
			$('#file').val('');
			
		}
		function viewTransactionDetails(id){
			$('#viewTransactionDetails').modal('show');

			var table = $('#payment-transaction-list').DataTable({
				"order": [[ 0, "desc" ]],
				"searching": false,
						 "bFilter": false,
	            "bInfo": true,
	            "bDestroy": true,
	            processing: true,
	            serverSide: true,
	            lengthChange: true,
	            paging: false,
				ajax: {
					url: "{{ route('company.payment.ViewTrasactionList') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						d.status 			= $('select[name=status] option:selected').val()
						d.payment_id 		= id
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'invoice_no', name: 'invoice_no' },
					{ data: 'vendor_name', name: 'vendor_name' },
					{ data: 'ons_paid_date', name: 'ons_paid_date' },
					{ data: 'bank_no', name: 'bank_no' },
					{ data: 'ons_ref_id', name: 'ons_ref_id' },
					{ data: 'total_invoice_amt', name: 'total_invoice_amt' },
					{ data: 'paid_amount', name: 'paid_amount' },
					{ data: 'status', name: 'status' },
					{ data: 'remark', name: 'remark' },
					{ data: 'utr_ref', name: 'utr_ref' }
					
				],
				columnDefs: [{
					"defaultContent": "-",
					"targets": "_all"
				}]
			});
		}
	</script>
@endpush
