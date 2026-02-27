@extends('company::layouts/layout')

@section('title', 'Invoice Details')

@section('content')
	<?php
	$vendor_id 				= (isset($data['vendor_id'])) ? $data['vendor_id'] : 0;
	$invoice_id 			= (isset($data['invoice_id'])) ? $data['invoice_id'] : 0;
	$invoice_no 			= (isset($data['invoice_no'])) ? $data['invoice_no'] : "";
	$invoice_reference_no 	= (isset($data['invoice_reference_no'])) ? $data['invoice_reference_no'] : "";
	$lr_record_id 			= (isset($data['lr_record_id'])) ? $data['lr_record_id'] : "";
	$po_no 					= (isset($data['po_number'])) ? $data['po_number'] : "";
	$invoice_date 			= (isset($data['invoice_date'])) ? $data['invoice_date'] : "";
	$vendor_name 			= (isset($data['vendor_name'])) ? $data['vendor_name'] : "";
	$vendor_branch_address 	= (isset($data['vendor_branch_address'])) ? $data['vendor_branch_address'] : "";
	$vendor_gst_no 			= (isset($data['vendor_gst_no'])) ? $data['vendor_gst_no'] : "";
	$vendor_mobile 			= (isset($data['vendor_mobile']) && !empty($data['vendor_mobile'])) ? "+".$data['vendor_mobile'] : "";
	$remark 				= (isset($data['remark']) && !empty($data['remark'])) ? $data['remark'] : "-";
	$company_name 			= (isset($data['company_name']) && !empty($data['company_name'])) ? $data['company_name'] : "";
	$created_name 			= (isset($data['create_by_name']) && !empty($data['create_by_name'])) ? $data['create_by_name'] : "";
	$company_address 		= (isset($data['branch_address']) && !empty($data['branch_address'])) ? $data['branch_address'] : "";
	$company_state 			= (isset($data['branch_state_name']) && !empty($data['branch_state_name'])) ? $data['branch_state_name']."," : "";
	$company_city 			= (isset($data['branch_city_name']) && !empty($data['branch_city_name'])) ? $data['branch_city_name']."," : "";
	$company_zipcode 		= (isset($data['branch_zipcode']) && !empty($data['branch_zipcode'])) ? $data['branch_zipcode'] : "";
	$company_mobile 		= (isset($data['branch_mobile']) && !empty($data['branch_mobile'])) ? $data['branch_mobile'] : "";
	$company_email 			= (isset($data['company_email']) && !empty($data['company_email'])) ? $data['company_email'] : "";
	$company_gst_no 		= (isset($data['branch_gst_no']) && !empty($data['branch_gst_no'])) ? $data['branch_gst_no'] : "";
	$requisition_no 		= (isset($data['requisition_no']) && !empty($data['requisition_no'])) ? $data['requisition_no'] : "";
	$requisition_id 		= (isset($data['requisition_id']) && !empty($data['requisition_id'])) ? $data['requisition_id'] : "";
	$quotation_no 			= (isset($data['quotation_no']) && !empty($data['quotation_no'])) ? $data['quotation_no'] : "";
	$quotation_id 			= (isset($data['quotation_id']) && !empty($data['quotation_id'])) ? $data['quotation_id'] : "";
	$invoice_item 			= (isset($data['InvoiceItem']) && !empty($data['InvoiceItem'])) ? $data['InvoiceItem'] : "";
	$TOTAL_DISCOUNT 		= (isset($data['discount_amount']) && !empty($data['discount_amount'])) ? $data['discount_amount'] : 0;
	$TOTAL_GROSS 			= (isset($data['invoice_gross_amount']) && !empty($data['invoice_gross_amount'])) ? $data['invoice_gross_amount'] : 0;
	$TOTAL_GST 				= (isset($data['invoice_gst_amount']) && !empty($data['invoice_gst_amount'])) ? $data['invoice_gst_amount'] : 0;
	$ADVANCE_AMT			= (isset($data['invoice_advance_amount']) && !empty($data['invoice_advance_amount'])) ? $data['invoice_advance_amount'] : 0;
	$TOTAL_NET_AMT			= (isset($data['invoice_net_amount']) && !empty($data['invoice_net_amount'])) ? $data['invoice_net_amount'] : 0;
	$TOTAL_FINAL_NET 		= (isset($data['invoice_net_amount']) && !empty($data['invoice_net_amount'])) ? $data['invoice_net_amount']-$ADVANCE_AMT : 0;
	$InvoiceDocument 		= (isset($data['InvoiceDocument']) && !empty($data['InvoiceDocument'])) ? $data['InvoiceDocument'] : [];
	$ext_url 				= array("png", "jpg", "gif");
	?>
	<div class="content-body">
		<section class="invoice-preview-wrapper">
			<div class="row invoice-preview">
				<!-- Invoice -->
				<div class="col-xl-12 col-md-12 col-12">
					<div class="card invoice-preview-card">
						<div class="card-body invoice-padding pb-0">
							<!-- Header starts -->
							<div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
								<div>
									<div class="logo-wrapper">
										<h3 class="text-primary invoice-logo">{{$vendor_name}}</h3>
									</div>
									<p class="card-text mb-25">{{$vendor_branch_address}}</p>
									<p class="card-text mb-25"><strong>GST :</strong> {{$vendor_gst_no}}</p>
									<p class="card-text mb-0"><strong>Mobile :</strong> {{$vendor_mobile}}</p>
								</div>
								
								<div class="mt-md-0 mt-4">
									<h4 class="invoice-title">
										<strong>Invoice</strong>
										<span class="invoice-number">{{$invoice_no}}</span>
									</h4>
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>Invoice Date:</strong></p>
										<p class="invoice-date">{{$invoice_date}}</p>
									</div>
									@if(isset($data['po_id']) && $data['po_id'] > 0)
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>PO No.</strong></p>
										<p class="invoice-date">
										<a title="View PO Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{route('company.users.po.view-po',['id'=>encode($data['po_id'])])}}" data-title="{{__('company::vendor_po.po_no')}}#{{$data->po_number}}"><b class="text-sm">{{$po_no}}</b></a></p>
									</div>
									@endif
									@if(isset($quotation_no) && (!empty($quotation_no)))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Quotation No.</strong></p>
											<p class="invoice-date">
												<a title="View Quotation Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return quotationViewDetails(this);" data-url="{{ route('company.users.quotation.view-quotation',['id'=>encode($quotation_id)]) }}" data-title="{{__('company::quotation.quotation_no_title')}}#{{$data->quotation_no}}"><b class="text-sm">{{$data->quotation_no}}</b></a>
											</p>
										</div>
									@endif
									@if(isset($requisition_no) && (!empty($requisition_no)))
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>Requisition No.</strong></p>
										<p class="invoice-date">
											<a title="View Requsition Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return requisitionViewDetails(this);" data-url="{{ route('company.users.requsition.show',['requisition_id'=>encode($requisition_id)]) }}" data-title="{{__('company::requisition.requisition_num_title')}}#{{$data->requisition_no}}"><b class="text-sm">{{$data->requisition_no}}</b></a>
										</p>
									</div>
									@endif
								</div>
							</div>
							<!-- Header ends -->
						</div>

						<hr class="invoice-spacing" />

						<!-- Address and Contact starts -->
						<div class="card-body invoice-padding pt-0">
							<div class="row invoice-spacing">
								<div class="col-xl-12 p-0">
									<h6 class="mb-2"><strong>Invoice To:</strong></h6>
									<h6 class="mb-25">{{$company_name}}</h6>
									<p class="card-text mb-25">{{$company_address}}</p>
									<p class="card-text mb-25">{{$company_city}}{{$company_state}}{{$company_zipcode}}</p>
									<p class="card-text mb-0"><strong>GST : </strong>{{$company_gst_no}}</p>
									<p class="card-text mb-0"><strong>Email : </strong>{{$company_email}} &nbsp; </p>
									<p class="card-text mb-25"><strong>Phone : </strong>{{$company_mobile}}</p>
									
								</div>
							</div>
						</div>
						<!-- Address and Contact ends -->

						<!-- Invoice Description starts -->
						<div class="table-responsive">
							<table class="table">
								<thead>
									<tr>
										<th class="py-1">Item / Service </th>
										<th class="py-1">HSN/SAC Code</th>
										@if($data["same_state_flag"] == 1)
											<th class="py-1">CGST(%)</th>
											<th class="py-1">SGST(%)</th>
										@else
											<th class="py-1">IGST(%)</th>
										@endif
										<th class="py-1">Qty.</th>
										<th class="py-1">Rate</th>
										<th class="py-1">UOM</th>
										<th class="py-1">Gross Amt.</th>
										<th class="py-1">GST Amt.</th>
										<th class="py-1">Net Amt.</th>
										<th class="py-1">Expense Type</th>
										<th class="py-1">TDS Section</th>
									</tr>
								</thead>
								<tbody>
									@if(!empty($invoice_item))

										@foreach($invoice_item as $key => $value)
										
											<tr>
												<td class="py-1">
													<p class="card-text fw-bold mb-25">{{ucwords($value->title)}}</p>
													<p class="card-text text-wrap" ><small>
														{{ucwords($value->description)}}</small>
													</p>
													<input type="hidden" name="item_record_id[]" value="{{$value->id}}">
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->hsn_code}}</span>
												</td>
												@if($data["same_state_flag"] == 1)
													<td class="py-1">
														<span class="fw-bold">{{number_format($value->cgst,2)}}</span>
													</td>
													 <td class="py-1">
														<span class="fw-bold">{{number_format($value->sgst,2)}}</span>
													</td>
												@else
													<td class="py-1">
														<span class="fw-bold">{{number_format($value->igst,2)}}</span>
													</td>
												@endif
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->qty,2)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->rate,2)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->uom_name}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->gross_amount,2)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->gst_amount,2)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->net_amount,2)}}</span>
												</td>
												
												
												<td class="py-1">
													<span class="fw-bold">
														<select id="{{$value->id}}" name="net_suit_expense_data[]" class="form-control js-example-basic-single required"  > 
															<option value="">Select Expense Type</option>
															@if(!empty($ExpenseData))
																@foreach($ExpenseData as $key => $exp)
																	<option value="{{$exp['id']}}">{{$exp['text']}}</option>
																@endforeach
															@endif
														</select>
														<div class="text-danger" id="error_{{$value->id}}"></div>
													</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">
														<select id="tds_{{$value->id}}" name="net_suit_tds_section[]" class="form-control js-example-basic-single required"  onchange="CheckTDSAmount(this,'{{$value->id}}')"> 
															<option value="">Select TDS Section</option>
															@if(!empty($TdsSection))
																@foreach($TdsSection as $key => $TDS)
																	<option data-manual="{{$TDS['is_manual_tds']}}" value="{{$TDS['id']}}">{{$TDS['text']}}</option>
																@endforeach
																
															@endif
														</select>
														<div class="text-danger" id="error_tds_{{$value->id}}"></div>
														<div class="tds_amount_div_{{$value->id}}" style="display:none;">
															<input type="text" name="tds_amount[]" id="tds_amount_{{$value->id}}" onchange="CheckTDSAmount(this,'{{$value->id}}')" class="form-control" placeholder="Enter TDS Amount">
														</div>
													</span>
												</td>
											</tr>
										@endforeach
									@endif
									
								</tbody>
							</table>
						</div>

						<div class="card-body invoice-padding pb-0">
							<div class="row invoice-sales-total-wrapper">
								<div class="col-md-3 order-md-1 order-2 mt-md-0 mt-3">
									<p class="card-text mb-0">
										<span class="fw-bold"><strong>Created By:</strong></span> <span class="ms-75">{{ $created_name }}</span>
									</p>

									@if(isset($data->checked_by_name) && (!empty($data->checked_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Checked By:</strong></span> <span class="ms-75">{{ !empty($data->checked_by_name)?$data->checked_by_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->verify_by_name) && (!empty($data->verify_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Verified By:</strong></span> <span class="ms-75">{{ !empty($data->verify_by_name)?$data->verify_by_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->status_name) && $data->status_name == 1)
										@if(isset($data->approve_by_name) && (!empty($data->approve_by_name)))
											<p class="card-text mb-0">
												<span class="fw-bold"><strong>Approved By:</strong></span> <span class="ms-75">{{ !empty($data->approve_by_name)?$data->approve_by_name:"-" }}</span>
											</p>
										@endif
									@else
										@if(isset($data->approve_by_name) && (!empty($data->approve_by_name)))
											<p class="card-text mb-0">
												<span class="fw-bold"><strong>Rejected By:</strong></span> <span class="ms-75">{{ !empty($data->approve_by_name)?$data->approve_by_name:"-" }}</span>
											</p>
										@endif
									@endif
									@if(isset($data->status_name) && ($data->status_name == 2))
										@if(isset($data->remark) && (!empty($data->remark)))
											<p class="card-text mb-0">
												<span class="fw-bold"><strong>Rejection Remark:</strong></span> <span class="ms-75">{{ !empty($data->remark)?$data->remark:"-" }}</span>
											</p>
										@endif
									@elseif(isset($data->is_approve) && ($data->is_approve == 1 || $data->is_verify == 1 || $data->is_checked == 1))
										@if(isset($data->remark) && (!empty($data->remark)))
											<p class="card-text mb-0">
												<span class="fw-bold"><strong>Approve Remark:</strong></span> <span class="ms-75">{{ !empty($data->remark)?$data->remark:"-" }}</span>
											</p>
										@endif
									@endif
									<div class="tds_remark_div" style="display:none;">
										<textarea name="tds_remark" id="tds_remark" class="form-control" placeholder="Enter TDS Remark"></textarea>
										<div class="text-danger" id="tds_remark_err"></div>
									</div>
								</div>
								<div class="col-md-2 order-md-1 order-2 mt-md-0 mt-3">
									<select id="net_suit_department_id" name="net_suit_department_id" class="form-control required"  > 
										<option value="">Select Department</option>
										@if(!empty($DepartmentData))
											@foreach($DepartmentData as $key => $depat)
												<option value="{{$depat->id}}">{{$depat->department_name}}</option>
											@endforeach

										@endif
									</select>
									<div class="text-danger" id="net_suit_department_id_err"></div>
								</div>
								<div class="col-md-2 order-md-1 order-2 mt-md-0 mt-3">
										<select id="net_suit_class_id" name="net_suit_class_id"class="form-control  required"  > 
										<option value="">Select Class</option>
										@if(!empty($ClassData))
											@foreach($ClassData as $key => $Class)
												<option value="{{$Class->id}}">{{$Class->class_name}}</option>
											@endforeach

										@endif
									</select>
									<div class="text-danger" id="net_suit_class_id_err"></div>
								</div>
								<div class="col-md-2 order-md-1 order-2 mt-md-0 mt-3">
									<select id="business_segment" name="business_segment" class="form-control  required"  > 
										<option value="" >Select Option</option>
										@if(!empty($businessSegments))
											@foreach($businessSegments as $key=>$value)
												@if($value["para_id"] != ALL_PARAMETER)
													@if(isset($value['para_id']) && ($value['para_id'] == $data['business_segment']))
														<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
													@else
														<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
													@endif
												@endif
											@endforeach
										@endif
									</select>
									<div class="text-danger" id="business_segment_err"></div>
								</div>
								<div class="col-md-3 d-flex justify-content-end order-md-2 order-1">
									<div class="invoice-total-wrapper">
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Subtotal:</strong></p>
											<p class="invoice-gross-amount">{{number_format($TOTAL_GROSS,2)}}</p>
										</div>
										
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>GST Amt.:</strong></p>
											<p class="invoice-gst-amount">{{number_format($TOTAL_GST,2)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Net Amt.:</strong></p>
											<p class="invoice-net-amount">{{number_format($TOTAL_NET_AMT,2)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Advance:</strong></p>
											<p class="invoice-advance-amount">{{number_format($ADVANCE_AMT,2)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>TDS Amt.:</strong></p>
											<p class="invoice-tds-amount" id="tds_amt_lbl">0</p>
										</div>
										<hr class="my-50" />
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Total:</strong></p>
											<p class="invoice-total-amount" id="final_inv_invoice">{{number_format($TOTAL_FINAL_NET,2)}}</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- Invoice Description ends -->

						<hr class="invoice-spacing" />

						<!-- Invoice Note starts -->
						<div class="card-body invoice-padding pt-0">
							<div class="row">
								<div class="col-md-12 my-2">
									<div class="mb-1 text-center">
										<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" onclick="SaveInvoiceAccounting()">Save</button>
										<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data->id)}}" data-accounting-flag="{{$data['approve_flag']}}" onclick="RejectInvoiceFromAccounting(this,{{$data['invoice_id']}})" data-title="PO No. #{{$data->po_number}}">Reject</button>
										<a type="button" href="{{route('company.po.invoice-list')}}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
									</div>
								</div>
							</div>
						</div>
						<!-- Invoice Note ends -->
					</div>
				</div>
			</div>
		</section>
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
		<div class="modal fade" id="requisitionViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
		<div class="modal fade" id="QuotationViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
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
	</div>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/app-invoice.css') }}">

@push('page-js')
	<script type="text/javascript">
		var lr_record_id = '{{$lr_record_id}}';
		function CheckTDSAmount(obj,id=0) {

			var tds_remark_display = false;
			var section = [];
			$("select[name='net_suit_tds_section[]']").each( function(i) {
		    	var val 		= $(this).find("option:selected").text();
		    	var is_manual 	= $(this).find("option:selected").data('manual');
				if (val == "None") {
					tds_remark_display = true;
				}
				var manual_amount = 0;
				if(is_manual == 1){
					var manual_input = $('input[name="tds_amount[]"]')[i];
					manual_amount = manual_input.value;
				}
				if(this.value.length > 0 && this.value != 'Undefine') {
					var item_input = $('input[name="item_record_id[]"]')[i];
					section.push({
			            section_id: this.value, 
			            item_id:  item_input.value,
			            tds_amount:  manual_amount,
			            is_manual:  is_manual
			        });
				}
				i++;
		    });
		    if (tds_remark_display) {
				$(".tds_remark_div").show();
			} else {
				$("#tds_remark").val('');
				$(".tds_remark_div").hide();
			}
			/*----------------- TDS Calculation ----------------*/
			var object 			= [];
			var tds_obj 		= [];
			var tds_id 			= obj.value;
			var invoice_id 		= {{$invoice_id}};
			var vendor_id 		= {{$vendor_id}};
			var totalAmt 		= {{$TOTAL_FINAL_NET}};

			var manual = $("#tds_"+id).find("option:selected").data('manual');
			if(manual == 1) {
				$(".tds_amount_div_"+id).show();
			} else {
				$("#tds_amount_"+id).val('');
				$(".tds_amount_div_"+id).hide();
			}
				$.ajax({
					type: "POST",
					url: "{{ route('company.inovice.tds-amount-calculation') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: { "invoice_id" : invoice_id,'tds_items' : section,"vendor_id" : vendor_id},
					beforeSend: function () {
						spinner.show();
					},
					success: function(result) {
						spinner.hide();
						var tds_amount = result.data;
						var newtotalAmt = 0;
						if(totalAmt <= tds_amount) {
							newtotalAmt = 0;
						} else {
							newtotalAmt = (totalAmt - tds_amount);
						}
						$("#tds_amt_lbl").html(tds_amount);
						$("#final_inv_invoice").html(newtotalAmt.toFixed(2));
					},
					error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				})
			//}
			/*--------------------------------------------------*/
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
		
		function requisitionViewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#requisitionViewModal').find('.modal-title').html(title);
			$("#requisitionViewModal").find('.modal-body').html("");
			$("#requisitionViewModal").find('.modal-body').load(dataURL,function(){
				$('#requisitionViewModal').modal("show");
			});
			return true;
		}

		function quotationViewDetails(_this)
		{
			var dataURL 		= $(_this).attr('data-url');
			var dataServiceType = $(_this).attr('data-service-type');
			var title 			= $(_this).attr('data-title');
			$('#QuotationViewModal').find('.modal-title').html(title);
			$("#QuotationViewModal").find('.modal-body').html("");
			$("#QuotationViewModal").find('.modal-body').load(dataURL,function(){
				$('#QuotationViewModal').modal("show");
			});
			return true;
		}

		$(document).ready(function() {
    		$('.js-example-basic-single').select2();
    		$('#net_suit_class_id').select2();
    		$('#net_suit_department_id').select2();
    		$('#business_segment').select2();
    		
		});

		function SaveInvoiceAccounting(){
			var invoice_id 				= {{$invoice_id}};
			var net_suit_class_id 		= $("#net_suit_class_id").val();
			var net_suit_department_id 	= $("#net_suit_department_id").val();
			var net_suit_expense_data 	= $("select[input='net_suit_expense_data']").val();
			var net_suit_tds_section 	= $("select[input='net_suit_tds_section']").val();
			var tds_remark 				= $("#tds_remark").val();
			var business_segment 		= $("#business_segment").val();
			var validation 				= true;
			var i 						= 0;
			var object 					= [];
			var tds_obj 				= [];
			var section 				= [];
			var j 						= 0;

		    $("select[name='net_suit_expense_data[]']").each( function() {
		    	var id 	= $(this).attr('id');
				var val = $("#"+id).val();
		    	if(val == ""){
		    		$("#error_"+id).html("Expense Type Required.");
		    		i++;
		    	}else{
		    		$("#error_"+id).html("");
		    		object.push({"id":id,"net_suit_expense_id":val});
		    	}
		    });
		    var tdsremark = false;
		    $("select[name='net_suit_tds_section[]']").each( function() {
		    	var id 	= $(this).attr('id');
				var val = $("#"+id).val();
				if(val == ""){
		    		$("#error_"+id).html("TDS Section Type Required.");
		    		i++;
		    	}else{
		    		$("#error_"+id).html("");
		    		id = id.replace('tds_','');
		    		tds_obj.push({"id":id,"net_suit_tds_section":val});
		    	}
		    	var textValue 	= $(this).find("option:selected").text();
		    	if(textValue == "None") {
		    		tdsremark = true;
		    	}
		    	/* Tds section array */
		    	var is_manual 		= $(this).find("option:selected").data('manual');
		    	var manual_amount 	= 0;
				if(is_manual == 1){
					var manual_input = $('input[name="tds_amount[]"]')[j];
					manual_amount = manual_input.value;
				}
		    	if(this.value.length > 0 && this.value != 'Undefine') {
					var item_input = $('input[name="item_record_id[]"]')[j];
					section.push({
			            section_id: this.value, 
			            item_id:  item_input.value,
			            tds_amount: manual_amount,
			            is_manual: is_manual
			        });
				}
				j++;
		    });
		    if(tdsremark) {
		    	var remark = $("#tds_remark").val();
		    	if(remark == ""){
		    		$("#tds_remark_err").html("TDS remark required.");
		    		i++;
		    	} else {
		    		$("#tds_remark_err").html("");
		    	}
		    }
			if(net_suit_class_id == ""){
		    	$("#net_suit_class_id_err").html("Class Required.");
		    	i++;
		    }else{
		    	$("#net_suit_class_id_err").html("");
		    }
		    if(net_suit_department_id == ""){
		    	$("#net_suit_department_id_err").html("Department Required.");
		    	i++;
		    }else{
		    	$("#net_suit_department_id_err").html("");
		    }
		    if(business_segment == ""){
		    	$("#business_segment_err").html("Business Segment Required.");
		    	i++;
		    }else{
		    	$("#business_segment_err").html("");
		    }
			if(i == 0){
				$.ajax({
					type: "POST",
					url: "{{ route('company.po.invoice.accounting.store') }}",
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					data: { 'net_suit_class_id': net_suit_class_id, 'net_suit_department_id': net_suit_department_id,'tds_items': section, 'tds_remark': tds_remark, 'business_segment': business_segment, 'item_data' : JSON.stringify(object),"invoice_id" : invoice_id,'tds_data' : JSON.stringify(tds_obj) },
					beforeSend: function () {
						spinner.show();
					},
					success: function(result) {
						MyApp.alert({ type: result.type, message: result.msg });
						setTimeout(() => {
							spinner.hide();
							if(lr_record_id > 0){
								window.location.href = "{{route('company.invoice.transporter-list')}}";
							} else {
								window.location.href = "{{route('company.po.accounting-list')}}";
							}
						}, 1500);
					},
					error: function (errorResponse) {
						var result = $.parseJSON(errorResponse.responseText);
						$.each(result.errors, function( index, value ) {
							MyApp.alert({ type: result.type, message: value })
						});
					}
				})
			}
		}
		function RejectInvoiceFromAccounting(e,invoice_id,status={{INVOICE_REJECT_STATUS}}) {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want reject this Invoice?',
				input: 'textarea',
				inputAttributes: {
					name: 'remark',
					id : 'remark'
				},
				inputPlaceholder: "Enter Remark",
				showCancelButton: true,
				confirmButtonText: 'Yes, Reject it!',
				customClass: {
					confirmButton: 'btn btn-primary',
					cancelButton: 'btn btn-outline-danger ms-1'
				},
				buttonsStyling: false,		
				preConfirm: (value) => {

			      if (value == null || value == "") {
			        Swal.showValidationMessage(
				        '<p style="color:red;font-weight: bold;">Reject reason required</p>'
				    )
			      }
			    }	
			}).then(function (result) {
				if(result.isConfirmed) {
					var remark 			= result.value;
					var accounting_flag 	= $(e).attr('data-accounting-flag');
					$.ajax({
						url:"{{ route('company.accounting-reject-invoice') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': invoice_id,'status': status,'accounting_flag': accounting_flag,"remark" : remark},
						success: function(result) {
							$('#openViewModal').modal('hide');
							MyApp.alert({ type: result.type, message: result.msg })
							window.location.href = "{{route('company.po.accounting-list')}}";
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

	</script>
@endpush