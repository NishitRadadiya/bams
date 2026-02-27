<?php 
	$data_msme 			= (isset($data["msme_docs"][0]["mime_type"])&& (!empty($data["msme_docs"][0]["mime_type"]))?$data["msme_docs"][0]["mime_type"]:'');
	$ext_url 			= array("png", "jpg", "gif");
	$icon 				= "";
	if(!empty($data_msme)) {
		$icon = (in_array($data_msme, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
	$status 					= (isset($data["status"]) && (!empty($data["status"]))?$data["status"]:0);
	$two_level_approval 		= (isset($data["two_level_approval"]) && (!empty($data["two_level_approval"]))?$data["two_level_approval"]:0);
	$need_to_verify 			= (isset($data["need_to_verify"]) && (!empty($data["need_to_verify"]))?$data["need_to_verify"]:0);
	$name 						= (isset($data["name"]) && (!empty($data["name"]))?$data["name"]:'');
	$id 						= (isset($data["id"]) && (!empty($data["id"]))?$data["id"]:0);
	$vendor_code 				= (isset($data["vendor_code"]) && (!empty($data["vendor_code"]))?$data["vendor_code"]:'');
	$regional_segment 			= (isset($data["regional_segment"]) && (!empty($data["regional_segment"]))?$data["regional_segment"]:'');
	$organization_type_title 	= (isset($data["organization_type_title"]) && (!empty($data["organization_type_title"]))?$data["organization_type_title"]:'');
	$create_by_name 			= (isset($data["create_by_name"]) && (!empty($data["create_by_name"]))?$data["create_by_name"]:'');
	$creater_department_name 	= (isset($data["department_name"]) && (!empty($data["department_name"]))?$data["department_name"]:'');
	$creater_designation_name 	= (isset($data["designation_name"]) && (!empty($data["designation_name"]))?$data["designation_name"]:'');
	$creater_mobile 			= (isset($data["creater_mobile"]) && (!empty($data["creater_mobile"]))?$data["creater_mobile"]:'');
	$creater_location 			= (isset($data["creater_location"]) && (!empty($data["creater_location"]))?$data["creater_location"]:'');
	$approved_by_name 			= (isset($data["approved_by_name"]) && (!empty($data["approved_by_name"]))?$data["approved_by_name"]:'');
	$remark 					= (isset($data["remark"]) && (!empty($data["remark"]))?$data["remark"]:'');
	$email 						= (isset($data["email"]) && (!empty($data["email"]))?$data["email"]:'');
	$mobile 					= (isset($data["mobile"]) && (!empty($data["mobile"]))?$data["mobile"]:'');
	$pan_no 					= (isset($data["pan_no"]) && (!empty($data["pan_no"]))?$data["pan_no"]:'-');
	$pan_url 					= (isset($data["pan_docs"][0]["url"]) && (!empty($data["pan_docs"][0]["url"]))?$data["pan_docs"][0]["url"]:'-');
	$data_pan 					= (isset($data["pan_docs"][0]["mime_type"])&& (!empty($data["pan_docs"][0]["mime_type"]))?$data["pan_docs"][0]["mime_type"]:'');
	$icon_pan 					= "";
	if(!empty($data_pan)) {
		$icon_pan 		= (in_array($data_pan, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
	$gst_no 			= (isset($data["gst_no"]) && (!empty($data["gst_no"]))?$data["gst_no"]:'-');
	$gst_registered 	= (isset($data["branch_gst_registered"]) && !empty($data["branch_gst_registered"])) ? 1:0;
	$is_approved 		= (isset($data["is_approved"]) ?$data["is_approved"]:0);
	$isApprove 			= (isset($data["isApprove"]) ?$data["isApprove"]:0);
	$gst_docs 			= (isset($data["gst_docs"][0]["url"]) && (!empty($data["gst_docs"][0]["url"]))?$data["gst_docs"][0]["url"]:'-');
	$data_gst 			= (isset($data["gst_docs"][0]["mime_type"])&& (!empty($data["gst_docs"][0]["mime_type"]))?$data["gst_docs"][0]["mime_type"]:'');
	$icon_gst 			= "";
	if(!empty($data_gst)) {
		$icon_gst		= (in_array($data_gst, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
	$is_msme_act 		= (isset($data["is_msme_act"]) && ($data["is_msme_act"] == 1 ) ?"Yes" : "No" );
	$msme_no 			= (isset($data["msme_no"]) && !empty($data["msme_no"]) ? $data['msme_no']: "" );
	$msme_type 			= (isset($data["msme_type"]) && !empty($data["msme_type"]) ? $data['msme_type']: "" );
	$msme_type_name 	= (isset($data["msme_type_name"]) && !empty($data["msme_type_name"]) ? $data['msme_type_name']: "" );
	$msme_docs 			= (isset($data["msme_docs"][0]["url"]) && (!empty($data["msme_docs"][0]["url"]))?$data["msme_docs"][0]["url"]:'-');
	$cin_no 			= (isset($data["cin_no"]) && (!empty($data["cin_no"]))?$data["cin_no"]:'No');
	$cin_docs 			= (isset($data["cin_docs"][0]["url"]) && (!empty($data["cin_docs"][0]["url"]))?$data["cin_docs"][0]["url"]:'-');
	$data_cin 			= (isset($data["cin_docs"][0]["mime_type"])&& (!empty($data["cin_docs"][0]["mime_type"]))?$data["cin_docs"][0]["mime_type"]:'');
	$icon_cin 			= "";
	if(!empty($data_cin)) {
		$icon_cin		= (in_array($data_cin, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
	$iban_no 			= (isset($data["banks"][0]["iban_no"]) && (!empty($data["banks"][0]["iban_no"]))?$data["banks"][0]["iban_no"]:'-');
	$shift_code 		= (isset($data["banks"][0]["shift_code"]) && (!empty($data["banks"][0]["shift_code"]))?$data["banks"][0]["shift_code"]:'-');
	$intermediatory_bank 	= (isset($data["banks"][0]['intermediatory_bank']) && (!empty($data["banks"][0]['intermediatory_bank']))?$data["banks"][0]['intermediatory_bank']:'-');
	$paymentTermsTypeList 	= (isset($data['paymentTermsTypeList']) && (!empty($data['paymentTermsTypeList'])) ? json_encode($data['paymentTermsTypeList']) : array());
	$onsCategoryList 		= (isset($data['onsCategoryList']) && (!empty($data['onsCategoryList'])) ? json_encode($data['onsCategoryList']) : array());
	$expenseTypeList 		= (isset($data['expenseTypeList']) && (!empty($data['expenseTypeList'])) ? json_encode($data['expenseTypeList']) : array());
	$msmeTypeList 			= (isset($data['msmeTypeList']) && (!empty($data['msmeTypeList'])) ? json_encode($data['msmeTypeList']) : array());
	$payment_terms 			= (isset($data['payment_terms']) && (!empty($data['payment_terms'])) ? $data['payment_terms'] : '');
	$vendorRejectReasonsList 	= (isset($data['vendorRejectReasonsList']) && (!empty($data['vendorRejectReasonsList'])) ? json_encode($data['vendorRejectReasonsList']) : array());
	$payment_terms_name 	= (isset($data['payment_terms_name']) && (!empty($data['payment_terms_name'])) ? $data['payment_terms_name'] : '');
	$ons_category 			= (isset($data['ons_category']) && (!empty($data['ons_category'])) ? $data['ons_category'] : '');
	$ons_category_name 		= (isset($data['ons_category_name']) && (!empty($data['ons_category_name'])) ? $data['ons_category_name'] : '');
	$expense_type 			= (isset($data['expense_type']) && (!empty($data['expense_type'])) ? $data['expense_type'] : '');
	$expense_type_name 		= (isset($data['expense_type_name']) && (!empty($data['expense_type_name'])) ? $data['expense_type_name'] : '');
	$ons_code 				= (isset($data['ons_code']) && (!empty($data['ons_code'])) ? $data['ons_code'] : '');
	$address 				= (isset($data['address']) && (!empty($data['address'])) ? $data['address'] : '');
	$aadhar_docs 			= (isset($data["aadhar_docs"][0]["url"]) && (!empty($data["aadhar_docs"][0]["url"]))?$data["aadhar_docs"][0]["url"]:'-');
	$data_aadhar 			= (isset($data["aadhar_docs"][0]["mime_type"])&& (!empty($data["aadhar_docs"][0]["mime_type"]))?$data["aadhar_docs"][0]["mime_type"]:'');
	$aadhar_no 				= (isset($data["aadhar_no"]) && !empty($data["aadhar_no"])) ? $data['aadhar_no']: "";
	$certificate_number 				= (isset($data["certificate_number"]) && !empty($data["certificate_number"])) ? $data['certificate_number']: "No";
	$certificate_expiry 				= (isset($data["certificate_expiry"]) && !empty($data["certificate_expiry"])) ? $data['certificate_expiry']: "";
	$certificate_docs 			= (isset($data["certificate_docs"][0]["url"]) && (!empty($data["certificate_docs"][0]["url"]))?$data["certificate_docs"][0]["url"]:'-');
	$icon_aadhar 			= "";
	if(!empty($aadhar_docs)) {
		$icon_aadhar = (in_array($aadhar_docs, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
	$icon_certi 			= "";
	if(!empty($certificate_docs)) {
		$icon_certi = (in_array($certificate_docs, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
?>
<div class="row overflow-auto pt-10">
	<div class="row">
		<div class="col-md-6">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::vendor.vendor_basic_details') }}</legend>
					<table class="table table-borderless">
					<tr>
						<th class="text-right">Name</th>
						<td id="name">{{ $name }}
							@if($is_msme_act == 'Yes')
								<img src="{{asset('assets/images/icons/msme.png')}}" style="width: 2.8em;margin-left: 5px">
							@endif
						</td>
					</tr>
					<tr>
						<th class="text-right">Address</th>
						<td id="mobile">{{ $address }}</td>
					</tr>
					<tr>
						<th class="text-right">Code</th>
						<td id="vendor_code">{{ $vendor_code }}</td>
					</tr>
					<tr>
						<th class="text-right">Organization Type</th>
						<td id="organization_type_title">{{ $organization_type_title }}</td>
					</tr>
					<tr>
						<th class="text-right">Email</th>
						<td id="email" class="break-word">{{ $email }}</td>
					</tr>
					<tr>
						<th class="text-right">Mobile</th>
						<td id="mobile">{{ $mobile }}</td>
					</tr>
					<tr>
						<th class="text-right" width="25%">Payment Terms</th>
						<td id="mobile">{{ $payment_terms_name }}</td>
					</tr>
					<tr>
						<th class="text-right">ONS Category</th>
						<td id="mobile">{{ $ons_category_name }}</td>
					</tr>
					<tr>
						<th class="text-right">Expense Type</th>
						<td id="mobile">{{ $expense_type_name }}</td>
					</tr>
					<tr>
						<th class="text-right">ONS Code</th>
						<td id="mobile">{{ $ons_code }}</td>
					</tr>
					</table>
				</fieldset>
			</div>
		</div>
		<div class="col-md-4">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::vendor.document_details') }}</legend>
					<table class="table table-borderless">
					@if($regional_segment==1)
						<tr>
							<th class="text-right">PAN No</th>
							<td>{{ $pan_no }} <a href='{{ $pan_url }}' target="_blank"><i class="{{$icon_pan}}" aria-hidden='true'></i></a></td>
						</tr>
						<tr>
							@if(isset($gst_registered) && $gst_registered == 1)
								<th class="text-right">GST No</th>
								<td>{{ $gst_no }} <a href='{{ $gst_docs }}' target="_blank"><i class="{{$icon_gst}}" aria-hidden='true'></i></a></td>
							@else
								<th class="text-right">GST</th>
								<td><span class="badge badge-glow bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Unregistered">Unregistered</span></td>
							@endif
						</tr>
						@if(isset($aadhar_no) && !empty($aadhar_no))
						<tr>
							<th class="text-right">Aadhar No.</th>
							<td>
								{{ $aadhar_no }}
								@if (!empty($aadhar_docs))<a href='{{ $aadhar_docs }}' target="_blank"><i class="{{$icon_aadhar}}" aria-hidden='true'></i></a> @endif
							</td>
						</tr>
						@endif
						<tr>
							@if(isset($is_msme_act) && $is_msme_act == 'No')
								<th class="text-right" width="50%">Udyam Registration</th>
								<td>{{ $is_msme_act }}</td>
							@else
								<th class="text-right" width="50%">Udyam Registration</th>
								<td>{{ $msme_no }} <b>({{$msme_type_name}})</b> <a href='{{ $msme_docs }}' target="_blank"><i class="{{$icon}}" aria-hidden='true'></i></a></td>
							@endif
						</tr>
						<tr>
							<th class="text-right">CIN No.</th>
							<td>
								{{ $cin_no }}
								@if($cin_no != 'No')
									<a href='{{ $cin_docs }}' target="_blank"><i class="{{$icon_cin}}" aria-hidden='true'></i></a>
								@endif
							</td>
						</tr>
						<tr>
							<th class="text-right">Certificate No.</th>
							<td>
								{{ $certificate_number }}
								@if($certificate_number != 'No')
									<a href='{{ $certificate_docs }}' target="_blank"><i class="{{$icon_certi}}" aria-hidden='true'></i></a>
								@endif
							</td>
						</tr>
					@else
						<tr>
							<th class="text-right">IBAN No</th>
							<td>{{ $iban_no }}</td>
						</tr>
						<tr>
							<th class="text-right">Shift Code</th>
							<td>{{ $shift_code }}</td>
						</tr>
						<tr>
							<th class="text-right">Bank Docs</th>
							<?php
								$data_bank 	= (isset($data["banks"][0]["bank_docs"][0]["mime_type"])&& (!empty($data["banks"][0]["bank_docs"][0]["mime_type"]))?$data["banks"][0]["bank_docs"][0]["mime_type"]:'');
								$icon_bank 		= (in_array($data_bank, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
								$bank_doc 	= (isset($data["banks"][0]["bank_docs"][0]["url"])&& (!empty($data["banks"][0]["bank_docs"][0]["url"]))?$data["banks"][0]["bank_docs"][0]["url"]:'');
							?>
							<td>
								@if(!empty($bank_doc))
								<a href='{{ $bank_doc }}' target="_blank"><i class="{{$icon_bank}}" aria-hidden='true'></i></a>
								@endif
							</td>
						</tr>
					@endif
					</table>
				</fieldset>
			</div>
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::vendor.approval') }}</legend>
					<table class="table table-borderless">
						@if(isset($create_by_name) && !empty($create_by_name))
						<tr>
							<th class="text-right">Created By</th>
							<?php $creater_title = "Department:-".$creater_department_name."\n Designation:-".$creater_designation_name."\n Mobile:-".$creater_mobile."\n Location:-".$creater_location; ?>
							<td><a title="{{$creater_title}}" data-toggle="tooltip" class="text-primary view-details text-sm" data-service-type="W" ><b class="text-sm">{{ $create_by_name }}</b></a></td>
						</tr>
						@endif
						@if($is_approved == 3)
							<tr>
								<th class="text-right">Verified By</th>
								<td>{{ $approved_by_name }}</td>
							</tr>
						@elseif($is_approved == 1)
							<tr>
								<th class="text-right">Approved By</th>
								<td>{{ $approved_by_name }}</td>
							</tr>
						@elseif($is_approved == 2)
							<tr>
								<th class="text-right">Rejected By</th>
								<td>{{ $approved_by_name }}</td>
							</tr>
						@endif
						@if($is_approved == 1)
							@if(!empty($remark))
							<tr>
								<th class="text-right">Approve Remark</th>
								<td>{{ $remark }}</td>
							</tr>
							@endif
						@elseif($is_approved == 2)
							@if(!empty($remark))
							<tr>
								<th class="text-right">Reject Remark</th>
								<td>{!!nl2br(e($remark)) !!}</td>
							</tr>
							@endif
						@elseif($is_approved == 3)
							@if(!empty($remark))
							<tr>
								<th class="text-right">Verify Remark</th>
								<td>{!!nl2br(e($remark)) !!}</td>
							</tr>
							@endif
						@endif
					</table>
				</fieldset>
			</div>
		</div>
		<div class="col-md-2">
			<div class="col-md-12 table-responsive" style="padding-top: 10px;">
				<fieldset class=" fieldset-border">
					<legend class="fieldset-legend bg-dark">Services</legend>
					@if(isset($data['vendor_services']) && !empty($data['vendor_services']))
						@foreach($data['vendor_services'] as $service)
							<span class="badge bg-primary mb-1 m-r-1">{!! ucfirst(trim($service->service_name)) !!}</span>
						@endforeach
					@else
						<span class="badge bg-secondary">No Service</span>
					@endif
				</fieldset>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::vendor.contacts_detail') }}</legend>
				<table class="table table-bordered">
				<thead>
					<th>CONTACT NAME</th>
					<th>EMAIL</th>
					<th>MOBILE</th>
				</thead>
				<tbody id="contacts_data">
					@if(isset($data["persons"]) && !empty($data['persons'][0]))
						@foreach($data["persons"] as $key=>$value)
							<tr>
								<td>{{ $value["contact_name"] }}</td>
								<td>{{ $value["contact_email"] }}</td>
								<td>{{ $value["contact_mobile"] }}</td>
							</tr>
						@endforeach
					@else
						<tr>
							<td>{{ $name }}</td>
							<td>{{ $email }}</td>
							<td>{{ $mobile }}</td>
						</tr>
					@endif
				</tbody>
				</table>
			</fieldset>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::vendor.branch_detail') }}</legend>
				<table class="table table-bordered">
				<thead>
					<tr>
						<th>HO NAME</th>
						<th>Address</th>
						<th>CITY</th>
						<th>ACTION</th>
					</tr>
				</thead>
				<tbody id="banks_data">
					@isset($data["vendorBranches"])
						@foreach($data["vendorBranches"] as $key=>$value)
							<tr>
								<td>{{ $value["ho_name"] }}</td>
								<td>{{ $value["full_address"] }}</td>
								<td>{{ $value["branch_city_name"] }}</td>
								<td>@CompanyRole(5003)<a type='button' title='Vendor Branch Edit' data-toggle="tooltip" class='btn-edit' href="{{ route('company.vendor.branch.edit', ['id' => encode($value['id'])]) }}"><i class='fa fa-edit fa-1_3x'></i></a>@endCompanyRole</td>
							</tr>
						@endforeach
					@endisset
				</tbody>
				</table>
			</fieldset>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::vendor.banks_detail') }}</legend>
				<table class="table table-bordered">
				@if($regional_segment==1)
				<thead>
					<tr>
						<th>ACCOUNT NO.</th>
						<th>BANK NAME</th>
						<th>IFSC CODE</th>
						<th>BRANCH ADDRESS</th>
						<th>ACCOUNT TYPE</th>
						<th>ACCOUNT DOCS</th>
					</tr>
				</thead>
				<tbody id="banks_data">
					@isset($data["banks"])
						@foreach($data["banks"] as $key=>$value)
							<tr>
								<td>{{ $value["branch_account_no"] }}</td>
								<td>{{ $value["name_of_bank"] }}</td>
								<td>{{ $value["ifsc_code"] }}</td>
								<td>{{ $value["branch_address"] }}</td>
								<td>{{ $value["account_type_name"] }}</td>
								<?php
									$data_bank 	= (isset($value["bank_docs"][0]["mime_type"])&& (!empty($value["bank_docs"][0]["mime_type"]))?$value["bank_docs"][0]["mime_type"]:'');
									$icon_bank 		= (in_array($data_bank, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
									$bank_doc 	= (isset($value["bank_docs"][0]["url"])&& (!empty($value["bank_docs"][0]["url"]))?$value["bank_docs"][0]["url"]:'');
								?>
								<td>
									@if(!empty($bank_doc))
									<a href='{{ $bank_doc }}' target="_blank"><i class="{{$icon_bank}}" aria-hidden='true'></i></a>
									@endif
								</td>
							</tr>
						@endforeach
					@endisset
				</tbody>
				@else
				<thead>
					<tr>
						<th>ACCOUNT NO.</th>
						<th>Intermediatory Bank</th>
					</tr>
				</thead>
				<tbody id="banks_data">
					@isset($data["banks"])
						@foreach($data["banks"] as $key=>$value)
							<tr>
								<td>{{ $value["branch_account_no"] }}</td>
								<td>{{ $intermediatory_bank }}</td>
							</tr>
						@endforeach
					@endisset
				</tbody>
				@endif
				</table>
			</fieldset>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::vendor.disclosure_related_party_heading') }}</legend>
				@if(isset($data->disclosure_data))
					@foreach($data->disclosure_data as $disclosureData)
						@if($disclosureData->disclosure_value == 1 || $disclosureData->disclosure_value == 'on' || $disclosureData->id == 2)
							<table class="table table-bordered">
								<thead>
									<tr><th colspan="2">{{$disclosureData->text_value}}</th></tr>
								</thead>
								<tbody>
									@if(isset($disclosureData->child_data) && !empty($disclosureData->child_data))
										@foreach($disclosureData->child_data as $ck => $cv)
											<tr>
												<td>{{$cv['text_value']}}</td>
												<td>
													@if($cv['data_type_name'] == 'textbox')
														{{$cv['disclosure_value']}}
													@elseif($cv['data_type_name'] == 'radio')
														@if($cv['disclosure_value'] == 1)
															Yes
														@else
															No
														@endif
													@endif
												</td>
											</tr>
										@endforeach
									@endif
								</tbody>
							</table>
						@endif
					@endforeach
				@endif
			</fieldset>
		</div>
	</div>
</div>
<div class="modal-footer">
	@CompanyRole(2008)
		@if($two_level_approval == 1 && $need_to_verify == 1)
			<input type="hidden" name="termsTypeList" id="termsTypeList" value="{{$paymentTermsTypeList}}">
			<input type="hidden" name="selectedTermType" id="selectedTermType" value="{{$payment_terms}}">
			<input type="hidden" name="onsCategoryList" id="onsCategoryList" value="{{$onsCategoryList}}">
			<input type="hidden" name="selectedOnsCategory" id="selectedOnsCategory" value="{{$ons_category}}">
			<input type="hidden" name="expenseTypeList" id="expenseTypeList" value="{{$expenseTypeList}}">
			<input type="hidden" name="selectedExpenseType" id="selectedExpenseType" value="{{$expense_type}}">
			<input type="hidden" name="msmeTypeList" id="msmeTypeList" value="{{$msmeTypeList}}">
			<input type="hidden" name="selectedMsmeType" id="selectedMsmeType" value="{{$msme_type}}">
			<input type="hidden" name="exist_ons_code" id="exist_ons_code" value="{{$ons_code}}">
			<input type="hidden" name="is_msme_act" id="is_msme_act" value="{{$is_msme_act}}">
			<input type="hidden" name="rejectReasonsList" id="rejectReasonsList" value="{{$vendorRejectReasonsList}}">
			<button class="btn btn-success waves-effect waves-float waves-light" id="approve_btn" data-ons_code="{{$ons_code}}" data-payment_term="{{$payment_terms }}" onclick="verifyVendor(this,<?php echo $gst_registered ?>,<?php echo $regional_segment; ?>)" value="{{ encode($id) }}" style="">Verify</button>
			<button class="btn btn-danger waves-effect waves-float waves-light" id="reject_btn" onclick="rejectVendor(this,<?php echo $gst_registered ?>,<?php echo $regional_segment; ?>)" value="{{ encode($id) }}" style="">Reject</button>
		@elseif($isApprove)
			<input type="hidden" name="termsTypeList" id="termsTypeList" value="{{$paymentTermsTypeList}}">
			<input type="hidden" name="selectedTermType" id="selectedTermType" value="{{$payment_terms}}">
			<input type="hidden" name="onsCategoryList" id="onsCategoryList" value="{{$onsCategoryList}}">
			<input type="hidden" name="selectedOnsCategory" id="selectedOnsCategory" value="{{$ons_category}}">
			<input type="hidden" name="expenseTypeList" id="expenseTypeList" value="@if(!empty($expenseTypeList)){{$expenseTypeList}}@endif">
			<input type="hidden" name="selectedExpenseType" id="selectedExpenseType" value="{{$expense_type}}">
			<input type="hidden" name="msmeTypeList" id="msmeTypeList" value="{{$msmeTypeList}}">
			<input type="hidden" name="selectedMsmeType" id="selectedMsmeType" value="{{$msme_type}}">
			<input type="hidden" name="exist_ons_code" id="exist_ons_code" value="{{$ons_code}}">
			<input type="hidden" name="is_msme_act" id="is_msme_act" value="{{$is_msme_act}}">
			<input type="hidden" name="rejectReasonsList" id="rejectReasonsList" value="@if(!empty($vendorRejectReasonsList)){{$vendorRejectReasonsList}}@endif">
			<button class="btn btn-success waves-effect waves-float waves-light" id="approve_btn" data-ons_code="{{$ons_code}}" data-payment_term="{{$payment_terms }}" onclick="approveVendor(this,<?php echo $gst_registered ?>,<?php echo $status ?>,<?php echo $regional_segment; ?>)" value="{{ encode($id) }}" style="">Approve</button>
			<button class="btn btn-danger waves-effect waves-float waves-light" id="reject_btn" onclick="rejectVendor(this,<?php echo $gst_registered ?>,<?php echo $regional_segment; ?>)" value="{{ encode($id) }}" style="">Reject</button>
		@endif
	@endif
	<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
</div>