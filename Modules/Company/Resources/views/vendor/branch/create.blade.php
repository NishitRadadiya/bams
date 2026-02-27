@extends('company::layouts/layout')

@section('title', 'Branch')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="form_branch" action="{{ route('company.vendor.branch.store') }}" method="POST" autocomplete="off" class="form-validation">
			@csrf
			<input type="hidden" name="web" value="1">
			<input type="hidden" name="regional_segment" id="regional_segment" value="1">
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">Add New Vendor Branch</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<div class="mb-1">
										<label>{{ __('admin::company.is_head_qtr') }}</label>
										<div class="demo-inline-spacing">
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_yes"
													value="1">
												<label class="form-check-label" for="hd_qtr_yes">Yes</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_no"
													value="0" checked="">
												<label class="form-check-label" for="hd_qtr_no">NO</label>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-1">
										<label class="form-label" for="vendor_data"><span class="text-danger">*</span>Vendor</label>
										<select class="form-control" data-allow-clear="true" data-placeholder="Select Vendor" name="vendor_id" id="vendor_id" required="">
										</select>
										<span class="text-danger visible">{{ $errors->first('vendor_id') }}</span>
									</div>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.ho_name') }}" name="ho_name"></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.address1') }}" value="" name="address"></x-input>
								</div>
								{{-- <div class="col-md-6">
									<input type="hidden" name="country" value="{{ isset($vendorBranch) ? $vendorBranch->country_name : '' }}" id="country">
									<x-select lable="{{ __('admin::company.country') }}" name="country_id">
										<option value="">select country</option>
										@foreach ($countrys as $country)
											<option value="{{ $country['country_id'] }}">{{ $country['country_name'] }}
											</option>
										@endforeach
									</x-select>
								</div> --}}
								<div class="col-md-6">
									<label class="form-label" for="id_country_id"> <span class="text-danger">*</span> {{ __('admin::company.country') }}</label>
									<select lable="{{ __('admin::company.country') }}" class="select2 form-select" name="country_id" id="country_id">
										<option value="">select country</option>
										@foreach ($countrys as $country)
											<option value="{{ $country['country_id'] }}">{{ $country['country_name'] }}</option>
										@endforeach
									</select>
									<input type="hidden" name="country" value="" id="country">
								</div>
								{{-- <div class="col-md-6">
									<input type="hidden" name="state" value="" id="state">
									<x-select lable="{{ __('admin::company.state') }}" name="state_id"></x-select>
								</div> --}}
								<div class="col-md-6">
									<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.state') }}</label>
									<select lable="{{ __('admin::company.state') }}" class="select2 form-select" name="state_id" id="state_id"></select>
									<input type="hidden" name="state" id="state">
								</div>
								<div class="col-md-6">
									<input type="hidden" name="city" value="" id="city">
									<x-select lable="{{ __('admin::company.city') }}" name="city_id"></x-select>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.zipcode') }}" minlength="6" maxlength="6"
										name="zipcode" data-numberonly>
									</x-input>
								</div>
								<div class="col-md-6">
										<x-input lable="{{ __('company::vendor.nearest_landmark') }}" name="nearest_landmark" id="nearest_landmark">
										</x-input>
										<input type="hidden" name="lat" id="lat">
										<input type="hidden" name="lon" id="lon">
								</div>
								<div class="col-md-6"></div>
								<div class="col-md-3 gstblog">
									<div class="mb-1">
										<label>Gst Registred</label>
										<div class="demo-inline-spacing">
											<div class="form-check form-check-inline">
												<label class="form-check-label" for="gst_registered_yes">
													<input class="form-check-input" type="radio" name="gst_registered" id="gst_registered_yes" value="1" checked> Yes
												</label>
											</div>
											<div class="form-check form-check-inline">
												<label class="form-check-label" for="gst_registered_no">
													<input class="form-check-input" type="radio" name="gst_registered" id="gst_registered_no" value="0" > NO
												</label>
											</div>
											<span class="text-danger visible">{{ $errors->first('gst_registered') }}</span>
										</div>
									</div>
								</div>
								<div class="col-md-3 gstblog">
									<div class="gst_document">
										<x-input lable="{{ __('company::vendor.gst_no') }}" value="" name="gst_no" maxlength="15" minlength="15" :required="true"></x-input>
										<span class="text-danger visible">{{ $errors->first('gst_no') }}</span>
									</div>
								</div>
								<div class="col-md-4 gstblog">
									<div class="gst_document">
										<x-input type="file" lable="{{ __('company::vendor.gst_docs') }}" name="gst_docs"
											accept="image/jpeg, image/png,application/pdf" :required="true">
										</x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
										<span class="text-danger visible">{{ $errors->first('gst_docs') }}</span>
									</div>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.phone_office') }}" name="phone_office" maxlength="10"
										minlength="10" data-numberonly></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.fax') }}" name="fax" :required="false"></x-input>
								</div>
								{{-- <div class="col-md-4">
									<x-input type="email" lable="{{ __('admin::company.company_email') }}" name="company_email">
									</x-input>
								</div> --}}
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.company_mobile') }}" name="mobile"
										maxlength="10" minlength="10" data-numberonly></x-input>
								</div>
								<div class="col-md-6">
									<x-select lable="Banks" name="bank_id" id="bank_id" :required="false">
										<option value="">Select Bank</option>
									</x-select>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="pac-container">
								<input id="searchInput" class="form-control" type="text" placeholder="Search Location">
							</div>
							<div id="map" class="mar-btm" style="height:435px;"></div>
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
							<div class="profile-img-container mt-2">
								<div class="profile-img px-auto">
									<a target="_blank" href="" class="btn btn-outline-primary">Document</a>
								</div>
							</div>
						</div>
						<div id="bank0" class="row bank-row border-bottom pb-1 pt-1 international">
							<div class="col-md-4">
								<x-input lable="IBAN No." value="" id="iban_no" name="banks[1][iban_no]" minlength="10" maxlength="30" :required="false" data-numberandcharonly></x-input>
								<span class="text-danger visible">{{ $errors->first('iban_no') }}</span>
							</div>
							<div class="col-md-4">
								<label class="form-label" for="shift_code"> Shift code</label>
								<input type="text" name="banks[1][shift_code]" id="shift_code" :required="false" value="" minlength="10" class="form-control" data-numberandcharonly>
								<span class="text-danger visible" >{{ $errors->first('shift_code') }}</span>
								<span class="text-danger visible" id="shift_code"></span>
							</div>
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.branch_account_no') }}" name="banks[1][account_no]" value="" id="branch_account_no" minlength="10" maxlength="20" data-numberandcharonly>
								</x-input>
							</div>
							<div class="col-md-4">
								<x-input lable="Intermediatory Bank" name="banks[1][intermediatory_bank]" value="" id="intermediatory_bank" minlength="5" maxlength="40" :required="false" data-charonly>
								</x-input>
								<span class="text-danger visible">{{ $errors->first('intermediatory_bank') }}</span>
								<span class="text-danger visible" id="intermediatory_bank"></span>
							</div>
							<div class="col-md-4">
								<x-input lable="Other Details" name="banks[1][other_details]" value="" id="other_details" minlength="5" maxlength="40" :required="false" data-charonly>
								</x-input>
								<span class="text-danger visible">{{ $errors->first('other_details') }}</span>
								<span class="text-danger visible" id="other_details"></span>
							</div>
							<div class="col-md-4">
							</div>
							<div class="col-md-4 docs">
								<x-input type="file" lable="{{ __('company::vendor.bank_docs') }}" onchange="bankDocsChange(0)" name="bank_docs_1" accept="image/jpeg, image/png" :required="true"></x-input>
								<input type="hidden" value="" name="file_count" id="file_count">
							</div>
							<small style="color:grey" class="docs">({{ __('message.FILE_TYPE_LABLE') }})</small>
							<small style="color:grey" class="docs">({{ __('message.CANCEL_CHEQUE_MSG') }})</small>
							<div class="profile-img-container mt-2">
								<div class="profile-img px-auto">
									<a target="_blank" href="" class="btn btn-outline-primary">Document</a>
								</div>
							</div>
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
								<a type="button" href="{{ route('company.vendor.branch.index') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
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
	<script src="{{ asset('/js/map.js') }}"></script>
	<script>
		$(function() {
			$('.international').hide();
			$('.profile-img-container').hide();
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
				var vendor_id   = $('#vendor_id option:selected').val();
				var url 		= "{{ route('company.vendor.branch.bank') }}";
				var data 		= 'vendor_id='+vendor_id;
				$('select[name=bank_id]').val(null).trigger('change').select2();

				$.ajax({
					headers:{'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type:"POST",
					url:url,
					data:data,
					success: function(response) {
						var regional_segment = response[0].regional_segment;
						var list = `<option value="">Select Bank</option>`;
						response.forEach(e => {
							var account_no = regional_segment==1 ? e.name_of_bank+' ('+e.branch_account_no+')' : e.iban_no+' ('+e.branch_account_no+')';
							list +=
								`<option value="${e.id}">${account_no}</option>`;
						});
						$('#regional_segment').val(regional_segment);
						if(regional_segment==1) {
							$('.domestic').show();
							$('.international').hide();
							$('.gstblog').show();
						} else {
							$('.gstblog').hide();
							$('.domestic').hide();
							$('.international').show();
						}
						$(document).find('#bank_id').empty().html(list);
						$('.banks_details').find('input,select').prop('disabled', false);
						$('.banks_details').find('input').prop('value', '');
						$('.banks_details').find('select[id="account_type"]').find('option').removeAttr('selected');
						$('.banks_details').find('select[id="account_type"]').val('');
						$('select[id=account_type]').val(null).select2();
						$('.docs').show();
						$('.profile-img-container').hide();
					}
				});
			});	

			function bankDocsChange(i) {
					MyApp.fileValidation({
					Tag: '#bank_docs'
				}, function(response) {
					var reader = new FileReader();
					reader.onload = function() {
						$("#previewBank_img"+i).attr("src", reader.result);
					}
					reader.readAsDataURL(response);
				});
			}

			$(document).on('change', '#vendor_id, #bank_id', function(e) {
				var vendor_id = $('#vendor_id').val();
				var bank_id   = $('#bank_id').val();
				if (bank_id!='') {
					var data = 'bank_id='+bank_id;
					var url = "{{route('company.vendor.branch.bank')}}";
					$.ajax({
						type:'POST',
						url: url,
						data: data,
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						dataType: 'json',
						success: function(Response) {
							var banks 	 = Response.data.banks[0];
							var url 	 = banks.bank_docs && banks.bank_docs[0] ? banks.bank_docs[0].url:'';
							$('.banks_details').find('input,select').prop('disabled', true);
							$('.docs').hide();
							$('.profile-img-container').show();
							if(url && url.length > 0) {
								$('.banks_details').find('.px-auto > a').prop('href', url);
							}
							$('#bankID').val(banks.id);
							$('#ifsc_code').val(banks.ifsc_code);
							$('#name_of_bank').val(banks.name_of_bank);
							$('#bank_branch').val(banks.bank_branch);
							$('#branch_address').val(banks.branch_address);
							$('input[id="branch_account_no"]').val(banks.branch_account_no);
							$('#iban_no').val(banks.iban_no);
							$('#shift_code').val(banks.shift_code);
							$('#intermediatory_bank').val(banks.intermediatory_bank);
							$('#other_details').val(banks.other_details);
							$('#account_type').val(banks.account_type).attr('selected');
							var val = $('#account_type option:selected').text();
							$('.banks_details').find('.select2-selection__rendered').text(val);
							$('#select2-account_type-container').text(banks.account_type_name);
						}
					});
				} else {
					$('.banks_details').find('input,select').prop('disabled', false);
					$('.banks_details').find('input').prop('value', '');
					$('.banks_details').find('select[id="account_type"]').find('option').removeAttr('selected');
					$('.banks_details').find('select[id="account_type"]').val('');
					$('select[id=account_type]').val(null).select2();
					$('.docs').show();
					$('.profile-img-container').hide();
				}
			});

			$(document).on('change', '#country_id', function(e) {
				var id = $('#country_id option:selected').val();
				var url = "{{ route('admin.country-by-state', ':id') }}";
				url = url.replace(':id', id);

				MyApp.Fatch({
					url: url
				}, function(response) {
					var list = `<option value="">select state</option>`;
					if (response.status) {
						response.data.forEach(e => {
							list +=
								`<option value="${e.state_id}">${e.state_name}</option>`;
						});
					}
					$(document).find('#state_id').empty().html(list);
					$('#state').trigger('change');
					$('#state_id').trigger('change');
				});
			});

			$(document).on('change', '#state_id', function(e) {
				var id = $('#state_id option:selected').val();
				if(id==''){return false;}
				var url = "{{ route('admin.state-by-city', ':id') }}";
				url = url.replace(':id', id);
				MyApp.Fatch({
					url: url
				}, function(response) {
					var list = `<option value="">select city</option>`;
					if (response.status) {
						response.data.forEach(e => {
							
							list += `<option value="${e.city_id}">${e.city}</option>`;
						});
					}
					$(document).find('#city_id').empty().html(list);
					$('#city').trigger('change');
					$('#city_id').trigger('change');
				});
			});
			$(document).on('change', 'input[name="gst_registered"]', function(e) {
				if ($('input[name="gst_registered"]:checked').val() == true) {
					$('#gst_docs').prop('required', true);
					$('#gst_no').prop('required', true);
					$('.gst_document').show();
				} else {
					$('#gst_docs').prop('required', false);
					$('#gst_no').prop('required', false);
					$('.gst_document').hide();
				}
			});
			$(document).on('click', '#gst_registered_no', function(e) {
				$('.gst_document').hide();
			});

			@if(isset($vendor->gst_registered))
				$('input[name="gst_registered"]').trigger('change');
			@endif
			MyApp.Submit({form:"#form_branch"});

		});
	</script>
@endpush
