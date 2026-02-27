@extends('company::layouts/layout')
@section('title', 'Requisition With Quotation Information')
@section('content')
<!-- /section starts -->
<section class="vendor-section">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::quotation.manage_quotation') }} - {{ $RequisitionData[0]['requisition_no'] }}</h4>
				</div>
				<div class="card-body my-2 py-50">
					<form id="poForm" method="POST" class="form-validation" enctype="multipart/form-data">
						@csrf
						<input type="hidden" value="{{$company_id}}" id="company_id" name="company_id">  
						<input type="hidden" value="{{$requisition_id}}" id="requisition_id" name="requisition_id">
						<input type="hidden" value="{{$RequisitionData[0]["company_branch_id"]}}" id="branch_id" name="branch_id">
						<div class="row">
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('company::quotation.requisition_information') }}</legend>
									<div class="row">
										<div class="col-md-12">
											<table class="table">
											<tr>
												<th>{{ __('company::quotation.requisition_title') }}</th>
												<td>{{ $RequisitionData[0]['title'] }}</td>
											</tr>
											<tr>
												<th>{{ __('company::quotation.requisition_no') }}</th>
												<td>
													<a title="View Requsition" class="text-primary" onclick="javascript:return modalForm(this);" data-url="{{ route('company.users.requsition.show',['requisition_id'=>encode($RequisitionData[0]['id'])]) }}" data-service-type="W" data-title="{{ __('company::requisition.requisition_no') }}# {{$RequisitionData[0]['requisition_no']}}"><b>{{ $RequisitionData[0]['requisition_no'] }}</b>
													</a>
												</td>
											</tr>
											</table>
										</div>
									</div>
								</fieldset>
							</div>
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('company::quotation.branch_information') }}</legend>
									<div class="row">
										<div class="col-md-12">
											<table class="table">
												<tr>
													<th>{{ __('company::quotation.branch_name') }}</th>
													<td>{{ $RequisitionData[0]['company_branch_title'] }}</td>
												</tr>
												<tr>
													<th>{{ __('company::quotation.branch_address') }}</th>
													<td>{{ $RequisitionData[0]['company_branch_address'] }}</td>
												</tr>
											</table>
										</div>
									</div>
								</fieldset>
							</div>
						</div>
						<div class="row">
							<fieldset class="fieldset-border">
								<legend class="fieldset-legend bg-dark">{{ __('company::quotation.vendorwise_item_detail') }}</legend>
								<div class="col-md-12 table-responsive" id="invoice">
									<table id="itemRecord" class="table table-bordered m-0 p-0">
										<div class="alert alert-danger d-none" role="alert" id="alert">
											<div class="alert-body">
											   <span id="item_id_msg"></span>
											   <span id="item_msg"></span>
											</div>
										</div>                                      
										<input type="hidden" id="ven_count" value="{{ count($RequisitionData[0]['vendorData']) }}">
										@if(isset($RequisitionData[0]['vendorData']) && (!empty($RequisitionData[0]['vendorData'])))
										<thead>
											<?php
												$isEditable = $RequisitionData[0]['isEditable'];
												echo "<tr>";
													echo "<th>Item / Service</th>";
													foreach ($RequisitionData[0]['vendorData'] as $VendorData) {
														if(isset($VendorData->quotation_expiry) && !empty($VendorData->quotation_expiry) && date('Y-m-d') > $VendorData->quotation_expiry){
															echo '<th>'.$VendorData->vendor_name.'<br/><span class="alert-danger"> (Expired)</span></th>';
														} elseif(isset($VendorData->quotation_expiry) && !empty($VendorData->quotation_expiry)){
															echo '<th>'.$VendorData->vendor_name.'<br/><span class="alert-success"> (Expiry Date - '.$VendorData->quotation_expiry.')</span></th>';
														} else {
															echo "<th>".$VendorData->vendor_name."</th>";
														}
													}
												echo "</tr>";
											?>
										</thead>
										<tbody>
											<?php
												$Items = $RequisitionData[0]['vendorData'][0]->itemData;
												foreach ($Items as $key=>$Item)
												{
													echo "<tr>";
													echo "<td>".$Item->name."</td>";
													foreach ($RequisitionData[0]['vendorData'] as $Vkey=> $VendorData) {
														//echo date('Y-m-d');exit;
														$ItemRate       = isset($VendorData->ItemRates['rate'][$Item->temp_item_id])?$VendorData->ItemRates['rate'][$Item->temp_item_id]:0;
														$quotation_id   = isset($VendorData->ItemRates['quotation_id'][$Item->temp_item_id])?$VendorData->ItemRates['quotation_id'][$Item->temp_item_id]:0;
														$quotation_no   = isset($VendorData->ItemRates['quotation_no'][$Item->temp_item_id])?$VendorData->ItemRates['quotation_no'][$Item->temp_item_id]:0;
														$item_flag      = (isset($VendorData->ItemRates['item_flag'][$Item->temp_item_id]) && ($VendorData->ItemRates['item_flag'][$Item->temp_item_id] != false)) ? $VendorData->ItemRates['item_flag'][$Item->temp_item_id] : false;
															echo "<input type='hidden'  id='vendorbranchid_".$key.$Vkey."'  name='item[".$key."][vendor_branch_id]' value='".$VendorData->vendor_branch_id."' >";
															echo "<input type='hidden'  id='vendorid_".$key.$Vkey."' name='item[".$key."][vendor_id]' value='".$VendorData->vendor_id."'>";
															echo "<input type='hidden'  id='itemid_".$key.$Vkey."' name='item[".$key."][item_id]' value='".$Item->item_id."'>";
															echo "<input type='hidden'  id='rate_".$key.$Vkey."' name='item[".$key."][rate]' value='".$ItemRate."'>";
															echo "<input type='hidden'  id='qty_".$key.$Vkey."' name='item[".$key."][qty]' value='".$Item->qty."'>";
															echo "<input type='hidden' id='quotationid_".$key.$Vkey."' name='item[".$key."][quotation_id]' value='".($quotation_id)."'>";
															if($item_flag == 1){
																if(!empty($ItemRate)){
																	//echo "<td id='item_".$key."_".$Vkey."'><label> &nbsp;".$ItemRate."</label></td>";
																	if(date('Y-m-d') > $VendorData->quotation_expiry){
																		echo "<td>&nbsp;".$ItemRate."</td>";
																	} else {
																		echo '<td id="item_'.$key.'_'.$Vkey.'"><a title="View Quotation Details" class="text-primary view-details text-sm" onclick="javascript:return modalForm(this);" data-url="'.route('company.users.quotation.view-quotation-v2',['id'=>encode($quotation_id)]).'" data-service-type="W" data-title="'.__('company::quotation.quotation_no').'# '.$quotation_no.'"><b class="text-sm">'.$ItemRate.'</b></a></td>';
																	}
																} else {
																	echo "<td>&nbsp; NA</td>";
																}
															} else {
																if(!empty($ItemRate)){
																	echo "<td>&nbsp;".$ItemRate."</td>";
																} else {
																	echo "<td>&nbsp; NA</td>";
																}
															}
															
													}
													echo "</tr>";
												}
											?>
										</tbody>
										@endif
									</table>
								</div>
							</fieldset>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="mb-1 text-center">
									<a type="button" href="{{ route('company.users.requsition.list') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /section ends -->
