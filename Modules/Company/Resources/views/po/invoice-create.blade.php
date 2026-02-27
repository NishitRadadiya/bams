@extends('company::layouts/layout')

@section('title', 'Invoice Generate')

@section('content')
<div class="content-body">
	<section class="invoice-add-wrapper">
		<form id="form_invoice_generate" action="{{ route('company.po.invoice.save') }}" method="POST" enctype="multipart/form-data" class="form-validation invoice-repeater">
			@csrf
			<input type="hidden" name="approve_date" value="{{ date('Y-m-d',strtotime($PO->created_date)) }}">
			<input type="hidden" name="com_state_code" id="com_state_code" value="{{ $PO->state_code }}">
			<input type="hidden" name="ven_state_code" id="ven_state_code" value="{{ $PO->ven_state_code }}">
			<input type="hidden" name="po_id" id="po_id" value="@if(isset($PO->id)) {{encode($PO->id)}} @else {{encode($PO->po_id)}} @endif">
			<input type="hidden" name="duplication_remark" id="duplication_remark">
			<input type="hidden" name="invoice_id" id="invoice_id" value="{{ $invoice_id }}">
			<input type="hidden" name="vendor_id" id="vendor_id" value="{{ $PO->vendor_id }}">
			<input type="hidden" name="business_segment" id="business_segment" value="{{ $PO->business_segment }}">
			<input type="hidden" name="is_check" id="is_check" value="1">
			<div class="row invoice-add">
				<div class="col-xl-9 col-md-8 col-12">
					<div class="card invoice-preview-card">
						<div class="card-body invoice-padding pb-0">
							<div class="d-flex justify-content-between flex-md-row flex-column invoice-spacing mt-0">
								<div>
									<div class="logo-wrapper">
										<h3 class="text-primary invoice-logo">{{ (isset($PO['invoice_id']) && !empty($PO['invoice_id']) ? $PO['vendor_name']: $PO["name"])}}</h3>
									</div>
									<p class="card-text mb-25"><?php echo nl2br($PO["vendor_branch_address"]) ?></p>
									<p class="card-text mb-25"><strong>GST : </strong>{{ $PO["vendor_gst_no"] }}</p>
									<p class="card-text mb-0"><strong>Mobile : </strong>{{ $PO["mobile"] }}</p>
									<p class="mt-2">
										
											<p class="remaining-total-title"><h3><strong>Balance PO Amt.:&nbsp;</strong><span class="remaining-total-amount badge badge-left bg-warning bg-glow" id="remainingAmt">{{number_format($PO["remain_invoice_amount"],2)}}</span></h3>
												
											</p>
										
									</p>
								</div>
								<div class="invoice-number-date mt-md-0 mt-2">
									<div class="d-flex align-items-center justify-content-md-end mb-1">
										<span class="text-danger visible">*</span>
										<h4 class="invoice-title"><strong>Invoice</strong></h4>
										<div class="input-group input-group-merge invoice-edit-input-group" style="max-width: 13.21rem;">
											<div class="input-group-text">
												#
											</div>
											{{ Form::text('invoice_no',$PO["invoice_no"],array("class"=>"form-control invoice-edit-input","placeholder"=>"Enter No.","id"=>"invoice_no","required"=>"required")) }}

										</div>
										<br/>
										<div class="text-danger visible">{{ $errors->first('invoice_no') }}</div>
										<div></div>
									</div>
									<div class="d-flex align-items-center mt-md-0 mt-2 mb-1">
										<span class="text-danger visible">*</span>
										<span class="title"><strong>Invoice Date:</strong></span>
										<input type="text" class="form-control invoice-edit-input date-picker flatpickr-input" id="invoice_date" name="invoice_date" required value="{{$PO['invoice_date']}}">
										<div ></div>
										<span class="text-danger visible">{{ $errors->first('invoice_date') }}</span>
									</div>
									<div class="d-flex align-items-center mt-md-0 mt-2 mb-1">
										<span class="text-danger visible">*</span>
										<span class="title"><strong>Business Segment:</strong></span>
										<select class="form-control select2" data-placeholder="Select Segment" name="business_segment" id="business_segment" required="">
											<option value="" >Select Option</option>
											@if(!empty($businessSegments))
												@foreach($businessSegments as $key=>$value)
													@if($value["para_id"] != ALL_PARAMETER)
														@if(isset($value['para_id']) && ($value['para_id'] == $PO->business_segment))
															<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
														@else
															<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
														@endif
													@endif
												@endforeach
											@endif
										</select>
										<span class="text-danger visible">{{ $errors->first('business_segment_name') }}</span>
									</div>
									<div class="d-flex align-items-center mt-md-0 mt-2 mb-1">
										<span class="title"><strong>Project:</strong></span>
										<select class="form-control select2" data-placeholder="Select Project" name="company_project_id" id="company_project_id">
											<option value="" >Select Option</option>
											@if(!empty($CompanyProjects))
												@foreach($CompanyProjects as $PRJECT_ID=>$PROJECT_TITLE)
													@if(isset($PO->company_project_id) && ($PO->company_project_id == $PRJECT_ID))
														<option value="{{$PRJECT_ID}}" selected>{{$PROJECT_TITLE}}</option>
													@else
														<option value="{{$PRJECT_ID}}">{{$PROJECT_TITLE}}</option>
													@endif
												@endforeach
											@endif
										</select>
									</div>
									@if(isset($PO->regional_segment) && $PO->regional_segment == 2)
									<div class="d-flex align-items-center mt-md-0 mt-2 mb-1">
										<span class="text-danger visible">*</span>
										<span class="title"><strong>Currency:</strong></span>
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Currency" name="currency" id="currency" required="">
											<option value="" >Select Option</option>
											@if(!empty($currencyList))
												@foreach($currencyList as $key=>$value)
													@if($value["para_id"] != ALL_PARAMETER)
														@if(isset($PO->currency) && ($PO->currency == $value["para_id"]))
															<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
														@else
															<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
														@endif
													@endif
												@endforeach
											@endif
										</select>
										<span class="text-danger visible">{{ $errors->first('currency') }}</span>
									</div>
									@endif
									<div class="d-flex align-items-center invoice-date-wrapper mt-md-0 mt-2">
										<span class="text-danger visible">&nbsp;</span>
										<p class="invoice-date-title"><strong>PO No.</strong></p>
										<p class="pt-1">{{$PO["po_number"]}}</p>
									</div>
								</div>
							</div>

							<hr class="invoice-spacing" />
						</div>
						<!-- Address and Contact starts -->
						<div class="card-body invoice-padding pt-0">
							<div class="row invoice-spacing">
								<div class="col-xl-8 p-0">
									<h6 class="mb-2"><strong>Invoice To: </strong></h6>
									<h6 class="mb-25">{{$PO["company_name"]}}</h6>
									<p class="card-text mb-25">{{$PO["branch_address"]}}</p>
									<p class="card-text mb-25">{{$PO["branch_city_name"]}}{{$PO["branch_state_name"]}}{{$PO["branch_zipcode"]}}</p>
									<p class="card-text mb-0"><strong>GST : </strong> {{$PO["branch_gst_no"]}}</p>
									<!-- <p class="card-text mb-0">Email : {{--$company_email--}} &nbsp; </p>
									<p class="card-text mb-25">Phone : {{--$company_mobile--}}</p> -->
									
								</div>
							</div>
						</div>
						<div class="table-responsive">
							<span class="text-danger visible" id="qty">{{ $errors->first('qty') }}</span>
							<table class="table">
								<div class="item-body">
									@if(!empty($PO["vendor_po_item"]) || (!empty($PO['vendor_po_item'])))
										@foreach($PO["vendor_po_item"] as $key => $value)
											@if(isset($value->remain_qty) && $value->remain_qty > 0)
												<div class="po_data mb-0" data-repeater-list="group-a">
												    <div class="repeater-wrapper pt-0 pt-md-1" data-repeater-item>
												    	<div class="d-flex border rounded position-relative pe-0 border-bottom-0">
												    		<div class="d-flex flex-column align-items-center justify-content-between border-end p-1">
												    			<div class="custom-control custom-checkbox">
																	<input type="checkbox" name="chk[]" id="chk_{{$key}}" onchange="checkItem()" class="custom-control-input" value="{{$key}}">
																</div>
															</div>
												    		<div class="row w-100 p-3 pb-0">
												    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-1">
												    				<p class="mb-2 repeater-title">ITEM / SERVICE</p>
												                    <input class="foam-control" name="po_item_record_id_[{{$key}}][id]" id="po_item_record_id_{{$key}}" type="hidden" value="{{$value->id}}" width="50%"/>
																	<input name="item[{{$key}}][item_no]" id="item_no" type="hidden" value="{{$key}}" />
																	<input name="item[{{$key}}][item_id]" id="item_id" type="hidden" value="{{$value->item_id}}" />
																	<input name="item[{{$key}}][id]" id="po_item_id" type="hidden" value="{{$value->id}}" />
																	<input type="hidden" id="remain_qty_{{$key}}" value="{{$value->remain_qty}}" />
																	<input type="hidden" name="item_count" id="item_count" value="<?php echo count($PO["vendor_po_item"]) ?> ">	
																	<p class="card-text fw-bold mb-25">{{ucwords($value->title)}}</p>								
												                </div>
												                <div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
												                	<p class="mb-2 repeater-title">HSN/SAC Code</p>
												                	<input name="item[{{$key}}][hsn_code_id]" id="hsn_code_id" type="hidden" value="{{$value->hsn_code_id}}" />
																	<input name="item[{{$key}}][hsn_code]" id="hsn_code" type="hidden" value="{{$value->hsn_code}}" />
																	<span class="fw-bold">{{$value->hsn_code}}</span>
												                </div>
												                <div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
												    				<p class="mb-2 repeater-title">DESCRIPTION</p>
												    				<p class="card-text">
								                    					<textarea name="item[{{$key}}][description]" id="description" class="form-control description text-center mb-1" rows="2" placeholder="Description">{{$value->description}}</textarea>
																		<small>{{ucwords($value->description)}}</small>
																	</p>
												    			</div>		
												    			@if(isset($PO->regional_segment) && $PO->regional_segment != 2)
													                @if($PO["same_state_flag"] == 1)
													                <div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-2">
													                	<p class="mb-1 repeater-title">CGST(%)</p>
													                	<input class="foam-control" name="item[{{$key}}][cgst]" id="cgst_{{$key}}" type="hidden" value="{{$value->cgst}}" width="50%"/>
																		<span class="fw-bold">{{number_format($value->cgst,2)}}</span>
													                </div>
													                <div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-2">
													                	<p class="mb-1 repeater-title">SGST(%)</p>
													                	<input class="foam-control" name="item[{{$key}}][sgst]" id="sgst_{{$key}}" type="hidden" value="{{$value->sgst}}" width="50%"/>
																		<span class="fw-bold">{{number_format($value->sgst,2)}}</span>
													                </div>
													                @else
													                <div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-2">
													                	<p class="mb-1 repeater-title">IGST(%)</p>
													                	<input class="foam-control" name="item[{{$key}}][igst]" id="igst_{{$key}}" type="hidden" value="{{$value->igst}}" width="50%"/>
																		<span class="fw-bold">{{number_format($value->igst,2)}}</span>
													                </div>
													                @endif
													            @endif
												                <div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
												                	<p class="mb-1 repeater-title">Qty</p>
												                	@if($PO->cost_type == '4001')
																		<input style="width: 50px" class="foam-control" name="item[{{$key}}][qty]" type="hidden" value="{{$value->qty}}" id="qty_{{$key}}" width="50px" />
												                	@else
													                	@if($value->qty != 0)
																			<input style="width: 50px" class="form-control" name="item[{{$key}}][qty]" type="text"  value="{{$value->qty}}" id="qty_{{$key}}" width="50px" onkeyup="qtyRateChange(this.value, {{$key}})" onchange="qtyRateChange(this.value, {{$key}})"  onkeydown="ValidateDecimalInputs(this, 7, 6)"/>
																		@else
																			<span class="fw-bold"> {{number_format($value->qty,2)}}</span>
																		@endif
																	@endif
												                </div>
												                <div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
												                	<p class="mb-1 repeater-title">Rate</p>
												                	<input class="foam-control" name="item[{{$key}}][rate]" id="rate_{{$key}}" type="hidden" value="{{$value->rate}}" width="50%"/>
																	<span class="fw-bold" id="rate1_{{$key}}">{{number_format($value->rate,2)}}</span>
												                </div>
												                <div class="col-md-12 col-lg-2 col-xs-12 col-centered mb-2">
												                	<p class="mb-1 repeater-title">UOM</p>
												                	<input class="foam-control" name="item[{{$key}}][uom]" id="uom_{{$key}}" type="hidden" value="{{$value->uom}}" width="50%"/>
												                	<span class="fw-bold" id="uom_{{$key}}">{{ $value->uom_name }}</span>
												                </div>
												                <div class="col-md-3 col-12 mb-md-0 mb-3">
																</div>
												                <div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-1">
												                	<p class="mb-2 repeater-title">Gross Amt.</p>
															        @if(isset($PO['labour_contractor_po']) && $PO['labour_contractor_po'] == 1)
																		<input class="foam-control" name="item[{{$key}}][gross_amount]" id="gross_{{$key}}" type="number" value="{{number_format($value->gross_amount,2)}}" onchange="qtyRateChangebyGross(this.value, {{$key}})" width="50%"/>
																	@else
																		@if($value->qty != 0)
																			<span class="fw-bold" id="gross_{{$key}}">{{number_format(round($value->gross_amount,2))}}</span>
																		@else
																			<span class="fw-bold" id="gross_{{$key}}">0.00</span>
																		@endif
																	@endif
																</div>
																@if(isset($PO->regional_segment) && $PO->regional_segment != 2)
																<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-3">
																	<p class="mb-2 repeater-title">GST Amt.</p>
																	@if($value->qty != 0)
																		<span class="fw-bold" id="gst_{{$key}}">{{number_format($value->gst_amount,2)}}</span>
																	@else
																		<span class="fw-bold" id="gst_{{$key}}">0.00</span>
																	@endif
																</div>
																@endif
																<div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-3">
																	<p class="mb-2 repeater-title">NET Amt.</p>
																	@if($value->qty != 0)
																		<span class="fw-bold" id="net_{{$key}}">{{number_format($value->net_amount,2)}}</span>
																	@else
																		<span class="fw-bold" id="net_{{$key}}">0.00</span>
																	@endif
																</div>
												            </div>
												        </div>
												    </div>
												</div>
											@endif
										@endforeach
									@endif
									@if(isset($PO['InvoiceItem']) && !empty($PO["InvoiceItem"]) )
										@foreach($PO["InvoiceItem"] as $key => $value)
											@if((isset($value->remain_qty) && $value->remain_qty > 0) || empty($PO->po_id))
												<div class="po_data mb-0" data-repeater-list="group-a">
												    <div class="repeater-wrapper pt-0 pt-md-1" data-repeater-item>
												    	<div class="d-flex border rounded position-relative pe-0 border-bottom-0">
												    		<div class="d-flex flex-column align-items-center justify-content-between border-end p-1">
												    			<div class="custom-control custom-checkbox">
																	<input type="checkbox" name="chk[]" id="chk_{{$key}}" onchange="checkItem()" class="custom-control-input" value="{{$key}}">
																</div>
															</div>
												    		<div class="row w-100 p-3 pb-0">
												    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-1">
												    				<p class="mb-1 repeater-title">ITEM / SERVICE</p>
												    				<input name="item[{{$key}}][item_no]" id="item_no" type="hidden" value="{{$key}}" />
																	<input name="item[{{$key}}][item_id]" id="item_id" type="hidden" value="{{$value->item_id}}" />
																	<input type="hidden" id="remain_qty_{{$key}}" value="{{$value->remain_qty}}" />
																	<input name="item[{{$key}}][id]" type="hidden" value="{{$value->po_item_id}}" />
																	<input type="hidden" name="item_count" id="item_count" value="<?php echo count($PO["InvoiceItem"]) ?> ">
																	<p class="card-text fw-bold mb-25">{{ucwords($value->title)}}</p>
												    			</div>
												    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
												    				<p class="mb-1 repeater-title">HSN/SAC Code</p>
												    				<input name="item[{{$key}}][hsn_code_id]" id="hsn_code_id" type="hidden" value="{{$value->hsn_code_id}}" />
																	<input name="item[{{$key}}][hsn_code]" id="hsn_code" type="hidden" value="{{$value->hsn_code}}" />
																	<span class="fw-bold">{{$value->hsn_code}}</span>
												    			</div>
												    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
												    				<p class="mb-2 repeater-title">DESCRIPTION</p>
												    				<textarea name="item[{{$key}}][description]" id="description" class="form-control description text-center mb-1" rows="2" placeholder="Description">{{$value->description}}</textarea>
												    				<p class="card-text">
																		<small>{{ucwords($value->description)}}</small>
																	</p>
												    			</div>
												    			@if(isset($PO['regional_segment']) && $PO['regional_segment'] != 2)
													    			@if($PO["same_state_flag"] == 1)
														    			<div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-2">
														    				<p class="mb-1 repeater-title">CGST(%)</p>
														    				<input class="foam-control" name="item[{{$key}}][cgst]" id="cgst_{{$key}}" type="hidden" value="{{$value->cgst}}" width="50%"/>
																			<span class="fw-bold">{{number_format($value->cgst,2)}}</span>
														    			</div>
														    			<div class="col-md-12 col-lg-2 col-xs-12 col-centered mb-2">
														    				<p class="mb-1 repeater-title">SGST(%)</p>
														    				<input class="foam-control" name="item[{{$key}}][sgst]" id="sgst_{{$key}}" type="hidden" value="{{$value->sgst}}" width="50%"/>
																			<span class="fw-bold">{{number_format($value->sgst,2)}}</span>
														    			</div>
														    		@else
														    			<div class="col-md-12 col-lg-2 col-xs-12 col-centered mb-2">
														    				<p class="mb-1 repeater-title">IGST(%)</p>
														    				<input class="foam-control" name="item[{{$key}}][igst]" id="igst_{{$key}}" type="hidden" value="{{$value->igst}}" width="50%"/>
																			<span class="fw-bold">{{number_format($value->igst,2)}}</span>
																		</div>
														    		@endif
														    	@endif
													    		<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
													    			@if($value->qty != 0)
													    				<p class="mb-1 repeater-title">Qty</p>
																		<input style="width: 100px"  name="item[{{$key}}][qty]" type="text" value="{{$value->qty}}" id="qty_{{$key}}" class="form-control" width="50px" onkeyup="qtyRateChange(this.value, {{$key}})" onchange="qtyRateChange(this.value, {{$key}})"  onkeydown="ValidateDecimalInputs(this, 7, 3)"/>
																	@else
																		<p class="mb-1 repeater-title">Qty</p>
																		<input class="foam-control" name="item[{{$key}}][qty]" id="qty_{{$key}}" type="hidden" value="{{$value->qty}}" width="50%"/>
																		<span class="fw-bold"> {{number_format($value->qty,2)}}</span>
																	@endif
													    		</div>
													    		<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
													    			<p class="mb-1 repeater-title">Rate</p>
													    			<input class="foam-control" name="item[{{$key}}][rate]" id="rate_{{$key}}" type="hidden" value="{{$value->rate}}" width="50%"/>
																	<span class="fw-bold" id="rate1_{{$key}}">{{number_format($value->rate,2)}}</span>
													    		</div>
													    		<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-2">
													    			<p class="mb-1 repeater-title">UOM</p>
													    			<input class="foam-control" name="item[{{$key}}][uom]" id="uom_{{$key}}" type="hidden" value="{{$value->uom}}" width="50%"/>
																	<span class="fw-bold" id="uom_{{$key}}">{{ $value->uom_name }}</span>
																</div>
																<div class="col-md-3 col-12 mb-md-0 mb-3">
																</div>
																<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-1">
																	<p class="mb-1 repeater-title">Gross Amt.</p>
																	@if(isset($PO['labour_contractor_po']) && $PO['labour_contractor_po'] == 1)
																		<input style="width: 100px" class="form-control" name="item[{{$key}}][gross_amount]" id="gross_{{$key}}" type="number" value="{{number_format($value->gross_amount,2)}}" onchange="qtyRateChangebyGross(this.value, {{$key}})" width="50%"/>
																	@else
																		@if($value->qty != 0)
																			<span class="fw-bold" id="gross_{{$key}}">{{number_format($value->gross_amount,2)}}</span>
																		@else
																			<span class="fw-bold" id="gross_{{$key}}">0.00</span>
																		@endif
																	@endif
																</div>
																@if(isset($PO['regional_segment']) && $PO['regional_segment'] != 2)
																<div class="col-md-12 col-lg-3 col-xs-12 col-centered mb-3">
																	<p class="mb-1 repeater-title">GST Amt.</p>
																	@if($value->qty != 0)
																		<span class="fw-bold" id="gst_{{$key}}">{{number_format($value->gst_amount,2)}}</span>
																	@else
																		<span class="fw-bold" id="gst_{{$key}}">0.00</span>
																	@endif
																</div>
																@endif
																<div class="col-md-12 col-lg-1 col-xs-12 col-centered mb-3">
																	<p class="mb-1 repeater-title">NET Amt.</p>
																	@if($value->qty != 0)
																		<span class="fw-bold" id="net_{{$key}}">{{number_format($value->net_amount,2)}}</span>
																	@else
																		<span class="fw-bold" id="net_{{$key}}">0.00</span>
																	@endif
																</div>
												    		</div>
												    	</div>
												    </div>
												</div>
											@endif
										@endforeach
									@endif
								</div>
							</table>
						</div>
						
						<div class="card-body invoice-padding pb-0">
							<div class="row invoice-sales-total-wrapper">
									<div class="col-md-6 order-md-1 order-2 mt-md-0 mt-3">
									<p class="card-text mb-0">
										<span class="fw-bold"></span> <span class="ms-75"></span>
									</p>
								</div>
								<div class="col-md-6 d-flex justify-content-end order-md-2 order-1">
									<div class="invoice-total-wrapper">
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Subtotal:</strong></p>
											<p class="invoice-total-amount" id="grossAmt">{{number_format($PO["gross_amount"],2)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Discount:</strong></p>
											<p class="invoice-total-amount" id="discount_amount">{{number_format($PO["discount_amount"],2)}}</p>
											<input type="hidden" name="discountAmt" id="discountAmt" value="{{ $PO->discount_amount}}">
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Tax:</strong></p>
											<p class="invoice-total-amount" id="gstAmt">{{number_format($PO["gst_amount"],2)}}</p>
										</div>
										<hr class="my-50" />
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Net Amt.:</strong></p>
											<p class="invoice-total-amount" id="netAmt">{{number_format($PO["net_amount"],2)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Adv. Amt.:</strong></p>
											<p class="invoice-total-amount" id="advAmt">{{number_format($PO["remaining_adv_amount"],2)}}</p>
										</div>
										<div class="invoice-total-item">
											<p class="invoice-total-title"><strong>Total Amt.:</strong></p>
											<p class="invoice-total-amount" id="totalAmt">{{number_format($PO["total_amount"],2)}}</p>
										</div>
									</div>
								</div>
									
								
							</div>
						</div>
						<hr class="invoice-spacing" />

						<!-- Invoice Note starts -->
						<div class="card-body invoice-padding pt-0">
							<div class="row">
								<div class="col-12">
									<div class="remaining-total-item" style="float:right;">
										<p class="remaining-total-title"><strong>Balance PO Amt.:</strong>
											<span class="remaining-total-amount badge badge-center bg-warning bg-glow" id="remainingAmt">{{number_format($PO["remain_invoice_amount"],2)}}</span>
										</p>
									</div>
								</div>
							</div>
						</div>
						<!-- Invoice Note ends -->
						
					</div>
				</div>
				<!-- Invoice Actions -->
				<div class="col-xl-3 col-md-4 col-12 invoice-actions mt-md-0 mt-2">
					<div class="card">
						<div class="card-body">
							<span class="text-danger"><strong><small> Note: Kindly submit invoice hard copy (if it is not digitally signed) at our office address for further processing.</small></strong></span>
							<?php $req_flag = false;
							$req_flag = (isset($PO->invoice_copy) && !empty($PO->invoice_copy)) ? false:true;?>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Invoice Copy" name="invoice_copy" required="{{$req_flag}}"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_PDF_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('invoice_copy') }}</span>
								<div class="profile-img px-auto">
									@if(isset($PO->invoice_copy) && !empty($PO->invoice_copy))
									<a target="_blank" href="{{ isset($PO->invoice_copy) && !empty($PO->invoice_copy[0]['url']) ? $PO->invoice_copy[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
									@endif
								</div>
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Eway Bill" name="eway_bill" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('eway_bill') }}</span>
								@if(isset($PO->eway_bill) && !empty($PO->eway_bill))
								<a target="_blank" href="{{ isset($PO->eway_bill) && !empty($PO->eway_bill[0]['url']) ? $PO->eway_bill[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Delivery Challan" name="delivery_chalan" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('delivery_chalan') }}</span>
								@if(isset($PO->delivery_chalan) && !empty($PO->delivery_chalan))
								<a target="_blank" href="{{ isset($PO->delivery_chalan) && !empty($PO->delivery_chalan[0]['url']) ? $PO->delivery_chalan[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Lorry Receipt" name="built_in" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('built_in') }}</span>
								@if(isset($PO->built_in) && !empty($PO->built_in))
								<a target="_blank" href="{{ isset($PO->built_in) && !empty($PO->built_in[0]['url']) ? $PO->built_in[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Weighment slip" name="webridge" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('webridge') }}</span>
								@if(isset($PO->webridge) && !empty($PO->webridge))
								<a target="_blank" href="{{ isset($PO->webridge) && !empty($PO->webridge[0]['url']) ? $PO->webridge[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<!-- <div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document -1" name="front_stamp" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('front_stamp') }}</span>
								@if(isset($PO->front_stamp) && !empty($PO->front_stamp))
								<a target="_blank" href="{{ isset($PO->front_stamp) && !empty($PO->front_stamp[0]['url']) ? $PO->front_stamp[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div>
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document - 2" name="back_stamp" :required="false"></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('back_stamp') }}</span>
								@if(isset($PO->back_stamp) && !empty($PO->back_stamp))
								<a target="_blank" href="{{ isset($PO->back_stamp) && !empty($PO->back_stamp[0]['url']) ? $PO->back_stamp[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
								@endif
							</div> -->
							<div class="col-md-12 mb-2">
								<x-input type="file" lable="Other supporting document" name="other_docs[]" :required="false" multiple></x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible"></span>
							</div>
						</div>
					</div>
					<div class="card">
						<div class="card-body">
							<button class="btn btn-primary w-100 mb-75" type="submit" id="invoice_submit_btn" >Submit Invoice</button>
							<a type="button" href="{{ route('company.po.index') }}" class="btn btn-outline-danger w-100 mb-75 btn-cancel">Cancel</a>
						</div>
					</div>
				</div>
				<!-- /Invoice Actions -->
			</div>
		</form>
	</section>
