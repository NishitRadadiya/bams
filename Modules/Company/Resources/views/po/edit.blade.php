@extends('company::layouts/layout')

@section('title', 'Po Register')

@section('content')
<!-- Modern Horizontal Wizard -->
<section class="vendor-section">
	<form id="form_po_register" action="{{ route('company.po.update') }}" method="POST" class="form-validation invoice-repeater" enctype="multipart/form-data" autocomplete="off">
		@csrf
		<input type="hidden" value="{{ $po->id }}" name="po_id">
		<input type="hidden" value="{{ $po->vendor_id }}" name="vendor_id" id="vendor_id">
		<input type="hidden" value="{{ $po->vendor_branch_id }}" name="vendor_branch_id">
		<input type="hidden" value="{{ $po->is_open_po }}" name="is_open_po">
		<input type="hidden" name="item_duplication_remark" id="item_duplication_remark">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-bottom">
						<h4 class="card-title">Edit Purchase Order</h4>
					</div>
					<div class="card-body my-2 py-50">
						<div class="row">
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">Vendor Detail</legend>
									<div class="row">
										<div class="col-md-9">
											<div class="mb-1">
												<table class="table table-borderless">
													<tr>
														<th class="w-50">Vendor Name</th>
														<td class="w-50">{{ $po->name }}</td>
													</tr>
													<tr>
														<th class="w-50">Vendor Address</th>
														<td class="w-50">{{ $po->vendor_branch_address }}</td>
														<input type="hidden" name="ven_state_code" id="ven_state_code" value="{{  $po->ven_state_code }}">
													</tr>
													<tr>
														<th class="w-50">PO Number</th>
														<td class="w-50">{{ $po->po_number }}</td>
													</tr>
													<input type="hidden" name="regional_segment" id="regional_segment" value="{{$po->regional_segment}}">
												</table>
											</div>												
										</div>
									</div>
								</fieldset>
							</div>
							<div class="col-md-6">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">Company Detail</legend>
									<div class="row">
										<div class="col-md-9">
											<div class="mb-1">
												<label for="branch_id"><small>Billing Address</small></label>
												<select class="select2" id="branch_id" lable="{{ __('company::locale.branch_list') }}" name="branch_id">
													<option value="{{ $po->branch_id }}" selected>{{ $po->branch_name }}</option>
												</select>
												<div class="col-md-12 mt-1">
													<span>{{ __('company::vendor_po.full_address') }} :</span>
													<div class="full_address pt-1"></div>
												</div>
											</div>												
										</div>
										<div class="col-md-9" >
											<div class="mb-1">
												<label class="form-label" for="shipping_address_id"> <span class="text-danger">*</span>Shipping Address</label>
												<select class="form-control" data-allow-clear="true" data-placeholder="Select Shipping Address" name="shipping_address_id" id="shipping_address_id" required="">
													<option value="{{ $po->shipping_address_id }}" selected>{{ $po->shipping_branch_name }}</option>
												</select>
												<span class="text-danger visible">{{ $errors->first('company_branch_address') }}</span>
												<div class="col-md-12">
												<span id="shipping_info_title">{{ __('company::vendor_po.full_address') }} :</span>
												<div class="full_shipping_address pt-1"></div>
											</div>
										</div>
									</div>
								</fieldset>
							</div>
							<div class="col-md-3">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">Procurement Type</legend>
									<div class="col-md-12">
										<div class="mb-1">

											<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Procurement Type</label>
											<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="cost_type" id="cost_type" required="">
												<option value="" >Select Option</option>
												@if(!empty($CostTypeList))
													@foreach($CostTypeList as $key=>$value)
														@if($value["para_id"] != ALL_PARAMETER)
															@if(isset($po->cost_type) && ($po->cost_type == $value["para_id"]))
																<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
															@else
																<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
															@endif
														@endif
													@endforeach
												@endif
											</select>
											<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
										</div>
										<div class="mb-1">
											<label class="form-label"> <span class="text-danger">*</span>Open PO</label>
											<div class="is_open_po" data-value="{{ $po->is_open_po }}">{{ $po->is_open_po == 1 ? 'YES' : 'NO' }}</div>
										</div>
										<div class="mb-1">
											<label class="form-label"><span class="text-danger">*</span>RCM (Reverse Charge Mechanism)</label>
											<!-- <div class="rcm_applicable" data-value="{{ $po->rcm_applicable }}">{{ $po->rcm_applicable == 1 ? 'YES' : 'NO' }}</div> -->
											<div class="">
												<div class="form-check form-check-inline">
													<label class="form-check-label" for="rcm_applicable_yes">
														<input class="form-check-input rcm_applicable" type="radio" name="rcm_applicable" id="rcm_applicable_yes" value="1" required="true" <?php if(isset($po->rcm_applicable) && $po->rcm_applicable == 1) { echo "checked"; } ?>> Yes
													</label>
												</div>
												<div class="form-check form-check-inline">
													<label class="form-check-label" for="rcm_applicable_no">
														<input class="form-check-input rcm_applicable" type="radio" name="rcm_applicable" id="rcm_applicable_no" value="0" required="true" <?php if(isset($po->rcm_applicable) && $po->rcm_applicable != 1) { echo "checked"; } ?>> NO
													</label>
												</div>
												<span class="text-danger visible">{{ $errors->first('rcm_applicable') }}</span>
											</div>
										</div>
										<div class="mb-1">
											<label class="form-label" for="labour_contractor"> <span class="text-danger">*</span>Labour Contractor</label>
											<div class="">
												<div class="form-check form-check-inline">
													<label class="form-check-label" for="labour_contractor_yes">
														<input class="form-check-input" type="radio" name="labour_contractor" id="labour_contractor_yes" value="1" required="true" <?php echo ($po->labour_contractor_po == 1) ? 'checked' : '' ?>> Yes
													</label>
												</div>
												<div class="form-check form-check-inline">
													<label class="form-check-label" for="labour_contractor_no">
														<input class="form-check-input" type="radio" name="labour_contractor" id="labour_contractor_no" value="0" required="true" <?php echo (isset($po->labour_contractor_po) && ($po->labour_contractor_po != 1)) ? 'checked' : '' ?>> NO
													</label>
												</div>
												<span class="text-danger visible">{{ $errors->first('labour_contractor') }}</span>
											</div>
										</div>
									</div>
								</fieldset>
								@if(isset($po->regional_segment) && $po->regional_segment == 2)
									<fieldset class="fieldset-border currency_sec">
										<legend class="fieldset-legend bg-dark">Currency</legend>
										<div class="col-md-12">
											<div class="mb-1">
												<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Currency</label>
												<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Currency" name="currency" id="currency" required="">
													<option value="" >Select Option</option>
													@if(!empty($currencyList))
														@foreach($currencyList as $key=>$value)
															@if($value["para_id"] != ALL_PARAMETER)
																@if(isset($po->currency) && ($po->currency == $value["para_id"]))
																	<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
																@else
																	<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																@endif
															@endif
														@endforeach
													@endif
												</select>
												<span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
											</div>
										</div>
									</fieldset>
								@endif
							</div>
							<div class="col-md-3">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">PO Expiry</legend>
										<div class="col-md-12 mb-2">
											<div class="mb-1">
												
												<label class="form-label" for="#quotation_expiry"> <span class="text-danger">*</span>PO Expiry Date</label>
												<input type="text" id="fp-range" class="form-control flatpickr-range" name="po_expiry" value="{{$po->po_expiry}}" required="true"/>
												
											</div>
											<span class="text-danger visible"></span>
										</div>
									</fieldset>
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Email</legend>
										<div class="col-md-12">
											<div class="mb-1">
												<label class="form-label" for="#po_email">Reporter Email</label>
												<!-- <input type="email" class="form-control" id="po_email" name="po_email" /> -->
												<select class="form-control" multiple="multiple" data-allow-clear="true" data-placeholder="Enter Details" name="po_email[]" id="po_email">
												</select>
											</div>
											<span class="text-danger visible"></span>
										</div>
									</fieldset>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-md-12">
										<fieldset class="fieldset-border">
											<legend class="fieldset-legend bg-dark">Upload Document</legend>
											<div class="col-md-12 mb-2">
												<div class="mb-1">
													<label class="form-label" for="document"> <span class="text-danger"></span>  Document</label>
													<input type="file" class="form-control " id="document" name="file[]" multiple>
												</div>
												<span class="text-danger visible"></span>
											</div>
										</fieldset>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6">
										<fieldset class="fieldset-border">
											<legend class="fieldset-legend bg-dark">Business Segment</legend>
											<div class="col-md-12">
												<div class="mb-1">
													<label class="form-label" for="business_segment"> <span class="text-danger">*</span>Business Segment</label>
													<select class="form-control select2" data-placeholder="Select Segment" name="business_segment" id="business_segment" required="">
														<option value="" >Select Option</option>
														@if(!empty($businessSegments))
															@foreach($businessSegments as $key=>$value)
																@if($value["para_id"] != ALL_PARAMETER)
																	@if(isset($po->business_segment) && ($po->business_segment == $value["para_id"]))
																		<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
																	@else
																		<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																	@endif
																@endif
															@endforeach
														@endif
													</select>
												</div>
												<span class="text-danger visible">{{ $errors->first('business_segment') }}</span>
											</div>
										</fieldset>
									</div>
									<div class="col-md-6">
										<fieldset class="fieldset-border">
											<legend class="fieldset-legend bg-dark">Internal Stackholder</legend>
											<div class="col-md-12">
												<div class="mb-1">
													<label class="form-label" for="#internal_users">Users</label>
													<select class="form-control select2" multiple="multiple" data-allow-clear="true" data-placeholder="Select User" name="internal_users[]" id="internal_users">
													</select>
												</div>
												<span class="text-danger visible"></span>
											</div>
										</fieldset>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="mb-4">
									<label class="form-label" for="service_data">Services</label>
									<select class="form-control" multiple="multiple" data-allow-clear="true" data-placeholder="Enter Details" name="service[]" id="service_data" :required="false">
									</select>
									<span class="text-danger visible">{{ $errors->first('service_data') }}</span>
								</div>
							</div>
							<div class="col-md-6" >
								<div class="mb-4">
									<label class="form-label" for="company_project_id">Project</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="company_project_id" id="company_project_id">
										<option value="" >Select Option</option>
										@if(!empty($CompanyProjects))
											@foreach($CompanyProjects as $PRJECT_ID=>$PROJECT_TITLE)
												@if(isset($po->company_project_id) && ($po->company_project_id == $PRJECT_ID))
													<option value="{{$PRJECT_ID}}" selected>{{$PROJECT_TITLE}}</option>
												@else
													<option value="{{$PRJECT_ID}}">{{$PROJECT_TITLE}}</option>
												@endif
											@endforeach
										@endif
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">{{ __('company::vendor_po.po_item') }}</legend>
									<div class="row">
										<div class="col-md-12 text-end mb-2">
											@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
												<button id="add_more" class="btn btn-icon btn-primary" type="button" data-child="{{ isset($po->vendor_po_item) ? count($po->vendor_po_item) - 1 : 0 }}">
													<i data-feather="plus" class="me-25"></i>
													<span>Add More</span>
												</button>
											@endif
										</div>
										<div class="col-md-12 table-responsive" id="invoice">
											<table class="table table-bordered m-0 p-0">
												<!-- <thead>
													<th>Item/Service</th>
													<th>HSN/SAC Code</th>
													<th>Description</th>
													<th>SGST(%)</th>
													<th>CGST(%)</th>
													<th>IGST(%)</th>
													<th>Qty</th>
													<th>Rate</th>
													<th>UOM</th>
													<th>Gross Amt.</th>
													<th>GST Amt.</th>
													<th>Net Amt.</th>
													@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote))
														<th>ACTION</th>
													@endif
												</thead> -->
												<!-- @isset($po->vendor_po_item)
												<tbody class="item-body">
													@foreach ($po->vendor_po_item as $key => $po_item)
														<tr class="po_data{{$key}}">
															<td>
																@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
																	<select required class="form-control item_id" placeholder='Select Item' name="item[{{ $key }}][item_id]" id="item_id_{{ $key }}" onchange="itemChange(this.value, {{ $key }})">
																		<option value="{{ $po_item->item_id }}" selected="selected">{{ $po_item->title }}</option>
																	</select>
																@else
																	<input type="hidden" class="item_id" name="item[{{$key}}][item_id]" id="q_item_id_{{$key}}" value="{{ $po_item->item_id }}">
																	<label id="item_title_{{ $key }}" class="form-control-plaintext">{{ $po_item->title }}</label>
																@endif
																<input type="hidden" name="item[{{$key}}][temp_item_id]" id="temp_item_id_{{$key}}" value="{{ $po_item->temp_item_id }}">
																<input type="hidden" name="item[{{$key}}][name]" id="item_name_{{$key}}" value="{{ $po_item->title }}">
															</td>
															<td>
																@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
																	<select class="form-control hsn_code" placeholder='Select HSN Code' id="hsn_id_{{$key}}" name="item[{{$key}}][hsn_code_id]" onchange="hsnCodeChange(this.value, {{$key}})" required>
																		@if($po_item->hsn_code_id )
																			<option value="{{ $po_item->hsn_code_id }}" selected="selected">{{ $po_item->hsn_code }}</option>
																		@endif
																	</select>
																@else
																	<input type="hidden" name="item[{{$key}}][hsn_code_id]" id="hsn_data_id_{{$key}}" value="{{ $po_item->hsn_code_id }}">
																	<label id="hsn_code_{{ $key }}" class="form-control-plaintext">{{ $po_item->hsn_code }}</label>
																@endif
															</td>
															<td class="text-center">
																@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote))
																	<textarea name="item[{{ $key }}][description]" id="description_{{ $key }}" class="form-control description text-center" value="" >{{ $po_item->description }}</textarea>
																@else
																	<input type="hidden" name="item[{{ $key }}][description]" id="description_{{ $key }}" value="{{ $po_item->description }}">
																	{{ $po_item->description }}
																@endif
															</td>
															@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote))
																@if(isset($vendor->gst_registerd) && (!empty($vendor->gst_registerd)))
																	@php
																		$min_value 	= ($po->rcm_applicable == 1)?0:1;
																		$max_value 	= 14;
																		$max_igst 	= 28;
																	@endphp
																	@if(isset($po->same_state_flag) && ($po->same_state_flag == 1))
																		<td>
																			<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" class="form-control sgst gst_rcm_valid" onkeyup="gst_change(this.value, {{ $key }})" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->sgst }}" required="true"/>
																		</td>
																		<td>
																			<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" class="form-control cgst gst_rcm_valid" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->cgst }}" onkeyup="gst_change(this.value, {{ $key }})" required="true"/>
																		</td>
																		<td>
																			<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" class="form-control igst gst_rcm_valid" min="{{$min_value}}" max="{{$max_igst}}"  value="{{ $po_item->igst }}" />
																		</td>
																	@else
																		<td>
																			<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" class="form-control sgst gst_rcm_valid" onkeyup="gst_change(this.value, {{ $key }})" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->sgst }}" readonly/>
																		</td>
																		<td>
																			<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" class="form-control cgst gst_rcm_valid" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->cgst }}" onkeyup="gst_change(this.value, {{ $key }})" readonly/>
																		</td>
																		<td>
																			<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" class="form-control igst gst_rcm_valid" min="{{$min_value}}" max="{{$max_igst}}"  value="{{ $po_item->igst }}" onkeyup="gst_change(this.value, {{ $key }})" required="true"/>
																		</td>
																	@endif
																@else
																	<td>
																		<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" class="form-control sgst gst_rcm_valid" readonly value="@if(!empty($po_item->sgst)) {{ $po_item->sgst }}@endif"/>
																	</td>
																	<td>
																		<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" class="form-control cgst gst_rcm_valid" readonly value="@if(!empty($po_item->cgst)) {{ $po_item->cgst }}@endif" />
																	</td>
																	<td>
																		<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" class="form-control igst gst_rcm_valid" readonly value="@if(!empty($po_item->igst)) {{ $po_item->igst }}@endif"/>
																	</td>
																@endif
															@else
																<td>
																	<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" class="form-control sgst gst_rcm_valid" value="@if(!empty($po_item->sgst)) {{ $po_item->sgst }}@endif" onkeyup="gst_change(this.value, {{ $key }})">
																	
																</td>
																<td>
																	<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" class="form-control cgst gst_rcm_valid" value="@if(!empty($po_item->cgst)) {{ $po_item->cgst }}@endif" onkeyup="gst_change(this.value, {{ $key }})">
																	
																</td>
																<td>
																	<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" class="form-control igst gst_rcm_valid" value="@if(!empty($po_item->igst)) {{ $po_item->igst }}@endif" onkeyup="gst_change(this.value, {{ $key }})">
																	
																</td>
															@endif
															<td>
																<input class="form-control" style="width:100px" name="item[{{ $key }}][qty]" id="qty_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $po_item->po_qty }}" <?php if(isset($po->isGenerateFromQuote) && $po->isGenerateFromQuote == 1) { echo 'max='.$po_item->quotation_qty; } ?>>
															</td>
															<td>
																@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
																	<input class="form-control" style="width:100px"  name="item[{{ $key }}][rate]" id="rate_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})" onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $po_item->rate }}" />
																@else
																	<input type="hidden" name="item[{{ $key }}][rate]" id="rate_{{ $key }}" value="{{ $po_item->rate }}">
																	{{ $po_item->rate }}
																@endif
															</td>
															<td>
																@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
																	<select class="form-control select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[{{ $key }}][uom]" id="uom_{{ $key }}" required="">
																	<option value="" >Select UOM</option>
																	@if(!empty($UOMList))
																		@foreach($UOMList as $value)
																			@if(isset($po_item->uom) && ($po_item->uom == $value['para_id']))
																				<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
																			@else
																				<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																			@endif
																		@endforeach
																	@endif
																	</select>
																@else
																	@if(!empty($UOMList))
																		@foreach($UOMList as $value)
																			@if(isset($po_item->uom) && ($po_item->uom == $value['para_id']))
																				{{$value['para_value']}}
																				<input type="hidden" name="item[{{ $key }}][uom]" value="{{$value['para_id']}}">
																			@endif
																		@endforeach
																	@endif
																@endif
															</td>
															<td>
																<input type="text" name="item[{{ $key }}][gross]" id="gross_{{ $key }}" readonly class="form-control-plaintext grossAmt" value="{{ $po_item->gross_amount }}"/>
															</td>
															<td>
																<input type="text" name="item[{{ $key }}][gst]" id="gst_{{ $key }}" readonly class="form-control-plaintext gstAmt" value="{{ $po_item->gst_amount }}"/>
															</td>
															<td>
																<input type="text" name="item[{{ $key }}][net]" id="net_{{ $key }}" readonly class="form-control-plaintext netAmt" value="{{ $po_item->net_amount }}"/>
															</td>
															@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
																<td>
																	<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="{{$key}}"><i class='fa fa-trash fa-lg'></i></button>
																</td>
															@endif
														</tr>
													@endforeach
												</tbody>
												@endisset -->
												@isset($po->vendor_po_item)
												<div class="item-body">
				@foreach ($po->vendor_po_item as $key => $po_item)
				<div class="po_data mb-0" data-repeater-list="group-a">
					<div class="repeater-wrapper pt-0 pt-md-1" data-repeater-item>
						<div class="d-flex border rounded position-relative pe-0 border-bottom-0">
							<div class="row row-centered pos p-3">
		    					<div class="col-lg-3 col-md-12 col-xs-12 col-centered">
		    						<p class="mb-0 repeater-title">ITEM / SERVICE</p>
		    						@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
										<select required class="form-control item_id mb-1" placeholder='Select Item' name="item[{{ $key }}][item_id]" id="item_id_{{ $key }}" onchange="itemChange(this.value, {{ $key }})">
											<option value="{{ $po_item->item_id }}" selected="selected">{{ $po_item->title }}</option>
										</select>
									@else
										<input type="hidden" class="item_id" name="item[{{$key}}][item_id]" id="q_item_id_{{$key}}" value="{{ $po_item->item_id }}">
										<label id="item_title_{{ $key }}" class="form-control-plaintext">{{ $po_item->title }}</label>
									@endif
									<input type="hidden" name="item[{{$key}}][temp_item_id]" id="temp_item_id_{{$key}}" value="{{ $po_item->temp_item_id }}">
									<input type="hidden" name="item[{{$key}}][name]" id="item_name_{{$key}}" value="{{ $po_item->title }}">
		    					</div>
		    					<div class="col-lg-3 col-md-12 col-xs-12 col-centered">
		    						<p class="mb-0 repeater-title">HSN/SAC Code</p>
			    					@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
										<select class="form-control hsn_code mb-3" placeholder='Select HSN Code' id="hsn_id_{{$key}}" name="item[{{$key}}][hsn_code_id]" onchange="hsnCodeChange(this.value, {{$key}})" required>
											@if($po_item->hsn_code_id )
												<option value="{{ $po_item->hsn_code_id }}" selected="selected">{{ $po_item->hsn_code }}</option>
											@endif
										</select>
									@else
										<input type="hidden" name="item[{{$key}}][hsn_code_id]" id="hsn_data_id_{{$key}}" value="{{ $po_item->hsn_code_id }}">
										<label id="hsn_code_{{ $key }}" class="form-control-plaintext">{{ $po_item->hsn_code }}</label>
									@endif
		    					</div>
		    					<div class="col-lg-6 col-md-12 col-xs-12 col-centered">
		    						<p class="mb-0 repeater-title">DESCRIPTION</p>
		    						@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote))
										<textarea name="item[{{ $key }}][description]" id="description_{{ $key }}" class="form-control description text-center mb-1" value="" >{{ $po_item->description }}</textarea>
									@else
										<input type="hidden" name="item[{{ $key }}][description]" id="description_{{ $key }}" value="{{ $po_item->description }}">
										{{ $po_item->description }}
									@endif
		    					</div>
		    					@if(isset($po->regional_segment) && $po->regional_segment != 2)
									@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote))
										@if(isset($vendor->gst_registerd) && (!empty($vendor->gst_registerd)))
											@php
												$min_value 	= ($po->rcm_applicable == 1)?0:1;
												$max_value 	= 14;
												$max_igst 	= 28;
											@endphp
											@if(isset($po->same_state_flag) && ($po->same_state_flag == 1))
						    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
						    						<p class="mb-0 repeater-title">SGST(%)</p>
						    						<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control sgst gst_rcm_valid mb-1" onkeyup="gst_change(this.value, {{ $key }})" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->sgst }}" required="true"/>
						    					</div>
						    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
						    						<p class="mb-0 repeater-title">CGST(%)</p>
						    						<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control cgst gst_rcm_valid" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->cgst }}" onkeyup="gst_change(this.value, {{ $key }})" required="true"/>
						    					</div>
						    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
						    						<p class="mb-0 repeater-title">IGST(%)</p>
						    						<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="28" min="0" class="form-control igst gst_rcm_valid" min="{{$min_value}}" max="{{$max_igst}}"  value="{{ $po_item->igst }}" />
						    					</div>
											@else
												<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
						    						<p class="mb-0 repeater-title">SGST(%)</p>
						    						<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)"  max="14" min="0" class="form-control sgst gst_rcm_valid mb-1" onkeyup="gst_change(this.value, {{ $key }})" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->sgst }}" readonly/>
						    					</div>
						    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
						    						<p class="mb-0 repeater-title">CGST(%)</p>
						    						<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control cgst gst_rcm_valid" min="{{$min_value}}"  max="{{$max_value}}" value="{{ $po_item->cgst }}" onkeyup="gst_change(this.value, {{ $key }})" readonly/>
						    					</div>
						    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
							                		<p class="mb-0 repeater-title">IGST(%)</p>
							                		<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="28" min="0" class="form-control igst gst_rcm_valid" min="{{$min_value}}" max="{{$max_igst}}"  value="{{ $po_item->igst }}" onkeyup="gst_change(this.value, {{ $key }})" required="true"/>
							                	</div>
											@endif
										@else
											<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
					    						<p class="mb-0 repeater-title">SGST(%)</p>
					    						<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control sgst gst_rcm_valid mb-1" readonly value="@if(!empty($po_item->sgst)) {{ $po_item->sgst }}@endif"/>
					    					</div>
					    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
					    						<p class="mb-0 repeater-title">CGST(%)</p>
					    						<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control cgst gst_rcm_valid" readonly value="@if(!empty($po_item->cgst)) {{ $po_item->cgst }}@endif" />
					    					</div>
					    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
						                		<p class="mb-0 repeater-title">IGST(%)</p>
						                		<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="28" min="0" class="form-control igst gst_rcm_valid" readonly value="@if(!empty($po_item->igst)) {{ $po_item->igst }}@endif"/>
						                	</div>
										@endif
									@else
										<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
				    						<p class="mb-0 repeater-title">SGST(%)</p>
				    						<input type="text" name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control sgst gst_rcm_valid mb-1" value="@if(!empty($po_item->sgst)) {{ $po_item->sgst }}@endif" onkeyup="gst_change(this.value, {{ $key }})">
				    					</div>
				    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
				    						<p class="mb-0 repeater-title">CGST(%)</p>
				    						<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="14" min="0" class="form-control cgst gst_rcm_valid" value="@if(!empty($po_item->cgst)) {{ $po_item->cgst }}@endif" onkeyup="gst_change(this.value, {{ $key }})">
				    					</div>
				    					<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
				    						<p class="mb-0 repeater-title">IGST(%)</p>
				    						<input type="text" name="item[{{ $key }}][igst]" id="igst_{{ $key }}" onkeydown="ValidateDecimalInputs(this, 2, 2)" max="28" min="0" class="form-control igst gst_rcm_valid" value="@if(!empty($po_item->igst)) {{ $po_item->igst }}@endif" onkeyup="gst_change(this.value, {{ $key }})">
				    					</div>
									@endif
								@endif
								<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
									<p class="mb-0 repeater-title">QTY</p>
									<input class="form-control" name="item[{{ $key }}][qty]" id="qty_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $po_item->po_qty }}" <?php if(isset($po->isGenerateFromQuote) && $po->isGenerateFromQuote == 1) { echo 'max='.$po_item->quotation_qty; } ?>>
								</div>
								<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
									<p class="mb-0 repeater-title">RATE</p>
									@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
										<input class="form-control" name="item[{{ $key }}][rate]" id="rate_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})" onkeydown="ValidateDecimalInputs(this, 7, 4)" value="{{ $po_item->rate }}" />
									@else
										<input type="hidden" name="item[{{ $key }}][rate]" id="rate_{{ $key }}" value="{{ $po_item->rate }}">
										{{ $po_item->rate }}
									@endif
								</div>
								<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
									<p class="mb-0 repeater-title">UOM</p>
									@if(isset($po->isGenerateFromQuote) && (!$po->isGenerateFromQuote)) 
										<select class="form-control select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[{{ $key }}][uom]" id="uom_{{ $key }}" required="">
										<option value="" >Select UOM</option>
										@if(!empty($UOMList))
											@foreach($UOMList as $value)
												@if(isset($po_item->uom) && ($po_item->uom == $value['para_id']))
													<option value="{{$value["para_id"]}}" selected>{{$value['para_value']}}</option>
												@else
													<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
												@endif
											@endforeach
										@endif
										</select>
									@else
										@if(!empty($UOMList))
											@foreach($UOMList as $value)
												@if(isset($po_item->uom) && ($po_item->uom == $value['para_id']))
													{{$value['para_value']}}
													<input type="hidden" name="item[{{ $key }}][uom]" value="{{$value['para_id']}}">
												@endif
											@endforeach
										@endif
									@endif
								</div>				
								<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
									<p class="mb-0 repeater-title">GROSS AMT.</p>
									<input type="text" name="item[{{ $key }}][gross]" id="gross_{{ $key }}" readonly class="form-control-plaintext grossAmt" value="{{ $po_item->gross_amount }}"/>
								</div>
								<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
									<p class="mb-0 repeater-title">GST AMT.</p>
									<input type="text" name="item[{{ $key }}][gst]" id="gst_{{ $key }}" readonly class="form-control-plaintext gstAmt" value="{{ $po_item->gst_amount }}"/>
								</div>
								<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
									<p class="mb-0 repeater-title">NET AMT.</p>
									<input type="text" name="item[{{ $key }}][net]" id="net_{{ $key }}" readonly class="form-control-plaintext netAmt" value="{{ $po_item->net_amount }}"/>
								</div>
							</div>
							<div class="d-flex flex-column align-items-center justify-content-between border-start p-1">
								<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="${i}"><i class='fa fa-close fa-lg'></i>
								</button>
							</div>
						</div>
					</div>
				</div>
				@endforeach
												</div>
												@endisset
												<tbody>
													<tr>
														<td colspan="11" class="text-right"><strong>Gross Amount</strong> </td>
														<td colspan="2"><strong id="grossAmt">{{ $po->gross_amount }}</strong></td>
													</tr>
													<tr>
														<td colspan="11" class="text-right"><strong>GST Amount</strong> </td>
														<td colspan="2"><strong id="gstAmt">{{ $po->gst_amount }}</strong></td>
													</tr>
													@if(DISCOUNT_FLAG == 1)
													<tr>
														<td colspan="11" class="text-right"><strong>{{ __('company::vendor_po.discount_amount') }}</strong> </td>
														<td colspan="2"><input type="text" id="discount" name="discount_amount" value="{{ $po->discount_amount }}" class="form-control input-sm" data-numberonly></td>
													</tr>
													@endif
													<tr>
														<td colspan="11" class="text-right"><strong>Total Amount</strong> </td>
														<td colspan="2"><strong id="netAmt">{{ $po->net_amount }}</strong></td>
													</tr>
													<tr>
														<td colspan="2" id="blank_td"></td>
														<td colspan="2" align="left" id="adv_yes_no">
															<label><strong> Advance</strong></label>
															<div class="">
																<div class="form-check form-check-inline">
																	<label class="form-check-label" for="is_advance_yes">
																		<input class="form-check-input" type="radio" name="is_advance" id="is_advance_yes" value="1"  @if (isset($po->advance_type) && (!empty($po->advance_type))) {{ 'checked' }} @endif> Yes
																	</label>
																</div>
																<div class="form-check form-check-inline">
																	<label class="form-check-label" for="is_advance_no">
																		<input class="form-check-input" type="radio" name="is_advance" id="is_advance_no" value="0" @if (isset($po->advance_type) && (empty($po->advance_type))) checked @endif> NO
																	</label>
																</div>
																<span class="text-danger visible">{{ $errors->first('is_advance_yes') }}</span>
															</div>
														</td>
														<td colspan="2" class="adv_detail_view" id="adv_type_data">
															<label class="form-label" for="adv_type"><strong><span class="text-danger">*</span> Advance Type</strong></label>
															<select class="form-control select2" data-placeholder="Select Type" name="adv_type" id="adv_type">
																<option value="" >Select Type</option>
																@foreach($AdvanceType as $key=>$value)
																	<option value="{{$value["para_id"]}}" @if (isset($po->advance_type) && ($po->advance_type == $value["para_id"])) selected @endif >{{$value['para_value']}}</option>
																@endforeach
															</select>
														</td>
														<td colspan="2" class="adv_detail_view"  id="adv_amt_data">
															<label class="form-label" for="adv_amt"><strong><span class="text-danger">*</span> Advance Amt.</strong></label>
															<input type="text" value="" class="form-control " id="adv_amt" name="adv_amt" value="{{ $po->advance_amount }}">
														</td>
														<td colspan="3" class="text-right" id="adv_final_amt"><strong>Advance Amt.</strong> </td>
														<td colspan="2"><strong id="advAmt">{{ $po->adv_per_amount }}</strong></td>
													</tr>
													<tr>
														<td colspan="11" class="text-right"><strong>Net Amount</strong> </td>
														<td colspan="2"><strong id="totalAmt">{{ $po->total_amount }}</strong></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</fieldset>
							</div>
						</div>
						<div class="row">
							<fieldset class="fieldset-border">
								<legend class="fieldset-legend bg-dark">Terms and Condition</legend>
								<div class="row">
									<div class="col-md-12">
										<div class="mb-1">
											<div id="full-container">
												<div class="editor"></div>
											</div>
											<textarea id="terms_condition" class="d-none" name="terms_condition">{!! $po->terms_condition !!}</textarea>
										</div>
									</div>
								</div>
							</fieldset>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="row">
					<div class="col-md-12 my-2">
						<div class="mb-1 text-center">
							<button type="submit" id="generate_po_button" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save</button>
							<a type="button" href="{{ route('company.po.index') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</section>
