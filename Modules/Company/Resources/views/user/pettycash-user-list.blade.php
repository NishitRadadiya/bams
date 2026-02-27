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
							<div class="col-md-2">
								<x-input lable="UserName" name="username" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Name" name="name" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Email" name="email" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Emp. Code" name="empcode" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Mobile No." name="mobile" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="City" name="city" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-select name="status" lable="Status" :required="false">
									<option value="">Select Status</option>
									<option value="A">Active</option>
									<option value="I">Inactive</option>
								</x-select>
							</div>
							<div class="col-md-2">
								<x-select name="user_type" lable="User Role" :required="false">
									<option value="">Select Role</option>
									@if(isset($CompanyGroupMaster) && !empty($CompanyGroupMaster))
										@foreach($CompanyGroupMaster as $RoleID=>$Role)
											<option value="{{$RoleID}}">{{$Role}}</option>
										@endforeach
									@endif
								</x-select>
							</div>
							<div class="col-md-12 text-center">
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
							<h4 class="card-title"><strong>Pettycash User List</strong></h4>
						</div>
					</div>
					<div class="card-body overflow-auto">
						<table id="user-list" class="datatables-basic datatable table" >
							<thead>
								<tr>
									<th>#</th>
									<th>UserName</th>
									<th>Name</th>
									<th>Emp. Code</th>
									<th>Role</th>
									<th>Email</th>
									<th>Mobile</th>
									<th>City</th>
									<th>Reporting Person</th>
									<th>Pettycash Enable</th>
									<th>Status</th>
									<th>Update Balance</th>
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
	<div class="modal fade text-start" id="addBalanceModal" tabindex="-1" aria-labelledby="myModalLabel33" style="display: none;" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel33">Update Balance</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form action="" id="addBalance" method="POST" class="form-validation" autocomplete="off" enctype="multipart/form-data">
					<div class="modal-body">
						<div class="mb-1">
							<label class="form-label" for="totalbalance">Remaining Balance: </label>
							<input type="hidden" name="main_balance" id="totalbalance" value=""></input>
							<input type="hidden" name="max_limit" id="max_limit" value=""></input>
							<input type="hidden" name="user_id" id="user_id" value=""></input>
							<span class="text-danger" id="totalbalance"></span>						
						</div>
						<div class="mb-1">
							<label class="form-label" for="update_balance"> <span class="text-danger">*</span>Update Balance:</label>
							<input name="update_balance" type="number" lable="Update Balance" class="form-control" required></input>
							<span class="text-danger custom" id="update_balance_msg"></span>
						</div>
						<div class="mb-1">
							<label class="form-label" for="payment_method"> <span class="text-danger">*</span>Payment Method:</label>
							<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Payment Method" name="payment_method" id="payment_method" onchange="return paymentMethod(this);" required="">
								@if(!empty($payment_methods))
									@foreach ($payment_methods as $payment_method)
										<option value="{{$payment_method['para_id']}}">{{$payment_method['para_value']}}</option>
									@endforeach
								@endif
							</select>
							<span class="text-danger custom" id="payment_method_msg"></span>
						</div>
						<div class="mb-1">
							<label class="form-label" for="reference_no">Reference No</label>
							<input name="reference_no" id="reference_no" minlength="4" maxlength="20" lable="Reference No" type="number" class="form-control" required disabled></input>
							<span class="text-danger custom" id="reference_no_msg"></span>
						</div>
						<div class="mb-1">
							<label class="form-label" for="document">Document</label>
							<input type="file" name="doc" class="form-control" accept="image/jpeg,image/gif,image/png,application/pdf,image/x-eps"></input>
							<span class="text-danger custom" id="doc_msg"></span>
						</div>
					</div>
					<div class="modal-footer">
						<div class="text-center">
							<button type="submit" id="btn-save" class="btn btn-primary waves-effect waves-float waves-light">Submit</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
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

		function updateBalance(id,amount,max_limit) {
			$(document).find('span#totalbalance').text(amount);
			$(document).find('#max_limit').val(max_limit);
			$(document).find('#totalbalance').val(amount);
			$(document).find('#user_id').val(id);
			$('#addBalanceModal').modal('show');
		}

		$('.btn-close').on('click',function(){
			$('form#addBalance')[0].reset();
		});

		function paymentMethod(_this) {
			var val = $(_this).val();
			if(val==15002 || val==15003 || val==15004) {
				$('#reference_no').removeAttr('disabled');
			} else {
				$('#reference_no').val('');
				$('label#reference_no-error').hide();
				$('#reference_no').removeClass('error');
				$('#reference_no').attr('disabled', 'disabled');
			}
		}

		$(function() {
			$('#status').select2();
			var table = $('#user-list').DataTable({
				"order": [[ 0, "desc" ]],
				processing: true,
				serverSide: true,
				"searching": false,
				dom: '<"top"li>rt<"bottom"fp><"clear">',
				ajax: {
					url: "{{ route('company.pettycashuser.list.data') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						d.username 			= $('input[name=username]').val(),
						d.name 				= $('input[name=name]').val(),
						d.empcode 			= $('input[name=empcode]').val(),
						d.email 			= $('input[name=email]').val(),
						d.mobile 			= $('input[name=mobile]').val(),
						d.city 				= $('input[name=city]').val(),
						d.status 			= $('select[name=status] option:selected').val(),
						d.user_type 		= $('select[name=user_type] option:selected').val()
					}
				},
				columns: [
					{ data: 'companyuserid', name: 'companyuserid' },
					{ data: 'username', name: 'username' },
					{ data: 'name', name: 'name' },
					{ data: 'orange_hrms_code', name: 'empcode' },
					{ data: 'User_Role', name: 'User_Role' },
					{ data: 'email', name: 'email' },
					{ data: 'mobile', name: 'mobile' },
					{ data: 'city_name', name: 'city' },
					{ data: 'reporting_person', name: 'reporting_person' },
					{ data: 'pettycash_enable', name: 'pettycash_enable' },
					{ data: 'status', name: 'status' },
					{ data: 'action', name: 'action' },
				],
				columnDefs: [{"defaultContent": "-","targets": "_all"}]
			});

			$(document).on('click', '.btn-search', function() {
				table.draw();
			});

			$(document).on('click', '.btn-export', function() {

				var url 				=  "{{ route('company.user.user-export') }}";
				var username 			= $('input[name=username]').val();
				var name 				= $('input[name=name]').val();
				var empcode 			= $('input[name=empcode]').val();
				var email 				= $('input[name=email]').val();
				var mobile 				= $('input[name=mobile]').val();
				var city 				= $('input[name=city]').val();
				var role 				= $('select[name=role] option:selected').val();
				var status 				= $('select[name=status] option:selected').val();

				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						username 	: username,
						name 		: name,
						email 		: email,
						empcode 	: empcode,
						pettycash_enable : pettycash_enable,
						role 		: role,
						status 		: status,
						mobile 		: mobile,
						city 		: city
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
				$('input[name=username]').val('');
				$('input[name=name]').val('');
				$('input[name=empcode]').val('');
				$('input[name=email]').val('');
				$('input[name=mobile]').val('');
				$('input[name=city]').val('');
				$('select[name=status]').val(null).trigger('change').select2();
				$('select[name=user_type]').val(null).trigger('change').select2();
				table.draw();
			});

			$("form#addBalance").submit(function(event){
				event.preventDefault();

				var valid = $('#addBalance').valid();
				if(!valid) {return false;} 

				var form = $('form#addBalance')[0]; // You need to use standard javascript object here
				var formData = new FormData(form);
				$.ajax({
					type: "POST",
					url: '{{route("company.update.balance")}}',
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
							$('#addBalance')[0].reset();
							$("#addBalanceModal").modal('hide');
							$('#user-list').DataTable().draw();
						} else {
							MyApp.alert({ type: response.type, message: response.msg })
						}
					},
					error: function (error) {
						MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
					}
				});
			});
		});
	</script>
@endpush