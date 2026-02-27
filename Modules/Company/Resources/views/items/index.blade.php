@extends('company::layouts/layout')

@section('title', 'Item List')

@section('content')
	<div class="card">
		<div class="card-body">
			<div class="row">
				<div class="col-12">
					<form action="" id="search_form" method="post">
						@csrf
						<div class="card card-body">
							<div class="row">
								<div class="col-md-2">
									<x-input lable="{{ __('company::item.item') }}" name="item" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-input lable="{{ __('company::item.hsn_code') }}" name="hsn_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('company::item.is_approve') }}" name="is_approval" :required="false">
										{!! GetApprovalStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<x-select lable="{{ __('admin::company.status') }}" name="status" :required="false">
										{!! GetRecordStatusDropDown() !!}
									</x-select>
								</div>
								<div class="col-md-2">
									<label class="form-label" for="fp-range">{{ __('company::item.date') }}</label>
									<input type="text" id="fp-range" class="form-control flatpickr-range" name="item_datepicker"/>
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
							<div class="row">
								<div class="col-12 pb-1 text-center">
									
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
							<h6>Item List</h6>
						</div>
						<div class="col-md-6 pull-right">
							@CompanyRole(6001)
								<button type="button" class="btn btn-sm btn-primary float-end waves-effect btn-add-new-item"><i class="fa fa-plus"></i> Add New Item
								</button>
							@endCompanyRole
						</div>
					</div>

					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>ITEM TITLE</th>
									<th>HSN CODE</th>
									<th>SGST(%)</th>
									<th>CGST(%)</th>
									<th>IGST(%)</th>
									<th>APPROVED/REJECTED BY</th>
									<th>APPROVE STATUS</th>
									<th>STATUS</th>
									<th>CREATED BY</th>
									<th>CREATED AT</th>
									<th>ACTION</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div class="modal fade text-start" id="item-modal" data-bs-focus="false" tabindex="-1" aria-labelledby="" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">{{ __('company::item.add_new_item') }}</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<form action="{{ route('company.item.store') }}" id="form-item-store" method="post" class="form-validation" autocomplete="off">
						@csrf
						<div class="row">
							<div class="col-md-12">
								<x-input lable="{{ __('company::item.item') }}" name="title">
								</x-input>
							</div>
							<div class="col-md-12">
								<x-input lable="{{ __('company::item.hsn_code') }}" minlength="3" maxlength="8" name="hsn_code">
								</x-input>
							</div>
							<div class="col-md-12">
								<x-input lable="{{ __('company::item.sgst') }}" minlength="1" maxlength="4" min="0" name="sgst">
								</x-input>
							</div>
							<div class="col-md-12">
								<x-input lable="{{ __('company::item.cgst') }}" minlength="1" maxlength="4" min="0" name="cgst">
								</x-input>
							</div>
							<div class="col-md-12">
								<x-input lable="{{ __('company::item.igst') }}" minlength="1" maxlength="4" min="0" name="igst">
								</x-input>
							</div>
							<div class="col-md-12 text-center">
								<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save</button>
								<a type="button" href="javascript:;" data-bs-dismiss="modal" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	{{-- Item Approvel Modal --}}
	<div class="modal fade" id="openItemModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="po_name_no">Item Approve</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12 col-lg-12 col-sm-12">
							<table class="table table-borderless p-0">
								<tr>
									<th>Name</th>
									<td class="item_name"></td>
								</tr>
								<tr>
									<th>HSN Code.</th>
									<td class="hsn_code"></td>
								</tr>
								<tr>
									<th>SGST</th>
									<td class="sgst"></td>
								</tr>
								<tr>
									<th>CGST</th>
									<td class="cgst"></td>
								</tr>
								<tr>
									<th>IGST</th>
									<td class="igst"></td>
								</tr>
								<tr>
									<th>Remark</th>
									<td class="remark"></td>
								</tr>
								<tr>
									<th>Created BY</th>
									<td class="created_by_name"></td>
								</tr>
							</table>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<div class="approve-btn-div">

					</div>
					<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script type="text/javascript">
		var table='';
		$(function() {
			table = $('.datatable').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.item.list') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						var item_data 	= $('input[name=item_datepicker]').val();
						var start_date 	= item_data.split("to")[0];
						var end_date 	= item_data.split("to")[1];
						d.keyword 		= $('input[name=item]').val(),
						d.hsn_code 		= $('input[name=hsn_code]').val(),
						d.start_date 	= start_date,
						d.end_date 		= end_date,
						d.is_approval 	= $('select[name=is_approval] option:selected').val(),
						d.status 		= $('select[name=status] option:selected').val()
					}
				},
				columns: [
					{ data: 'id', name: 'id' },
					{ data: 'title', name: 'title' },
					{ data: 'hsn_code', name: 'hsn_code' },
					{ data: 'sgst', name: 'sgst' },
					{ data: 'cgst', name: 'cgst' },
					{ data: 'igst', name: 'igst' },
					{ data: 'approve_rejected_by_name', name: 'approve_rejected_by_name' },
					{ data: 'is_approve_span', name: 'is_approve_span' },
					{ data: 'status', name: 'status' },
					{ data: 'created_by_name', name: 'created_by_name' },
					{ data: 'created_date', name: 'created_date'},
					{ data: 'action', name: 'action', orderable: false, searchable: false }
				],

			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=item]').val('');
				$('input[name=hsn_code]').val('');
				$('select[name=is_approval]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
				$('#fp-range')[0]._flatpickr.clear();
				table.draw();
			});

			MyApp.Delete({
				url: "{{ route('company.change.status') }}"
			}, function(response) {
				table.ajax.reload();
			});

			MyApp.Submit({
				form: "#form-item-store"
			}, function() {
				$("#item-modal").modal('hide');
				table.draw();
			});
			$(document).on('click', '.btn-export', function() {
				
				var item_data = $('input[name=item_datepicker]').val();
				var start_date = item_data.split("to")[0];
				var end_date = item_data.split("to")[1];
				var url 		=  "{{ route('company.item.export') }}";
				var keyword = $('input[name=item]').val();
				var hsn_code = $('input[name=hsn_code]').val();
				var start_date = start_date;
				var end_date = end_date;
				var is_approval = $('select[name=is_approval] option:selected').val();
				var status = $('select[name=status] option:selected').val();
				
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						keyword 		: keyword,
						hsn_code 		: hsn_code,
						date_status 	: status,
						is_approval 	: is_approval,
						start_date 		: start_date,
						end_date 		: end_date
					},
					
                    success: function(success) {
                    	var a = document.createElement("a");
						a.href = success.file; 
						a.download = success.name;
						document.body.appendChild(a);
						a.click();
						a.remove();
                	}
				});
			});
			$(document).on('click', '.btn-edit', function() {
				MyApp.Ajax({
					url: "{{ route('company.item.list') }}",
					arg: {
						id: $(this).attr('data-value')
					},
					method: 'POST'
				}, function(response) {
					const data = response.data[0];
					$("#item-modal").modal('show');
					var form = $('#form-item-store');
					form.find("input[name=id]").remove();
					form.append(`<input type="hidden" name="id" value="${data.id}">`)
					$(form).find('#title').val(data.title);
					$(form).find('#hsn_code').val(data.hsn_code);
					$(form).find('#sgst').val(data.sgst);
					$(form).find('#cgst').val(data.cgst);
					$(form).find('#igst').val(data.igst);
				});
			});

			$(document).on('click', '.btn-add-new-item', function() {
				$("#item-modal").modal('show');
			});

			$(document).on('click', '.pandding-approval', function() {
				MyApp.Ajax({
					url: "{{ route('company.item.list') }}",
					arg: {
						web: 1,
						id: $(this).attr('data-row')
					},
					method: 'POST'
				}, function(response) {
					const data = response.data[0];
					$('.item_name').text(data.title);
					$('.hsn_code').text(data.hsn_code);
					$('.sgst').text(data.sgst +' %');
					$('.cgst').text(data.cgst +' %');
					$('.igst').text(data.igst+' %');
					$('.created_by_name').text(data.created_by_name);
					$('.remark').text(data.remark);
					let btn='';
					if(data.is_approve==1){
						btn=`<span class="text-success">Item Approved By ${data.approve_rejected_by_name}</span>`;
					}else if(data.is_approve==2){
						btn=`<span class="text-danger">Item Rejected By ${data.approve_rejected_by_name}</span>`;
					}else if (data.is_approve==0) {
						@CompanyRole(6003)
							btn += `<button class="btn btn-success waves-effect waves-float waves-light" id="approve_btn" onclick="approvePo(this)" value="${data.id}" style="">Approve </button>`;
							btn += `&nbsp;<button class="btn btn-danger waves-effect waves-float waves-light" id="reject_btn" onclick="rejectPo(this)" value="${data.id}" style="">Reject</button>`;
						@endCompanyRole
					}
					$('#openItemModal').find('.approve-btn-div').empty().html(btn);
					$('#openItemModal').modal('show');
				});
			});

			$(document).on('click', '#btn-change-status', function() {
				const arg = {id: $(this).attr("data-value")}
				MyApp.ConfirmBox({
					text: 'Are You Sure your want to send change status?',
					cbt: 'Change Status'
				}, function(e) {
					MyApp.Ajax({
						url: "{{ route('company.item.change-status') }}",
						arg: arg,
						method: 'POST'
					}, function(response) {
						MyApp.alert({
							type: response.type,
							message: response.msg
						});
						table.draw()
					});
				})
			});

		});
		function approvePo(e) {
			Swal.fire({
				title: 'Are you sure?',
				text: 'Are you sure you changed the selected Item status to "Approve"?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, Approve it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,				
			}).then(function (result) {
				var remark 		= result.value;
				$.ajax({
					type: "POST",
					url: "{{ route('company.item.approve') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: { 'item_id': e.value, 'status': 1, 'remark' : remark	},
					success: function(result) {
						$('#openItemModal').modal('hide');
						//$('pandding-approval').trigger('click');
						MyApp.alert({
							type: result.type,
							message: result.msg
						})
						table.draw();
					},error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				})
			})
		}
		function rejectPo(e) {
			Swal.fire({
				title: 'Are you sure?',
				text: 'Are you sure you changed the selected Item status to "Reject"?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
				},
				inputPlaceholder: "remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, Reject it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,				
			}).then(function (result) {
				var remark 		= result.value;
				$.ajax({
					type: "POST",
					url: "{{ route('company.item.approve') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: { 'item_id': e.value, 'status': 2, 'remark' : remark },
					success: function(result) {
						$('#openItemModal').modal('hide');
						MyApp.alert({type:result.type,message:result.msg})
						table.draw();
					},error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
							
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				})
			})
		}
	</script>
@endpush
