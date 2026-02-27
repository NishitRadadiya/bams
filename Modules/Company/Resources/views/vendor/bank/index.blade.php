@extends('company::layouts/layout')

@section('title', 'Banks')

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
									<x-input lable="Vendor Code" name="vendor_code" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="Vendor Name" name="vendor_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="Bank" name="bank_name" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-input lable="Branch" name="branch" :required="false">
									</x-input>
								</div>
								<div class="col-md-3">
									<x-select lable="{{ __('admin::company.status') }}" name="status" :required="false">
										{!! GetActiveStatusDropDown() !!}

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
						<div class="row col-md-12">
							<div class="col-md-6">
								<h4 class="card-title"><strong>Company Bank List</strong></h4>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-6">
										<legend><small class="d-flex justify-content-end" style="padding-right: 20px;"><span class="badge badge-glow bg-success">A</span>&nbsp;&nbsp;Active&nbsp;&nbsp;<span class="badge badge-glow bg-danger">I</span>&nbsp;&nbsp;Inactive&nbsp;&nbsp;<span class="badge badge-glow bg-success">Y</span>&nbsp;&nbsp;Yes&nbsp;&nbsp;<span class="badge badge-glow bg-danger">N</span>&nbsp;&nbsp;No</small></legend>
									</div>
									<div class="col-md-6">
										@CompanyRole(2051)
										<a href="{{ route('company.vendor.bank.create') }}" class="btn btn-sm btn-primary float-end waves-effect">
											<i class="fa fa-plus"></i>&nbsp;Add New Vendor Bank
										</a>
										@endCompanyRole
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table class="datatables-basic datatable table">
							<thead>
								<tr>
									<th>#</th>
									<th>Vendor Code</th>
									<th>Vendor Name</th>
									<th>Regional Segment</th>
									<th>BANK</th>
									<th>Branch</th>
									<th>Address</th>
									<th>Account Type</th>
									<th>iban no</th>
									<th>branch account no</th>
									<th>bank docs</th>
									<th>Status</th>
									<th>ACTION</th>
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
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				//"lengthMenu": [10, 25, 50, "All"],
				ajax: {
					url: "{{ route('company.vendor.bank.list') }}",
					headers: {'X-CSRF-TOKEN': $('input[name="_token"]').val()},
					type: "POST",
					data: function(d) {
						d.vendor_code 	= $('input[name=vendor_code]').val(),
						d.vendor_name 	= $('input[name=vendor_name]').val(),
						d.bank_name 	= $('input[name=bank_name]').val(),
						d.branch 		= $('input[name=branch]').val(),
						d.status 		= $('select[name=status] option:selected').val()
					}
				},
				columns: [	{ data: 'id', name: 'id' },
							{ data: 'vendor_code', name: 'vendor_code' },
							{ data: 'vendor_name', name: 'vendor_name' },
							{ data: 'regional_segment', name: 'regional_segment' },
							{ data: 'name_of_bank', name: 'name_of_bank' },
							{ data: 'bank_branch', name: 'bank_branch' },
							{ data: 'branch_address', name: 'branch_address', },
							{ data: 'account_type', name: 'account_type', },
							{ data: 'iban_no', name: 'iban_no', },
							{ data: 'branch_account_no', name: 'branch_account_no', },
							{ data: 'docs', name: 'docs', },
							{ data: 'status', name: 'status', },
							{ data: 'action', name: 'action', orderable: false, searchable: false },
				],
			});

			$(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('input[name=vendor_code]').val('');
				$('input[name=vendor_name]').val('');
				$('input[name=bank_name]').val('');
				$('input[name=branch]').val('');
				$('select[name=status]').val(null).trigger('change').select2();
				table.draw()
			});
			MyApp.Delete({
				url:"{{ route('company.branch-destroy') }}"
			}, function(response) {
				table.ajax.reload();
			});

			$(document).on('click', '#btn-change-status', function() {
				const arg = {id: $(this).attr("data-value"),isActive: $(this).attr("data-status")}
				var status = $(this).attr("data-status");
				if(status==1) {
					var text = 'Are you sure you want to Active this Bank?';
				} else {
					var text = 'Are you sure you want to Deactive this Bank?';
				}
				Swal.fire({
					title: 'Confirmation',
					text: text,
					showCancelButton: true,
					confirmButtonText: 'Yes',
					customClass: {
						confirmButton: 'btn btn-primary',
						cancelButton: 'btn btn-outline-danger ms-1'
					},
					buttonsStyling: false,
				}).then(function (result) {
					if(result.isConfirmed) {
						MyApp.Ajax({
							url: "{{ route('company.vendor.bank.status') }}",
							arg: arg,
							method: 'POST'
						}, function(response) {
							MyApp.alert({
								type: response.type,
								message: response.msg
							});
							table.draw()
						});
					}
				});
			});
		});
	</script>
@endpush
