@extends('company::layouts/layout')

@section('title', 'Vendor Registration')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="vendor_form" action="{{ route('vendor.quotation.save') }}" method="POST" class="form-validation"
			enctype="multipart/form-data">
			<input type="hidden" id="web" name="web" value="1">  
			<input type="hidden" value="{{$company_id}}" id="company_id" name="company_id">  
			<input type="hidden" value="{{$requisition_id}}" id="requisition_id" name="requisition_id">
			<input type="hidden" value="{{ $RequisitionData[0]["company_branch_id"] }}" id="company_branch_id" name="company_branch_id">
			@csrf
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header border-bottom">
							<h4 class="card-title">{{ __('company::requisition.add_quotation') }}</h4>
						</div>
						<div class="card-body my-2 py-50">
							<div class="row">
								<div class="col-md-4">
									<div class="mb-1">
										<label class="form-label" for="#vendor_branch_id"> <span class="text-danger">*</span> Vendor Branch List</label>
										<select class="form-control" data-allow-clear="true" data-placeholder="Select Branch List" name="vendor_branch_id" id="vendor_branch_id" required="">
											@if(isset($VendorBranchData))
												@foreach($VendorBranchData as $key=>$value)
													@if($value->id == $QuotationData->vendor_branch_id)
														<option id="{{ $value->id }}" selected>{{ $value->ho_name }}</option>
													@endif
												@endforeach
											@endif
										</select>
									</div>
								</div>
								
							</div>
						</div>
					</div>

					<div class="card">
						<div class="card-header border-bottom">
							<h4 class="card-title">{{ __('company::requisition.item_detail') }}</h4>
						</div>
						<div class="card-body">
							<div class="col-md-12" id="invoice">
								<div class="col-md-12 text-end">
								</div>
								<table class="table m-0 p-0">
									<thead>
										<th style="white-space: nowrap;">Select Item</th>
										<th style="white-space: nowrap;">HSN Code</th>
										<th>SGST(%)</th>
										<th>CGST(%)</th>
										<th>IGST(%)</th>
										<th>Qty</th>
										<th>Rate</th>
									</thead>
									@if(isset($RequisitionData[0]['VendorData'][0]['ItemData']))
									<tbody class="item-body">
										@foreach ($RequisitionData[0]['VendorData'][0]['ItemData'] as $key => $item)
											<tr class="item_data{{$key}}">
												<td>
													<input type="hidden" class="form-control" name="item[{{ $key }}][item_id]" id="item_id_{{ $key }}"  value="{{ $item->item_id }}" />
													<label class="label">{{ $item->name }} </label>
												</td>
												<td>
													<input type="text" name="item[{{ $key }}][hsn]" id="hsn_{{ $key }}" readonly class="form-control-plaintext hsn_code" value="{{ $item->hsn_code }}" />
												</td>
												<td>
													<input type="text" readonly name="item[{{ $key }}][sgst]" id="sgst_{{ $key }}" class="form-control-plaintext sgst"  value="{{ $item->quotation_sgst }}"/>
												</td>
												<td>
													<input type="text" name="item[{{ $key }}][cgst]" id="cgst_{{ $key }}" readonly class="form-control-plaintext cgst"  value="{{ $item->quotation_cgst }}" />
												</td>
												<td>
													<input type="text" name="item[{{ $key }}][cgst]" id="igst_{{ $key }}" readonly class="form-control-plaintext igst"   value="{{ $item->quotation_igst }}"/>
												</td>
												<td>
													<input type="hidden" class="form-control" name="item[{{ $key }}][qty]" id="qty_{{ $key }}"  value="{{ $item->qty }}" />
													<label class="label">{{ $item->qty }} </label>
												</td>
												<td>
													<input class="form-control" name="item[{{ $key }}][rate]" id="rate_{{ $key }}" onkeyup="qtyRateChange(this.value, {{ $key }})" onkeydown="ValidateDecimalInputs(this, 7, 2)" value="{{ $item->product_rate }}" />
												</td>												
											</tr>
										@endforeach
									</tbody>
									@endif
								</table>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="mb-1 text-center">
						<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">save changes</button>
						<button type="reset" class="btn btn-outline-secondary btn-reset waves-effect">Reset</button>
					</div>
				</div>
			</div>
		</form>
	</section>
	<!-- /Modern Horizontal Wizard -->
@endsection

@include('admin::layouts.panels.formvalidation')


@push('page-js')
	<script src="{{ asset('assets/js/jquery.serializejson.js') }}"></script>
	<script>
		var addMoreCount = 0;
		
		$(function() {
		
			
			$('#vendor_branch_id').select2({
				ajax: {
					url: "{{ route('vendor.branch.list') }}",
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
			
		});

		function qtyRateChange(val, i) {
			var rate = parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
			var qty = parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
			var igst = parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
			var cgst = parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
			var sgst = parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)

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
	</script>
@endpush
