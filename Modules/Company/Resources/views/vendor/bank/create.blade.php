@extends('company::layouts/layout')

@section('title', 'Bank')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="form_bank" action="{{ route('company.vendor.bank.store') }}" method="POST" autocomplete="off" class="form-validation">
			@csrf
			<input type="hidden" name="web" value="1">
			<input type="hidden" name="regional_segment" id="regional_segment" value="1">
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">Add New Vendor Bank</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<div class="mb-1">
										<label class="form-label" for="vendor_data"><span class="text-danger">*</span>Vendor</label>
										<select class="form-control" data-allow-clear="true" data-placeholder="Select Vendor" name="vendor_id" id="vendor_id" required="">
										</select>
										<span class="text-danger visible">{{ $errors->first('vendor_id') }}</span>
									</div>
								</div>
								<div class="col-md-6"></div>
							</div>
						</div>
					</div>
					<div class="row banks_details">
						<input type="hidden" name="branch_id" value="0">
						<input type="hidden" name="bankID" id="bankID" value="0">
						<div id="bank0" class="row bank-row border-bottom pb-1 pt-1 domestic">
							<div class="col-md-3">
								<x-input lable="{{ __('company::vendor.ifsc_code') }}" name="banks[0][ifsc_code]"  maxlength="11" minlength="11" id="ifsc_code"></x-input>
							</div>
							<div class="col-md-1 pt-2 ml-1">
								<button type="button" class="btn btn-primary btn_bank">Fetch Bank</button>
							</div>
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.name_of_blank') }}" name="banks[0][name]" id="name_of_bank"> </x-input>
							</div>
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.bank_branch') }}" name="banks[0][branch]" id="bank_branch"> </x-input>
							</div>
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.branch_address') }}" name="banks[0][address]" id="branch_address"></x-input>
							</div>
							<div class="col-md-4">
								<label class="form-label" for="id_{{ __('company::vendor.account_type') }}"> <span class="text-danger">*</span>{{ __('company::vendor.account_type') }}</label>
								<select data-allow-clear="true" data-placeholder="Select Account Type" class="select2 form-select" name="banks[0][account_type]" id="account_type" required="">
									<option value="">Select Account Type</option>
									@foreach ($accountList as $accType)
										<option value="{{$accType['para_id']}}">{{$accType['para_value']}}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.branch_account_no') }}" name="banks[0][account_no]" id="branch_account_no" data-numberandcharonly maxlength="20" minlength="9" ></x-input>
							</div>
							<div class="col-md-4 docs">
								<x-input type="file" lable="{{ __('company::vendor.bank_docs') }}"  onchange="bankDocsChange(0)" name="bank_docs_0" id="bank_docs" accept="image/jpeg, image/png" :required="true"></x-input>
							</div>
							<small style="color:grey" class="docs">({{ __('message.FILE_TYPE_LABLE') }})</small>
							<small style="color:grey" class="docs">({{ __('message.CANCEL_CHEQUE_MSG') }})</small>
						</div>
						<div id="bank0" class="row bank-row border-bottom pb-1 pt-1 international">
							<div class="col-md-4">
								<x-input lable="IBAN No." value="{{ isset($vendor['banks']) ? $vendor['banks'][0]->iban_no : '' }}" id="iban_no" name="banks[1][iban_no]" minlength="10" maxlength="30" :required="false" data-numberandcharonly></x-input>
								<span class="text-danger visible">{{ $errors->first('iban_no') }}</span>
							</div>
							<div class="col-md-4">
								<label class="form-label" for="shift_code"> Shift code</label>
								<input type="text" name="banks[1][shift_code]" :required="false" value="{{ isset($vendor['banks']) ? $vendor['banks'][0]->shift_code : '' }}" minlength="10" class="form-control" data-numberandcharonly>
								<span class="text-danger visible" >{{ $errors->first('shift_code') }}</span>
								<span class="text-danger visible" id="shift_code"></span>
							</div>
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.branch_account_no') }}" name="banks[1][account_no]" value="{{ isset($bank->branch_account_no) ? $bank->branch_account_no : '' }}" id="bank_ac_no" minlength="10" maxlength="20" data-numberandcharonly>
								</x-input>
							</div>
							<div class="col-md-4">
								<x-input lable="Intermediatory Bank" name="banks[1][intermediatory_bank]" value="{{ isset($bank->intermediatory_bank) ? $bank->intermediatory_bank : '' }}" id="intermediatory_bank" minlength="5" maxlength="40" :required="false" data-charonly>
								</x-input>
								<span class="text-danger visible">{{ $errors->first('intermediatory_bank') }}</span>
								<span class="text-danger visible" id="intermediatory_bank"></span>
							</div>
							<div class="col-md-4">
								<x-input lable="Other Details" name="banks[1][other_details]" value="{{ isset($bank->other_details) ? $bank->other_details : '' }}" id="other_details" minlength="5" maxlength="40" :required="false" data-charonly>
								</x-input>
								<span class="text-danger visible">{{ $errors->first('other_details') }}</span>
								<span class="text-danger visible" id="other_details"></span>
							</div>
							<div class="col-md-4">
							</div>
							<div class="col-md-4">
								<x-input type="file" lable="{{ __('company::vendor.bank_docs') }}" onchange="bankDocsChange(0)" name="bank_docs_1" accept="image/jpeg, image/png" :required="true"></x-input>
								<input type="hidden" value="" name="file_count" id="file_count">
							</div>
							<small style="color:grey" class="docs">({{ __('message.FILE_TYPE_LABLE') }})</small>
							<small style="color:grey" class="docs">({{ __('message.CANCEL_CHEQUE_MSG') }})</small>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
						</div>
					</div>
					<div class="row">
						<div class="col-12 pt-1">
							<div class="mb-1 text-center">
								<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save </button>
								<a type="button" href="{{ route('company.vendor.bank.index') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
							</div>
						</div>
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
		$(function() {
			$('.international').hide();
			$("#ifsc_code").keyup(function(){
				$('#ifsc_code').val (function () {
				    return this.value.toUpperCase();
				})
			});
			$('.btn_bank').click(function (e) {
				var IFSC_CODE = $('#ifsc_code').val();
				var url = "/bankdetails.php?"+IFSC_CODE+"&web=1";
				$.ajax({
					url: url,
					type:'post',
					cache: false,
					dataType: 'json',
					contentType: false,
					processData: false,
					success: function(Response) {
						$('#name_of_bank').val(Response.data.BANK);
						$('#bank_branch').val(Response.data.BRANCH);
						$('#branch_address').val(Response.data.ADDRESS);
					}
				});
			});
			$('#vendor_id').select2({
				ajax: {
					url: "{{ route('company.vendor.autoComplateVendor') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {terms: params.term}
						return query;
					},
					processResults: function(data) {
						var response 	= $.map(data, function (obj) {
							obj.id 		= obj.id;
							obj.text 	= obj.name;
							return obj;
						});
						return {
							results: response
						}
					}
				}
			});
			$(document).on('change', '#vendor_id', function(e) {
				var vendor_id = $(this).val();
				var url 	  = "{{ route('company.vendor.getById') }}";
				var data      = 'vendor_id='+vendor_id;

				$.ajax({
					type:'POST',
					url: url,
					data: data,
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					dataType: 'json',
					success: function(Response) {
						var regional_segment = Response.data.regional_segment;
						$('#regional_segment').val(regional_segment);
						if(regional_segment==1) {
							$('.domestic').show();
							$('.international').hide();
						} else {
							$('.domestic').hide();
							$('.international').show();
						}
					}
				});
			});
			MyApp.Submit({form:"#form_bank"});
		});
	</script>
@endpush
