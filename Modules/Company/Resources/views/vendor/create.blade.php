@extends('company::layouts/layout')

@section('title', 'Vendor Registration')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="vendor_form" action="{{ route('company.vendor.store') }}" method="POST" class="form-validation"
			enctype="multipart/form-data">
			<input type="hidden" id="web" name="web" value="1">
			@csrf
			@if (!isset($vendor))
			<input type="hidden" id="bank_count" name="bank_count" value="1">
			@endif
			@isset($vendor)
				<input type="hidden" id="vendor_id" value="{{ encode($vendor->id) }}" name="id">
				<input type="hidden" id="bank_count" name="bank_count" value="{{count($vendor->banks) ? count($vendor->banks) : 1}}">
			@endisset
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.vendor_detail') }}</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-4">
							<div class="mb-1">
								<label class="form-label" for="regional_segment"> <span class="text-danger">*</span> Regional Segment</label>
								<select data-allow-clear="false" data-placeholder="Select Regional Segment" class="select2 form-select" name="regional_segment" id="regional_segment" required >
									<option value="">Select Regional Segment</option>
									<option value="1" @if(isset($vendor->regional_segment) && $vendor->regional_segment == 1){{'selected'}} @endif >Domestic</option>
									<option value="2" @if(isset($vendor->regional_segment) && $vendor->regional_segment == 2) {{'selected'}} @endif >International</option>
								</select>
								<span class="text-danger visible">{{ $errors->first('regional_segment') }}</span>
							</div>
						</div>
						<div class="col-md-4">
							<x-input lable="{{ __('company::vendor.name') }}" value="{{ isset($vendor) ? $vendor->name : '' }}" name="name" onpaste="return false;"></x-input>
							<span class="text-danger visible">{{ $errors->first('name') }}</span>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="id_organization_type"> <span class="text-danger">*</span>{{ __('company::vendor.organization_type') }}</label>
							<select data-allow-clear="true" data-placeholder="Select Organization" class="select2 form-select" name="organization_type" id="organization_type" required="">
							</select>
							<span class="text-danger visible">{{ $errors->first('organization_type') }}</span>
						</div>
						<div class="col-md-4">
							<x-input lable="{{ __('company::vendor.mobile') }}" maxlength="16" minlength="6" name="mobile" id="mobile" value="{{ isset($vendor) ? $vendor->mobile : '' }}" data-numberonly>
							</x-input>
							<span class="text-danger visible">{{ $errors->first('mobile') }}</span>
						</div>
						<div class="col-md-4">
							<x-input type="email" lable="{{ __('company::vendor.email') }}" name="email" value="{{ isset($vendor) ? $vendor->email : '' }}"></x-input>
							<span class="text-danger visible">{{ $errors->first('email') }}</span>
						</div>
						<div class="col-md-4">
							<x-input lable="{{ __('admin::company.username') }}" name="username" value="{{ isset($vendor) ? $vendor->username : '' }}" id="username"></x-input>
							<span class="text-danger visible">{{ $errors->first('username') }}</span>
						</div>

						@if (!isset($vendor->password))
						<div class="col-md-4">
							<x-input type="password" lable="{{ __('admin::company.password') }}" name="password"></x-input>
							<span class="text-danger visible">{{ $errors->first('password') }}</span>
						</div>
						@endif
						
						<div class="col-md-4">
							<label class="form-label" for="id_payment_terms"> <span class="text-danger">*</span> {{ __('company::vendor.payment_terms') }}</label>
							<select data-allow-clear="true" data-placeholder="Select Payment Terms" class="select2 form-select" name="payment_terms" id="payment_terms" required="">
								<option value="">Select Payment Terms</option>
								@foreach ($paymentTermsTypeList as $pyment_value)
									<option value="{{ $pyment_value['para_id'] }}" {{ isset($vendor) && $vendor->payment_terms == $pyment_value['para_id'] ? 'selected' : '' }}>{{ $pyment_value['para_value'] }}</option>
								@endforeach
							</select>
							<span class="text-danger visible">{{ $errors->first('payment_terms') }}</span>
						</div>
						<!-- <div class="col-md-4">
							<x-input lable="{{ __('company::vendor.ons_code') }}" maxlength="30" minlength="5" name="ons_code" value="{{ isset($vendor) ? $vendor->ons_code : '' }}" required="true" data-nospace>
							</x-input>
							<span class="text-danger visible">{{ $errors->first('ons_code') }}</span>
						</div> -->	
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.vendor_branch_detail') }}</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<x-input lable="{{ __('company::vendor.address') }}" value="{{ isset($vendorBranch) ? $vendorBranch->address : '' }}" name="address"></x-input>
									<input type="hidden" name="branch_id" value="{{ isset($vendorBranch) ? $vendorBranch->id : '' }}" id="branch_id">
								</div>
								<div class="col-md-6">
									<label class="form-label" for="id_country_id"> <span class="text-danger">*</span> {{ __('admin::company.country') }}</label>
									<select data-allow-clear="true" data-placeholder="Select Country" class="select2 form-select" name="country_id" id="country_id" required>
										<option value="">select country</option>
									</select>
									<span class="text-danger visible">{{ $errors->first('country_id') }}</span>
									<input type="hidden" name="country" value="{{ isset($vendorBranch) ? $vendorBranch->country_name : '' }}" id="country">
								</div>
								<div class="col-md-6">
									<div class="mb-1">
										<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.state') }}</label>
										<select data-allow-clear="true" data-placeholder="Select State" class="select2 form-select" name="state_id" id="state_id" required></select>
										<span class="text-danger visible">{{ $errors->first('state_id') }}</span>
										<input type="hidden" name="state" value="{{ isset($vendorBranch) ? $vendorBranch->state_name : '' }}" id="state">
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-1">
										<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.city') }}</label>
										<select class="select2 form-select" name="city_id" id="city_id" data-allow-clear="true" data-placeholder="Select City" required></select>
										<span class="text-danger visible">{{ $errors->first('city_id') }}</span>
										<input type="hidden" name="city" value="{{ isset($vendorBranch) ? $vendorBranch->city_name : '' }}" id="city">
									</div>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.zipcode') }}" maxlength="10" minlength="2" name="zipcode" value="{{ isset($vendorBranch) ? $vendorBranch->zipcode : '' }}" data-numberandcharonly>
									</x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('company::vendor.nearest_landmark') }}"
										value="{{ isset($vendorBranch) ? $vendorBranch->nearest_landmark : '' }}" name="nearest_landmark" id="nearest_landmark">
									</x-input>
									<span class="text-danger visible">{{ $errors->first('nearest_landmark') }}</span>
									<input type="hidden" name="lat" value="{{ isset($vendorBranch) ? $vendorBranch->lat : '' }}" id="lat">
									<input type="hidden" name="lon" value="{{ isset($vendorBranch) ? $vendorBranch->lon : '' }}" id="lon">
									<input type="hidden" name="flagOfCurrentlocation" value="{{ isset($vendorBranch) && (!empty($vendorBranch)) ? 1 : '' }}" id="flagOfCurrentlocation">
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="pac-container">
								<input id="searchInput" class="form-control" type="text" placeholder="Search Location">
							</div>
							<div id="map" class="mar-btm" style="height:260px;"></div>
						</div>
					</div>
				</div>
			</div>

			<div class="card domestic">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.vendor_attachment') }}</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<label style="color:red;">(If GSTN not registered, Please provide Aadhar detail)</label>
						{{-- GST Docs --}}
						<div class="row">
							<div class="col-md-2">
								<div class="mb-1">
									<label>Whether registered under GST Act?</label>
									<div class="demo-inline-spacing">
										<div class="form-check form-check-inline">
											<label class="form-check-label" for="gst_registered_yes">
												<input class="form-check-input" type="radio" name="gst_registered" id="gst_registered_yes" value="1" @if (isset($vendor->gst_registered) && $vendor->gst_registered == true) checked @endif @if (!isset($vendor->id) && empty($vendor->id)) checked @endif > Yes
											</label>
										</div>
										<div class="form-check form-check-inline">
											<label class="form-check-label" for="gst_registered_no">
												<input class="form-check-input" type="radio" name="gst_registered" id="gst_registered_no" value="0" @if (isset($vendor->gst_registered) && $vendor->gst_registered == false) checked @endif > NO
											</label>
										</div>
										<span class="text-danger visible">{{ $errors->first('gst_registered') }}</span>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="gst_document">
									<x-input type="file" lable="{{ __('company::vendor.gst_docs') }}" name="gst_docs" id="gst_docs"
										accept="image/jpeg, image/png,application/pdf" :required="true" onchange="OCRDoc('gst','gst_docs','gst_no');">
									</x-input>
									<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
									<span class="text-danger visible">{{ $errors->first('gst_docs') }}</span>
								</div>
							</div>
							@if(isset($vendor->gst_docs[0]['url']) && !empty($vendor->gst_docs[0]['url']))
							<div class="col-md-2">
								<div class="gst_document">
									<div class="profile-img-container mt-2">
										<div class="profile-img px-auto">
											<a target="_blank" href="{{ !empty($vendor->gst_docs[0]['url']) ? $vendor->gst_docs[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
										</div>
									</div>
								</div>
							</div>
							@endif
							<div class="col-md-2 gst_document">
								<x-input lable="{{ __('company::vendor.gst_no') }}" value="{{ isset($vendorBranch) ? $vendorBranch->gst_no : '' }}" id="gst_no" name="gst_no" maxlength="15" minlength="15" required="true"></x-input>
								<span class="text-danger visible">{{ $errors->first('gst_no') }}</span>
							</div>
							<div class="col-md-1 text-center ocr_fetched gst_document">
								<div class="mb-1 demo-inline-spacing">
									<i class="fas fa-solid fa-check-double fa-2xl" style="color: #70a1f5;"></i>
								</div>
							</div>
						</div>
						{{-- Aadhaar Docs --}}
						<div class="row">
							<div class="col-md-4">
								<label class="form-label" for="aadhar_docs"> <span class="text-danger"></span> Aadhar Document</label>
								<input type="file" name="aadhar_docs" id="aadhar_docs" accept="image/jpeg, image/png,application/pdf" class="form-control" onchange="OCRDoc('aadhaar','aadhar_docs','aadhar_no');">
								<span class="text-danger visible">{{ $errors->first('aadhar_docs') }}</span>
								<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								
							</div>
							@if(isset($vendor->aadhar_docs[0]['url']) && !empty($vendor->aadhar_docs[0]['url']))
							<div class="col-md-2">
								<div class="profile-img-container mt-2">
									<div class="profile-img pt-auto" id="aadhar_docs">
										<a target="_blank" href="{{ !empty($vendor->aadhar_docs[0]['url']) ? $vendor->aadhar_docs[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
									</div>
								</div>
							</div>
							@endif
							<div class="col-md-4">
								<x-input lable="Aadhar No." type="number" name="aadhar_no" id="aadhar_no" value="{{ isset($vendor) ? $vendor->aadhar_no : '' }}" maxlength="12" minlength="12" :required="false"></x-input>
								<span class="text-danger visible" >{{ $errors->first('aadhar_no') }}</span>
								<span class="text-danger visible" id="aadhar_no"></span>
							</div>
							<div class="col-md-1 text-center ocr_fetched">
								<div class="mb-1 demo-inline-spacing">
									<i class="fas fa-solid fa-check-double fa-2xl" style="color: #70a1f5;"></i>
								</div>
							</div>
						</div>
						{{-- PANCARD Docs --}}
						<div class="row">
							<div class="col-md-4">
								<x-input type="file" lable="{{ __('company::vendor.pan_docs') }}" name="pan_docs" id="pan_doc"
									accept="image/jpeg, image/png,application/pdf" required="{{ (isset($vendor->pan_docs) && !empty($vendor->pan_docs)) ? false : true }}" onchange="OCRDoc('pan','pan_doc','pan_no');">
								</x-input>
								<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('pan_docs') }}</span>
							</div>
							@if(isset($vendor->pan_docs[0]['url']) && !empty($vendor->pan_docs[0]['url']))
							<div class="col-md-2">
								<div class="profile-img-container mt-2">
									<div class="profile-img pt-auto">
										<a target="_blank" href="{{ !empty($vendor->pan_docs[0]['url']) ? $vendor->pan_docs[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
									</div>
								</div>
							</div>
							@endif
							<div class="col-md-4">
								<x-input lable="{{ __('company::vendor.pan_no') }}" name="pan_no" value="{{ isset($vendor) ? $vendor->pan_no : '' }}" id="pan_no" maxlength="10" minlength="10" onchange='gstPanMatch()'>
								</x-input>
								<span class="text-danger visible">{{ $errors->first('pan_no') }}</span>
								<span class="text-danger visible" id="gst_pan"></span>
							</div>
							<div class="col-md-1 text-center ocr_fetched">
								<div class="mb-1 demo-inline-spacing">
									<i class="fas fa-solid fa-check-double fa-2xl" style="color: #70a1f5;"></i>
								</div>
							</div>
						</div>

						{{-- CIN Docs --}}
						<div class="row">
							<div class="col-md-4 cin_div">
								<x-input type="file" lable="{{ __('company::vendor.cin_docs') }}" name="cin_docs" id="cin_docs"
									accept="image/jpeg, image/png,application/pdf" :required="false" onchange="OCRDoc('cin','cin_docs','cin_no');">
								</x-input>
								<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
							</div>
							@if(isset($vendor->cin_docs[0]['url']) && !empty($vendor->cin_docs[0]['url']))
							<div class="col-md-2 cin_div">
								<div class="profile-img-container mt-2">
									<div class="profile-img px-auto">
										<a target="_blank" href="{{ !empty($vendor->cin_docs[0]['url']) ? $vendor->cin_docs[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
									</div>
								</div>
							</div>
							@endif
							<div class="col-md-4 cin_div">
								<x-input lable="{{ __('company::vendor.cin_no') }}" value="{{ isset($vendor) ? $vendor->cin_no : '' }}" name="cin_no" id="cin_no" maxlength="50" minlength="8" :required="false"></x-input>
								<span class="text-danger visible">{{ $errors->first('cin_no') }}</span>
							</div>
							<div class="col-md-1 text-center ocr_fetched">
								<div class="mb-1 demo-inline-spacing">
									<i class="fas fa-solid fa-check-double fa-2xl" style="color: #70a1f5;"></i>
								</div>
							</div>
						</div>

						{{-- Certificate --}}
						<div class="row">
							<div class="col-md-4 Certificate_div">
								<x-input type="file" lable="{{ __('company::vendor.certificate_docs') }}" name="certificate_docs"
									accept="image/jpeg, image/png,application/pdf" :required="false">
								</x-input><small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
							</div>
							@if(isset($vendor->certificate_docs[0]['url']) && !empty($vendor->certificate_docs[0]['url']))
							<div class="col-md-2 certificate_div">
								<div class="profile-img-container mt-2">
									<div class="profile-img px-auto" id="cin_document">
										<a target="_blank" href="{{ !empty($vendor->certificate_docs[0]['url']) ? $vendor->certificate_docs[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
									</div>
								</div>
							</div>
							@endif
							<div class="col-md-2 certificate_div">
								<x-input lable="{{ __('company::vendor.certificate_no') }}" value="{{ isset($vendor) ? $vendor->certificate_number : '' }}" name="certificate_number" maxlength="30" :required="false"></x-input>
								<span class="text-danger visible">{{ $errors->first('certificate_number') }}</span>
							</div>
							<div class="col-md-2 certificate_div">
								<label class="form-label" for="#certificate_expiry">{{ __('company::vendor.certificate_expiry') }}</label>
								<input type="text" id="fp-range" class="form-control date-picker flatpickr-input" name="certificate_expiry" value="{{ isset($vendor->certificate_expiry) && $vendor->certificate_expiry!='0000-00-00' ? $vendor->certificate_expiry : '' }}"/>
								<span class="text-danger visible">{{ $errors->first('certificate_expiry') }}</span>
							</div>
						</div>

						{{-- MSME Docs  --}}
						<div class="col-md-2">
							<div class="mb-1">
								<label>{{ __('company::vendor.msme_act') }}</label>
								<div class="demo-inline-spacing">
									<div class="form-check form-check-inline">
										<label class="form-check-label" for="is_msme_act_yes">
											<input class="form-check-input" type="radio" name="is_msme_act" id="is_msme_act_yes" value="1" @if (isset($vendor->is_msme_act) && $vendor->is_msme_act == true) checked @endif> Yes
										</label>
									</div>
									<div class="form-check form-check-inline">
										<label class="form-check-label" for="is_msme_act_no">
											<input class="form-check-input" type="radio" name="is_msme_act" id="is_msme_act_no" value="0" @if (isset($vendor->is_msme_act) && $vendor->is_msme_act == false) checked @endif @if (!isset($vendor->id) && empty($vendor->id)) checked @endif> NO
										</label>
									</div>
									<span class="text-danger visible">{{ $errors->first('is_msme_act_yes') }}</span>
								</div>
							</div>
						</div>
						<div class="col-md-2">
							<div class="msme_document">
								<x-select name="msme_type" lable="MSME Category" :required="false">
									<option value="">Select Msme Type</option>
									@foreach ($msmeTypeList as $type)
										<option value="{{$type['para_id']}}" @if(isset($vendor->msme_type) && !empty($vendor->msme_type) && $vendor->msme_type==$type['para_id'])  selected @endif>{{$type['para_value']}}</option>
									@endforeach
								</x-select>
								<span class="text-danger visible">{{ $errors->first('msme_type') }}</span>
							</div>
						</div>
						<div class="col-md-2">
							<div class="msme_document">
								<x-input lable="{{ __('company::vendor.urn') }}" value="{{ isset($vendor) ? $vendor->msme_no : '' }}" name="msme_no"  minlength="12" :required="true"></x-input>
								<span class="text-danger visible">{{ $errors->first('msme_no') }}</span>
							</div>
						</div>
						<div class="col-md-4">
							<div class="msme_document">
								<x-input type="file" lable="{{ __('company::vendor.urc') }}" name="msme_docs"
									accept="image/jpeg, image/png,application/pdf" :required="true">
								</x-input>
								<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
								<span class="text-danger visible">{{ $errors->first('msme_docs') }}</span>
							</div>
						</div>
						<div class="col-md-4">
							<div class="msme_document">
								<div class="profile-img-container mt-2">
									<div class="profile-img px-auto">
										@if(isset($vendor->msme_docs) && !empty($vendor->msme_docs))
										<a target="_blank" href="{{ isset($vendor->msme_docs) && !empty($vendor->msme_docs[0]['url']) ? $vendor->msme_docs[0]['url'] : '' }}" class="btn btn-outline-primary">Document</a>
										@endif
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.contact_person') }}</h4>
					<button id="add_contacts" class="btn btn-icon btn-primary add-item waves-effect waves-float waves-light" type="button"
						>
						<i data-feather='plus'></i>
						<span>Add New</span>
					</button>
					{{-- <span class="badge rounded-pill bg-primary badge-up vendor-person-count">1</span> --}}
				</div>
				<div class="card-body item-repeater my-2 py-50">
					<div>
						<span class="text-danger visible">{{ $errors->first('contact') }}</span>
						<div id="contact_persons">
							@if (isset($vendor->persons) && !empty($vendor->persons) && (count($vendor->persons) > 0))
								@foreach ($vendor->persons as $key => $user)
									<div id="contacts{{$key}}" class="row border-bottom pb-1 pt-1 ">
										<div class="col-md-3">
											<x-input lable="{{ __('company::vendor.name') }}"
												value="{{ isset($user) ? $user->contact_name : '' }}"
												name="contact[{{$key ? $key : 0}}][name]"  :required="false">
											</x-input>
										</div>
										<div class="col-md-3">
											<x-input lable="{{ __('company::vendor.mobile') }}" name="contact[{{$key ? $key : 0}}][mobile]"
												value="{{ isset($user) ? $user->contact_mobile : '' }}" maxlength="10"
												minlength="10" data-numberonly :required="false">
											</x-input>
										</div>
										<div class="col-md-3">
											<label class="form-label" for="id_contact_type">Contact Type</label>
											<select data-allow-clear="true" data-placeholder="Select Account Type" class="select2 form-select" name="contact[{{$key ? $key : 0}}][contact_type_id]" id="contact_type_id_{{$key ? $key : 0}}" :required="false">
												<option value="">Select Contact Type</option>
												@foreach ($contactTypeList as $contType)
												@if ((isset($user->contact_type_id) ? $user->contact_type_id : '') == $contType['para_id'])
													<option selected value="{{ $contType['para_id'] }}"> {{$contType['para_value']}} </option>
												@else
													<option value="{{ $contType['para_id'] }}"> {{$contType['para_value']}} </option>
												@endif
												@endforeach
											</select>
										</div>
										
										<div class="col-md-3">
											<x-input type="email" lable="{{ __('company::vendor.email') }}"
												value="{{ isset($user) ? $user->contact_email : '' }}"
												name="contact[{{$key ? $key : 0}}][email]"  :required="false"></x-input>
										</div>
										@if ($key !== 0)
											<div class="col-md-1">
												<div class="pt-2">
													<button onclick="deleteContact({{$key}})" class="btn btn-outline-danger text-nowrap px-1 waves-effect"type="button">
														<i class="fa fa-trash fa-1_3x"></i> 
													</button>
												</div>
											</div>
										@endif

									</div>
								@endforeach
							@else
								<div class="row border-bottom pb-1 pt-1 " id="contacts0">
									<div class="col-md-3">
										<x-input lable="{{ __('company::vendor.name') }}" value="{{ isset($user) ? $user->contact_name : '' }}" name="contact[0][name]"  :required="false"> </x-input>
									</div>
									<div class="col-md-3">
										<x-input lable="{{ __('company::vendor.mobile') }}" name="contact[0][mobile]" value="{{ isset($user) ? $user->contact_mobile : '' }}" maxlength="10" minlength="10"  data-numberonly  :required="false"> </x-input>
									</div>
									<div class="col-md-3">
										<label class="form-label" for="id_contact_type">Contact Type</label>
										<select data-allow-clear="true" data-placeholder="Select Account Type" class="select2 form-select" name="contact[0][contact_type_id]" id="contact_type_id_0" :required="false">
											<option value="">Select Contact Type</option>
											@foreach ($contactTypeList as $contType)
											@if ((isset($user->contact_type_id) ? $user->contact_type_id : '') == $contType['para_id'])
												<option selected value="{{ $contType['para_id'] }}"> {{$contType['para_value']}} </option>
											@else
												<option value="{{ $contType['para_id'] }}"> {{$contType['para_value']}} </option>
											@endif
											@endforeach
										</select>
									</div>
									<div class="col-md-3">
										<x-input type="email" lable="{{ __('company::vendor.email') }}" value="{{ isset($user) ? $user->contact_email : '' }}" name="contact[0][email]"  :required="false"></x-input>
									</div>
								</div>
							@endif
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.services') }}</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-6">
							<div class="mb-1">
								<label class="form-label" for="service_data"><span class="text-danger">*</span>Services</label>
								<select class="form-control" multiple="multiple" data-allow-clear="true" data-placeholder="Enter Details" name="service_data[]" id="service_data" required="">
								</select>
								<span class="text-danger visible">{{ $errors->first('service_data') }}</span>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card international">
				<div class="card-header border-bottom">
					<h4 class="card-title">Have you supplied any service/material to Indian company?</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-6">
							<div class="mb-1">
								<label class="form-label" for="service_data">Have you any collaborative in India?</label>
								<div class="col-sm-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input pastsupplier" type="radio" name="past_supplier" value="1" <?php if(isset($vendor->past_supplier) && $vendor->past_supplier == 1){echo 'checked';} ?> required/>
                                        <label class="form-check-label" for="inlineRadio1">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input pastsupplier" type="radio" name="past_supplier" value="0" <?php if(isset($vendor->past_supplier) && $vendor->past_supplier == 0){echo 'checked';} ?>/>
                                        <label class="form-check-label" for="inlineRadio2" >No</label>
                                    </div>
                                </div>
							</div>
							<div class="mb-1 supplier">
								<div class="col-sm-3">
	                                <input type="text" class="form-control form-control-md" id="supplier_details" name="supplier_details" required value="{{(isset($vendor->past_supplier) && !empty($vendor->past_supplier))?$vendor->supplier_details:''}}" />
	                            </div>
							</div>
						</div>
					</div>
				</div>
			</div>
		
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.bank_details') }}</h4>
				</div>
				<div class="card-body item-repeater my-2 py-50 domestic">
					<div data-vendor-item-list-bank>
						<span class="text-danger visible">{{ $errors->first('banks') }}</span>
						@if (isset($vendor->banks) && !empty($vendor->banks) && (count($vendor->banks) > 0))
							<div id="banks_details">
								@foreach ($vendor->banks as $key => $bank)
										<input type="hidden" name="banks[{{$key}}][id]" value="{{ isset($bank->id) ? $bank->id : '' }}">
										<div  id="bank{{$key}}" class="row bank-row border-bottom pb-1 pt-1 ">
											<div class="col-md-3">
												<x-input lable="{{ __('company::vendor.ifsc_code') }}"
													value="{{ isset($bank->ifsc_code) ? $bank->ifsc_code : '' }}"
													name="banks[{{$key}}][ifsc_code]" maxlength="11" minlength="11" id="bank_ifsc_code_0"></x-input>
											</div>
											<div class="col-md-1 pt-2 ml-1">
												<button type="button" class="btn btn-primary btn_bank">Fetch Bank</button>
											</div>
											<div class="col-md-4">
												<x-input lable="{{ __('company::vendor.name_of_blank') }}"
													value="{{ isset($bank->name_of_bank) ? $bank->name_of_bank : '' }}"
													name="banks[{{$key}}][name]" id="bank_name_0">
												</x-input>
											</div>
											<div class="col-md-4">
												<x-input lable="{{ __('company::vendor.bank_branch') }}"
													value="{{ isset($bank->bank_branch) ? $bank->bank_branch : '' }}"
													name="banks[{{$key}}][branch]" id="bank_branch_0">
												</x-input>
											</div>
											<div class="col-md-4">
												<x-input lable="{{ __('company::vendor.branch_address') }}"
													value="{{ isset($bank->branch_address) ? $bank->branch_address : '' }}"
													name="banks[{{$key}}][address]" id="ban_branch_address"></x-input>
											</div>
											<div class="col-md-4">
												<label class="form-label" for="id_{{ __('company::vendor.account_type') }}"> <span class="text-danger">*</span>{{ __('company::vendor.account_type') }}</label>
												<select data-allow-clear="true" data-placeholder="Select Account Type" class="select2 form-select" name="banks[{{$key}}][account_type]" id="account_type_{{$key}}" required="">
													<option value="">Select Account Type</option>
													@foreach ($accountList as $accType)
													@if ((isset($bank->account_type) ? $bank->account_type : '') == $accType['para_id'])
														<option selected value="{{$accType['para_id']}}">{{$accType['para_value']}}</option>
													@else
														<option value="{{$accType['para_id']}}">{{$accType['para_value']}}</option>
													@endif
													@endforeach
												</select>
											</div>
											<div class="col-md-4">
												<x-input lable="{{ __('company::vendor.branch_account_no') }}"
													value="{{ isset($bank->branch_account_no) ? $bank->branch_account_no : '' }}"
													name="banks[{{$key}}][account_no]" maxlength="30" minlength="5" data-numberandcharonly></x-input>
											</div>
											<div class="col-md-4">
												<x-input type="file" lable="{{ __('company::vendor.bank_docs') }}"
													name="bank_docs_{{$key}}" accept="image/jpeg, image/png" required="{{ (isset($bank->bank_docs) && !empty($bank->bank_docs)) ? false : true }}">
												</x-input>
												<small style="color:grey">{{ __('message.FILE_TYPE_LABLE') }}</small>
											</div>
											<div class="col-md-4">
												<div class="profile-img-container mt-2">
													<div class="profile-img px-auto">
														@if(isset($bank->bank_docs) && !empty($bank->bank_docs[0]['url']))
														<a target="_blank" href="{{ isset($bank->bank_docs) && !empty($bank->bank_docs[0]['url']) ? $bank->bank_docs[0]['url'] : '' }}" class="btn btn-outline-primary ">Document</a>
														@endif
													</div>
												</div>
											</div>
										</div>
								@endforeach
							</div>
						@else
							<div id="banks_details">
								<input type="hidden" name="banks[0][id]" value="0">
								<div id="bank0" class="row bank-row border-bottom pb-1 pt-1 ">
									<div class="col-md-4">
										<x-input type="file" lable="{{ __('company::vendor.bank_docs') }}"  onchange="bankDocsChange(0)" name="bank_docs_0" id="bank_doc" accept="image/jpeg, image/png" :required="false"></x-input>
										<input type="hidden" value="" name="file_count" id="file_count">
									</div>
									<small style="color:grey">({{ __('message.FILE_TYPE_LABLE') }})</small>
									<small style="color:grey">({{ __('message.CANCEL_CHEQUE_MSG') }})</small>
									<div class="col-md-3">
										<x-input lable="{{ __('company::vendor.ifsc_code') }}" name="banks[0][ifsc_code]"  maxlength="11" minlength="11" id="bank_ifsc_code_0"></x-input>
									</div>
									<div class="col-md-1 pt-2 ml-1">
										<button type="button" class="btn btn-primary btn_bank">Fetch Bank</button>
									</div>
									<div class="col-md-4">
										<x-input lable="{{ __('company::vendor.name_of_blank') }}" name="banks[0][name]" id="bank_name_0"> </x-input>
									</div>
									<div class="col-md-4">
										<x-input lable="{{ __('company::vendor.bank_branch') }}" name="banks[0][branch]" id="bank_branch_0"> </x-input>
									</div>
									<div class="col-md-4">
										<x-input lable="{{ __('company::vendor.branch_address') }}" name="banks[0][address]" id="ban_branch_address"></x-input>
									</div>
									<div class="col-md-4">
										<label class="form-label" for="id_{{ __('company::vendor.account_type') }}"> <span class="text-danger">*</span>{{ __('company::vendor.account_type') }}</label>
										<select data-allow-clear="true" data-placeholder="Select Account Type" class="select2 form-select" name="banks[0][account_type]" id="account_type_0" required="">
											<option value="">Select Account Type</option>
											@foreach ($accountList as $accType)
											<option value="{{$accType['para_id']}}">{{$accType['para_value']}}</option>
											@endforeach
										</select>
									</div>
									<div class="col-md-4">
										<x-input lable="{{ __('company::vendor.branch_account_no') }}" name="banks[0][account_no]"  data-numberandcharonly maxlength="20" minlength="9" ></x-input>
									</div>
									<div class="col-md-4">
										<div class="profile-img-container p-1">
											<div class="profile-img px-auto">

											</div>
										</div>
									</div>
								</div>
							</div>
						@endif
						<!-- <div class="declaration">
							<div class="row">
								<div class="col-12">
									<br>
									<input type="checkbox" name="declaration" required="true"> <strong> I hereby declare that the details furnished above are true and correct to the best of my knowledge and belief.</strong>
									
								</div>
							</div>
						</div> -->
					</div>
				</div>
				<div class="card-body item-repeater my-2 py-50 international">
					<div data-vendor-item-list-bank>
						<input type="hidden" name="banks[1][id]" value="{{ isset($bank->id) ? $bank->id : '' }}">
						<div class="row">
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
								<x-input type="file" lable="{{ __('company::vendor.bank_docs') }}" onchange="bankDocsChange(0)" name="bank_docs_1" accept="image/jpeg, image/png" :required="false"></x-input>
								<input type="hidden" value="" name="file_count" id="file_count">
							</div>
							<div class="col-md-4">
								<div class="profile-img-container mt-2">
									<div class="profile-img px-auto">
										@if(isset($bank->bank_docs) && !empty($bank->bank_docs[0]['url']))
										<a target="_blank" href="{{ isset($bank->bank_docs) && !empty($bank->bank_docs[0]['url']) ? $bank->bank_docs[0]['url'] : '' }}" class="btn btn-outline-primary ">Document</a>
										@endif
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- DISCLOSURE FORM -->
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('company::vendor.disclosure_related_party_heading') }}</h4>
				</div>
				<div class="card-body item-repeater my-2 py-50">
					@if(isset($vendorDisclosure) && !empty($vendorDisclosure))
						@foreach($vendorDisclosure as $key => $value)
							@if($value->parent_id == 0)
								<div class="disclouser">
									<div class="row">
										<div class="col-12">
											<strong>{{$value->text_value}}</strong>&nbsp; 
											@if($value->id == 1 || $value->id == 12)
											<input type="checkbox" class="form-check-input" 
											id="disclouser_data_{{$key}}" onclick="showDisclouser({{$key}})" name="disclouser[{{$value->id}}]" <?php $details = (!empty($value->disclosure_value)) ? 'checked' :  ''; echo $details;?>><!-- Default checked -->
											@endif
										</div>
									</div>
								</div>
								<br>
								<div class="child_disclouser_{{$key}}" style="display: <?php echo ((!empty($value->disclosure_value) && ($value->disclosure_value == 1 || $value->disclosure_value == 'on')) || $value->id != 1) ? 'block' :  'none'; ?>;">
									@if(isset($value->child_data) && !empty($value->child_data))
										@foreach($value->child_data as $ck => $cv)
											<div class="row">
                                        		<div class="col-12">
                                        			 <div class="mb-1 row">
		                                                <label for="colFormLabelLg" class="col-sm-3 col-form-label-lg">{{$cv['text_value']}}</label>
		                                                @if($cv['data_type_name'] == 'textbox')
			                                                <div class="col-sm-3">
			                                                    <input type="text" class="form-control form-control-md" id="{{$cv['id']}}" name="disclouser[{{$cv['id']}}]" value="{{(isset($cv['disclosure_value']) && !empty($cv['disclosure_value']))?$cv['disclosure_value']:''}}" />
			                                                </div>
		                                                @endif
		                                                @if($cv['data_type_name'] == 'radio')
			                                                <div class="col-sm-3">
			                                                    <div class="form-check form-check-inline">
						                                            <input class="form-check-input" type="radio" name="disclouser[{{$cv['id']}}]" id="disclouser_{{$cv['id']}}" value="1" <?php if(isset($cv['disclosure_value']) && $cv['disclosure_value'] == 1){ echo 'checked';} ?> required/>
						                                            <label class="form-check-label" for="inlineRadio1">Yes</label>
						                                        </div>
						                                        <div class="form-check form-check-inline">
						                                            <input class="form-check-input" type="radio" name="disclouser[{{$cv['id']}}]" id="disclouser_{{$cv['id']}}" value="0" <?php if(((isset($cv['disclosure_value']) && $cv['disclosure_value'] != 1) || !isset($cv['disclosure_value'])) && isset($vendor)){ echo 'checked';} ?>/>
						                                            <label class="form-check-label" for="inlineRadio2" >No</label>
						                                        </div>
			                                                </div>
		                                                @endif
		                                            </div>
                                        		</div>
                                        	</div>
										@endforeach
									@endif
                                </div>
							@endif
						@endforeach
					@endif
					<div class="modal" id="openViewModal" aria-hidden="true" data-bs-focus="false" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title">New Registration?</h5>

									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								</div>
								<div class="modal-body">
									<p>keep the following documents ready as they will be required for completing registration</p>
									<p>1.PAN card</p>
									<p>2.GSTN registration Certificate</p>
									<p>3.MSME registration certificate</p>
									<p>4.Certificate of Incorporation (only CIN number required)</p>
									<p>5.Cancelled cheque (Cancel cheque copy must be in color copy)</p>
								</div>
								<div class="modal-footer">
        							<button type="button" data-bs-dismiss="modal" class="btn btn-primary">Ok</button>
        						</div>
							</div>
						</div>
					</div>
					<!-- DECLARATION -->
					<div class="declaration">
						<div class="row">
							<div class="col-12">
								<br>
								<!-- <input type="checkbox" name="declaration" required="true"> <strong>I hereby declare that the details furnished above are true and correct to the best of my knowledge and belief.</strong> -->
								<input type="checkbox" name="policy_checked1" required="true"> <strong> I/we confirm that the above information is true and best to my/our knowledge and belief and I/we undertake to inform NEPRA in advance about any subsequent change in the information provided above.</strong>
							</div>
						</div>
						<div class="row">
							<div class="col-12">
								<br>
								<input type="checkbox" name="policy_checked2" required="true"> <strong>I/we have read and understood the<a href="{{ asset('storage/pdf/AntiBriberyPolicy.pdf') }}" target="_blank">  Anti Bribery &  Anti Corruption Policy </a> and <a href="{{ asset('storage/pdf/AntiMoneyLaunderingPolicy.pdf') }}" target="_blank"> Anti Money Laundering Policy </a> and I/we along with our employees/workers/representatives undertake to strictly adhere to the same. Also, I/we undertake to comply with the statutory requirements as may be applicable.</strong>
							</div>
						</div>
					</div>
					<!-- DECLARATION -->
				</div>
			</div>

			 <!-- DISCLOSURE FROM  -->

			<div class="row">
				<div class="col-12 text-center">
					<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" id="regVendor" name="submit" value="submit">Save</button>
					<a type="button" href="{{ route('company.vendor') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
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
		function gstPanMatch(){
			var gst 	= $('#gst_no').val();
			var pan_no 	= $('#pan_no').val();
			var gst_pan	= gst.substr(2, -3);
			if(pan_no == gst_pan) {
				$('#gst_pan').html('Invalid PAN and GST No.')
			}
		}
		$(document).ready(function() {
			var vendor_id = $('#vendor_id').val();
			if(vendor_id == "" || vendor_id == undefined){
				$('#openViewModal').modal('show');	
			}
			$('.international').hide();
			$('.supplier').hide();
		});
		$('#payment_terms').select2();
		function deleteContact(e) {
			$('#contact_persons').find('#contacts'+e).remove()
		}
		function deleteBank(e) {
			$('#banks_details').find('#bank'+e).remove()
			}

			function bankDocsChange(i) {
				MyApp.fileValidation({
				Tag: '#bank_docs'+i
			}, function(response) {
				var reader = new FileReader();
				reader.onload = function() {
					$("#previewBank_img"+i).attr("src", reader.result);
				}
				reader.readAsDataURL(response);
			});
			OCRBankDoc();
		}
		@if (isset($vendor) && (!empty($vendor->id)))
			$("#regional_segment").prop('readonly',true);
			$('#username').prop('readonly', true);
			$("#name").prop('readonly',true);
			$("#mobile").prop('readonly',true);
		@endif

		function accTypeSelect(){
			$('[id^=account_type]').select2({
				allowClear: true,
				dropdownParent: $('#banks_details')
			});
		}

		function contactTypeList(){
			$('[id^=contact_type_id_]').select2({
				allowClear: true,
				dropdownParent: $('#contact_persons')
			});
		}

		function showDisclouser(id){

			if ($("#disclouser_data_"+id).is(':checked')) {
				$('.child_disclouser_'+id).show();
				$('.child_disclouser_'+id).find('input:text')
				.each(function() {
					$(this).prop('required',true);
				});
			} else {
				$('.child_disclouser_'+id).hide();
				$('.child_disclouser_'+id).find('input:text')
		        .each(function() {
		            $(this).val('');
		            $(this).prop('required',false);
		        });
			}
		}

		function OCRDoc(docType,inputId,outputId) {
			return false;
			var fileInput = document.getElementById(inputId);
		  	var file = fileInput.files[0];
		  	var formData = new FormData();
		  	formData.append('doc', file);
		  	formData.append('docType', docType);
			$.ajax({

				url: "{{ route('textractDoc') }}",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				type: 'post',
				data:  formData,
				cache: false,
				contentType: false,
				processData: false,
				beforeSend: function () {
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				success: function (response) {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
					let res = JSON.parse(response);
					$("#"+outputId).val(res.no.split(" ").join(""));
					$("#"+outputId).parent().parent().siblings('.ocr_fetched').show();
				},
				error: function (xhr, status, error) {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
					MyApp.alert({ type: 'error', message: 'Unable to detect text for given file.' });
					$("#"+outputId).val("");
					$("#"+outputId).parent().parent().siblings('.ocr_fetched').hide();
				}
			});
        }

        function OCRBankDoc() {
        	return false;
			var fileInput = document.getElementById("bank_doc");
		  	var file = fileInput.files[0];
		  	var formData = new FormData();
		  	formData.append('doc', file);
		  	formData.append('docType', "bank");
			$.ajax({

				url: "{{ route('textractDoc') }}",
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				type: 'post',
				data:  formData,
				cache: false,
				contentType: false,
				processData: false,
				beforeSend: function () {
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				success: function (response) {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
					let res = JSON.parse(response);
					$("#bank_ifsc_code_0").val(res.no.split(" ").join(""));
					$(".btn_bank").trigger('click');
				},
				error: function (xhr, status, error) {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
					MyApp.alert({ type: 'error', message: 'Unable to detect text for given file.' });
					$("#bank_ifsc_code_0").val("");
				}
			});
        }

		$(function() {
			/*password validation */
			$.validator.addMethod('password', function (value) { 
				return /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/.test(value); 
			}, 'Password must be more than 6 characters long, should contain at-least 1 Uppercase, 1 Lowercase, 1 Numeric and 1 special character.');

			$('#fp-range').flatpickr({
				altInput: true,
				altFormat: "Y-m-d",
				dateFormat: "Y-m-d",
				allowInput: false
			});

			$(".ocr_fetched").hide();

			var i = 0
			var j = $('#bank_count').val() - 1
			var banks_index_count = $('#bank_count').val()
			$("#bank_ifsc_code_0").keyup(function(){
				$('#bank_ifsc_code_0').val (function () {
				    return this.value.toUpperCase();
				})
			});

			$(document).find('input.pastsupplier').on('click',function() {
				var past_supplier = $(this).val();
				if(past_supplier==1) {
					$(document).find('.supplier').show();
				} else {
					$(document).find('.supplier').hide();
				}
			});

			@isset($vendor->past_supplier)
				@if($vendor->past_supplier==1)
					$(document).find('.supplier').show();
				@else
					$(document).find('.supplier').hide();
				@endif
			@endisset

			$('#add_contacts').click(function () {
				i++
				var html = ''
				html += '<div class="row border-bottom pb-1 pt-1" id="contacts'+i+'">'
				html += '<div class="col-md-3"><label for="contact_name"> Name</label><input required class="form-control" value="" name="contact['+i+'][name]" :required="false"> </input> </div>'
				html += '<div class="col-md-3"><label for="contact_mobile"> Mobile No.</label><input required class="form-control" value="" name="contact['+i+'][mobile]" :required="false" minlength="10" maxlength="10" data-numberonly> </input> </div>'
				html += '<div class="col-md-3"><label class="form-label" for="id_contact_type">Contact Type</label><select data-allow-clear="true" data-placeholder="Select Contact Type" class="select2 form-select" name="contact['+i+'][contact_type_id]" id="contact_type_id_'+i+'" :required="false"><option value="">Select Contact Type</option> @foreach ($contactTypeList as $contType) <option value="{{ $contType['para_id'] }}"> {{$contType['para_value']}} </option> @endforeach </select></div>'
				html += '<div class="col-md-3"><label for="contact_email"> Email Address</label><input required class="form-control" value="" name="contact['+i+'][email]" :required="false"> </input> </div>'
				html += '<div class="col-md-1"><div class="pt-2"><button type="button" onclick="deleteContact('+i+')" class="btn btn-outline-danger text-nowrap px-1 waves-effect"> <i class="fa fa-trash fa-1_3x"></i> </button> </div> </div>'

				html += '</div>'
				$('#contact_persons').append(html)

			})
			$('#add_banks').click(function () {
				j++
				banks_index_count++
				var html = ''
				html += '<div id="bank'+j+'" class="row bank-row border-bottom pb-1 pt-5 position-relative">'
				html += '<div class="col-md-4 pb-1"><label for="name_of_bank"> Name of Bank</label><input required class="form-control" value="" name="banks['+j+'][name]"> </input> </div>'
				html += '<div class="col-md-4 pb-1"><label for="bank_branch"> Bank Branch</label><input required class="form-control" value="" name="banks['+j+'][branch]"> </input> </div>'
				html += '<div class="col-md-4 pb-1"><label for="branch_address"> Branch Address</label><input class="form-control" value="" name="banks['+j+'][address]"> </input> </div>'
				html += '<div class="col-md-4 pb-1"><label for="account_type"> Account Type</label><select required class="form-control select2" placeholder="Select Account Type" name="banks['+j+'][account_type]" id="account_type'+j+'" > <option value=""></option> @foreach ($accountList as $accType)<option value="{{$accType["para_id"]}}">{{$accType["para_value"]}}</option> @endforeach</select></div>'
				html += '<div class="col-md-4 pb-1"><label for="branch_account_no"> Account No.</label><input required class="form-control" value="" name="banks['+j+'][account_no]" maxlength="20" minlength="9" > </input> </div>'
				html += '<div class="col-md-4 pb-1"><label for="ifsc_code"> IFSC code</label><input required class="form-control" value="" name="banks['+j+'][ifsc_code]" maxlength="11" minlength="11"> </input> </div>'
				html += '<div class="col-md-4 pb-1"><label for="bank_docs"> Bank Document</label><input id="bank_docs'+j+'" onchange="bankDocsChange('+j+')" class="form-control" type="file" value="" accept="image/jpeg, image/png" name="bank_docs'+j+'"> </input> </div>'
				html += '<div class="col-md-4"><div class="profile-img-container p-1"><div class="profile-img px-auto"><img src="http://localhost/BAMS/public/assets/images/icons/file-icons/doc.png" id="previewBank_img'+j+'" class="rounded img-fluid" style="max-width: 200px; max-height: 200px" alt="GST Document image" /> </div></div></div>'
				html += '<div class="position-absolute text-end" style="top:2px"><button type="button" onclick="deleteBank('+j+')" class="btn btn-outline-danger text-nowrap px-1 waves-effect"> <i class="fa fa-trash fa-1_3x"></i></button> </div>'

				html += '</div>'
				$('#banks_details').append(html)
				$('#bank_count').val(banks_index_count)

				accTypeSelect()
			})

			
			let mergeData = function() {
				let data = [];
				data.append(contactPersonSerialize());
				return data;
			}

			$('#service_data').select2({
				tags: true,
				ajax: {
					url: "{{ route('company.vendor.services.dropdown') }}",
					headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
					dataType: 'json',
					type: "POST",
					data: function(params) {
						var query = {terms: params.term,web:1}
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

			@if (isset($vendor) && (!empty($vendor->id)))
				var serviceData = '<?php echo (isset($serviceData))? json_encode($serviceData):[]; ?>';
				if(serviceData && serviceData.length > 0){
					var PreSelectedServices = $('#service_data');
					var selectedValues = new Array();
					$.each(JSON.parse(serviceData), function(key, service) {
						var option = new Option(service.service_name,service.id, true, true);
						PreSelectedServices.append(option).trigger('change');
						
					});
				}
			@endif

			$(document).on('change', 'input[name="gst_registered"]', function(e) {
				if ($('input[name="gst_registered"]:checked').val() == true) {
					$('#gst_docs').prop('required', true);
					$('#gst_no').prop('required', true);
					$('.gst_document').show();
					$('input[name="aadhar_no"]').prop('required', false);
					$('input[name="aadhar_docs"]').prop('required', false);
				} else {
					$('#gst_docs').prop('required', false);
					$('#gst_no').prop('required', false);
					$('.gst_document').hide();
					var org_type = $('#organization_type').val();
					if(org_type == 10) {
						$('input[name="aadhar_no"]').prop('required', false);
						$('input[name="aadhar_docs"]').prop('required', false);
						$('input[name="aadhar_no"]').removeClass('error');
						$('input[name="aadhar_docs"]').removeClass('error');
					} else {
						$('input[name="aadhar_no"]').prop('required', true);
						$('input[name="aadhar_docs"]').prop('required', true);
					}
				}
			});
			$(document).on('change', 'input[name="is_msme_act"]', function(e) {
				if ($('input[name="is_msme_act"]:checked').val() == true) {
					$('#msme_docs').prop('required', true);
					$('#msme_no').prop('required', true);
					$('.msme_document').show();
				} else {
					$('#msme_docs').prop('required', false);
					$('#msme_no').prop('required', false);
					$('.msme_document').hide();
				}
			});
			
			$(document).on('click', '#gst_registered_no', function(e) {
				$('.gst_document').hide();
				var org_type = $('#organization_type').val();
				if(org_type == 10) {
					$('input[name="aadhar_no"]').prop('required', false);
					$('input[name="aadhar_docs"]').prop('required', false);
				} else {
					$('input[name="aadhar_no"]').prop('required', true);
					$('input[name="aadhar_docs"]').prop('required', true);
				}
			});

			@if(isset($vendorBranch->gst_registered))
				$('input[name="gst_registered"]').trigger('change');
			@endif

			
			$('input[name="is_msme_act"]').trigger('change');
			

			$(document).on('click', '#is_msme_act_yes', function(e) {
				$('.msme_document').show();
			});

			$(document).on('click', '#is_msme_act_no', function(e) {
				$('.msme_document').hide();
			});

			$('#vendor_form').submit(function (e) {
				e.preventDefault();
				if ($(this).valid()) {
					var formData = new FormData(this);
					var regional_segment_val = $("#regional_segment").val();
					formData.append("regional_segment",regional_segment_val);
					$.ajax({
						url: $(this).attr('action'),
						type: $(this).attr('method'),
						data: formData,
						cache: false,
						contentType: false,
						processData: false,
						beforeSend: function () {
							spinner.show();
							$(this).css({ 'opacity': '0.3' });
							$("#regVendor").attr('disabled','disabled');
						},
						complete: function () {
							spinner.hide();
							$(this).css({ 'opacity': 'unset' });
						},
						success: function (response) {
							MyApp.alert({ type: response.type, message: response.msg });
							if (response.status) {
								if (response.url != "" || response.data.url !="") {
									setTimeout(() => {
										if ('url' in response.data) {
											window.open(response.data.url, '_self');
										}
									}, 1500);
								}
							}
						},
						error: function (xhr, status, error) {
							let e = JSON.parse(xhr.responseText);
							$("#regVendor").removeAttr('disabled');
							
							$.each(e.errors, function( index, value ) {
								MyApp.alert({ type: 'error', message: value });
							});
						
						}
					});
				}
			});
			// Organization type change
			$(document).on('change', 'select[name="organization_type"]', function(e) {
				if(this.value == 2 || this.value == 3){
					$(".cin_div").css("display","block");
				} else {
					$(".cin_div").css("display","none");
				}
				if(this.value == 10)
				{
					$('input[name="aadhar_no"]').prop('required', false);
					$('input[name="aadhar_docs"]').prop('required', false);
					$('input[name="aadhar_no"]').removeClass('error');
					$('input[name="aadhar_docs"]').removeClass('error');
				} else {
					$('input[name="aadhar_no"]').prop('required', true);
					$('input[name="aadhar_docs"]').prop('required', true);
				}
			});
			//PERSON ADD MORE
			$(document).on('click', '[data-repeater-create]', function() {
				if (($('[data-repeater-delete]').length) < 3) {
					let item = $('[data-vendor-item-list]').find('[data-vendor-item]').first();
					$(document).find('[data-vendor-item-list]').append(item.html());
					$('.vendor-person-count').html($('[data-repeater-delete]').length);
				} else {
					MyApp.alert({
						type: 'info',
						message: 'Sorry ,You can add maximum ' + $('[data-repeater-delete]')
							.length + ' Contact details.'
					});
				}
			});

			$(document).on('click', '[data-repeater-delete]', function() {
				if (($('[data-repeater-delete]').length) > 1) {
					$(this).parents('div.row').remove();
					$('.vendor-item-count').html($('[data-repeater-delete]').length);
				} else {
					MyApp.alert({
						type: 'info',
						message: 'You can not remove minimum  ' + $('[data-repeater-delete]')
							.length +
							' contact details.'
					});
				}
			});
			$('.btn_bank').click(function (e) {
				var IFSC_CODE = $('#bank_ifsc_code_0').val();
				var url = "/bankdetails.php?"+IFSC_CODE+"&web=1";
				$.ajax({
					url: url,
					type:'post',
					cache: false,
					dataType: 'json',
					contentType: false,
					processData: false,
					success: function(Response) {
						$('#bank_name_0').val(Response.data.BANK);
						$('#bank_branch_0').val(Response.data.BRANCH);
						$('#ban_branch_address').val(Response.data.ADDRESS);
					}
				});
			});
			$('#username').on('keypress', function(e) {
            	if (e.which == 32){
            		MyApp.alert({ type: 'error', message: 'Space is not valid' });
               		return false;
            	}
        	});
			$(document).on('click', '[data-repeater-delete-bank]', function() {
				if (($('[data-repeater-delete-bank]').length) > 1) {
					$(this).parents('div.row').remove();
					$('.vendor-item-count').html($('[data-repeater-delete-bank]').length);
				} else {
					MyApp.alert({
						type: 'info',
						message: ' Vendor Banks ' + $('[data-repeater-delete-bank]').length +
							' is Complsory.'
					});
				}
			});


			var organizationSelect = $('#organization_type');
			MyApp.Fatch({
				url: '{{ route('organization.list') }}'
			}, function(response) {
				var list = `<option value="">select state</option>`;
				if (response) {
					response.forEach(e => {
						list +=
							`<option value="${e.id}">${e.organization_type}</option>`;
					});
				}
				$(document).find('#organization_type').empty().html(list);
				@isset($vendor->organization_type)
					$('select#organization_type').val('{{ $vendor->organization_type }}').trigger('change');
				@endisset
			});

			@isset($vendor->regional_segment)
				@if($vendor->regional_segment==1)
					$('.domestic').show();
					$('.international').hide();
					$("#regional_segment").select2({disabled:'readonly'});
				@else
					$('.domestic').hide();
					$('.international').show();
					$("#regional_segment").select2({disabled:'readonly'});
				@endif
				var url = "{{ route('company.country-by-regional', ':id') }}";
				url = url.replace(':id', {{$vendor->regional_segment}});
				MyApp.Fatch({ url: url }, function(response) {
					var list = `<option value="">select country</option>`;
					if (response.status) {
						response.data.forEach(e => {
							list +=
								`<option value="${e.country_id}">${e.country_name}</option>`;
						});
					}
					$(document).find('#country_id').empty().html(list);
					$(document).find('#state_id').empty().html();
					$(document).find('#city_id').empty().html();
					@isset($vendorBranch->country)
						$('select#country_id').val('{{ $vendorBranch->country }}').trigger('change');
					@endisset
				});
			@endisset

			$(document).on('change', '#regional_segment', function(e) {
				var val = $(this).val();
				if(val==1) {
					$('.domestic').show();
					$('.international').hide();
					$('input#mobile').attr({minlength:10,maxlength:10});
				} else {
					$('.domestic').hide();
					$('.international').show();
					$('input#mobile').attr({minlength:6,maxlength:16});
				}
				var url = "{{ route('company.country-by-regional', ':id') }}";
				url = url.replace(':id', val);
				MyApp.Fatch({ url: url }, function(response) {
					var list = `<option value="">select country</option>`;
					if (response.status) {
						response.data.forEach(e => {
							list +=
								`<option value="${e.country_id}">${e.country_name}</option>`;
						});
					}
					$(document).find('#country_id').empty().html(list);
					$(document).find('#state_id').empty().html();
					$(document).find('#city_id').empty().html();
					@isset($vendorBranch->country)
						$('select#country_id').val('{{ $vendorBranch->country }}').trigger('change');
					@endisset
				});
			});

			$(document).on('change', '#country_id', function(e) {
				var id = $('#country_id option:selected').val();
				if(id=='') {return false;}
				var url = "{{ route('admin.country-by-state', ':id') }}";
				url = url.replace(':id', id);
				MyApp.Fatch({ url: url }, function(response) {
					var list = `<option value="">select state</option>`;
					if (response.status) {
						response.data.forEach(e => {
							list +=
								`<option value="${e.state_id}">${e.state_name}</option>`;
						});
					}
					$(document).find('#state_id').empty().html(list);
					$(document).find('#city_id').empty().html();
					$('#state').trigger('change');
					$('#state_id').trigger('change');
					@isset($vendorBranch->state)
						$('select#state_id').val('{{ $vendorBranch->state }}').trigger('change');
					@endisset
				});
			});
			@isset($vendorBranch->country)
				$('#country_id').change();
			@endisset

			$(document).on('change', '#state_id', function(e) {
				var id 				= $('#state_id option:selected').val();
				if(id=='') {return false;}
				var branch_city_id 	= '{{ isset($vendorBranch->city) && !empty($vendorBranch->city) ? $vendorBranch->city : '' }}';
				var url = "{{ route('admin.state-by-city', ':id') }}";
				url = url.replace(':id', id);

				MyApp.Fatch({ url: url }, function(response) {
					var list = `<option value="">select city</option>`;
					if (response.status) {
						response.data.forEach(e => {
							if (e.city_id == branch_city_id)
							{
								list += `<option value="${e.city_id}" selected>${e.city}</option>`;
							}
							list += `<option value="${e.city_id}">${e.city}</option>`;
						});
					}
					$(document).find('#city_id').empty().html(list);
					$('#city').trigger('change');
					$('#city_id').trigger('change');
					@isset($vendorBranch->city)
						$('select#city_id').trigger('change');
					@endisset
				});
			});

			@if (!empty($vendor->msme_docs[0]['url']))
				$('#msme_docs').prop('required', false);
				$('#msme_docs').removeClass('error');
			@else
				$('input[name="is_msme_act"]').click(function(e) {
					if ($(this).val() == true) {
						$('#msme_docs').prop('required', true);
						$('#msme_docs').prop('disabled', false);
						$("#msme_type").prop('disabled',false);
					} else {
						$('#msme_docs').prop('disabled', true);
						$('#msme_docs').prop('required', false);
						$("#msme_type").val('').change();
						$("#msme_type").prop('disabled',true);
					}
				});
			@endif
			@if (!empty($vendor->aadhar_docs[0]['url']))
				$('input[name="aadhar_docs').prop('required', false);
				$('input[name="aadhar_docs').removeClass('error');
			@endif
			@if (!empty($vendor->gst_docs[0]['url']))
				$('#gst_docs').prop('required', false);
				$('#gst_docs').removeClass('error');
			@else
				var gst_registered 	= $('input[name="gst_registered"]').val();
				$('input[name="gst_registered"]').click(function(e) {
					if ($(this).val() == true) {
						$('#gst_docs').prop('required', true);
						$('#gst_no').prop('required', true);
						$('input[name="aadhar_no"]').prop('required', false);
						$('input[name="aadhar_docs"]').prop('required', false);
					} else {
						$('#gst_docs').prop('required', false);
						$('#gst_docs').removeClass('error');
						$('#gst_no').prop('required', false);
						$('input[name="aadhar_no"]').prop('required', true);
						$('input[name="aadhar_docs"]').prop('required', true);
					}
				});
				if ($('input[name="gst_registered"]').val() == true) {
					$('#gst_docs').prop('required', true);
					$('#gst_no').prop('required', true);
					$('input[name="aadhar_no"]').prop('required', false);
					$('input[name="aadhar_docs"]').prop('required', false);
				} else {
					$('#gst_docs').prop('required', false);
					$('#gst_no').prop('required', false);
					$('input[name="aadhar_no"]').prop('required', true);
					$('input[name="aadhar_docs"]').prop('required', true);
				}
			@endif
			
			@if(isset($vendor->is_msme_act) && $vendor->is_msme_act==true)
			$("#msme_type").prop('disabled',false);
			$('#msme_docs').prop('disabled', false);
			@else
			$('#msme_docs').prop('disabled', true);
			$("#msme_type").prop('disabled',true);
			@endif

			$('#gst_docs').change(function(e) {
				Required(this, '#gst_no');
			});

			@if (isset($vendor->gst_docs[0]['url']) && empty($vendor->gst_docs[0]['url']))
				$('#gst_no').keyup(function(e) {
					Required(this, '#gst_docs');
				});
			@endif
			$('#gst_docs').change(function(e) {
				Required(this, '#gst_no');
			});

			@if(!isset($vendor->id))
				$('#pan_no').keyup(function(e) {
					Required(this, '#pan_docs');
				});
				$('#gst_no').keyup(function(e) {
					Required(this, '#gst_docs');
				});
			@endif
			@if(isset($vendor->pan_docs[0]['url']) && empty($vendor->pan_docs[0]['url']))
				$('#pan_docs').change(function(e) {
					Required(this, '#pan_no');
				});
			@endif

			MyApp.fileValidation({ Tag: '#msme_docs' });
			MyApp.fileValidation({ Tag: '#gst_docs' });
			MyApp.fileValidation({ Tag: '#pan_docs' });
			MyApp.fileValidation({ Tag: '#bank_docs_0' });

		});
	</script>
@endpush
