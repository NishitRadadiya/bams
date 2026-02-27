<!-- /modal starts -->
<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
@stack('vendor-js')
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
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

<script src="{{ asset('assets/js/MyApp.js') }}"></script>

@stack('page-js')
<script type="text/javascript">
	$(document).ready(function() {
		 $("body").tooltip({ selector: '[data-toggle=tooltip]' });
	});
</script>
<script>
	$(window).on('load', function() {
		if (feather) {
			feather.replace({
				width: 14,
				height: 14
			});
		}
	});
	notification();

	setInterval(notification, 5000);

	function notification(){   
		var url                     = "{{ route('vendor.users.notification') }}";
		var limit = 5;
		var is_count = 0;
	   
		$.ajax({
			url:url,
			type: "POST",
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			data :{"limit" : limit,
				"is_count" : is_count},
			success: function(success) {
				console.log(success);
				var count_array = success.data.result;
				var count 		= (count_array != "") ? $(count_array).get(0).count : 0;
				if(count > 0){
					//var previous_count = $("#total_count").text();
					var previous_count =  $("span #total_count").find('span').text();
				  
					$("#total_count").html(count);
					$('.rounded-pill').css("display","block");
				} else {
					$('.rounded-pill').css("display","none");
				}
				var html = '';
				$.each(success.data.result, function(key,val) {
				   
				   if(val.is_read == 0){
						html += '<div style=""><p class="media-heading" ><span class="fw-bolder">' + val.title + '</span></p><small class="notification-text"> ' + val.redirect_link + '</small><p class="text-right">' + val.created_date + '</p></div><hr>';
				   } else {
					html += '<p class="media-heading" ><span class="fw-bolder">' + val.title + '</span></p><small class="notification-text"><b> ' + val.redirect_link + '</b></small><br><p class="text-right">' + val.created_date + '</p><hr>';
				   }
					
			});
			$("#page_data").html(html);
			}
			
		})
	} 

	$(window).on('load', function() {
		if (feather) {
			feather.replace({
				width: 14,
				height: 14
			});
		}
	})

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
				url: "{{ route('vendor.inovice.check-invoice-no') }}",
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
						invoiceView += '<textarea name="invoice_remark" id="invoice_remark" class="swal2-textarea" placeholder="Enter Remark"></textarea>';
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