<!-- /modal starts -->
<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
<!-- /modal ends -->
@endsection

@include('admin::layouts.panels.formvalidation')

@push('page-js')
	<script src="{{ asset('assets/js/jquery.serializejson.js') }}"></script>
	<script type="text/javascript">
		var post_arr        = [];
		var vendor_id       = 0;
		var vendor_branch_id= 0;
		var quotation_id    = 0;
		var item_id         = 0;
		var rate            = 0;
		var qty             = 0;
		var item_array      = [];
		var item_data       = "";
		var branch_id       = 0;
		var requisition_id  = $('#requisition_id').val();
		var ven_count       = $('#ven_count').val();
		var item_count      = "{{ count($RequisitionData[0]['vendorData'][0]->itemData) }}";
		function checkItem(_this,key, vkey)
		{
			var td_data;
			var lastVkeyIndex   = ven_count-1;
			var lastKeyIndex    = item_count-1;

			var item            = $(_this).attr('id');
			var checked         = $(_this).prop('checked');
			var checkboxes = $('input:checkbox:checked').length;
			
			for(i=0; i <= lastKeyIndex; i++){
				for(j=0; j <= lastVkeyIndex; j++){
					if(j !== vkey) {
						if(checked) {
							td_data = document.getElementById('item_'+i+'_'+j);
							if(td_data) {
								td_data.classList.add('unselectable');
							}
							
							td_data = document.getElementById('chkItem_'+i+'_'+j);
							if(td_data) {
								td_data.disabled = true;
							}
						} else if(checkboxes == 0){
							td_data = document.getElementById('item_'+i+'_'+j);
							if(td_data) {
								td_data.classList.remove('unselectable');
							}

							td_data = document.getElementById('chkItem_'+i+'_'+j);
							if(td_data) {
								td_data.disabled = false;
							}
						}
					}
				}

			}
		
			branch_id           = $('#branch_id').val();
			var item1           = item.split('_');
			item_index1         = item1[1];
			item_index2         = item1[2];
			vendor_branch_id    = $('#vendorbranchid_'+item_index1+item_index2).val();
			vendor_id           = $('#vendorid_'+item_index1+item_index2).val();
			quotation_id        = $('#quotationid_'+item_index1+item_index2).val();
			item_id             = $('#itemid_'+item_index1+item_index2).val();
			rate                = $('#rate_'+item_index1+item_index2).val();
			qty                 = $('#qty_'+item_index1+item_index2).val();
			if(!(vendor_id in item_array)) {
				item_array[vendor_id] = []
				item_array[vendor_id]['items'] = []
			} 
			
			if(checked) {
				item_array[vendor_id]['items'].push({"item_id":item_id});
			} else {
				item_array[vendor_id]['items'] = item_array[vendor_id]['items'].filter(a => a.item_id != item_id)
			}

			post_arr[vendor_id] = { "vendor_id"         : vendor_id,
									"vendor_branch_id"  : vendor_branch_id,
									"quotation_id"      : quotation_id,
									'branch_id'         : branch_id,
									'item'              : item_array[vendor_id].items,
									'requisition_id'    : requisition_id};
			post_arr = post_arr.filter((a, i) => i != 0)

			if(item_array[vendor_id].items.length <= 0) {
				post_arr        = [];
			}
		}
		function modalForm(_this) {
			
			var dataURL         = $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title           = $(_this).attr('data-title');
			$('#openViewModal').find('#requisition_title').html(title);
			$("#openViewModal").find('.modal-body').html("");
			$("#openViewModal").find('.modal-body').load(dataURL,function(){
				$('#openViewModal').modal("show");
				$('#adv_type').select2();
			});         
		}
		$(document).ready(function() {
			// $("#save-btn").click(function() {
			//  alert("1");
			//  var count       = $(":checkbox:checked").length;
			//  if(count === 0){
			//      Swal.fire({
			//          title: "Error!",
			//          text: "Please select at least one Item of Vendor",
			//          icon: 'error',
			//          showCancelButton: true,
			//          confirmButtonText: 'Ok',
			//          customClass: {
			//              confirmButton: 'btn btn-primary',
			//              cancelButton: 'btn btn-outline-danger ms-1'
			//          },
			//          buttonsStyling: false
			//      }).then(function (result) {
			//          if (result.value) {
							
			//          }
			//      });
			//      return false;
			//  } else {
			//      Swal.fire({
			//              title: "Confirmation",
			//              text: "Are you sure?",
			//              icon: 'warning',
			//              showCancelButton: true,
			//              confirmButtonText: 'Generate PO',
			//              customClass: {
			//                  confirmButton: 'btn btn-primary',
			//                  cancelButton: 'btn btn-outline-danger ms-1'
			//              },
			//              buttonsStyling: false
			//          }).then(function (result) {
			//              if(result.isConfirmed) {
			//                  var formDataSerialize = $('#form_po_register').serialize();
			//                  var formData = new FormData($('#form_po_register')[0]);
			//                  var values  = $("#form_po_register").serialize();
			//                  var url   = "{{ route('company.po.generate-quote') }}"; 
			//                  $.ajax({
			//                      url :url,
			//                      headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			//                      type: "POST",
			//                      //data:$("#form_po_register").serialize(),
			//                      data: formData,
			//                      cache:false,
			//                      contentType: false,
			//                      processData: false,
			//                      success: function(success) {
			//                          //MyApp.alert({type:success.type,message:success.msg})
			//                      },
			//                      error: function (error) {
			//                          //MyApp.alert({ type: error.responseJSON.type, message:  error.responseJSON.msg })
			//                      }
			//                  });
			//              }                       
			//          });
			//          return false;
			//  }
				
			//  return false;
			// });

		});
	</script>
@endpush