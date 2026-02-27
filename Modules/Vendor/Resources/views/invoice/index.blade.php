@extends('vendor::layouts/layout')

@section('title', 'PO Register List')

@section('content')
	<section id="basic-datatable">
		<div class="row">
			<form action="" id="search_form" method="post">
				@csrf
				<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">

				<div class="card card-body">
					<div class="row">
						<div class="col-md-3">
							<x-input lable="{{ __('company::locale.po_number') }}" name="po_number" :required="false">
							</x-input>
						</div>
						<div class="col-md-3">
							<x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
							</x-input>
						</div>
						<div class="col-md-3">
							<x-input lable="{{ __('company::locale.vendor_name') }}" name="name" :required="false">
							</x-input>
						</div>
						<div class="col-md-3">
							<x-select lable="{{ __('company::locale.is_approve') }}" name="is_approval" :required="false">
								{!! GetApprovalStatusDropDown() !!}
							</x-select>
						</div>
					</div>
					<div class="row">
						<div class="col-12 pb-1 text-center">
							<button type="button" class="btn btn-sm btn-search btn-primary">
								<i class="fa fa-search"></i>
								<span>Search</span>
							</button>
							<button type="reset" class="btn btn-sm btn-reset btn-primary">
								<i class="fa fa-refresh"></i>
								<span>Reset</span>
							</button>
							@CompanyRole(2005)
							<a href="{{ route('company.po.create') }}"
								class="btn btn-sm btn-outline-primary float-end waves-effect"><i class="fa fa-plus"></i>
								Add new
								PO</a>
							@endCompanyRole
						</div>
					</div>
				</div>
			</form>
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h6>{{ __('company::locale.po_register_list') }}</h6>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>PO NO.</th>
									<th>GROSS AMOUNT.</th>
									<th>GST AMOUNT</th>
									<th>DISCOUNT AMOUNT</th>
									<th>NET AMOUNT</th>
									<th>VENDOR CODE</th>
									<th>VENDOR NAME</th>
									<th>CREATED BY</th>
									<th>APPROVE BY</th>
									<th>APPROVE</th>
									<th>ACTION</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<div class="modal fade" id="openPoModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="po_name_no"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-8 col-lg-8 col-sm-12">
							<table class="table table-borderless p-0">
								<tr>
									<th>Name</th>
									<td class="po_name"></td>
								</tr>
								<tr>
									<th>PO Number</th>
									<td class="po_number"></td>
								</tr>
								<tr>
									<th>Mobile Number</th>
									<td class="mobile"></td>
								</tr>
								<tr>
									<th>Created BY</th>
									<td class="po-created-by"></td>
								</tr>
								<tr>
									<th>Address</th>
									<td class="branch_address"></td>
								</tr>
							</table>
						</div>
						<div class="col-md-4 col-lg-4 col-sm-12">
							<table class="table table-borderless p-0">
								<tr>
									<th>Gross Amt.</th>
									<td class="Gross_amount"></td>
								</tr>
								<tr>
									<th>Discount Amt.</th>
									<td class="discount_amount"></td>
								</tr>
								<tr>
									<th>GST Amt.</th>
									<td class="gst_amount"></td>
								</tr>
								<tr>
									<th>Net Amt.</th>
									<td class="net_amount"></td>
								</tr>
							</table>
						</div>
					</div>
					<div class="row border-top">
						<div class="table-responsive">
							<table class="table">
								<thead class="item-head">

								</thead>
								<tbody class="item-body">
									<tr>

									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div">

					</div>
					<button class="btn btn-white close" id="close_btn" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table;
		$(function() {
			table = $('.datatable').DataTable({
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.po.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('input[name="_token"]').val()
					},
					type: "POST",
					data: function(d) {
						d.web = 1,
							d.po_number = $('input[name=po_number]').val(),
							d.vendor_code = $('input[name=vendor_code]').val(),
							d.vendor_name = $('input[name=name]').val(),
							d.is_approval = $('select[name=is_approval] option:selected').val()
					}
				},
				columns: [	{ data: 'DT_RowIndex', name: 'DT_RowIndex' },
							{ data: 'po_number', data: 'po_number', },
							{ data: 'gross_amount', data: 'gross_amount', },
							{ data: 'gst_amount', data: 'gst_amount', },
							{ data: 'discount_amount', data: 'discount_amount', },
							{ data: 'net_amount', data: 'net_amount', },
							{ data: 'vendor_code', data: 'vendor_code', },
							{ data: 'name', data: 'name', },
							{ data: 'created_by_name', data: 'created_by_name', },
							{ data: 'approved_by', data: 'approved_by', },
							{ data: 'is_approve_btn', data: 'is_approve_btn', },
							{ data: 'action', name: 'action', orderable: false, searchable: false },
				]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('select').select2().change();
			});

			$(document).on('click', '.pandding-approval', function() {
				MyApp.Ajax({
					url: "{{ route('company.po.list') }}",
					arg: {
						web: 1,
						id: $(this).attr('data-row')
					},
					method: 'POST'
				}, function(response) {
					const data = response.data[0];
					$('#po_name_no').text(data.name + ' ' + data.po_number);
					$('.po_name').text(data.name);
					$('.po_number').text(data.po_number);
					$('.mobile').text(data.mobile);
					$('.po-date').text(data.created_at);
					$('.po-created-by').text(data.created_by_name);
					$('.branch_address').text(data.branch_address);
					$('.Gross_amount').text(data.gross_amount);
					$('.discount_amount').text(data.discount_amount);
					$('.gst_amount').text(data.gst_amount);
					$('.net_amount').text(data.net_amount);

					if (data.vendor_po_item.length > 0) {
						var thead = '';
						thead += '<tr>';
						thead += '<th class="py-1">Item/Service Name</th>';
						thead += '<th class="py-1">HSN/SAC Code</th>';
						thead += '<th class="th-gst">CGST (%)</th>';
						thead += '<th class="th-gst">SGST (%)</th>';
						thead += '<th class="th-igst">IGST (%)</th>';
						thead += '<th class="py-1">Gross Amt.</th>';
						thead += '<th class="py-1">GST Amt.</th>';
						thead += '<th class="py-1">Net Amt.</th>';
						thead += '</tr>';

						$('.item-head').empty().html(thead);

						var tr = '';
						data.vendor_po_item.forEach(e => {
							tr += '<tr>';
							tr += '<td>' + e.title + '</td>';
							tr += '<td>' + e.hsn_code + '</td>';
							if (e.same_state_flag == 1) {
								$('.th-igst').hide();
								$('.th-gst').show();
								tr += '<td>' + e.cgst + '</td>';
								tr += '<td>' + e.sgst + '</td>';
							} else {
								$('.th-igst').show();
								$('.th-gst').hide();
								tr += '<td>' + e.igst + '</td>';
							}
							tr += '<td>' + e.gross_amount + '</td>';
							tr += '<td>' + e.gst_amount + '</td>';
							tr += '<td>' + e.net_amount + '</td>';
							tr += '</tr>';
						});
					} else {
						tr += '<tr>';
						tr += '<td colspan="8">No Item Record Found.</td>';
						tr += '</tr>';
					}
					$('.item-body').empty().html(tr);

					if (data.is_approve == 0) {
						let btn =
							`<button class="btn btn-success waves-effect waves-float waves-light" id="approve_btn" onclick="approvePo(this)" value="${data.id}" style="">Approve </button>`;
						btn +=
							`&nbsp;<button class="btn btn-danger waves-effect waves-float waves-light" id="reject_btn" onclick="rejectPo(this)" value="${data.id}" style="">Reject</button>`;
						$('#openPoModal').find('.approve-btn-div').empty().html(btn);
					} else {
						$('#openPoModal').find('.approve-btn-div').empty();
					}
					$('#openPoModal').modal('show');
				});
			});

			MyApp.Delete({
				url: '{{ route('company.branch-destroy') }} '
			}, function(response) {
				table.ajax.reload();
			});



		});

		function approvePo(e) {
			MyApp.ConfirmBox({
				text: 'Are You Sure Approve PO!',
				cbt: 'Approve'
			}, function(event) {
				$.ajax({
					type: "POST",
					url: "{{ route('company.po.approvePo') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						'po_id': e.value,
						'is_approve': 1
					},
					success: function(result) {
						$('#openPoModal').modal('hide');
						MyApp.alert({
							type: result.type,
							message: result.msg
						})
						table.draw();
					}
				})
			})
		}
		function rejectPo(e) {
			MyApp.ConfirmBox({
				text: 'Are You Sure Reject PO!',
				cbt: 'Reject'
			}, function(event) {
				$.ajax({
					type: "POST",
					url: "{{ route('company.po.approvePo') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: {
						'po_id': e.value,
						'is_approve': 2
					},
					success: function(result) {
						$('#openPoModal').modal('hide');
						MyApp.alert({type:result.type,message:result.msg})
						table.draw();
					}
				})
			})
		}
	</script>
@endpush
