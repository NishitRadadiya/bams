@extends('company::layouts/layout')

@section('title', 'Po Register')

@section('content')
<!-- Modern Horizontal Wizard -->
<section class="vendor-section">
	<form id="form_po_register" action="{{ route('company.po.POAmend') }}" method="POST" class="form-validation invoice-repeater" enctype="multipart/form-data" autocomplete="off">
		@csrf
		<input type="hidden" value="{{ $po->id }}" name="po_id">
		<input type="hidden" value="{{ $po->vendor_id }}" name="vendor_id">
		<input type="hidden" value="{{ $po->branch_id }}" name="branch_id">
		<input type="hidden" value="{{ $po->vendor_branch_id }}" name="vendor_branch_id">
		<input type="hidden" value="{{ (isset($amendeditFlag) ? $amendeditFlag : 0) }}" name="amendeditFlag">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-bottom">
						<h4 class="card-title">Edit Purchase Order</h4>
					</div>
					<div class="card-body my-2 py-50">
						<div class="row">
							<div class="col-md-5">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Vendor Detail</legend>
										<table class="table table-borderless">
											<tr>
												<th class="align-top">Vendor</th>
												<td class="align-top">{{$po->name}}</td>
											</tr>
											<tr>
												<th class="align-top">Mobile</th>
												<td class="align-top">{{$po->mobile}}</td>
											</tr>
											<tr>
												<th class="align-top">Address</th>
												<td class="align-top">{{$po->vendor_branch_address}}</td>
											</tr>
										</table>
									</fieldset>
								</div>
								@if(isset($po->po_expiry) && !empty($po->po_expiry))
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">PO Expiry</legend>
										<table class="table table-borderless">
											<tr>
												<th class="align-top">PO Expiry Date</th>
												<td class="align-top">{{$po->po_expiry}}</td>
											</tr>
										</table>
									</fieldset>
								</div>
								@endif
							</div>
							<div class="col-md-4">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Branch Details</legend>
										<table class="table table-borderless">
										<tr>
											<th class="align-top">Branch</th>
											<td class="align-top" id="company_name">{{$po->branch_name}}</td>
										</tr>
										<tr>
											<th class="align-top">Address</th>
											<td class="align-top" id="company_address">{{$po->full_address}}</td>
										</tr>
										@if(isset($po->shipping_address) && !empty($po->shipping_address))
										<tr>
											<th class="align-top">Shipping Address</th>
											<td class="align-top" id="company_address">{{$po->shipping_address}}</td>
										</tr>
										@endif
										</table>
									</fieldset>
								</div>
								@if(isset($po->documentList) && !empty($po->documentList[0]['document_url']))
									<div class="col-md-12">
										<fieldset class="fieldset-border">
											<legend class="fieldset-legend bg-dark">PO Documents</legend>
											<table class="table table-borderless">
												@foreach($po->documentList as $doc)
													<tr>
														<th>Document</th>
															<td><a href='{{ $doc["document_url"][0]["url"] }}' target="_blank"><i class="fa fa-picture-o" aria-hidden='true'></i></a></td>
													</tr>
												@endforeach
											</table>
										</fieldset>
									</div>
								@endif
							</div>
							<div class="col-md-3">
								<div class="col-md-12">
									@if(isset($user_type) && $user_type == COMPANY_USER_TYPE)
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Approval Matrix</legend>
										<table class="table table-borderless">
											<tr>
												<th>Created By</th>
												<?php $creater_title = "Department:-".$po->creater_department_name." Designation:-".$po->creater_designation_name." Mobile:-".$po->creater_mobile; ?>
												<td><a title="{{$creater_title}}" data-toggle="tooltip" class="text-primary view-details text-sm" data-service-type="W" ><b class="text-sm">{{ !empty($po->create_by_name)?$po->create_by_name:"-" }}</b></a></td>
											</tr>
												@if(isset($po->verify_by_name) && (!empty($po->verify_by_name)))
													<tr>
														<th>Verified By</th>
														<td>{{ !empty($po->verify_by_name)?$po->verify_by_name:"-" }}</td>
													</tr>
												@endif
												@if(isset($po->is_approve) && $po->is_approve == 1)
													@if(isset($po->approve_by_name) && (!empty($po->approve_by_name)))
														<tr>
															<th>Approved By</th>
															<td>{{ !empty($po->approve_by_name)?$po->approve_by_name:"-" }}</td>
														</tr>
													@endif
												@elseif(isset($po->is_approve) && ($po->is_approve == 2))
													@if(isset($po->approve_by_name) && (!empty($po->approve_by_name)))
														<tr>
															<th>Rejected By</th>
															<td>{{ !empty($po->approve_by_name)?$po->approve_by_name:"-" }}</td>
														</tr>
													@endif
												@endif
												@if(isset($po->checked_by_name) && (!empty($po->checked_by_name)))
													<tr>
														<th>Checked By</th>
														<td>{{ !empty($po->checked_by_name)?$po->checked_by_name:"-" }}</td>
													</tr>
												@endif
												@if(isset($po->is_capex_approve) && $po->is_capex_approve == 1)
													@if(isset($po->capex_approved_by_name) && (!empty($po->capex_approved_by_name)))
														<tr>
															<th>Capex Approved By</th>
															<td>{{ !empty($po->capex_approved_by_name)?$po->capex_approved_by_name:"-" }}</td>
														</tr>
													@endif
												@elseif(isset($po->is_capex_approve) && ($po->is_capex_approve == 2))
													@if(isset($po->capex_approved_by_name) && (!empty($po->capex_approved_by_name)))
														<tr>
															<th>Capex Rejected By</th>
															<td>{{ !empty($po->capex_approved_by_name)?$po->capex_approved_by_name:"-" }}</td>
														</tr>
													@endif
												@endif
												@if(isset($po->is_approve) && $po->is_approve == 2)
													@if(isset($po->remark) && (!empty($po->remark)))
														<tr>
															<th>Rejection Remark</th>
															<td>{{ !empty($po->remark)?$po->remark:"-" }}</td>
														</tr>
													@endif
												@elseif(isset($po->is_approve) && (($po->is_approve == 1 || $po->is_verify == 1 || $po->is_checked == 1) || $po->is_capex_approve != 2 ))
													@if($po->cost_type == CAPEX_PARAMETER && ($po->is_capex_approve != 2))
														@if(isset($po->remark) && (!empty($po->remark)))
															<tr>
																<th>Approve Remark</th>
																<td>{{ !empty($po->remark)?$po->remark:"-" }}</td>
															</tr>
														@endif
													@elseif($po->cost_type == OPEX_PARAMETER && $po->status != 2)
														@if(isset($po->remark) && (!empty($po->remark)))
															<tr>
																<th>Approve Remark</th>
																<td>{{ !empty($po->remark)?$po->remark:"-" }}</td>
															</tr>
														@endif
													@endif
												@endif
												@if(isset($po->status) && ($po->status == 2))
													<tr>
														<th>Rejection Remark</th>
														@if(isset($po->remark) && (!empty($po->remark)))
																<td>{{ !empty($po->remark)?$po->remark:"-" }}</td>
														@elseif(isset($po->capex_remark) && (!empty($po->capex_remark)))
															<td>{{ !empty($po->capex_remark)?$po->capex_remark:"-" }}</td>
														@endif
													</tr>
												@endif
												@if(isset($po->is_capex_approve) && ($po->is_capex_approve == 1))
													@if(isset($po->capex_remark) && (!empty($po->capex_remark)))
														<tr>
															<th>Capex Remark</th>
															<td>{{ !empty($po->capex_remark)?$po->capex_remark:"-" }}</td>
														</tr>
													@endif
												@endif
												@if(isset($po->material_received) && ($po->material_received == 1))
													@if(isset($po->material_received_remark) && (!empty($po->material_received_remark)))
														<tr>
															<th>Material/Service Received Remark</th>
															<td>{{ !empty($po->material_received_remark)?$po->material_received_remark:"-" }}</td>
														</p>
													@endif
													@if(isset($po->material_doc) && !empty($po->material_doc))
														@foreach($po->material_doc as $doc)
															<tr>
																<th>GRN Document</th>
																<td><a href='{{ $doc["url"] }}' target="_blank"><i class="fa fa-picture-o" aria-hidden='true'></i></a></td>
															</tr>
														@endforeach
													@endif
												@endif
										</table>
									</fieldset>
									@endif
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
												<thead>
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
													<th>ACTION</th>
												</thead>
												@isset($po->vendor_po_item)
												<tbody class="item-body">
													@foreach ($po->vendor_po_item as $key => $po_item)
														@if($po_item->amend_flag == 1)
															<input type="hidden" name="item[{{$key}}][id]" value="{{$po_item->id}}">
															<tr class="po_data{{$key}}">
																<td class="p-1" style="white-space: nowrap;">
																	<div>
																		<select required class="form-control item_id mb-1" placeholder='Select Item' name="item[{{ $key }}][item_id]" id="item_id_{{ $key }}" onchange="itemChange(this.value, {{ $key }})">
																			<option value="{{ $po_item->item_id }}" selected="selected">{{ $po_item->title }}</option>
																		</select>
																	</div>
																	<input type="hidden" name="item[{{$key}}][name]" id="item_name_{{$key}}">
																	<span class="finalize_msg"></span>
																</td>
																<td class="text-center">
																	<div>
																		<select class="form-control hsn_code mb-3" placeholder='Select HSN Code' id="hsn_id_{{$key}}" name="item[{{$key}}][hsn_code_id]" onchange="hsnCodeChange(this.value, {{$key}})" required>
																			@if($po_item->hsn_code_id )
																				<option value="{{ $po_item->hsn_code_id }}" selected="selected">{{ $po_item->hsn_code }}</option>
																			@endif
																		</select>
																	</div>
																</td>
																<td><textarea name="item[{{$key}}][description]" id="description_{{$key}}" class="form-control description text-center">{{$po_item->description}}</textarea></td>
																@if(isset($po_item->same_state_flag) && $po_item->same_state_flag== 1)
																	<td class="text-center"><input type="text" name="item[{{$key}}][sgst]" id="sgst_{{$key}}" class="form-control sgst" value="{{$po_item->sgst}}" max="14" min="0" required="true"/></td>
																	<td class="text-center"><input type="text" name="item[{{$key}}][cgst]" id="cgst_{{$key}}" class="form-control cgst" value="{{$po_item->cgst}}" max="14" min="0" required="true"/></td>
																	<td class="text-center"><input type="text" name="item[{{$key}}][igst]" id="igst_{{$key}}" class="form-control igst" value="{{$po_item->igst}}" readonly/></td>
																@else
																	<td class="text-center"><input type="text" name="item[{{$key}}][sgst]" id="sgst_{{$key}}" class="form-control sgst" value="{{$po_item->sgst}}"/ readonly></td>
																	<td class="text-center"><input type="text" name="item[{{$key}}][cgst]" id="cgst_{{$key}}" class="form-control cgst" value="{{$po_item->cgst}}"/ readonly></td>
																	<td class="text-center"><input type="text" name="item[{{$key}}][igst]" id="igst_{{$key}}" max="28" min="0" class="form-control igst" value="{{$po_item->igst}}" required="true"/></td>
																@endif
																<td class="text-center"><input class="form-control" style="min-width:80px;" name="item[{{$key}}][qty]" id="qty_{{$key}}" onkeyup="qtyRateChange(this.value, {{$key}})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{$po_item->po_qty}}" required="true"/></td>
																<td class="text-right"><input class="form-control" style="min-width:100px;"  name="item[{{$key}}][rate]" id="rate_{{$key}}" onkeyup="qtyRateChange(this.value, {{$key}})" onkeydown="ValidateDecimalInputs(this, 11, 2)" value="{{$po_item->rate}}" required="true"/></td>
																<td>
																	<select class="form-control select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[{{ $key }}][uom]" id="uom_{{ $key }}" required="" style="min-width:100px;">
																		<option value="" >Select UOM</option>
																		@if(!empty($UOMList))
																			@foreach($UOMList as $value)
																				@if(isset($po_item->uom) && ($po_item->uom == $value['para_id']))
																					<option value="{{$value['para_id']}}" selected>{{$value['para_value']}}</option>
																				@else
																					<option value="{{$value['para_id']}}">{{$value['para_value']}}</option>
																				@endif
																			@endforeach
																		@endif
																	</select>
																</td>
																<td class="text-right"><input type="text" name="item[{{$key}}][gross]" id="gross_{{$key}}" readonly class="form-control-plaintext igst" value="{{$po_item->gross_amount}}" /></td>
																<td class="text-right"><input type="text" name="item[{{$key}}][gst]" id="gst_{{$key}}" readonly class="form-control-plaintext igst" value="{{$po_item->gst_amount}}" /></td>
																<td class="text-right"><input type="text" name="item[{{$key}}][net]" id="net_{{$key}}" readonly class="form-control-plaintext igst" value="{{$po_item->net_amount}}" /></td>
															</tr>
														@else
															<tr class="po_data{{$key}}">
																<td>{{$po_item->title}}<br/></td>
																<td class="text-center">{{$po_item->hsn_code}}</td>
																<td><small>{{$po_item->description}}</small></td>
																<td class="text-center">@if(!empty($po_item->sgst)) {{ $po_item->sgst }} @else {{ 'NA' }} @endif</td>
																<td class="text-center">@if(!empty($po_item->cgst)) {{ $po_item->cgst }} @else {{ 'NA' }} @endif</td>
																<td class="text-center">@if(!empty($po_item->igst)) {{ $po_item->igst }} @else {{ 'NA' }} @endif</td>
																<td class="text-center">{{$po_item->po_qty}}</td>
																<td class="text-right">{{$po_item->rate}}</td>
																<td>{{$po_item->uom_name}}</td>
																<td class="text-right">{{number_format((float)$po_item->gross_amount, 2, '.', '')}}</td>
																<td class="text-right">@if(!empty($po_item->gst_amount)) {{ $po_item->gst_amount }} @else {{ 'NA' }} @endif</td>
																<td class="text-right">{{number_format((float)$po_item->net_amount, 2, '.', '')}}</td>
															</tr>
														@endif
													@endforeach
												</tbody>
												@endisset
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
							<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save</button>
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
	var vendor_gst_state_code = '{{ $po->ven_state_code }}';
	var branch_gst_state_code = '{{ $po->com_state_code }}';
	var addMoreCount = '{{ isset($po->vendor_po_item) ? count($po->vendor_po_item) - 1 : 0 }}'

	@isset($vendor)
		$('.vendor_information').empty()
		$('.vendor_information').html(`<small>Address  : {{ $vendor->address }}</small></br> <small>City  : {{ $vendor->city_name }}</small></br> <small>State /Country  : {{ $vendor->state_name . ', ' . $vendor->country_name}}</small></br> <small>Mobile  : {{ $vendor->mobile }}</small></br>`);
	@endisset
	@isset($po)
	$('.full_address').html(`<input type="hidden" name="branch_id" value="{{ $po->branch_id }}">
		<small>{{ $po->branch_address }}</small>`);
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
					var query = {
						search: params.term,
					}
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
				$(this).closest('tr').remove();
			}else{
				MyApp.alert({type:'warning',message:'PO in Minimum one Item is Required'});
			}
			deleteRowAmtUpdate()
		})

		$("#add_more").on('click',function(){
			addMoreCount++
			var i = $(this).attr('data-child');
			i++;

			$(this).attr('data-child', i);

			html=`<tr class="po_data${i}">
					<td class="p-1" style="white-space: nowrap;">
						<div>
							<select required class="form-control item_id" placeholder='Select An Item' name="item[${i}][item_id]" id="item_id_${i}" onchange="itemChange(this.value, ${i})">
								<option value="">Add Item / Service</option>
							</select>
						</div>
						<input type="hidden" name="item[${i}][name]" id="item_name_${i}">
						<span class="finalize_msg"></span>
					</td>
					<td>
						<div>
							<select class="form-control hsn_code" placeholder='Enter HSN/SAC Code' id="hsn_id_${i}" name="item[${i}][hsn_code_id]" onchange="hsnCodeChange(this.value, ${i})" required>
								<option value="">Enter HSN/SAC Code</option>
							</select>
						</div>
					</td>
					<td class="text-center">
						<textarea name="item[${i}][description]" id="description_${i}" class="form-control description text-center" value="" ></textarea>
					</td>
					<td>
						<input type="text" name="item[${i}][sgst]" id="sgst_${i}" class="form-control sgst" max="14" min="0" required="true"/>
					</td>
					<td>
						<input type="text" name="item[${i}][cgst]" id="cgst_${i}" class="form-control cgst" max="14" min="0" required="true"/>
					</td>
					<td>
						<input type="text" name="item[${i}][igst]" id="igst_${i}" class="form-control igst" max="28" min="0" required="true"/>
					</td>
					<td>
						<input class="form-control" style="min-width:100px;" name="item[${i}][qty]" id="qty_${i}" onkeyup="qtyRateChange(this.value, ${i})"  onkeydown="ValidateDecimalInputs(this, 7, 2)" required="true"/>
					</td>
					<td>
						<input class="form-control" style="min-width:150px;"  name="item[${i}][rate]" id="rate_${i}" onkeyup="qtyRateChange(this.value, ${i})" onkeydown="ValidateDecimalInputs(this, 11, 2)" required="true"/>
					</td>
					<td class="text-center">
						<select class="form-control select2" data-allow-clear="true" data-placeholder="Select UOM" name="item[${i}][uom]" id="uom_${i}" required="">
							<option value="">Select UOM</option>
							@if(!empty($UOMList))
								@foreach($UOMList as $key=>$value)
									<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
								@endforeach
							@endif
						</select>
					</td>
					<td>
						<input type="text" name="item[${i}][gross]" id="gross_${i}" readonly class="form-control-plaintext igst"/>
					</td>
					<td>
						<input type="text" name="item[${i}][gst]" id="gst_${i}" readonly class="form-control-plaintext igst" />
					</td>
					<td>
						<input type="text" name="item[${i}][net]" id="net_${i}" readonly class="form-control-plaintext igst"/>
					</td>
					<td>
						<button type="button" class="btn text-danger btn-sm text-nowrap px-1 delete_row" data-delete="${i}"><i class='fa fa-trash fa-lg'></i></button>
					</td>
				</tr>`;
			$(".item-body").append(html);
			i++;

			itemSelect();
			hsnSelect()
			uomList()
			$('.item-body').on('click', '.delete_row', function() {
				$(this).closest('tr').remove();
				deleteRowAmtUpdate()
			})
			// roleSelect();
		});
		itemSelect()
		hsnSelect()
		uomList()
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
		} else {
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
					$('#igst_' + i).val('');
					$('#cgst_' + i).prop('disabled', false);
					$('#sgst_' + i).prop('disabled', false);
					$('#igst_' + i).prop('disabled', true);
				} else {
					$('#sgst_' + i).val('');
					$('#cgst_' + i).val('');
					$('#cgst_' + i).prop('disabled', true);
					$('#sgst_' + i).prop('disabled', true);
					$('#igst_' + i).prop('disabled', false);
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

	function gst_change(val,i){
		qtyRateChange(val,i);
	}

	function qtyRateChange(val, i) {
		var rate 		= parseFloat($('#rate_'+i).val() ? $('#rate_'+i).val() : 0)
		var qty 		= parseFloat($('#qty_'+i).val() ? $('#qty_'+i).val() : 0)
		var igst 		= parseFloat($('#igst_'+i).val() ? $('#igst_'+i).val() : 0)
		var cgst 		= parseFloat($('#cgst_'+i).val() ? $('#cgst_'+i).val() : 0)
		var sgst 		= parseFloat($('#sgst_'+i).val() ? $('#sgst_'+i).val() : 0)
		var adv_type 	= $('#adv_type').val()
		
		if(rate !== '' && qty !== ''){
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

			$('#gross_'+i).val(gross.toFixed(2))
			$('#gst_'+i).val(gst.toFixed(2))
			$('#net_'+i).val(net.toFixed(2))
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
		netAdvAmt 		= netAmt - adv_amt;
		if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
			adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			if(advance > 100){
				MyApp.alert({type:'warning',message:'Advance Amount Must Be Less Then 100%.'});
				$(this).val(
					function(index, value){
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
</script>
@endpush