</div>
@endsection

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages/app-invoice.css') }}">

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
@include('admin::layouts.panels.pickers')
@push('page-js')
<script>
	var po_id 					= "{{ (isset($PO->id) && !empty($PO->id) ? $PO->id : $PO->po_id)}}";
	var approve_date 			= $('#approve_date').val();
	var branch_gst_state_code 	= $('#com_state_code').val();
	var vendor_gst_state_code 	= $('#ven_state_code').val();
	var item_count 				= $('#item_count').val();
	var discountAmt 			= $('#discountAmt').val();
	var POdiscAmt  				= "{{ (isset($PO["po_discount_amount"]) && !empty($PO["po_discount_amount"])) ? $PO["po_discount_amount"] : $PO["discount_amount"] }}";
	var POgrossAmt 				= "{{ $PO["gross_amount"]}}";
	var POgstAmt 				= "{{ $PO["gst_amount"] }}";
	var POadvAmt 				= "{{ $PO["remaining_adv_amount"] }}";
	var totalAmt 				= parseFloat(POgrossAmt) + parseFloat(POgstAmt)
	var calcPerc 				= (POdiscAmt * 100) / totalAmt
	var vendor_id 				= "{{ $PO["vendor_id"] }}";
	var remainingAmt 			= "{{ $PO["remain_invoice_amount"] }}";

	qtyRateChange();

	$(function() {
		MyApp.Submit({
			form: "#form_invoice_generate"
		});
	});
	
	$('#invoice_date').flatpickr({
		altInput: true,
		altFormat: "Y-m-d",
		dateFormat: "Y-m-d",
		allowInput: false,
		minDate: "{{ date('Y-m-d',strtotime($PO->approve_date)) }}",
		maxDate:"{{ date('Y-m-d') }}"
	});

	function qtyRateChange(val, j) {
		$("[id='item_no']").each(function(k) {
			var i = $(this).val();
			var po_item_record_id = parseFloat($('#po_item_record_id_' + i).val() ? $('#po_item_record_id_' + i).val() : 0)
			var rate 		= parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
			var remain_qty 	= parseFloat($('#remain_qty_' + i).val() ? $('#remain_qty_' + i).val() : 0)
			var qty 		= parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
			var igst 		= parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
			var cgst 		= parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
			var sgst 		= parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)
			var disAmount 	= parseFloat($('#discount_amount').val() ? $('#discount_amount').val() : 0)

			if (rate !== '' && qty !== '') {
				/*console.log("rate"+rate);
				console.log("qty"+qty);*/
				var itemsLength = $('.item-body').find('tr').length
				var gross = rate * qty
				var gst = 0
				if (branch_gst_state_code == vendor_gst_state_code) {
					gst = gross * (cgst + sgst) / 100
				} else {
					gst = gross * igst / 100
				}
				var net = gst + gross
				var grossAmt = 0
				var gstAmt = 0
				var netAmt = 0
				
				$('#gross_' + i).val(gross.toFixed(2))
				$('#gst_' + i).val(gst.toFixed(2))
				$('#net_' + i).val(net.toFixed(2))
				$('#gross_' + i).html(gross.toFixed(2))
				$('#gst_' + i).html(gst.toFixed(2))
				$('#net_' + i).html(net.toFixed(2))
				for (let index = 0; index <= item_count; index++) {
					grossAmt = grossAmt + parseFloat($('#gross_' + index).val() ? $('#gross_' + index).val() : 0)
					gstAmt = gstAmt + parseFloat($('#gst_' + index).val() ? $('#gst_' + index).val() : 0)
					netAmt = netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
				}
	  			var discAmt = ((grossAmt + gstAmt) * calcPerc) / 100;
	  			if(isNaN(discAmt)) {
	  				discAmt = 0;
	  			}
	  			
	        	var netAmount 	= (grossAmt + gstAmt) - discAmt;
	        	if(POadvAmt > grossAmt){
	        		var advAmount = grossAmt;
	        	} else {
	        		var advAmount = POadvAmt;
	        	}
	        	var finalAmount	= netAmount-advAmount;
				$('#grossAmt').html(grossAmt.toFixed(2))
				$('#gstAmt').html(gstAmt.toFixed(2))
				$('#advAmt').html(advAmount)
				$('#discount_amount').html(discAmt.toFixed(2))
				$('#discountAmt').val(discAmt.toFixed(2))
				$('#netAmt').html(netAmount.toFixed(2))
				$('#totalAmt').html(finalAmount.toFixed(2))
				if(remainingAmt > finalAmount){
					$('#remainingAmt').html((remainingAmt - finalAmount).toFixed(2))
				} else {
					$('#remainingAmt').html(0.00)
				}

			} else {
				$('#rate_' + i).val(0)
				$('#gross_' + i).val(0)
				$('#gst_' + i).val(0)
				$('#net_' + i).val(0)
			}

			var error_flag = 0;
			if(po_id === ''){

			} else {
				if(qty > remain_qty) {
					$('#qty').html('Item quantity should not be greater than Item remaining quantity.');
					error_flag = 1;
				}
			}

			if(qty === 0) {
				$('#qty').html('Item Quantity should not be zero.');
				error_flag = 1;
			}
			if(error_flag){
				return false;
			} else {
				$('#qty').html('');
			}
		});
		var numberOfChecked = $('input[name="chk[]"]:checked').length;
		checkItem();
	}

	function qtyRateChangebyGross(val, j){
		var qty 		= parseFloat($('#qty_' + j).val() ? $('#qty_' + j).val() : 0)
		var grossAmt 	= val;
		var rate = 0;
		if(grossAmt > 0 && qty > 0){
			rate = grossAmt/qty;
			var newrate = rate.toFixed(2);
			$('#rate_' + j).val(newrate);
			$('#rate1_' + j).html(newrate);
			//qtyRateChange(newrate, j);
		} else {
			alert("Quantity & Gross Amount should not be zero.");
		}

	}

	@if(isset($PO->invoice_copy) && !empty($PO->invoice_copy))
		$('#invoice_copy').prop('required', false);
	@endif

	$('#discount').keyup(function(e) {
		var netAmt = 0
		var grossAmt =parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
		var gstAmt =parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
		var discount = parseFloat(($(this).val()) ? $(this).val() : 0)
		var itemsLength = $('.item-body').find('tr').length
		netAmt = (grossAmt+gstAmt)-discount;
		if(discount > grossAmt){
			MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
			$(this).val(
				function(index, value){
					return value.substr(0, value.length - 1);
			});
			netAmt = (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
		}
		$('#netAmt').html((netAmt).toFixed(2))
	})

	function ValidateDecimalInputs(e, before_decimal, after_decimal) {
		var beforeDecimal = before_decimal;
		var afterDecimal = after_decimal;
		$('#' + e.id).on('input', function() {
			this.value = this.value
				.replace(/[^\d.]/g, '')
				.replace(new RegExp("(^[\\d]{" + beforeDecimal + "})[\\d]", "g"), '$1')
				.replace(/(\..*)\./g, '$1')
				.replace(new RegExp("(\\.[\\d]{" + afterDecimal + "}).", "g"), '$1');
		});
	}

	function checkItem()
	{
		var totalGross 	= 0;
		var totalGst 	= 0;
		var totalNet 	= 0;
		var flag 		= false;
		$('input[name="chk[]"]:checked').each(function(){
			var $this 		= $(this);
			if($this.is(":checked")){
				flag 	= true;
				strID 	= $this.attr("id");
				i 		= strID.replace('chk_','');
				var rate 		= parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
				var qty 		= parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
				var igst 		= parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
				var cgst 		= parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
				var sgst 		= parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)
				var adv_type 	= $('#adv_type').val();
				var gross 		= parseFloat(rate * qty);
				var gst 		= gross * (cgst + sgst + igst) / 100
				var net 		= gst + gross
				var grossAmt 	= 0
				var gstAmt 		= 0
				var netAmt 		= 0
				var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
				var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				totalGross 	= totalGross + gross;
				totalGst 	= totalGst + gst;
				totalNet 	= totalNet + net;
			}
		});
		$('#grossAmt').text(totalGross.toFixed(2));
		$('#gstAmt').text(totalGst.toFixed(2));
		$('#netAmt').text(totalNet.toFixed(2));
		$('#totalAmt').text(totalNet.toFixed(2));
		$("#discount").trigger("keyup");
		if(remainingAmt > totalNet){
			$('#remainingAmt').html((remainingAmt - totalNet).toFixed(2))
		} else {
			$('#remainingAmt').html(0.00)
		}
	}
</script>
@endpush