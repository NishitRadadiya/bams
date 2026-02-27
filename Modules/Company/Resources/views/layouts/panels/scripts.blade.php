<!-- /modal starts -->
	<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel">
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
	<!-- /modal ends -->
<!-- BEGIN: Vendor JS-->
<script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>

<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
@stack('vendor-js')
{{-- @stack('page-js') --}}
<script src="{{ asset('assets/vendors/js/extensions/toastr.min.js') }}"></script>
{{-- sweet alert js --}}
<script src="{{ asset('assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{ asset('assets/js/core/app-menu.js') }}"></script>
<script src="{{ asset('assets/js/core/app.js') }}"></script>
<!-- END: Theme JS-->

<script src="{{ asset('assets/js/datepicker/picker.js') }}"></script>
<script src="{{ asset('assets/js/datepicker/picker.date.js') }}"></script>
<script src="{{ asset('assets/js/datepicker/flatpickr.min.js') }}"></script>
<script src="{{ asset('assets/js/datepicker/form-pickers.js') }}"></script>
<script src="{{ asset('assets/vendors/js/charts/chart.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/charts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/forms/wizard/bs-stepper.min.js') }}"></script>
<script src="{{ asset('assets/js/MyApp.js') }}"></script>

@stack('page-js')
<script>
	$(document).ready(function() {
		 $("body").tooltip({ selector: '[data-toggle=tooltip]' });
	});
	notification();

	setInterval(notification, 5000); 
	
	function notification(){   
		var url 		= "{{ route('company.users.notification') }}";
		var limit 		= 5;
		var is_count 	= 0;
		$.ajax({
			url:url,
			type: "POST",
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			data :{"limit" : limit,
				"is_count" : is_count},
			success: function(success) {
				var count_array = success.data.result;
				var count 		= (count_array != "") ? $(count_array).get(0).count : 0;
				if(count > 0){
					var previous_count =  $("span #total_count").find('span').text();
				   	$("#total_count").html(count);
					$('.rounded-pill').css("display","block");
				} else {
					$('.rounded-pill').css("display","none");
				}
				var html = '';
				$.each(success.data.result, function(key,val) {
				   	if(val.is_read == 0){
						html += '<div style=""><p class="media-heading" ><span class="fw-bolder">' + val.title + '</span></p><small class="notification-text text-dark"><b>' + val.redirect_link + '</b></small><p class="text-right">' + val.created_date + '</p></div><hr>';
						
				   	} else {
						html += '<p class="media-heading" ><span class="fw-bolder">' + val.title + '</span></p><small class="notification-text text-dark"><b> ' + val.redirect_link + '</b></small><br><p class="text-right">' + val.created_date + '</p><hr>';
				   	}
					
				});
			$("#page_data").html(html);
			}
			
		})
	} 

	function approvePo(e,cbt='Approve') {
		Swal.fire({
			title: 'Confirmation',
			text: 'Are you sure you want to '+cbt+' this PO?',
			input: 'textarea',
			inputAttributes: {
				name: 'remark',
			},
			inputPlaceholder: "remark",
			showCancelButton: true,
			confirmButtonText: 'Yes, '+cbt+' it!',
			customClass: {
				confirmButton: 'btn btn-primary',
				cancelButton: 'btn btn-outline-danger ms-1'
			},
			buttonsStyling: false,				
		}).then(function (result) {
			if(result.isConfirmed) {
				var status 			= $(e).attr('data-status');
				var id 				= $(e).attr('data-id');
				var approve_flag 	= $(e).attr('data-approve-flag');
				var remark 			= result.value;
				$.ajax({
					type: "POST",
					url: "{{ route('company.po.approvePo') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: { 'po_id': id, 'approve_flag': 1, 'status': status, 'remark' : remark },
					beforeSend: function () {
						$('#openViewModal').modal('hide');
						spinner.show();
					},
					success: function(result) {
						MyApp.alert({ type: result.type, message: result.msg })
						if(table){
							table.draw();
						}
					},
					complete: function () {
						spinner.hide();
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
	
	function verifyPO(e,cbt='Verify') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to "'+cbt+' this PO"?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
					tabindex: '0',
				},
				inputPlaceholder: "remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, '+cbt+' it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,				
			}).then(function (result) {
				if(result.isConfirmed) {
					var status 		= $(e).attr('data-status');
					var id 			= $(e).attr('data-id');
					var verify_flag = $(e).attr('data-verify-flag');
					var remark 		= result.value;

					$.ajax({
						type: "POST",
						url: "{{ route('company.po.approvePo') }}",
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						data: { 'po_id': id, 'status': status, 'verify_flag': verify_flag, 'remark' : remark },
						beforeSend: function () {
							$('#openViewModal').modal('hide');
							spinner.show();
						},
						success: function(result) {
							MyApp.alert({ type: result.type, message: result.msg })
							if(table){
								table.draw();
							}
						},
						complete: function () {
							spinner.hide();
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

	function checkPO(e,cbt='Checked') {
		Swal.fire({
			title: 'Confirmation',
			text: 'Are you sure you want to '+cbt+' this PO?',
			input: 'textarea',
			inputAttributes: {
				name: 'remark',
				class: 'swal2-textarea sweet-textarea',
			},
			inputPlaceholder: "Enter Remark",
			showCancelButton: true,
			confirmButtonText: 'Yes, '+cbt+' it!',
			customClass: {
				confirmButton: 'btn btn-primary',
				cancelButton: 'btn btn-outline-danger ms-1'
			},
			buttonsStyling: false,				
		}).then(function (result) {
			if(result.isConfirmed) {
				var status 		= $(e).attr('data-status');
				var id 			= $(e).attr('data-id');
				var check_flag 	= $(e).attr('data-check-flag');
				var remark 		= result.value;

				$.ajax({
					type: "POST",
					url: "{{ route('company.po.approvePo') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: { 'po_id': id, 'status': status, 'check_flag': check_flag,'checked_flag':1, 'remark' : remark },
					beforeSend: function () {
						$('#openViewModal').modal('hide');
						spinner.show();
					},
					success: function(result) {
						MyApp.alert({ type: result.type, message: result.msg })
						if(table){
							table.draw();
						}
					},
					complete: function () {
						spinner.hide();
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

	function approve(e,cbt='Approve') {
		Swal.fire({
			title: 'Confirmation',
			text: 'Are you sure you want to '+cbt+' Requisition?',
			input: 'textarea',
			inputAttributes: {
				name: 'remark',
			},
			inputPlaceholder: "Enter Remark",
			showCancelButton: true,
			confirmButtonText: 'Submit',
			customClass: {
				confirmButton: 'btn btn-primary',
				cancelButton: 'btn btn-outline-danger ms-1'
			},
			buttonsStyling: false,
		}).then(function (result) {
			if(result.isConfirmed) {
				var status 			= $(e).attr('data-status');
				var id 				= $(e).attr('data-id');
				var approve_flag 	= $(e).attr('data-approve-flag');
				var remark 			= result.value;
				$.ajax({
					url:'{{ route("company.users.requisition.approve") }}',
					type: "POST",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					data: {'requisition_id': id,'status': status,'approve_flag': approve_flag,'remark' : remark},
					beforeSend: function () {
						spinner.show();
						$(this).css({ 'opacity': '0.3' });
					},
					complete: function () {
						spinner.hide();
						$(this).css({ 'opacity': 'unset' });
					},
					success: function(result) {
						$('#openViewModal').modal('hide');
						MyApp.alert({ type: result.type, message: result.msg })
						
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
		return false;
	}

	function verify(e,cbt='Verify') {
		Swal.fire({
			title: 'Confirmation',
			text: 'Are you sure you want to '+cbt+' Requisition?',
			input: 'textarea',
			inputAttributes: {
				name: 'remark',
			},
			inputPlaceholder: "Enter Remark",
			showCancelButton: true,
			confirmButtonText: 'Yes, '+cbt+' it!',
			customClass: {
				confirmButton: 'btn btn-primary',
				cancelButton: 'btn btn-outline-danger ms-1'
			},
			buttonsStyling: false,
		}).then(function (result) {
			if(result.isConfirmed) {
				var status 		= $(e).attr('data-status');
				var id 			= $(e).attr('data-id');
				var verify_flag = $(e).attr('data-verify-flag');
				var remark 		= result.value;
				$.ajax({
					url:"{{ route('company.users.requisition.approve') }}",
					type: "POST",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					data: {'requisition_id': id,'status': status,'verify_flag': verify_flag,'remark' : remark},
					beforeSend: function () {
						spinner.show();
						$(this).css({ 'opacity': '0.3' });
					},
					complete: function () {
						spinner.hide();
						$(this).css({ 'opacity': 'unset' });
					},
					success: function(result) {
						$('#openViewModal').modal('hide');
						MyApp.alert({ type: result.type, message: result.msg })
						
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

	function check(e,cbt='Checked') {
		Swal.fire({
			title: 'Confirmation',
			text: 'Are you sure you want to '+cbt+' Requisition?',
			input: 'textarea',
			inputAttributes: {
				name: 'remark',
			},
			inputPlaceholder: "Enter Remark",
			showCancelButton: true,
			confirmButtonText: 'Yes, '+cbt+' it!',
			customClass: {
				confirmButton: 'btn btn-primary',
				cancelButton: 'btn btn-outline-danger ms-1'
			},
			buttonsStyling: false,
		}).then(function (result) {
			if(result.isConfirmed) {
				var status 		= $(e).attr('data-status');
				var id 			= $(e).attr('data-id');
				var check_flag 	= $(e).attr('data-check-flag');
				var remark 		= result.value;
				$.ajax({
					url:"{{ route('company.users.requisition.approve') }}",
					type: "POST",
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					data: {'requisition_id': id,'status': status,'check_flag': check_flag,'remark' : remark},
					beforeSend: function () {
						spinner.show();
						$(this).css({ 'opacity': '0.3' });
					},
					complete: function () {
						spinner.hide();
						$(this).css({ 'opacity': 'unset' });
					},
					success: function(result) {
						$('#openViewModal').modal('hide');
						MyApp.alert({ type: result.type, message: result.msg })
						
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

	function viewDetails(_this)
	{
		var dataURL 		= $(_this).attr('data-url');
		var dataServiceType = $(_this).attr('data-service-type');
		var title 			= $(_this).attr('data-title');
		$('#openViewModal').find('.modal-title').html(title);
		$("#openViewModal").find('.modal-body').html("");
		$("#openViewModal").find('.modal-body').load(dataURL,function(){
			$('#openViewModal').modal("show");
		});
		return true;
	}

	$("#invoice_submit_btn").click(function(e) {
		e.preventDefault();
		var invoice_no 			= $('#invoice_no').val();
		var invoice_id 			= $('#invoice_id').val();
		var invoice_date 		= $('#invoice_date').val();
		var vendor_id 			= $('#vendor_id').val();
		var vendor_branch_id 	= $('#vendor_branch_id').val();
		var net_amount 			= parseFloat(($("#totalAmt").html()) ? $("#totalAmt").html() : 0);
		if (invoice_no.length > 0) {
			$.ajax({
				type: "POST",
				url: "{{ route('company.inovice.check-invoice-no') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: {invoice_no: invoice_no,po_id: po_id,vendor_id: vendor_id,vendor_branch_id: vendor_branch_id,invoice_date: invoice_date,invoice_id: invoice_id,web:1},
				success: function(result) {
					var invoiceView = '';
					invoiceView += '<div class="col-12"><div class="row d-flex justify-content-center">';
					if(result.data.length > 0){
						invoiceView += result.data;
					}
					invoiceView += '</div></div>';
					if(result.is_duplicate_allow == true){
						invoiceView += '<textarea name="invoice_remark" id="invoice_remark" class="swal2-textarea" placeholder="Enter Remark" style="width: 80%;"></textarea>';
					}
					if(result.count > 0 && result.is_duplicate_allow == true){
						Swal.fire({
							title: 'Same Invoice Number Detected',
							text: 'Are you sure you want to generate Invoice for same Invoice Number?',
							html: invoiceView,
							icon: 'warning',
							showCancelButton: true,
							confirmButtonText: 'Yes',
							customClass: {
								confirmButton: 'btn btn-primary',
								cancelButton: 'btn btn-outline-danger ms-1'
							},
							buttonsStyling: false,				
						}).then(function (result) {
							if(result.isConfirmed) {
								var remark 		= $("#invoice_remark").val();
								if(remark.length > 0){
									$("#duplication_remark").val(remark);
									$("#form_invoice_generate").submit();
									return true;
								} else {
									MyApp.alert({type:'error',message:'Please enter remark.'});
									return false;
								}
							} else {
								return false;
							}
						})
					} else if (result.count > 0 && result.is_duplicate_allow == false) {
						Swal.fire({
							title: 'Same Invoice Number Detected',
							html: invoiceView,
							icon: 'warning',
							buttonsStyling: true,				
						}).then(function (result) {
							if(result.isConfirmed) {
								return false;
							} else {
								return false;
							}
						})
					} else {
						$("#form_invoice_generate").submit();
						return true;
					}
				},
				error: function(jqXhr){
					
				}
			});
		} else {
			$("#form_invoice_generate").submit();
			return true;
		}
	});
</script>
