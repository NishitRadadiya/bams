@extends('company::layouts/layout')

@section('title', 'Purchase Order')

@section('content')
<?php //dd($QuotationData); ?>
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="form_po_register" action="{{ route('company.po-store') }}" method="POST" class="form-validation invoice-repeater" enctype="multipart/form-data" autocomplete="off">
			@csrf
			<input type="hidden" value="{{ $QuotationData['id'] }}" name="quotation_id" id="quotation_id" />
			<input type="hidden" value="{{ $QuotationData['vendor_id'] }}" name="vendor_id" id="vendor_id" />
			<input type="hidden" value="{{ $QuotationData['company_branch_id'] }}" name="branch_id" id="branch_id" />
			<input type="hidden" value="{{ $QuotationData['vendor_branch_id'] }}" name="vendor_branch_id" id="vendor_branch_id" />
			<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-bottom">
						<h4 class="card-title">Create Purchase Order</h4>
					</div>
					<div class="card-body my-2 py-50">
						<div class="row">
							<div class="col-md-6">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Requisition Information</legend>
										<table class="table table-borderless">
											<tr>
												<th class="align-top">Title</th>
												<td class="align-top" id="company_name">{{ $QuotationData['requisition_title'] }}</td>
											</tr>
											<tr>
												<th class="align-top">Req. No.</th>
												<td class="align-top" id="company_address">{{ $QuotationData['requisition_no'] }}</td>
											</tr>
										</table>
									</fieldset>
								</div>
							</div>
							<div class="col-md-6">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Company Branch</legend>
										<table class="table table-borderless">
											<tr>
												<th class="align-top">Branch Title</th>
												<td class="align-top" id="company_name">{{ $QuotationData['company_branch_title'] }}</td>
												<th class="align-top">Address</th>
												<td class="align-top" id="company_address">
													{{ $QuotationData['branch_address'] }},
													{{ $QuotationData['branch_city_name'] }},
													{{ $QuotationData['branch_state_name'] }},
													{{ $QuotationData['branch_zipcode'] }},
													{{ $QuotationData['branch_country_name'] }},
												</td>
											</tr>
										</table>
									</fieldset>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Vendor Information</legend>
										<table class="table table-borderless">
											<tr>
												<th class="align-top">Name</th>
												<td class="align-top" id="company_name">{{ $QuotationData['vendor_name'] }}</td>
												<th class="align-top">Email</th>
												<td class="align-top" id="company_address">{{ $QuotationData['requisition_no'] }}</td>
											</tr>
											<tr>
												<th class="align-top">Mobile No.</th>
												<td class="align-top" id="company_address">{{ $QuotationData['requisition_no'] }}</td>
												<th class="align-top">Branch Address</th>
												<td class="align-top" id="company_address">{{ $QuotationData['vendor_address'] }}</td>
												
											</tr>
										</table>
									</fieldset>
								</div>
							</div>
							<div class="col-md-3">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Procurement Type</legend>
										<div class="mb-1">
											<label class="form-label" for="cost_type"> <span class="text-danger">*</span>Procurement Type</label>
											<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Option" name="cost_type" id="cost_type" required="">
												<option value="" >Select Option</option>
												@if(!empty($CostTypeList))
													@foreach($CostTypeList as $key=>$value)
														@if($value["para_id"] != ALL_PARAMETER)
															@if(isset($QuotationData['requisition_cost_type']) && ($QuotationData['requisition_cost_type'] == $value['para_id']))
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
									</fieldset>
								</div>
							</div>
							<div class="col-md-3">
								<div class="col-md-12">
									<fieldset class="fieldset-border">
										<legend class="fieldset-legend bg-dark">Upload Document</legend>
										<div class="col-md-12 mb-2">
											<div class="mb-1">
												<label class="form-label" for="document"> <span class="text-danger">*</span>  Document</label>
												<input type="file" class="form-control " id="file" name="file[]" multiple><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
											</div>
											<span class="text-danger visible">{{ $errors->first('file') }}</span>
										</div>
									</fieldset>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<fieldset class="fieldset-border">
									<legend class="fieldset-legend bg-dark">Item Detail</legend>
									<div class="col-md-12" id="invoice">
										<div class="row text-end my-2">
											<div class="col-md-12">
												
											</div>
										</div>
										<div class="row table-responsive overflow-auto">
											<table class="table m-0 p-0 table-bordered">
												<thead>
													<th width="20%" class="text-center">Item Name</th>
													<th width="15%" class="text-center">HSN/SAC Code</th>
													@if($QuotationData["same_state_flag"])
														<th width="5%" class="text-center">SGST(%)</th>
														<th width="5%" class="text-center">CGST(%)</th>
													@else
														<th width="5%" class="text-center">IGST(%)</th>
													@endif
													<th width="10%" class="text-center">Qty</th>
													<th width="10%" class="text-center">Rate</th>
													<th width="10%" class="text-center">GST Amt.</th>
													<th width="10%" class="text-center">Gross Amt.</th>
													<th width="10%" class="text-center">Net Amt.</th>
												</thead>
												@if(isset($QuotationItemData) && (!empty($QuotationItemData)))
												<tbody class="item-body">
													@foreach ($QuotationItemData as $key => $item)
														<input type="hidden" name="item_count" id="item_count" value="<?php echo count($item) ?>">
														@foreach($item as $key1=>$value1)
															<tr class="item_data{{$key}}">
																<td class="p-1">
																	<input type="hidden" value="{{ $value1[0]['item_id']}}" name="item[{{$key1}}][item_id]">
																	<input type="hidden" value="{{ $value1[0]['temp_item_id']}}" name="item[{{$key1}}][temp_item_id]">
																	{{ $value1[0]["name"]  }}<br/>
																	{{ $value1[0]["description"]  }}
																</td>
																<td class="text-center">
																	{{ $value1[0]["hsn_code"]  }}
																</td>
																@if($value1[0]["same_state_flag"])
																	<td class="text-center">
																		<label id="cgst_{{$key1}}">{{$value1[0]["cgst"] }}</label>
																	</td>
																	<td class="text-center">
																		<label id="sgst_{{$key1}}">{{$value1[0]["sgst"] }}</label>
																	</td>
																@else
																	<td class="text-center">
																		<label id="igst_{{$key1}}">{{$value1[0]["igst"] }}</label>
																	</td>
																@endif
																
																<td class="text-center">
																	<label id="qty_{{$key1}}">{{$value1[0]["qty"] }}</label>
																	<input type="hidden" name="item[{{$key1}}][qty]" value="{{$value1[0]['qty'] }}">
																</td>
																<td class="text-center">
																	<label id="rate_{{$key1}}">{{$value1[0]["rate"] }}</label>
																	<input type="hidden" name="item[{{$key1}}][rate]" value="{{$value1[0]['rate'] }}">
																</td>
																<td class="text-center">
																	<label id="gst_{{$key1}}">{{$value1[0]["gst_amount"] }}</label>
																</td>
																<td class="text-center">
																	<label id="gross_{{$key1}}">{{$value1[0]["gross_amount"] }}</label>
																</td>
																<td class="text-center">
																	<label id="net_{{$key1}}">{{$value1[0]["net_amount"] }}</label>
																</td>
															</tr>
														@endforeach
													@endforeach
													@php
														$colspan = ($QuotationData['same_state_flag']==true)?9:8;
													@endphp
												</tbody>
												<tbody>
													<tr>
														<td colspan="{{$colspan-1}}" class="text-right"><strong>Gross Amt.</strong> </td>
														<td colspan="2"><strong id="grossAmt">{{$QuotationData['gross_amount']}}</strong></td>
														<input type="hidden" id="gross_amount" name="gross_amount" class="form-control input-sm" data-numberonly value="{{$QuotationData['gross_amount']}}">
													</tr>
													<tr>
														<td colspan="{{$colspan-1}}" class="text-right"><strong>GST Amt.</strong> </td>
														<td colspan="2"><strong id="gstAmt">{{$QuotationData['gst_amount']}}</strong></td>
													</tr>
													@if(DISCOUNT_FLAG == 1)
													<tr>
														<td colspan="{{$colspan-1}}" class="text-right"><strong>Discount Amt.</strong> </td>
														<td colspan="2"><input type="text" id="discount" name="discount_amount" class="form-control input-sm" data-numberonly></td>
													</tr>
													@endif
													<tr>
														<td colspan="{{$colspan-1}}" class="text-right"><strong>Total Amt.</strong> </td>
														<td colspan="2"><strong id="netAmt">{{$QuotationData['net_amount']}}</strong></td>
														<input type="hidden" id="net_amount" name="net_amount" class="form-control input-sm" data-numberonly value="{{$QuotationData['net_amount']}}">
													</tr>
													<tr>
														<td colspan="1" id="blank_td"></td>
														<td colspan="1" align="left" id="adv_yes_no" width="10%">
															<label><strong> Advance</strong></label>
															<div class="">
																<div class="form-check form-check-inline">
																	<label class="form-check-label" for="is_advance_yes">
																		<input class="form-check-input" type="radio" name="is_advance" id="is_advance_yes" value="1"> Yes
																	</label>
																</div>
																<div class="form-check form-check-inline">
																	<label class="form-check-label" for="is_advance_no">
																		<input class="form-check-input" type="radio" name="is_advance" id="is_advance_no" value="0" checked> NO
																	</label>
																</div>
																<span class="text-danger visible">{{ $errors->first('is_advance_yes') }}</span>
															</div>
														</td>
														<td colspan="1" class="adv_detail_view" id="adv_type_data" width="10%">
															<label class="form-label" for="adv_type"><strong><span class="text-danger">*</span> Advance Type</strong></label>
															<select class="form-control select2" data-placeholder="Select Type" name="adv_type" id="adv_type">
																<option value="" >Select Type</option>
																@foreach($AdvanceType as $key=>$value)
																	<option value="{{$value["para_id"]}}">{{$value['para_value']}}</option>
																@endforeach
															</select>
														</td>
														<td colspan="2" class="adv_detail_view"  id="adv_amt_data">
															<label class="form-label" for="adv_amt"><strong><span class="text-danger">*</span> Advance Amt.</strong></label>
															<input type="text" value="" class="form-control " id="adv_amt" name="adv_amt">
														</td>
														<td colspan="2" class="text-right" id="adv_final_amt"><strong>Advance Amt.</strong> </td>
														<td colspan="2"><strong id="advAmt">0</strong></td>
													</tr>
													
													<tr>
														<td colspan="{{$colspan-1}}" class="text-right"><strong>Net Amt.</strong> </td>
														<td colspan="2"><strong id="totalAmt"></strong></td>
													</tr>
												</tbody>
												@endif
											</table>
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
	{{-- <script src="{{ asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script> --}}
@endpush

@push('page-js')
	{{-- <script src="{{ asset('assets/js/scripts/forms/form-repeater.js') }}"></script> --}}
	<script>
		var vendor_gst_state_code, branch_gst_state_code
		var addMoreCount 	= $('#item_count').val();
		var vendor_id;
		var same_state_flag = '{{$QuotationData["same_state_flag"]}}';

		$('.adv_detail_view').hide();
		$('#adv_type').hide();
		$('#adv_amt').hide();
		$('#advance_detail').hide()

		$(function() {
			$('input[name="is_advance"]').change(function(e) {
				if ($(this).val() == true) {
					$('.adv_detail_view').show();
					$('#adv_type').show();
					$('#adv_amt').show();
					$('#adv_type').prop('required', true);
					$('#adv_amt').prop('required', true);
					@if($QuotationData["same_state_flag"])
						$('#blank_td').removeAttr('colspan','5');
						$('#blank_td').attr('colspan','2');
					@else
						$('#blank_td').removeAttr('colspan','4');
						$('#blank_td').attr('colspan','1');
					@endif
				} else {
					$('.adv_detail_view').hide();
					$('#adv_type').hide();
					$('#adv_amt').hide();
					@if($QuotationData["same_state_flag"])
						$('#blank_td').removeAttr('colspan','2');
						$('#blank_td').attr('colspan','5');
					@else
						$('#blank_td').removeAttr('colspan','1');
						$('#blank_td').attr('colspan','4');
					@endif
					
					$('#adv_type').prop('required', false);
					$('#adv_amt').prop('required', false);
					$('#adv_amt').val('');
				}
			});
			$('input[name="is_advance"]').trigger('change');
			
			$("#add_more").click();
			$('.item_id').select2({ width: 'resolve'});
			$("#adv_type").select2({
				dropdownParent: $('.table-responsive')
			});
			itemSelect();

			$('.item-body').on('click', '.delete_row', function() {
				$(this).closest('tr').remove();
				deleteRowAmtUpdate()
			})

			function itemSelect() {
				$('[id^=item_id_]').select2({
					ajax: {
						type: "POST",
						headers: {
							'X-CSRF-TOKEN': "{{ csrf_token() }}"
						},
						url: "{{ route('company.item.list') }}",
						dataType: 'json',
						delay: 2,
						processResults: function(data) {
							return {
								results: $.map(data.data, function(itemData) {
									return {
										text: itemData.title,
										id: itemData.id
									}
								})
							};
						}					}
				});
			}

		});

		function calculatePOAmt(){
			$("[id^='qty_']").each(function() {
				var id = $(this).attr('id');
				//console.log(id);
				id = id.replace("qty_",'');
				var qty = $('#qty_'+id).val();
				qtyRateChange(qty,id);
			});
		}

		calculatePOAmt();

		function qtyRateChange(val, i) {
			var rate 	= parseFloat($('#rate_' + i).text() ? $('#rate_' + i).text() : 0)
			var qty 	= parseFloat($('#qty_' + i).text() ? $('#qty_' + i).text() : 0)
			var igst 	= parseFloat($('#igst_' + i).text() ? $('#igst_' + i).text() : 0)
			var cgst 	= parseFloat($('#cgst_' + i).text() ? $('#cgst_' + i).text() : 0)
			var sgst 	= parseFloat($('#sgst_' + i).text() ? $('#sgst_' + i).text() : 0)
			var adv_type = $('#adv_type').val()

			if (rate !== '' && qty !== '') {

				var itemsLength = $('.item-body').find('tr').length
				var gross = rate * qty
				var gst = 0
				if (same_state_flag) {
					gst = gross * (cgst + sgst) / 100
				} else {
					gst = gross * igst / 100
				}
				var net = gst + gross
				var grossAmt = 0
				var gstAmt = 0
				var netAmt = 0
				var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
				var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)

				$('#gross_' + i).text(gross.toFixed(2))
				$('#gst_' + i).text(gst.toFixed(2))
				$('#net_' + i).text(net.toFixed(2))
				for (let index = 0; index <= itemsLength; index++) {
					grossAmt = grossAmt + parseFloat($('#gross_' + index).text() ? $('#gross_' + index).text() : 0)
					gstAmt = gstAmt + parseFloat($('#gst_' + index).text() ? $('#gst_' + index).text() : 0)
					netAmt = netAmt + parseFloat($('#net_' + index).text() ? $('#net_' + index).text() : 0)
				}
				$('#grossAmt').html(grossAmt.toFixed(2))
				$('#gross_amount').val(grossAmt.toFixed(2))
				$('#gstAmt').html(gstAmt.toFixed(2))
				$('#netAmt').html((netAmt - discountAmt).toFixed(2))
				$('#net_amount').val((netAmt - discountAmt).toFixed(2))

				if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
					adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
				} else {
					adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
				}
				
				$('#advAmt').html((adv_amt).toFixed(2))
				$('#totalAmt').html((netAmt-adv_amt).toFixed(2))

			}
		}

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
		$('#discount').keyup(function(e) {
			var netAmt = 0
			var grossAmt =parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt =parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount = parseFloat(($(this).val()) ? $(this).val() : 0)
			var adv_type = $('#adv_type').val();
			var adv_amt;
			var netAdvAmt=0;
			var itemsLength = $('.item-body').find('tr').length
			netAmt = (grossAmt+gstAmt)-discount;
			if(adv_type == "{{ PERCENTAGE_PARAMETER }}") {
				adv_amt 	= netAmt * parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0) / 100;
			} else {
				adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			}
			netAdvAmt = netAmt - adv_amt;
			if(discount > grossAmt){
				MyApp.alert({type:'warning',message:'Discount Amount Must Be Less Then Gross Amount.'});
				$(this).val(
					function(index, value){
						return value.substr(0, value.length - 1);
				});
				netAmt		= (grossAmt+gstAmt)-(($(this).val()? $(this).val() :0 ));
				netAdvAmt 	= netAmt - adv_amt
			}
			$('#advAmt').html(adv_amt);
			$('#netAmt').html((netAmt).toFixed(2))
			$('#totalAmt').html((netAdvAmt).toFixed(2))
		})
		$("#adv_type").change(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var itemsLength = $('.item-body').find('tr').length
			var adv_type 	= $('#adv_type').val();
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
					adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (netAmt - adv_amt);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
		});
		$("#adv_amt").keyup(function(e){
			var netAmt 		= 0
			var ad 			= 0
			var grossAmt	= parseFloat(($("#grossAmt").html()) ? $("#grossAmt").html() : 0)
			var gstAmt 		= parseFloat(($("#gstAmt").html()) ? $("#gstAmt").html() : 0)
			var discount 	= parseFloat(($("#discount").val()) ? $("#discount").val() : 0)
			var advance 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
			var itemsLength = $('.item-body').find('tr').length
			var adv_type 	= $('#adv_type').val();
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
					adv_amt 	= parseFloat(($("#adv_amt").val()) ? $("#adv_amt").val() : 0)
					netAdvAmt = (netAmt - adv_amt);
				}
			}
			$('#advAmt').html((adv_amt).toFixed(2))
			$('#totalAmt').html((netAmt-adv_amt).toFixed(2))
			
		});

	</script>
@endpush
