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
								<x-input lable="UserName" name="username" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Name" name="name" :required="false"></x-input>
							</div>
							<div class="col-md-2">
								<x-input lable="Reporting To" name="reporting_person" :required="false"></x-input>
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
								<x-select name="pettycash_enable" lable="Pettycash" :required="false">
									<option value="">Select Status</option>
									<option value="1">Yes</option>
									<option value="0">No</option>
								</x-select>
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
							<div class="col-md-2">
								<x-select name="designation_id" lable="Designation" :required="false">
									<option value="">Select Designation</option>
									@if(isset($designations) && !empty($designations))
										@foreach($designations as $key=>$value)
											<option value="{{$value['id']}}">{{$value['name']}}</option>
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
							<h4 class="card-title"><strong>User List</strong></h4>
						</div>
						<div class="col-md-6 pull-right">
							<a href="{{ route('company.user.userpage') }}" class="btn btn-sm btn-primary float-end waves-effect">
								<i class="fa fa-plus"></i>&nbsp;Add New User
							</a>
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
									<th>Max Limit</th>
									<th>Pettycash Enable</th>
									<th>Status</th>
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
		$(".filter-body").css("display", "none");
		$(document).on('click', '.filter', function() {
			$(".filter-body").slideToggle("slow");
		});
		function enablePettycase(pettycash_enable,id,bank_name="",account_no="",ifsc_code="",max_limit="") {
			var confirmButtonText = '';
			var text = '';
			if(pettycash_enable==0) {
				pettycash_enable = 1;
				confirmButtonText = 'Yes, Enable it!';
				text = 'Are you sure you want to enable Pettycash to this User?';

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
						var html = '';
						html = '<div class="swal2-html-container sweet-container">';
						html += '<form action="" method="post">';
						html += '<input type="hidden" name="pettycash_enable" value="'+pettycash_enable+'" />';
						html += '<lable  class="swal2-input-label sweet-lable"><strong><span class="text-danger">*</span>Bank Name</strong></lable>' +
								'<input type="text" class="form-control" name="bank_name" id="bank_name" value="'+bank_name+'" /><br/>';
						html += '<lable class="swal2-input-label sweet-lable"><strong><span class="text-danger">*</span>Account No</strong></lable>' +
								'<input type="text" class="form-control" name="account_no" id="account_no" value="'+account_no+'" data-numberonly /><br/>';
						html += '<lable  class="swal2-input-label sweet-lable"><strong><span class="text-danger">*</span>IFSC Code</strong></lable>' +
								'<input type="text" class="form-control" name="ifsc_code" id="ifsc_code" value="'+ifsc_code+'" /><br/>';
						html += '<lable  class="swal2-input-label sweet-lable"><strong><span class="text-danger">*</span>Amount Limit</strong></lable>' +
								'<input type="number" class="form-control" name="max_limit" id="max_limit" value="'+max_limit+'" /><br/>';
						html += '</form>';
						html += '</div>';
			
						Swal.fire({
							title: 'Bank Details',
							text: '',
							//icon: 'warning',
							html: html,
							showCancelButton: true,
							confirmButtonText: 'Submit',
							customClass: {
								confirmButton: 'btn btn-primary',
								cancelButton: 'btn btn-outline-danger ms-1'
							},
							buttonsStyling: false,	
							preConfirm: (value) => {
								var bank_name = $("input[name='bank_name']").val().trim();
								var account_no = $("input[name='account_no']").val().trim();
								var ifsc_code = $("input[name='ifsc_code']").val().trim();
								var max_limit = $("input[name='max_limit']").val().trim();
								if(bank_name == '') {
									Swal.showValidationMessage(
							            `The Bank Name field is required`
							        )
							    } else if(bank_name.length < 3) {
							    	Swal.showValidationMessage(
							            `Please Enter Full Bank Name`
							        )
							    } else if(bank_name.length > 50) {
							    	Swal.showValidationMessage(
							            `Please Valid Bank Name`
							        )
								} else if(account_no == '') {
									Swal.showValidationMessage(
							            `The Account No field is required`
							        )
							    } else if(isNaN(account_no)) {
							    	Swal.showValidationMessage(
							            `Please Enter Number Only in Account No`
							        )
							    } else if(account_no.length < 9 || account_no.length > 18) {
							    	Swal.showValidationMessage(
							            `Please Enter Account number between 9 to 18 digit`
							        )
								} else if(ifsc_code == '') {
									Swal.showValidationMessage(
							            `The IFSC Code field is required`
							        )
							    } else if(!ifsc_code.match(/^[A-Z0-9]*$/)) {
							    	Swal.showValidationMessage(
							            `IFSC Code must be in capital letter and number only`
							        )
								} else if(ifsc_code.length != 11) {
							    	Swal.showValidationMessage(
							            `IFSC Code must be in 11 character`
							        )
							    } else if(max_limit == '') {
									Swal.showValidationMessage(
							            `Amount field is required`
							        )
							    } else if(isNaN(max_limit)==true) {
									Swal.showValidationMessage(
							            `Please Enter Valid Amount`
							        )
							    } else if(account_no.length!=0) {
							    	var check = checkAccountNo(account_no,id);
							    	if(check > 0){
							    		Swal.showValidationMessage(
								            `Account No '`+account_no+`' is Already Exist`
								        );
							    	} else {
							    		return [{
											'bank_name'	: $("input[name='bank_name']").val(),
											'account_no': $("input[name='account_no']").val(),
											'ifsc_code'	: $("input[name='ifsc_code']").val(),
											'max_limit'	: $("input[name='max_limit']").val(),
										}]
							    	}
							    }
							}
						}).then(function (result) {
							if(result.isConfirmed) {
								var sendRequestData =  {
									'id' : id,
									'pettycash_enable': pettycash_enable,
									'bank_name' : result.value[0].bank_name,
									'account_no': result.value[0].account_no,
									'ifsc_code' : result.value[0].ifsc_code,
									'max_limit' : result.value[0].max_limit
								};
								$.ajax({
									type: "POST",
									url: "{{ route('company.user.enablePettycash') }}",
									headers: {
										'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
									},
									data: sendRequestData,
									success: function(result) {
										$('#openViewModal').modal('hide');
										MyApp.alert({type:result.type,message:result.msg})
										$('#user-list').DataTable().draw();
									},
									error: function (errorResponse) {
										var result = $.parseJSON(errorResponse.responseText);
										
										$.each(result.errors, function( index, value ) {
											MyApp.alert({ type: result.type, message: value })
										});
									}
								})
							}
						})
					}
				})
			} else {
				pettycash_enable = 0;
				confirmButtonText = 'Yes, Disable it!';
				text = 'Are you sure you want to disable Pettycash to this User?';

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
						var sendRequestData =  {
							'id' : id,
							'pettycash_enable': pettycash_enable
						};
						$.ajax({
							type: "POST",
							url: "{{ route('company.user.enablePettycash') }}",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							data: sendRequestData,
							success: function(result) {
								$('#openViewModal').modal('hide');
								MyApp.alert({type:result.type,message:result.msg})
								$('#user-list').DataTable().draw();
							},
							error: function (errorResponse) {
								var result = $.parseJSON(errorResponse.responseText);
								
								$.each(result.errors, function( index, value ) {
									MyApp.alert({ type: result.type, message: value })
								});
							}
						})
					}
				})
			}
		}

		function checkAccountNo(account_no=null,id=null) {
			var data = 'account_no='+account_no+'&user_id='+id;
			var count = '';
			$.ajax({
				type: "POST",
				url: "{{ route('company.user.checkaccountno') }}",
				async:false,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: data,
				success: function(result) {
					count = result;
				}
			});
			return count;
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
					url: "{{ route('company.user.list.data') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					type: "POST",
					data: function(d) {
						d.username 			= $('input[name=username]').val(),
						d.name 				= $('input[name=name]').val(),
						d.reporting_person 	= $('input[name=reporting_person]').val(),
						d.empcode 			= $('input[name=empcode]').val(),
						d.email 			= $('input[name=email]').val(),
						d.mobile 			= $('input[name=mobile]').val(),
						d.pettycash_enable  = $('select[name=pettycash_enable] option:selected').val(),
						d.city 				= $('input[name=city]').val(),
						d.status 			= $('select[name=status] option:selected').val(),
						d.user_type 			= $('select[name=user_type] option:selected').val()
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
					{ data: 'max_limit', name: 'max_limit' },
					{ data: 'pettycash_enable', name: 'pettycash_enable' },
					{ data: 'status', name: 'status' },
					{ data: 'action', name: 'action', orderable: false, searchable: false }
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
				var reporting_person 	= $('input[name=reporting_person]').val();
				var empcode 			= $('input[name=empcode]').val();
				var email 				= $('input[name=email]').val();
				var mobile 				= $('input[name=mobile]').val();
				var city 				= $('input[name=city]').val();
				var pettycash_enable 	= $('select[name=pettycash_enable] option:selected').val();
				var role 				= $('select[name=role] option:selected').val();
				var status 				= $('select[name=status] option:selected').val();
				$.ajax({
					url :url,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					data:{
						username 			: username,
						name 				: name,
						reporting_person 	: reporting_person,
						email 				: email,
						empcode 			: empcode,
						pettycash_enable 	: pettycash_enable,
						role 				: role,
						status 				: status,
						mobile 				: mobile,
						city 				: city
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
				$('input[name=reporting_person]').val('');
				$('input[name=empcode]').val('');
				$('input[name=email]').val('');
				$('input[name=mobile]').val('');
				$('input[name=city]').val('');
				$('select[name=pettycash_enable]').val(null).trigger('change').select2();
				$('select[name=status]').val(null).trigger('change').select2();
				$('select[name=user_type]').val(null).trigger('change').select2();
				table.draw();
			});

			$(document).on('click', '.btn-push-notification', function(evt) {
				evt.preventDefault();
				var _pageURL = $(this).attr("href");
				$.ajax({
					url :_pageURL,
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "GET",
					beforeSend: function () {
						spinner.show();
					},
					complete: function () {
						spinner.hide();
					},
					success: function(response) {
						if (response.type == "success") {
							MyApp.alert({ type: 'success', message: response.msg });
						} else {
							MyApp.alert({ type: 'error', message: response.msg });
						}
					},
					error:function(response) {
						MyApp.alert({ type: 'error', message: response.responseJSON.msg.message });
					}
				});
				return false;
			});
		});
	</script>
 <!--  added by nishit 17-11-2025 -->
	 <script>
        $(document).on('click', '.btn-status-toggle', function() {
            var btn = $(this);
            var userId = btn.data('id');
            var isActive = btn.hasClass('btn-success'); 
            var newStatus = isActive ? 'I' : 'A';

            var remark = prompt("Please enter a remark for this status change:");
            if (remark === null) {
                return;
            }
            remark = remark.trim();
            if (remark === '') {
                alert('Remark cannot be empty.');
                return;
            }

            $.ajax({
                url: "{{ route('company.user.toggleActive') }}",
                method: 'POST',
                data: {
                    id: userId,
                    status: newStatus,
                    remark: remark,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (newStatus === 'A') {
                        btn.removeClass('btn-danger').addClass('btn-success');
                        btn.attr('title', 'Active');
                        btn.find('i').removeClass('fas fa-user-slash').addClass('fas fa-user-slash');
                    } else {
                        btn.removeClass('btn-success').addClass('btn-danger');
                        btn.attr('title', 'Inactive');
                        btn.find('i').removeClass('fas fa-user-slash').addClass('fas fa-user-slash');
                    }
                    alert(response.message);
                },
                error: function() {
                    alert('Failed to update status');
                }
            });
        });
    </script>
 <!--  added by nishit 17-11-2025 -->

@endpush