<!-- /Modern Horizontal Wizard -->
@endsection

@include('company::layouts.panels.formvalidation')

@push('vendor-js')
<script src="{{ asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>
@endpush

@push('page-js')
{{-- <script src="{{ asset('assets/js/scripts/forms/form-repeater.js') }}"></script> --}}
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-quill-editor.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/katex.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.bubble.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/editors/quill/quill.snow.css') }}">
<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/katex.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/quill.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/vendors/js/editors/quill/highlight.min.js') }}"></script>
<script>
	var quill = new Quill('#full-container', {
	  modules: {
	    toolbar: [
	      [{ header: [1, 2, 3, 4, 5, 6,  false] }],
	      ['bold', 'italic', 'underline','strike'],
	      [{ 'script': 'sub'}, { 'script': 'super' }],
	      [{ 'list': 'ordered'}, { 'list': 'bullet' }],
	      ['clean']
	    ]
	  },
	  placeholder: 'Enter text here',
	  theme: 'snow'  // or 'bubble'
	});
	$("document").ready(function(){
		$('.ql-editor').html($('#terms_condition').val());

	})
	$('#fp-range').flatpickr({
		altInput: true,
		altFormat: "Y-m-d",
		dateFormat: "Y-m-d",
		allowInput: false,
		minDate: "{{ date('Y-m-d') }}"
	});
	$("#form_po_register").on("submit",function() {
		$('#terms_condition').val($(".ql-editor").html())
	});
	$("#generate_po_button").on("click",function(e) {
		e.preventDefault();
		var itemArray 	= [];
		var po_id 		= $('input[name="po_id"]').val();
		var vendor_id 	= $("#vendor_id").val();
		var company_branch_id = $('input[name="shipping_address_id"]').val();
		var items 		= $(".item_id");
		for(var i = 0; i < items.length; i++){
			if($(items[i]).val() > 0){
				itemArray.push($(items[i]).val());
			}
		}
		if (itemArray.length > 0) {
			$.ajax({
				type: "POST",
				url: "{{ route('company.po.check_exist_item') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				data: {itemArray: itemArray, po_id: po_id, vendor_id: vendor_id, company_branch_id: company_branch_id,web:1},
				success: function(result) {
					console.log(result);
					var poView = '';
					if(result.data.length > 0){
						poView += result.data;
					}
					poView += '<textarea name="duplication_remark" id="duplication_remark" class="swal2-textarea" placeholder="Enter Remark"></textarea>';
					if(result.count > 0){
						Swal.fire({
							title: 'Same Item Detected',
							text: 'Are you sure you want to generate PO for same Item?',
							html: poView,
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
								var remark 		= $("#duplication_remark").val();
								if(remark.length > 0){
									$("#item_duplication_remark").val(remark);
									$("#form_po_register").submit();
									return true;
								} else {
									MyApp.alert({type:'error',message:'Please enter remark.'});
									return false;
								}
								return true;
							} else {
								return false;
							}
						})
					} else {
						$("#form_po_register").submit();
						return true;
					}
				},
				error: function(jqXhr){
					
				}
			});
		} else {
			$("#form_po_register").submit();
			return true;
		}
	});
	var vendor_gst_state_code = '{{ $po->ven_state_code }}';
	var branch_gst_state_code = '{{ $po->com_state_code }}';
	var addMoreCount = '{{ isset($po->vendor_po_item) ? count($po->vendor_po_item) - 1 : 0 }}'

	if ($('input[name="rcm_applicable"]:checked').val() == 1) {
		$('.igst').val('');
		$('.cgst').val('');
		$('.sgst').val('');
		$('.sgst').prop('disabled', true);
		$('.cgst').prop('disabled', true);
	} else {
		if (vendor_gst_state_code && branch_gst_state_code && vendor_gst_state_code == branch_gst_state_code) {
			$('.cgst').prop('required', true);
			$('.sgst').prop('required', true);
			$('.igst').prop('disabled', true);
		} else {
			$('.cgst').prop('disabled', true);
			$('.sgst').prop('disabled', true);
			$('.igst').prop('required', true);
		}
	}

	@isset($vendor)
		$('.vendor_information').empty()
		$('.vendor_information').html(`<small>Address  : {{ $vendor->address }}</small></br> <small>City  : {{ $vendor->city_name }}</small></br> <small>State /Country  : {{ $vendor->state_name . ', ' . $vendor->country_name}}</small></br> <small>Mobile  : {{ $vendor->mobile }}</small></br>`);
	@endisset
	@isset($po)
	$('.full_address').html(`<input type="hidden" name="branch_id" value="{{ $po->branch_id }}">
		<small>{{ $po->branch_address }}</small>`);
	$('.full_shipping_address').html(`<input type="hidden" name="shipping_address_id" value="{{ $po->shipping_address_id }}">
		<small>{{ $po->shipping_address }}</small>`);
	@endisset

	$('.adv_detail_view').hide();
	$('#adv_type').hide();
	$('#adv_amt').hide();
	$('#advance_detail').hide()
	
	function uomList(){
		$('[id^=uom_]').select2({
			allowClear: true,
			dropdownParent: $('.table-responsive'),
		});
	}
	$(function() {
		$("#adv_type").select2({
			dropdownParent: $('.table-responsive')
		});
		
		$('#branch_id').select2({
			templateSelection: function(data) {
				if(data.gst_state_code!=undefined && data.gst_state_code > 0){
					branch_gst_state_code = data.gst_state_code;
					$('.full_address').empty().html(`<input type="hidden" name="branch_id" value="${data.id}"></br> <small>${data.full_address}</small>`);
				}else{
					branch_gst_state_code = '{{ $po->state_code }}';
				}
				check_vendor_gst_and_branch_gst();
				return data.text;
			},
			ajax: {
				url: "{{ route('company.branch.list') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				data: function(params) {
					var query = {terms: params.term,is_billing:1}
					return query;
				},
				processResults: function(data) {
					return {
						results: $.map(data.data, function(e) {
							return {
								id: e.id,
								text: e.ho_name,
								full_address: e.full_address,
								gst_state_code:e.gst_state_code
							}
						})
					}
				}
			}
		});

		$('#shipping_address_id').select2({
			templateSelection: function(data) {
				if(data.full_address){
					$('#shipping_info_title').show();
				}
				$('#shipping_address_id').val(data.id);
				$('.full_shipping_address').text(data.full_address);
				if(data.gst_state_code!=undefined && data.gst_state_code==null){
					branch_gst_state_code = data.gst_state_code;
					MyApp.alert({type:'info',message:'Branch State Not Exits'});
				}

				check_vendor_gst_and_branch_gst();
				return data.text;
			},
			ajax: {
				url: "{{ route('company.autoComplateCompanyBranch') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				data: function(params) {
					var query = {terms: params.term,is_billing:0}
					return query;
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(e) {
							return {
								text: e.ho_name,
								id: e.id,
								full_address: e.full_address,
								gst_state_code:e.gst_state_code
							}
						})
					}
				}
			}
		});

		$('#po_email').select2({
			tags: true,
			ajax: {
				url: "{{ route('company.user.autoComplateUserEmail') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				data: function(params) {
					var query = {terms: params.term}
					return query;
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(e) {
							return {
								text: e.email,
								id: e.email,
							}
						})
					}
				}
			}
		});

		@if(isset($po->po_email) && !empty($po->po_email))
			var poEmail = '<?php echo (isset($po->po_email) && !empty($po->po_email))? json_encode(explode(",", $po->po_email)) :[]; ?>';
			if(poEmail && poEmail.length > 0){
				var PreSelectedEmail = $('#po_email');
				var selectedValues = new Array();
				$.each(JSON.parse(poEmail), function(key, email) {
					var option = new Option(email,email, true, true);
					PreSelectedEmail.append(option).trigger('change');
					
				});
			}
		@endif

		$('#internal_users').select2({
			tags: true,
			ajax: {
				url: "{{ route('company.user.autoComplateDepartmentUser') }}",
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				data: function(params) {
					var query = {terms: params.term}
					return query;
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(e) {
							return {
								text: e.name,
								id: e.id,
							}
						})
					}
				}
			}
		});

		@if(isset($po->internal_users) && !empty($po->internal_users))
			var internalUser = '<?php echo (isset($po->internal_users) && !empty($po->internal_users))? json_encode($po->internal_users) :[]; ?>';
			if(internalUser && internalUser.length > 0){
				var PreSelectedEmail = $('#internal_users');
				var selectedValues = new Array();
				$.each(JSON.parse(internalUser), function(key, uname) {
					//$('#internal_users').val(85).trigger('change');
					var option = new Option(uname.name,uname.id, true, true);
					PreSelectedEmail.append(option).trigger('change');
				});
			}
		@endif

		$('#service_data').select2({
			tags: true,
			ajax: {
				url: "{{ route('company.vendor.services.dropdown') }}",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				dataType: 'json',
				type: "POST",
				data: function(params) {
					var query = {terms: params.term,vendor_id:<?php echo $vendor_id; ?>,fromPO:1,web:1}
					return query;
				},
				processResults: function(data) {
					var response 	= $.map(data, function (serviceData) {
						serviceData.id 		= serviceData.id;
						serviceData.text 	= serviceData.service_name;
						return serviceData;
					});
					return {
						results: response
					}
				}
			}
		});

		@if (isset($po) && (!empty($po->id)))
			var serviceData = '<?php echo (isset($po->vendor_services))? json_encode($po->vendor_services):[]; ?>';
			if(serviceData && serviceData.length > 0){
				var PreSelectedServices = $('#service_data');
				var selectedValues = new Array();
				$.each(JSON.parse(serviceData), function(key, service) {
					var option = new Option(service.service_name,service.id, true, true);
					PreSelectedServices.append(option).trigger('change');
				});
			}
		@endif

		$('input[name="is_advance"]').change(function(e) {
			if ($('input[name="is_advance"]:checked').val() == true) {
				$('.adv_detail_view').show();
				$('#adv_type').show();
				$('#adv_amt').show();
				$('#adv_type').prop('required', true);
				$('#adv_amt').prop('required', true);
				$('#blank_td').removeAttr('colspan','6');				
				$('#blank_td').attr('colspan','2');
				$('#adv_amt').val("{{ $po->advance_amount }}");
			} else {
				$('.adv_detail_view').hide();
				$('#adv_type').hide();
				$('#adv_amt').hide();
				$('#blank_td').removeAttr('colspan','2');
				$('#blank_td').attr('colspan','6');
				
				$('#adv_type').prop('required', false);
				$('#adv_amt').prop('required', false);

				$('#adv_amt').val("{{ $po->advance_amount }}");
			}
		});

		@if(isset($po->advance_type))
			$('input[name="is_advance"]').trigger('change');
		@endif

		MyApp.Submit({
			form: "#form_po_register"
		});

		$('.invoice').on('click','.delete_row', function () {
			if($('.delete_row').length >1){
				$(this).closest('div.po_data').remove();
			}else{
				MyApp.alert({type:'warning',message:'PO in Minimum one Item is Required'});
			}
			deleteRowAmtUpdate()
		})

		$("#add_more").on('click',function(){
			addMoreCount++
			if(addMoreCount!=1) {
				var label = $('body').find('label.error');
				if(label.length!=0) {
					$('label.error').remove();
				}
			}
			var i = $(this).attr('data-child');
			i++;

			$(this).attr('data-child', i);

			html=`<div class="po_data mb-0" data-repeater-list="group-a">
				    <div class="repeater-wrapper pt-0 pt-md-1" data-repeater-item>
				    	<div class="d-flex border rounded position-relative pe-0 border-bottom-0">
				    		<div class="row row-centered pos p-3">
				    			<div class="col-md-12 col-lg-3 col-xs-12 col-centered">
				                    <p class="mb-0 repeater-title">ITEM / SERVICE</p>
				                    <select required class="form-control item_id" placeholder='Select An Item' name="item[${i}][item_id]" id="item_id_${i}" onchange="itemChange(this.value, ${i})">
										<option value="">Add Item / Service</option>
									</select>	
									<input type="hidden" name="item[${i}][name]" id="item_name_${i}">
									<span class="finalize_msg"></span>									
				                </div>
				                <div class="col-md-12 col-lg-3 col-xs-12 col-centered">
				                    <p class="mb-0 repeater-title">HSN/SAC CODE</p>
				                    <select class="form-control hsn_code" placeholder='Enter HSN/SAC Code' id="hsn_id_${i}" name="item[${i}][hsn_code_id]" onchange="hsnCodeChange(this.value, ${i})" required>
										<option value="">Enter HSN/SAC Code</option>
									</select>
				                </div>
				                <div class="col-lg-6 col-md-12 col-xs-12 col-centered">
				                 	<p class="mb-0 repeater-title">DESCRIPTION</p>
				                    <textarea name="item[${i}][description]" id="description_${i}" class="form-control description text-center mb-1" value="" ></textarea>
				                </div>
				                <div class="col-md-12 col-lg-2 col-xs-12 col-centered domestic">
				                 	<p class="mb-0 repeater-title">SGST(%)</p>
				                    <input type="text" name="item[${i}][sgst]" id="sgst_${i}" maxlength="2" max="14" min="0" class="form-control sgst gst_rcm_valid mb-1"/>
				                </div>
				                <div class="col-md-12 col-lg-2 col-xs-12 col-centered domestic">
				                 	<p class="mb-0 repeater-title">CGST(%)</p>
				                    <input type="text" name="item[${i}][cgst]" id="cgst_${i}" maxlength="2" max="14" min="0" class="form-control cgst gst_rcm_valid mb-1"/>
				                </div>
				                <div class="col-md-12 col-lg-2 col-xs-12 col-centered domestic">
				                 	<p class="mb-0 repeater-title">IGST(%)</p>
				                    <input type="text" name="item[${i}][igst]" id="igst_${i}" maxlength="2" max="28" min="0" class="form-control igst gst_rcm_valid mb-1"/>
				                </div>
			                    <div class="col-md-12 col-lg-2 col-xs-12 col-centered">
			                  		<p class="mb-0 repeater-title">QTY</p>
									<input class="form-control" name="item[${i}][qty]" id="qty_${i}" onkeyup="qtyRateChange(this.value, ${i})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" />
			                  	</div>
			                  	<div class="col-md-12 col-lg-2 col-xs-12 col-centered">
			                  		<p class="mb-0 repeater-title">RATE</p>
									<input class="form-control" name="item[${i}][rate]" id="rate_${i}" onkeyup="qtyRateChange(this.value, ${i})" onkeydown="ValidateDecimalInputs(this, 7, 4)" />
			                  	</div>
			                  	<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
			                  		<p class="mb-0 repeater-title">UOM</p>
			                    	<select class="form-control select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[${i}][uom]" id="uom_${i}" required="">
										<option value="">Select UOM</option>
										@if(!empty($UOMList))
											@foreach($UOMList as $key=>$value)
												<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
											@endforeach
										@endif
									</select>
			                  	</div>
			                  	<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
				                  	<span>GROSS AMT.</span>
	    							<input type="text" name="item[${i}][gross]" id="gross_${i}" readonly class="form-control-plaintext" value="0.00" />
				                 </div>
			                  	<div class="col-lg-2 col-md-12 col-xs-12 col-centered domestic">
				                  	<span>GST AMT.</span>
	    							<input type="text" name="item[${i}][gst]" id="gst_${i}" readonly class="form-control-plaintext" value="0.00" />
			                  	</div>
			                  	<div class="col-lg-2 col-md-12 col-xs-12 col-centered">
				                  	<span>NET AMT.</span>
	    							<input type="text" name="item[${i}][net]" id="net_${i}" readonly class="form-control-plaintext" value="0.00" />
			                  	</div>
				        	</div>
				            <div class="d-flex flex-column align-items-center justify-content-between border-start p-1">
								<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="${i}"><i class='fa fa-close fa-lg'></i>
								</button>
							</div>
				    	</div>
				    </div>
				</div>`;
			$(".item-body").append(html).ready(function(){
				if(addMoreCount!=1) {
					if(label.length!=0) {
						$( "#form_po_register" ).submit();
					}
				}
			});
			i++;

			itemSelect();
			hsnSelect()
			uomList()
			check_vendor_regional()
			check_vendor_gst_and_branch_gst();
			// roleSelect();
		});
		itemSelect()
		hsnSelect()
		uomList()
		$('.item-body').on('click', '.delete_row', function() {
			if($('.delete_row').length >1){
				$(this).closest('div.po_data').remove();
			} else {
				MyApp.alert({type:'warning',message:'Minimum one Item is Required for PO Generation'});
			}
			deleteRowAmtUpdate()
		});
		$('#discount').keyup(function(e) {
			var netAmt 		= 0
			var grossAmt 	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($(this).val()) ? $(this).val() : 0)
			var adv_type 	= $('#adv_type').val();
			var adv_amt;
			var itemsLength = $('.item-body').find('tr').length
			netAmt 			= (grossAmt+gstAmt)-discount;

			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= (grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			netAmt 			= grossAmt - adv_amt;
			if(discount > grossAmt){
				MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
				$(this).val(
					function(index, value){
						return value.substr(0, value.length - 1);
				});
				netAmt 		= (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
			}
			$('#advAmt').html((adv_amt).toFixed(2));
			$('#netAmt').html((netAmt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
		})


		$("#adv_amt").keyup(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var itemsLength = $('.item-body').find('tr').length
			var adv_type 	= $('#adv_type').val()
			var adv_amt 	= 0

			netAmt 			= (grossAmt+gstAmt)-discount;
			var netAdvAmt 	= 0;
			netAdvAmt 		= grossAmt - adv_amt;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				if(advance > 100){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
					netAdvAmt = (grossAmt - adv_amt);
				}
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				if(advance > grossAmt){
					MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then Gross Amount.'});
					$(this).val(
						function(index, value){
							return value.substr(0, value.length - 1);
					});
					adv_amt = parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (grossAmt - advance);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))	
		});

	});

	function itemSelect(){

		$('[id^=item_id_]').select2({
			tags: true,
			ajax: {
				type: "POST",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				url: "{{ route('company.autoComplateVendorItem') }}",
				data: function(params) {
					var query = {terms: params.term}
					return query;
				},
				processResults: function(data) {
					
					return {
						results: $.map(data, function(itemData) {
							return {text: itemData.title,id: itemData.id,a_key:itemData.title}
						})
					};
				}
			}
		});
	}

	function itemChange(e, i) {
		var data = $("#item_id_"+i+" option:selected").text();
		if($("#item_id_"+i+" option:selected").attr('data-select2-tag') == "true"){
			$("#item_id_"+i+" option:selected").val("0");
			$("#item_name_"+i).val(data);
		}
	}

	function changeGstAmt(){
		$("[id^='hsn_id_']").each(function() {
			var id = $(this).attr('id');
			id = id.replace("hsn_id_",'');
			var hsn_code = $('#hsn_id_'+id).val();
			hsnCodeChange(hsn_code,id);
		});
	}

	function hsnSelect() {
		$('[id^=hsn_id_]').select2({
			ajax: {
				type: "POST",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				url: "{{ route('company.autoComplateItemHSN') }}",
				minLength: 3,
				data: function(params) {
					var query = {terms: params.term}
					return query;
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(hsnData) {
							return {text: hsnData.hsn_code,id: hsnData.id}
						})
					};
				}
			}
		});
	}

	function hsnCodeChange(e, i)
	{
		var vendor_id = $("#vendor_id").val();
		$.ajax({
			type: "POST",
			url: "{{ route('company.hsncode') }}",
			headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
			data: {hsncode_id: e,'web':1,'vendor_id':vendor_id},
			success: function(data) {
				if (vendor_gst_state_code && branch_gst_state_code && vendor_gst_state_code == branch_gst_state_code) {
					if(data.gst_registered && data.gst_registered == 1) {
						$('#cgst_' + i).prop('disabled', false);
						$('#sgst_' + i).prop('disabled', false);
						$('#cgst_' + i).prop('required', true);
						$('#sgst_' + i).prop('required', true);
						$('#igst_' + i).prop('disabled', true);
					} else {
						$('#cgst_' + i).prop('disabled', true);
						$('#sgst_' + i).prop('disabled', true);
						$('#igst_' + i).prop('disabled', true);
					}
				} else {
					if(data.gst_registered && data.gst_registered == 1) {
						$('#cgst_' + i).prop('disabled', true);
						$('#sgst_' + i).prop('disabled', true);
						$('#igst_' + i).prop('disabled', false);
						$('#igst_' + i).prop('required', true);
					} else {
						$('#cgst_' + i).prop('disabled', true);
						$('#sgst_' + i).prop('disabled', true);
						$('#igst_' + i).prop('disabled', true);
					}
				}
				qtyRateChange(e, i)
			}
		})
	}

	function deleteRowAmtUpdate() {
		var grossAmt    = 0
		var gstAmt      = 0
		var netAmt      = 0
		var itemsLength = $('.invoice').find('.row').length
		var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
		var adv_amt 	= parseFloat($('#adv_amt').val() ? $('#adv_amt').val() : 0)
		for (let index = 0; index <= addMoreCount; index++) {
			grossAmt= grossAmt + parseFloat($('#gross_'+index).val() ? $('#gross_'+index).val() : 0)
			gstAmt 	= gstAmt + parseFloat($('#gst_'+index).val() ? $('#gst_'+index).val() : 0)
			netAmt 	=  netAmt + parseFloat($('#net_'+index).val() ? $('#net_'+index).val() : 0)
		}
		$('#grossAmt').html(grossAmt.toFixed(2))
		$('#gstAmt').html(gstAmt.toFixed(2))
		$('#netAmt').html((netAmt-discountAmt).toFixed(2))
		$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
		netAmt 		= $('#netAmt').html();
		if(netAmt == 0) {
			$('adv_amt').val('0');
			$('advAmt').html('0');
		}
	}

	function gst_change(val,i) {
		if ($('input[name="rcm_applicable"]:checked').val() == 1) {
			$('#igst_'+i).val('');
			$('#cgst_'+i).val('');
			$('#sgst_'+i).val('');
		} else {
			if (vendor_gst_state_code && branch_gst_state_code && vendor_gst_state_code == branch_gst_state_code) {
				$('#cgst_' + i).prop('required', true);
				$('#sgst_' + i).prop('required', true);
				$('#igst_' + i).prop('disabled', true);
			} else {
				$('#cgst_' + i).prop('disabled', true);
				$('#sgst_' + i).prop('disabled', true);
				$('#igst_' + i).prop('required', true);
			}
		}
		qtyRateChange(val,i);
	}

	function qtyRateChange(val, i) {
		var rate 		= parseFloat($('#rate_'+i).val() ? $('#rate_'+i).val() : 0);
		var qty 		= parseFloat($('#qty_'+i).val() ? $('#qty_'+i).val() : 0);
		var igst 		= parseFloat($('#igst_'+i).val() ? $('#igst_'+i).val() : 0);
		var cgst 		= parseFloat($('#cgst_'+i).val() ? $('#cgst_'+i).val() : 0);
		var sgst 		= parseFloat($('#sgst_'+i).val() ? $('#sgst_'+i).val() : 0);
		var adv_type 	= $('#adv_type').val();
		if(rate !== '' && qty !== '') {
			var itemsLength = $('.invoice').find('.row').length
			var gross		= rate*qty
			var gst			= 0
			if((branch_gst_state_code && vendor_gst_state_code && branch_gst_state_code == vendor_gst_state_code)) {
				gst			= gross * (cgst + sgst)/100
			} else {
				gst			= gross * igst/100
			}
			var net			= gst + gross
			var grossAmt	= 0
			var gstAmt		= 0
			var netAmt		= 0
			var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			$('#gross_'+i).val(gross.toFixed(2));
			$('#gst_'+i).val(gst.toFixed(2));
			$('#net_'+i).val(net.toFixed(2));
			for (let index = 0; index <= addMoreCount; index++) {
				grossAmt = grossAmt + parseFloat($('#gross_'+index).val() ? $('#gross_'+index).val() : 0)
				gstAmt = gstAmt + parseFloat($('#gst_'+index).val() ? $('#gst_'+index).val() : 0)
				netAmt =  netAmt + parseFloat($('#net_'+index).val() ? $('#net_'+index).val() : 0)
			}
			$('#grossAmt').html(grossAmt.toFixed(2))
			$('#gstAmt').html(gstAmt.toFixed(2))
			$('#netAmt').html((netAmt-discountAmt).toFixed(2))

			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= grossAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
		}
	}

	function ValidateDecimalInputs(e,before_decimal,after_decimal) {
		var beforeDecimal =before_decimal;
		var afterDecimal = after_decimal;
		$('#'+e.id).on('input', function () {
			this.value = this.value
				.replace(/[^\d.]/g, '')
				.replace(new RegExp("(^[\\d]{" + beforeDecimal + "})[\\d]", "g"), '$1')
				.replace(/(\..*)\./g, '$1')
				.replace(new RegExp("(\\.[\\d]{" + afterDecimal + "}).", "g"), '$1');
		});
	}

	function check_vendor_gst_and_branch_gst(){
		if(vendor_gst_state_code && branch_gst_state_code){
			$('.invoice .row').each(function(i,e){
				if($('#item_id_'+i).val()){
					$('#item_id_'+i).change();
					$('#rate_'+i).change();
				}
			});
			changeGstAmt();
		}
	}

	$("#adv_type").change(function(e){
		var netAmt 		= 0;
		var ad 			= 0;
		var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
		var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
		var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
		var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
		var itemsLength = $('.item-body').find('tr').length
		var adv_type 	= $('#adv_type').val()
		var adv_amt 	= 0;
		netAmt 			= (grossAmt+gstAmt)-discount;
		var netAdvAmt 	= 0;
		netAdvAmt 		= netAmt - adv_amt;
		if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
			adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			if(advance > 100){
				MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
				$(this).val(
					function(index, value) {
						return value.substr(0, value.length - 1);
				});
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				netAdvAmt = (netAmt - adv_amt);
			}
		} else {
			adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			if(advance > grossAmt){
				MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then Gross Amount.'});
				$(this).val(
					function(index, value){
						return value.substr(0, value.length - 1);
				});
				adv_amt = parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				netAdvAmt = (netAmt - advance);
			}
		}
		$('#advAmt').html((adv_amt).toFixed(2))
		$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
	});

	/** related to RCM VALIDATION for GST Calculation */
	$(".gst_rcm_valid").blur(function(){
		if ($(".rcm_applicable_yes").prop("checked")) {
			$('.gst_rcm_valid').each(function(i,e) {
				$(this).val('');
			});
			$('tbody.item-body tr').each(function(i,e) {
				if($('#item_id_'+i).val()) {
					qtyRateChange($(this),i);
				}
			});
		}
	});

	function check_vendor_regional(){
		var regional_segment = $("#regional_segment").val();
		if(regional_segment == 2) {
			$(".domestic").each(function(){
				$(this).hide();
			});
		}
	}

	$("input:radio[id=rcm_applicable_yes]").click(function() {
		$('.gst_rcm_valid').each(function(i,e) {
			$(this).val('');
		});
		$('.cgst').prop('disabled', true);
		$('.sgst').prop('disabled', true);
		$('.igst').prop('disabled', true);
		$('.cgst').prop('required', false);
		$('.sgst').prop('required', false);
		$('.igst').prop('required', false);
		$('tbody.item-body tr').each(function(i,e) {
			if($('#item_id_'+i).val()) {
				qtyRateChange($(this),i);
			}
		});
	});
	$("input:radio[id=rcm_applicable_no]").click(function() {
		if (vendor_gst_state_code && branch_gst_state_code && vendor_gst_state_code == branch_gst_state_code) {
			console.log("SAME")
			$('.cgst').prop('required', true);
			$('.sgst').prop('required', true);
			$('.cgst').prop('disabled', false);
			$('.sgst').prop('disabled', false);
			$('.igst').prop('disabled', true);
		} else {
			console.log("NOT")
			$('.cgst').prop('disabled', true);
			$('.sgst').prop('disabled', true);
			$('.igst').prop('disabled', false);
			$('.igst').prop('required', true);
		}
	});
	/** ------------------------------------------------------------- */
</script>
@endpush
