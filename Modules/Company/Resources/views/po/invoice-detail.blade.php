@extends('company::layouts/layout')

@section('title', 'Invoice Details')

@section('content')
	<?php
	$invoice_no 			= (isset($data['invoice_no'])) ? $data['invoice_no'] : "";
	$invoice_reference_no 	= (isset($data['invoice_reference_no'])) ? $data['invoice_reference_no'] : "";
	$po_no 					= (isset($data['po_number'])) ? $data['po_number'] : "";
	$invoice_date 			= (isset($data['invoice_date'])) ? $data['invoice_date'] : "";
	$vendor_name 			= (isset($data['vendor_name'])) ? $data['vendor_name'] : "";
	$vendor_branch_address 	= (isset($data['vendor_branch_address'])) ? $data['vendor_branch_address'] : "";
	$vendor_gst_no 			= (isset($data['vendor_gst_no'])) ? $data['vendor_gst_no'] : "";
	$is_msme_act 			= (isset($data['is_msme_act'])) ? $data['is_msme_act'] : "";
	$vendor_mobile 			= (isset($data['vendor_mobile']) && !empty($data['vendor_mobile'])) ? "+".$data['vendor_mobile'] : "";
	$shipping_address 			= (isset($data['shipping_address']) && !empty($data['shipping_address'])) ? $data['shipping_address'] : "";
	$remark 				= (isset($data['remark']) && !empty($data['remark'])) ? $data['remark'] : "-";
	$tds_remark 			= (isset($data['tds_remark']) && !empty($data['tds_remark'])) ? $data['tds_remark'] : "-";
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
	$TOTAL_FINAL_NET 		= (isset($data['invoice_net_amount']) && !empty($data['invoice_net_amount'])) ? $data['invoice_net_amount']-$ADVANCE_AMT : 0;
	$InvoiceDocument 		= (isset($data['InvoiceDocument']) && !empty($data['InvoiceDocument'])) ? $data['InvoiceDocument'] : [];
	$class_name 			= (isset($data['class_name']) && !empty($data['class_name'])) ? $data['class_name'] : "";
	$department_name 		= (isset($data['department_name']) && !empty($data['department_name'])) ? $data['department_name'] : "";
	$vehicle_no 			= (isset($data['vehicle_no']) && !empty($data['vehicle_no'])) ? $data['vehicle_no'] : "";
	$dispatch_id 			= (isset($data['lr_record_id']) && !empty($data['lr_record_id'])) ? $data['lr_record_id'] : "";
	$external_invoice_id 	= (isset($data['external_invoice_id']) && !empty($data['external_invoice_id'])) ? $data['external_invoice_id'] : "";
	$description 			= (isset($data['description']) && !empty($data['description'])) ? $data['description'] : "";
	$location 				= (isset($data['location']) && !empty($data['location'])) ? $data['location'] : "";
	$ons_code 				= (isset($data['ons_code']) && !empty($data['ons_code'])) ? $data['ons_code'] : "";
	$regional_segment 		= (isset($data['regional_segment']) && !empty($data['regional_segment'])) ? $data['regional_segment'] : "";
	$currency_symbol 		= (isset($data['currency_name']) && !empty($data['currency_name'])) ? $data['currency_name'] : "";
	$currency_symbol 		= (isset($data['currency_symbol']) && !empty($data['currency_symbol'])) ? $data['currency_symbol'] : "";
	$alert_msg 				= (isset($data['alert_msg']) && !empty($data['alert_msg'])) ? $data['alert_msg'] : "";

	$ext_url 				= array("png", "jpg", "gif");
	?>
	<div class="content-body">
		<section class="invoice-preview-wrapper">
			@if(isset($data->approverMatrixData) && !empty($data->approverMatrixData))
				<div class="row d-flex justify-content-center">
					<div class="col-md-12">
						<section class="horizontal-wizard">
							<div class="bs-stepper horizontal-wizard-example">
								<div class="bs-stepper-header d-flex justify-content-center" role="tablist">

									@foreach($data->approverMatrixData as $matrix)
										@if(isset($matrix['level']) && $matrix['level'] != 1)
									        <div class="line">
									            <i data-feather="chevron-right" class="font-medium-2"></i>
									        </div>
								        @endif
								        @php
								        	$checked_Difference 	= "";
								        	$verify_Difference 		= "";
								        	$approved_Difference 	= "";
								        	$audited_at 			= (isset($data->audited_at) && !empty($data->audited_at)) ? $data->audited_at : "";
								        	$checked_at 			= (isset($data->checked_at) && !empty($data->checked_at)) ? $data->checked_at : "";
								        	$verify_at 				= (isset($data->verify_at) && !empty($data->verify_at)) ? $data->verify_at : "";
								        	$ho_approve_at 			= (isset($data->ho_approve_at) && !empty($data->ho_approve_at)) ? $data->ho_approve_at : "";
								        	$approve_at 			= (isset($data->approve_at) && !empty($data->approve_at)) ? $data->approve_at : "";
								        	$accounting_at 			= (isset($data->accounting_at) && !empty($data->accounting_at)) ? $data->accounting_at : "";
								        	$auditedClass 			= ($data->is_audited == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
								        	$CheckedClass 			= ($data->is_checked == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
								        	$VerifyClass 			= ($data->is_verify == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
								        	$ApproveClass 			= ($data->is_approve == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
								        	$accountingClass 		= ($data->accounting_status == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
								        	$MatrixName 			= $matrix['name'];
								        	$MatrixLevel 			= (isset($matrix['level'])) ? $matrix['level'] : 0;
										@endphp
								        <div class="step" data-target="#account-details" role="tab" id="account-details-trigger">
								            <button type="button" class="step-trigger">
								            	@if($MatrixLevel == 1)
								                	<span class="bs-stepper-box <?php if($data->is_audited == 1){ echo 'bg-success text-white ';}else{ echo "$auditedClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_audited == INVOICE_REJECT_STATUS){ echo $remark;}else{ echo 'Auditor'; } ?>">AU</span>
								                	<span class="bs-stepper-label">
									                    <span class="bs-stepper-title">{{$MatrixName}} 
									                    	@if($data->is_audited == INVOICE_REJECT_STATUS) 
									                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
															@endif
									                    </span>
									                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($audited_at)}} 
									                    </span>
								                	</span>
								                @elseif($MatrixLevel == 2)
								                	<span class="bs-stepper-box <?php if($data->is_checked == 1){ echo 'bg-success text-white';}else{ echo "$CheckedClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_checked == INVOICE_REJECT_STATUS){ echo $remark;}else{ echo 'Checker'; } ?>">CK</span>
								                	<span class="bs-stepper-label">
									                    <span class="bs-stepper-title">{{$MatrixName}} 
									                    	@if($data->is_checked == INVOICE_REJECT_STATUS) 
									                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
															@endif
									                    </span>
									                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($checked_at)}} 
									                    	@if(!empty($audited_at) && !empty($checked_at))
									                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($audited_at,$checked_at)}}
									                    	</span>
									                    	@endif
									                    </span>
								                	</span>
								               	@elseif($MatrixLevel == 3)
								                	<span class="bs-stepper-box <?php if($data->is_verify == 1){ echo 'bg-success text-white';}else{ echo "$VerifyClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_verify == INVOICE_REJECT_STATUS){ echo $remark;}else{ echo 'Verifier'; } ?>">V</span>
								                	<span class="bs-stepper-label">
									                    <span class="bs-stepper-title">{{$MatrixName}} &nbsp;
									                    	@if($data->is_verify == INVOICE_REJECT_STATUS) 
									                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
															@endif
									                    </span>
									                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($verify_at)}}
									                    	@if(!empty($verify_at))
									                    		<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">
																	@if(!empty($checked_at))
										                    			{{DIFF_IN_DAYS($checked_at,$verify_at)}}
																	@else
																		{{DIFF_IN_DAYS($audited_at,$verify_at)}}
																	@endif
									                    		</span>
									                    	@endif
									                    </span>
								                	</span>
								                @elseif($MatrixLevel == 6)
								                	<span class="bs-stepper-box <?php if($data->is_ho_approve == 1){ echo 'bg-success text-white';}else{ echo "$VerifyClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_ho_approve == INVOICE_REJECT_STATUS){ echo $remark;}else{ echo 'HO Verifier'; } ?>">HO</span>
								                	<span class="bs-stepper-label">
									                    <span class="bs-stepper-title">{{$MatrixName}} &nbsp;
									                    	@if($data->is_ho_approve == INVOICE_REJECT_STATUS) 
									                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
															@endif
									                    </span>
									                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($ho_approve_at)}}
									                    	@if(!empty($ho_approve_at))
									                    		<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">
																	@if(!empty($verify_at))
										                    			{{DIFF_IN_DAYS($verify_at,$ho_approve_at)}}
																	@else
																		{{DIFF_IN_DAYS($audited_at,$ho_approve_at)}}
																	@endif
									                    		</span>
									                    	@endif
									                    </span>
								                	</span>
								                @elseif($MatrixLevel == 4)
								                	<span class="bs-stepper-box <?php if($data->is_approve == 1){ echo 'bg-success text-white';}else{ echo "$ApproveClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_approve == INVOICE_REJECT_STATUS){ echo $remark;}else{ echo 'Approver'; } ?>">A</span>
								                	<span class="bs-stepper-label">
									                    <span class="bs-stepper-title">{{$MatrixName}} 
															@if($data->is_approve == INVOICE_REJECT_STATUS) 
									                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
															@endif
									                    </span>
									                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($approve_at)}}
									                    	@if(!empty($verify_at) && !empty($approve_at))
										                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($verify_at,$approve_at)}}
										                    	</span>
										                    @elseif(!empty($audited_at) && !empty($approve_at))
										                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($audited_at,$approve_at)}}
										                    	</span>
									                    	@endif
									                    </span>
								                	</span>
								                	<!-- TURN AROUND TIME -->
								                	@if($data->is_approve == 1 && $data->status_name == 1)
										        		<div class="line">
										            		<i data-feather="chevron-right" class="font-medium-2"></i>
										        		</div>
									                	<span class="bs-stepper-box <?php if($data->is_approve == 1){ echo 'bg-success text-white';}else{ echo 'bg-secondary text-white';} ?>" data-toggle="tooltip" title="Turn Around Time">TAT</span>
									                	<span class="bs-stepper-label">
										                    <span class="badge badge bg-info">{{$data->turn_around_time}}</span>
										                </span>
								                	@endif
								                	<!-- TURN AROUND TIME -->
								                @elseif($MatrixLevel == 7 && $data->accounting_status == INVOICE_REJECT_STATUS)
							                		<span class="bs-stepper-box <?php if($data->accounting_status == 1){ echo 'bg-success text-white';}else{ echo "$accountingClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->accounting_status == INVOICE_REJECT_STATUS){ echo $remark;}else{ echo 'Accounting'; } ?>">AC</span>
								                	<span class="bs-stepper-label">
									                    <span class="bs-stepper-title">{{$MatrixName}} 
															@if($data->accounting_status == INVOICE_REJECT_STATUS) 
									                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
															@endif
									                    </span>
									                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($accounting_at)}}
									                    	@if(!empty($approve_at) && !empty($accounting_at))
										                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($approve_at,$accounting_at)}}
										                    	</span>
									                    	@endif
									                    </span>
								                	</span>
							                	@endif
											</button>
								        </div>
							        @endforeach
							    </div>
							   
							</div>
						</section>
					</div>
				</div>
			@endif
			<div class="row invoice-preview">
				<!-- Invoice -->
				<div class="col-xl-10 col-md-8 col-12">
					<div class="card invoice-preview-card">
						<div class="card-body invoice-padding pb-0">
							<!-- Header starts -->
							<div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
								<div class="col-xl-5 p-0">
									<div class="logo-wrapper">
										<h3 class="text-primary">{{$vendor_name}}</h3>
										@if($is_msme_act == 1)
											<img src="{{asset('assets/images/icons/msme.png')}}" style="width: 2.8em;margin-left: 5px">
										@endif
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
										<p class="invoice-date-title "><strong>Invoice Date</strong></p>
										<p class="invoice-date">: {{$invoice_date}}</p>
									</div>
									@if(isset($data['po_id']) && $data['po_id'] > 0)
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>PO No.</strong></p>
										<p class="invoice-date">
										<a title="View PO Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="{{route('company.users.po.view-po',['id'=>encode($data['po_id'])])}}" data-title="{{__('company::vendor_po.po_no')}}#{{$data->po_number}}"><b class="text-sm">: {{$po_no}}</b></a></p>
									</div>
									@endif
									@if(isset($quotation_no) && (!empty($quotation_no)))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Quotation No.</strong></p>
											<p class="invoice-date">
												<a title="View Quotation Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return quotationViewDetails(this);" data-url="{{ route('company.users.quotation.view-quotation',['id'=>encode($quotation_id)]) }}" data-title="{{__('company::quotation.quotation_no_title')}}#{{$data->quotation_no}}"><b class="text-sm">: {{$data->quotation_no}}</b></a>
											</p>
										</div>
									@endif
									@if(isset($requisition_no) && (!empty($requisition_no)))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Requisition No.</strong></p>
											<p class="invoice-date">
												<a title="View Requsition Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return requisitionViewDetails(this);" data-url="{{ route('company.users.requsition.show',['requisition_id'=>encode($requisition_id)]) }}" data-title="{{__('company::requisition.requisition_num_title')}}#{{$data->requisition_no}}"><b class="text-sm">: {{$data->requisition_no}}</b></a>
											</p>
										</div>
									@endif
									
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>Class</strong></p>
										<p class="invoice-date"><b class="text-sm">: {{$class_name}}</b></p>
									</div>
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>Department</strong></p>
										<p class="invoice-date"><b class="text-sm">: {{$department_name}}</b></p>
									</div>
									@if(!empty($location))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Location</strong></p>
											<p class="invoice-date"><b class="text-sm">: {{$location}}</b></p>
										</div>
									@endif
									@if(!empty($ons_code))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>ONS Code</strong></p>
											<p class="invoice-date"><b class="text-sm">: {{$ons_code}}</b></p>
										</div>
									@endif
									@if(!empty($vehicle_no))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Vehicle No</strong></p>
											<p class="invoice-date"><b class="text-sm">: {{$vehicle_no}}</b></p>
										</div>
									@endif
									@if(!empty($dispatch_id))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Dispatch No</strong></p>
											<p class="invoice-date"><b class="text-sm">: {{$dispatch_id}}</b></p>
										</div>
									@endif
									@if(!empty($description))
										<div class="invoice-date-wrapper">
											<p class="invoice-date-title"><strong>Description</strong></p>
											<p class="invoice-date"><b class="text-sm">: {{$description}}</b></p>
										</div>
									@endif
									<div class="invoice-date-wrapper">
										<p class="invoice-date-title"><strong>Business Segment</strong></p>
										@if(isset($data["status"]) && $data["status"] == 0 && $data['is_audited'] == 0 && $data['can_audit'] == 1)
										<select class="form-control select2" data-placeholder="Select Segment" name="business_segment" id="business_segment" required="">
											<option value="" >Select Option</option>
											@if(!empty($businessSegments))
												@foreach($businessSegments as $key=>$value)
													@if($value["para_id"] != ALL_PARAMETER)
														@if(isset($value['para_id']) && ($value['para_id'] == $data->business_segment))
															<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
														@else
															<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
														@endif
													@endif
												@endforeach
											@endif
										</select>
										@else
											<p class="invoice-date"><b class="text-sm">: @if(!empty($data->business_segment_name)){{$data->business_segment_name}}@else{{'N/A'}}@endif</b></p>
										@endif
									</div>
									<span class="text-danger" id="business_segment_err"></span>
								</div>


							</div>
							<!-- Header ends -->
							@if(!empty($alert_msg))
							<div class="row">
					                    <div class="col-md-12">
				                            <div class="alert alert-danger">
				                                <div class="alert-body d-flex justify-content-center">
				                                	<h3 class="text-danger">{{$alert_msg}}</h3>
				                                </div>
				                            </div>
				                        </div>
				                    </div>
				                    @endif
						</div>

						<hr class="invoice-spacing" />

						<!-- Address and Contact starts -->
						<div class="card-body invoice-padding pt-0">
							<div class="row invoice-spacing">
								<div class="col-xl-8 p-0">
									<h3 class="mb-2"><strong>Branch Detail</strong></h3>
									<h6 class="mb-2"><strong>Bill To:</strong></h6>
									<h6 class="mb-25">{{$company_name}}</h6>
									<p class="card-text mb-25">{{$company_address}}</p>
									<p class="card-text mb-25">{{$company_city}}{{$company_state}}{{$company_zipcode}}</p>
									<p class="card-text mb-0"><strong>GST : </strong>{{$company_gst_no}}</p>
									<p class="card-text mb-0"><strong>Email : </strong>{{$company_email}} &nbsp; </p>
									<p class="card-text mb-2"><strong>Phone : </strong>{{$company_mobile}}</p>
									<h6 class="mb-2"><strong>Ship To:</strong></h6>
									<p class="card-text mb-25">{{$shipping_address}}</p>
									<p class="card-text mb-25">
									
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
										<th class="py-1">Item / Service </th>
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
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->hsn_code}}</span>
												</td>
												@if($regional_segment != 2)
													@if($data["same_state_flag"] == 1)
														<td class="py-1">
															<span class="fw-bold">@if(!empty($value->cgst)) {{ number_format($value->cgst,4) }} @else {{ 'NA' }} @endif</span>
														</td>
														 <td class="py-1">
															<span class="fw-bold">@if(!empty($value->sgst)) {{ number_format($value->sgst,4) }} @else {{ 'NA' }} @endif</span>
														</td>
													@else
														<td class="py-1">
															<span class="fw-bold">@if(!empty($value->igst)) {{ number_format($value->igst,4) }} @else {{ 'NA' }} @endif</span>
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
														<span class="fw-bold">@if(!empty($value->gst_amount)) {{ number_format($value->gst_amount,4) }} @else {{ 'NA' }} @endif</span>
													</td>
												@endif
												<td class="py-1">
													<span class="fw-bold">{{number_format($value->net_amount,4)}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->expense_type}}</span>
												</td>
												<td class="py-1">
													<span class="fw-bold">{{$value->tds_section_type}}</span>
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
									@if(isset($data->is_audited) && $data->is_audited == 2)
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>@if($data->status == 2) Rejected By @else Audited By @endif:</strong></span> <span class="ms-75">{{ !empty($data->audited_by_name)?$data->audited_by_name:"-" }}</span>
										</p>
									@elseif(isset($data->audited_by_name) && (!empty($data->audited_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Audited By:</strong></span> <span class="ms-75">{{ !empty($data->audited_by_name)?$data->audited_by_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->is_checked) && $data->is_checked == 2)
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Rejected By:</strong></span> <span class="ms-75">{{ !empty($data->checked_by_name)?$data->checked_by_name:"-" }}</span>
										</p>
									@elseif(isset($data->checked_by_name) && (!empty($data->checked_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Checked By:</strong></span> <span class="ms-75">{{ !empty($data->checked_by_name)?$data->checked_by_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->is_ho_approve) && $data->is_ho_approve == 2)
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Rejected By:</strong></span> <span class="ms-75">{{ !empty($data->ho_approver_name)?$data->ho_approver_name:"-" }}</span>
										</p>
									@elseif(isset($data->ho_approver_name) && (!empty($data->ho_approver_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Ho Verified By:</strong></span> <span class="ms-75">{{ !empty($data->ho_approver_name)?$data->ho_approver_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->is_verify) && $data->is_verify == 2)
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Rejected By:</strong></span> <span class="ms-75">{{ !empty($data->verify_by_name)?$data->verify_by_name:"-" }}</span>
										</p>
									@elseif(isset($data->verify_by_name) && (!empty($data->verify_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Verified By:</strong></span> <span class="ms-75">{{ !empty($data->verify_by_name)?$data->verify_by_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->is_approve) && $data->is_approve == 2)
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Rejected By:</strong></span> <span class="ms-75">{{ !empty($data->approve_by_name)?$data->approve_by_name:"-" }}</span>
										</p>
									@elseif(isset($data->approve_by_name) && (!empty($data->approve_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Approved By:</strong></span> <span class="ms-75">{{ !empty($data->approve_by_name)?$data->approve_by_name:"-" }}</span>
										</p>
									@endif
									@if(isset($data->accounting_status) && $data->accounting_status == 2)
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Rejected By:</strong></span> <span class="ms-75">{{ !empty($data->accounting_by_name)?$data->accounting_by_name:"-" }}</span>
										</p>
									@elseif(isset($data->accounting_by_name) && (!empty($data->accounting_by_name)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Accounted By:</strong></span> <span class="ms-75">{{ !empty($data->accounting_by_name)?$data->accounting_by_name:"-" }}</span>
										</p>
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
									@elseif(isset($data->remark) && (!empty($data->remark)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>Remark:</strong></span> <span class="ms-75">{{ !empty($data->remark)?$data->remark:"-" }}</span>
										</p>
									@endif
									@if(isset($data->tds_remark) && (!empty($data->tds_remark)))
										<p class="card-text mb-0">
											<span class="fw-bold"><strong>TDS Remark:</strong></span> <span class="ms-75">{{ !empty($data->tds_remark)?$data->tds_remark:"-" }}</span>
										</p>
									@endif
								</div>
								<div class="col-md-6 d-flex justify-content-end order-md-2 order-1">
									<div class="invoice-total-wrapper">
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Subtotal ({{$currency_symbol}}):</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_GROSS,4)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Discount ({{$currency_symbol}}):</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_DISCOUNT,4)}}</p>
										</div>
										@if($regional_segment != 2)
											<div class="invoice-total-item">
												<p class="invoice-total-title"><strong>GST Amt. ({{$currency_symbol}}):</strong></p>
												<p class="invoice-total-amount">{{number_format($TOTAL_GST,4)}}</p>
											</div>
										@endif
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Total ({{$currency_symbol}}):</strong></p>
											<p class="invoice-total-amount">{{number_format($TOTAL_NET_AMT,4)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Advance ({{$currency_symbol}}):</strong></p>
											<p class="invoice-total-amount">{{number_format($ADVANCE_AMT,4)}}</p>
										</div>
										@if (!empty($TOTAL_TDS_AMT))
											<div class="invoice-total-item">
												<p class="invoice-total-title"><strong>TDS Amount ({{$currency_symbol}}):</strong></p>
												<p class="invoice-total-amount">{{number_format($TOTAL_TDS_AMT,4)}}</p>
											</div>
										@endif
										<hr class="my-50" />
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Net Amt ({{$currency_symbol}}):</strong></p>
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
					@if(isset($data["approve_flag"]) && ($data["approve_flag"]) && (isset($data['is_approve'])) && ($data['is_approve'] == 0) )
						<div class="card">
							<div class="card-title">
							</div>
							<div class="card-body">
								@if(!empty($sameItemWithRate))
									<table class="table">
									<thead>
										<tr>
											<th>Invoice No.</th>
											<th>Rate</th>
										</tr>
									</thead>
									@if(count($sameItemWithRate) > 0)
										<tbody style="background-color: silver;">
											@foreach($sameItemWithRate as $sameItem)
												<tr>
													<td><a target="_blank" href="{{route('company.po.invoice.detail',['id'=>encode($sameItem->id)])}}"><b>{{$sameItem->invoice_reference_no}}</b></a></td>
													<td><b>{{$sameItem->rate}}</b></td>
												</tr>
											@endforeach
										</tbody>
									@else
										<tr>
											<td colspan="2">No Match Found</td>
										</tr>
									@endif
									</table>
								@endif
							</div>
						</div>
					@endif
					<div class="card">
						<div class="card-body">
							@if(isset($data["approve_flag"]) && ($data["approve_flag"]) && (isset($data['is_approve'])) && ($data['is_approve'] == 0) )
								@if(isset($data["can_audit_approve"]) && $data['can_audit_approve']==1)
									<button class="btn btn-primary w-100 mb-75" id="close_btn" data-status="1" data-id="{{encode($data['invoice_id'])}}" data-two-status="1" data-approve-flag="{{$data['approve_flag']}}" onclick="approveInvoice(this)">Audit & Approve</button>
								@else
									<button class="btn btn-primary w-100 mb-75" id="close_btn" data-status="1" data-id="{{encode($data['invoice_id'])}}" data-approve-flag="{{$data['approve_flag']}}" onclick="approveInvoice(this)">Approve</button>
								@endif
								<button class="btn btn-danger close w-100 mb-75" id="close_btn" data-status="2" data-id="{{encode($data['invoice_id'])}}" data-approve-flag="{{$data['approve_flag']}}" onclick="approveInvoice(this,'Reject')">Reject</button>
							@endif
							@if(isset($data["ho_approve_flag"]) && ($data["ho_approve_flag"]) && (isset($data['is_ho_approve'])) && ($data['is_ho_approve'] == 0) )
								<button class="btn btn-primary w-100 mb-75" id="close_btn" data-status="1" data-id="{{encode($data['invoice_id'])}}" data-ho-approve-flag="{{$data['ho_approve_flag']}}" onclick="hoApproveInvoice(this)">Ho Verify</button>
								<button class="btn btn-danger close w-100 mb-75" id="close_btn" data-status="2" data-id="{{encode($data['invoice_id'])}}" data-ho-approve-flag="{{$data['ho_approve_flag']}}" onclick="hoApproveInvoice(this,'Reject')">Reject</button>
							@endif
							@if(isset($data["verify_flag"]) && ($data["verify_flag"]) && (isset($data['is_verify'])) && ($data['is_verify'] == 0))
								<button class="btn btn-primary w-100 mb-75" id="close_btn" data-status="1" data-id="{{encode($data['invoice_id'])}}" data-verify-flag="{{$data['verify_flag']}}" onclick="verifyInvoice(this)">Verify</button>
								<button class="btn btn-danger w-100 mb-75" id="close_btn" data-status="2" data-id="{{encode($data['invoice_id'])}}" data-verify-flag="{{$data['verify_flag']}}" onclick="verifyInvoice(this,'Reject')">Reject</button>
							@endif
							@if(isset($data["status"]) && $data["status"] == 0 && $data['is_audited'] == 0 && $data['can_audit'] == 1)
								<button class="btn btn-primary w-100 mb-75" id="close_btn" data-status="1" data-id="{{encode($data['invoice_id'])}}" data-audited-flag="1" onclick="AuditInvoice(this)">Audit</button>
								<button class="btn btn-danger w-100 mb-75" id="close_btn" data-status="2" data-id="{{encode($data['invoice_id'])}}" data-audited-flag="1" onclick="AuditInvoice(this,'Reject')">Reject</button>
							@elseif(isset($data["checked_flag"]) && ($data["checked_flag"]) && (isset($data['is_checked'])) && ($data['is_checked'] == 0) )
								
								<button class="btn btn-primary w-100 mb-75" id="close_btn" data-status="1" data-id="{{encode($data['invoice_id'])}}" data-checked-flag="{{$data['checked_flag']}}" onclick="checkInvoice(this)">Check</button>
								<button class="btn btn-danger w-100 mb-75" id="close_btn" data-status="2" data-id="{{encode($data['invoice_id'])}}" data-checked-flag="{{$data['checked_flag']}}" onclick="checkInvoice(this,'Reject')">Reject</button>
							@endif
							<a type="button" href="{{ route('company.po.invoice-list') }}" class="btn btn-primary w-100 mb-75">Back</a>								
						</div>
					</div>
				</div>
				<!-- /Invoice Actions -->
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
		
		function approveInvoice(e,cbt='Approve') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Invoice?',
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
					var status 			= $(e).attr('data-status');
					var id 				= $(e).attr('data-id');
					var approve_flag 	= $(e).attr('data-approve-flag');
					var two_status 		= $(e).attr('data-two-status');
					var remark 			= result.value;
					$.ajax({
						url:"{{ route('company.invoice.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': id,'status': status,'approve_flag': approve_flag,"remark" : remark, "two_status" : two_status},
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
							location.reload();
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

		function hoApproveInvoice(e,cbt='HO Verify') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Invoice?',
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
					var status 			= $(e).attr('data-status');
					var id 				= $(e).attr('data-id');
					var ho_approve_flag = $(e).attr('data-ho-approve-flag');
					var remark 			= result.value;
					$.ajax({
						url:"{{ route('company.invoice.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': id,'status': status,'ho_approve_flag': ho_approve_flag,"remark" : remark},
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
							location.reload();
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

		function verifyInvoice(e,cbt='Verify') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Invoice?',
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
					var status 		= $(e).attr('data-status');
					var id 			= $(e).attr('data-id');
					var verify_flag = $(e).attr('data-verify-flag');
					var remark 		= result.value;
					$.ajax({
						url:"{{ route('company.invoice.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': id,'status': status,'verify_flag': verify_flag,"remark" : remark},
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
							location.reload();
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
		function checkInvoice(e,cbt='Checked') {
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Invoice?',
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
					var status 		= $(e).attr('data-status');
					var id 			= $(e).attr('data-id');
					var check_flag 	= $(e).attr('data-checked-flag');
					var remark 		= result.value;
					$.ajax({
						url:"{{ route('company.invoice.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': id,'status': status,'checked_flag': check_flag,"remark" : remark},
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
							location.reload();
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
		function AuditInvoice(e,cbt='Audit') {
			var status 		  	 = $(e).attr('data-status');
			var business_segment = $('#business_segment').val();
			if(business_segment == "" && status==1){
		    	$("#business_segment_err").html("Business Segment Required.");
		    	return false;
		    } else {
		    	$("#business_segment_err").html("");
		    }
			Swal.fire({
				title: 'Confirmation',
				text: 'Are you sure you want to '+cbt+' this Invoice?',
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
					var id 			= $(e).attr('data-id');
					var business_segment = $('#business_segment').val();
					var audited_flag = $(e).attr('data-audited-flag');
					var remark 		= result.value;
					$.ajax({
						url:"{{ route('company.invoice.approve') }}",
						type: "POST",
						headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
						data: {'invoice_id': id,'status': status,'audited_flag': audited_flag,"remark" : remark, "business_segment" : business_segment},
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
							location.reload();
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
