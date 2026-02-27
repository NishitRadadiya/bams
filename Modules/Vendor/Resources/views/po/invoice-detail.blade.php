@extends('vendor::layouts/layout')

@section('title', 'Invoice Details')

@section('content')
	<?php
	//dd($data);
	$invoice_no 			= (isset($data['invoice_no'])) ? $data['invoice_no'] : "";
	$invoice_reference_no 	= (isset($data['invoice_reference_no'])) ? $data['invoice_reference_no'] : "";
	$po_no 					= (isset($data['po_number'])) ? $data['po_number'] : "";
	$invoice_date 			= (isset($data['invoice_date'])) ? $data['invoice_date'] : "";
	$vendor_name 			= (isset($data['vendor_name'])) ? $data['vendor_name'] : "";
	$vendor_branch_address 	= (isset($data['vendor_branch_address'])) ? $data['vendor_branch_address'] : "";
	$vendor_gst_no 			= (isset($data['vendor_gst_no'])) ? $data['vendor_gst_no'] : "";
	$vendor_mobile 			= (isset($data['vendor_mobile']) && !empty($data['vendor_mobile'])) ? "+".$data['vendor_mobile'] : "";
	$status_name 			= (isset($data['status_name']) && !empty($data['status_name'])) ? $data['status_name'] : 0;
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
	$TOTAL_TDS_AMT			= (isset($data['tds_amount']) && !empty($data['tds_amount'])) ? $data['tds_amount'] : 0;
	$TOTAL_FINAL_NET 		= $TOTAL_NET_AMT -$ADVANCE_AMT;
	$InvoiceDocument 		= (isset($data['InvoiceDocument']) && !empty($data['InvoiceDocument'])) ? $data['InvoiceDocument'] : [];
	$regional_segment 		= (isset($data['regional_segment']) && !empty($data['regional_segment'])) ? $data['regional_segment'] : "";
	$ext_url 				= array("png", "jpg", "gif");
	
	?>
	<div class="content-body">
		<section class="invoice-preview-wrapper">
			<div class="row invoice-preview">
				<!-- Invoice -->
				<div class="col-xl-10 col-md-8 col-12">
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
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>PO No.</strong></p>
										<p class="invoice-date">
										<a title="View PO Details" class="text-primary view-details text-sm"  data-toggle='tooltip' onclick="javascript:return viewDetails(this);" data-url="{{route('vendor.po.get-by-id',['id'=>encode($data['po_id'])])}}" data-title="{{__('company::vendor_po.po_no')}}#{{$data->po_number}}"><b class="text-sm">{{$po_no}}</b></a></p>
									</div>
									@if(isset($requisition_no) && (!empty($requisition_no)))
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>Requisition No.</strong></p>
										<p class="invoice-date">
											<a title="View Requsition Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return requisitionViewDetails(this);" data-url="{{ route('vendor.requsition.show',['requisition_id'=>encode($requisition_id)]) }}" data-title="{{__('company::requisition.requisition_num_title')}}#{{$data->requisition_no}}"><b class="text-sm">{{$data->requisition_no}}</b></a>
										</p>
									</div>
									@endif
									@if(isset($quotation_no) && (!empty($quotation_no)))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Quotation No.</strong></p>
											<p class="invoice-date">
												<a title="View Quotation Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return quotationViewDetails(this);" data-url="{{ route('vendor.quotation.view-quotation',['id'=>encode($quotation_id)]) }}" data-title="{{__('company::quotation.quotation_no_title')}}#{{$data->quotation_no}}"><b class="text-sm">{{$data->quotation_no}}</b></a>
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
								<div class="col-xl-8 p-0">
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
						@if(isset($data['invoiceDispatchList']) && !empty($data['invoiceDispatchList']))
						<div class="table-responsive">
							<table class="table">
								<thead>
									<tr>
										<th>Bill From MRF</th>
										<th>LR Invoice No</th>
										<th>Dispatch Date</th>
										<th>Dispatch Qty</th>
										<th>Trip Cost</th>
										<th>Vehicle Number</th>
										<th>Source City</th>
										<th>Destination City</th>
										<th>Dispatch Type</th>
										<th>EWay Bill No</th>
										<th>BillT No</th>
									</tr>
								</thead>
								<tbody class="item-body">
									<div class="item-body">
										@if(isset($data['invoiceDispatchList']) && !empty($data['invoiceDispatchList']))
											@foreach($data['invoiceDispatchList'] as $key => $dispatchdetail)
											<tr>	
												<td>{{$dispatchdetail->Bill_From_MRF}}</td>
												<td>{{$dispatchdetail->Invoice_No}}</td>
												<td>{{$dispatchdetail->Dispatch_Date}}</td>
												<td>{{ $dispatchdetail->Dispatch_Qty }}</td>
												<td>
													<input type="hidden" id="dispatch_rate_{{$key}}" name="dispatch_rate_{{$key}}" value="{{$dispatchdetail->Trip_Cost}}">
													<input type="hidden" id="dispatch_qty_{{$key}}" name="dispatch_qty_{{$key}}" value="{{$dispatchdetail->qty}}">
													{{ $dispatchdetail->Trip_Cost }}
												</td>
												<td>{{$dispatchdetail->Vehicle_Number}}</td>
												<td>{{$dispatchdetail->Source_City}}</td>
												<td>{{ $dispatchdetail->Destination_City }}</td>
												<td>{{ $dispatchdetail->Dispatch_Type }}</td>
												<td>{{ $dispatchdetail->EWayBill_No }}</td>
												<td>{{ $dispatchdetail->BillT_No }}</td>
											</tr>
											@endforeach
										@endif
									</div>
								</tbody>
							</table>
						</div>
						@endif
						<!-- Invoice Description starts -->
						<div class="table-responsive">
							<table class="table">
								<thead>
									<tr>
										<th class="py-1">Item/Service</th>
										<th class="py-1">HSN/SAC Code</th>
										@if($regional_segment != 2)
											@if($data["same_state_flag"] == 1)
												<th class="py-1">CGST(%)</th>
												<th class="py-1">SGST(%)</th>
											@else
												<th class="py-1">IGST(%)</th>
											@endif
										@endif
										<th class="py-1">Qty.</th>
										<th class="py-1">Rate</th>
										<th class="py-1">UOM</th>
										<th class="py-1">Gross Amt.</th>
										@if($regional_segment != 2)
											<th class="py-1">GST Amt.</th>
										@endif
										<th class="py-1">Net Amt.</th>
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
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->hsn_code}}</span>
												</td>
												@if($regional_segment != 2)
													@if($data["same_state_flag"] == 1)
														<td class="py-1">
															<span class="fw-bold">{{number_format($value->cgst,4)}}</span>
														</td>
														 <td class="py-1">
															<span class="fw-bold">{{number_format($value->sgst,4)}}</span>
														</td>
													@else
														<td class="py-1">
															<span class="fw-bold">{{number_format($value->igst,4)}}</span>
														</td>
													@endif
												@endif
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->qty,4)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->rate,4)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->uom_name}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->gross_amount,4)}}</span>
												</td>
												@if($regional_segment != 2)
													<td class="py-1">
														<span class="fw-bold">{{number_format($value->gst_amount,4)}}</span>
													</td>
												@endif
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->net_amount,4)}}</span>
												</td>
											</tr>
										@endforeach
									@endif
									
								</tbody>
							</table>
						</div>

						<div class="card-body invoice-padding pb-0">
							<div class="row invoice-sales-total-wrapper">
								<div class="col-md-6 order-md-1 order-2 mt-md-0 mt-3">
									<p class="card-text mb-0">
										<span class="fw-bold"><strong>Uploaded By:</strong></span> <span class="ms-75">{{ $created_name }}</span>
									</p>
									@if(!empty($status_name) && $status_name == INVOICE_REJECT_STATUS)
										<p class="card-text mb-0">
										<span class="fw-bold"><strong>Rejection Remark:</strong></span> <span class="ms-75">{{ $remark }}</span>
									</p>
									@endif
								</div>
								<div class="col-md-6 d-flex justify-content-end order-md-2 order-1">
									<div class="invoice-total-wrapper">
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Subtotal:</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_GROSS,4)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Discount:</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_DISCOUNT,4)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Tax:</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_GST,4)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Total:</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_NET_AMT,4)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Advance:</strong></p>
											<p class="invoice-total-amount">{{number_format($ADVANCE_AMT,4)}}</p>
										</div>
										@if (!empty($TOTAL_TDS_AMT))
											<div class="invoice-total-item">
												<p class="invoice-total-title"><strong>TDS Amount:</strong></p>
												<p class="invoice-total-amount">{{number_format($TOTAL_TDS_AMT,4)}}</p>
											</div>
										@endif
										<hr class="my-50" />
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Net Amt:</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_FINAL_NET,4)}}</p>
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
								<div class="col-12">
									<span class="fw-bold"></span>
									<span></span>
								</div>
							</div>
						</div>
						<!-- Invoice Note ends -->
					</div>
				</div>
				<!-- /Invoice -->

				<!-- Invoice Actions -->
				<div class="col-xl-2 col-md-4 col-12 invoice-actions mt-md-0 mt-2">
					<div class="card">
						<div class="card-body">
							@if(!empty($InvoiceDocument))
								<table class="table">
								@foreach($InvoiceDocument as $d_key=>$d_value)
									<?php 
									//dd($d_value['title']);
										$mime_type 	= (isset($d_value["mime_type"])&& (!empty($d_value["mime_type"]))?$d_value["mime_type"]:'');
										$icon_bank 		= (in_array($mime_type, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
									?>
									<tr>
										<td>{{$d_value['title']}}</td>
										<td><a href='{{ $d_value["url"] }}' target="_blank"><i class="{{$icon_bank}}" aria-hidden='true'></i></a></td>
									</tr>
								@endforeach
								</table>
							@endif
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<a type="button" href="{{ route('vendor.po.invoice-list') }}" class="btn btn-primary w-100 mb-75">Back</a>								
						</div>
					</div>
				</div>
				<!-- /Invoice Actions -->
			</div>
		</section>
		<!-- /modal starts -->
		<div class="modal fade" id="openViewModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
			<div class="modal-dialog modal-xl">
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title"></h5>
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
	</script>
@endpush
