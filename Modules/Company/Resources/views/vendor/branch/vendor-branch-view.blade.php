<?php 
	$id 				= (isset($data["id"]) && (!empty($data["id"]))?$data["id"]:0);
	$ext_url 			= array("png", "jpg", "gif");
	$ho_name 			= (isset($data["ho_name"]) && (!empty($data["ho_name"]))?$data["ho_name"]:'');
	$vendor_code 		= (isset($data["vendor_code"]) && (!empty($data["vendor_code"]))?$data["vendor_code"]:'');
	$vendor_name 		= (isset($data["vendor_name"]) && (!empty($data["vendor_name"]))?$data["vendor_name"]:'');
	$email 				= (isset($data["email"]) && (!empty($data["email"]))?$data["email"]:'');
	$ven_mobile 		= (isset($data["mobile"]) && (!empty($data["mobile"]))?$data["mobile"]:'');
	$created_by_name 	= (isset($data["created_by_name"]) && (!empty($data["created_by_name"]))?$data["created_by_name"]:'');
	$approved_by_name 	= (isset($data["approved_by_name"]) && (!empty($data["approved_by_name"]))?$data["approved_by_name"]:'');
	$remark 			= (isset($data["remark"]) && (!empty($data["remark"]))?$data["remark"]:'');
	$address 			= (isset($data["address"]) && (!empty($data["address"]))?$data["address"]:'');
	$city_name 			= (isset($data["city_name"]) && (!empty($data["city_name"]))?$data["city_name"]:'');
	$country_name 		= (isset($data["country_name"]) && (!empty($data["country_name"]))?$data["country_name"]:'');
	$state_name 		= (isset($data["state_name"]) && (!empty($data["state_name"]))?$data["state_name"]:'');
	$nearest_landmark 	= (isset($data["nearest_landmark"]) && (!empty($data["nearest_landmark"]))?$data["nearest_landmark"]:'');
	$zipcode 			= (isset($data["zipcode"]) && (!empty($data["zipcode"]))?$data["zipcode"]:'');
	$lat 				= (isset($data["lat"]) && (!empty($data["lat"]))?$data["lat"]:'');
	$lon 				= (isset($data["lon"]) && (!empty($data["lon"]))?$data["lon"]:'');
	$phone_office 		= (isset($data["phone_office"]) && (!empty($data["phone_office"]))?$data["phone_office"]:'-');
	$fax 				= (isset($data["fax"]) && (!empty($data["fax"]))?$data["fax"]:'');
	$mobile 			= (isset($data["branch_mobile_no"]) && (!empty($data["branch_mobile_no"]))?$data["branch_mobile_no"]:'-');
	$gst_no 			= (isset($data["gst_no"]) && (!empty($data["gst_no"]))?$data["gst_no"]:'-');
	$gst_registered 	= ($data["branch_gst_registered"] ? 1:0);
	$is_approved 		= (isset($data["is_approved"]) ?$data["is_approved"]:0);
	$can_approve 		= (isset($data["can_approve"]) ?$data["can_approve"]:0);
	$is_company 		= (isset($data["is_company"]) ?$data["is_company"]:0);
	$gst_docs 			= (isset($data["gst_docs"][0]["url"]) && (!empty($data["gst_docs"][0]["url"]))?$data["gst_docs"][0]["url"]:'-');
	$regional_segment 			= (isset($data["regional_segment"]) && (!empty($data["regional_segment"]))?$data["regional_segment"]:'');
	$data_gst 			= (isset($data["gst_docs"][0]["mime_type"])&& (!empty($data["gst_docs"][0]["mime_type"]))?$data["gst_docs"][0]["mime_type"]:'');
	
	$icon_gst 				= "";
	if(!empty($data_gst)){
		$icon_gst			= (in_array($data_gst, $ext_url)) ? "fa fa-picture-o" : "fa fa-file";
	}
	$cin_no 			= (isset($data["cin_no"]) && (!empty($data["cin_no"]))?$data["cin_no"]:'-');
	$intermediatory_bank 	= (isset($data["banks"][0]['intermediatory_bank']) && (!empty($data["banks"][0]['intermediatory_bank']))?$data["banks"][0]['intermediatory_bank']:'-');
	
?>
<div class="row overflow-auto pt-10">
	<div class="row">
		<div class="col-md-3">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::vendor.vendor_basic_details') }}</legend>
					<table class="table table-borderless">
					<tr>
						<th>Name</th>
						<td id="company_name">{{ $vendor_name }}</td>
					</tr>
					<tr>
						<th>Code</th>
						<td id="company_branch_title">{{ $vendor_code }}</td>
					</tr>
					<tr>
						<th>Email</th>
						<td id="company_address" class="break-word">{{ $email }}</td>
					</tr>
					<tr>
						<th>Mobile</th>
						<td id="requisition_no">{{ $ven_mobile }}</td>
					</tr>					
					</table>
				</fieldset>
			</div>
		</div>
		<?php if($gst_no != "-"){ ?>
		<div class="col-md-6">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::vendor.document_details') }}</legend>
					<table class="table table-borderless">
						<tr>
							<th>Gst No</th>
							<td>{{ $gst_no }}</td>
							<th>Gst Doc</th>
							<td><a href='{{ $gst_docs }}' target="_blank"><i class="{{$icon_gst}}" aria-hidden='true'></i></a></td>
						</tr>
					</table>
				</fieldset>
			</div>
		</div>
		<?php } ?>
		<div class="col-md-3">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::vendor.approval') }}</legend>
					<table class="table table-borderless">
						<tr>
							<th>Created By</th>
							<td>{{ $created_by_name }}</td>
						</tr>
						@if($is_approved == 1)
							@if(!empty($remark))
								<tr>
									<th>Approve Remark</th>
									<td>{{ $remark }}</td>
								</tr>
							@endif
							<tr>
								<th>Approved By</th>
								<td>{{ $approved_by_name }}</td>
							</tr>
						@elseif($is_approved == 2)
							<tr>
								<th>Rejected By</th>
								<td>{{ $approved_by_name }}</td>
							</tr>
							@if(!empty($remark))
							<tr>
								<th>Reject Remark</th>
								<td>{{ $remark }}</td>
							</tr>
							@endif
						@endif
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
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">Vendor Address Detail</legend>
				<div class="row">
					<div class="col-md-6">
						<table class="table table-borderless">
							<tbody>
								<tr>
									<th>ADDRESS</th>
									<td>{{ $address }}</td>
								</tr>
								<tr>
									<th>NEAREST LANDMARK</th>
									<td>{{ $nearest_landmark }}</td>
								</tr>
								<tr>
									<th>CITY NAME</th>
									<td>{{ $city_name }}</td>
								</tr>
								<tr>
									<th>STATE NAME</th>
									<td>{{ $state_name }}</td>
								</tr>
								<tr>
									<th>COUNTRY NAME</th>
									<td>{{ $country_name }}</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-md-6">
						<table class="table table-borderless">
							<tbody>
								<tr>
									<th>ZIPCODE</th>
									<td>{{ $zipcode }}</td>
								</tr>
								<tr>
									<th>FAX</th>
									<td>{{ $fax }}</td>
								</tr>
								<tr>
									<th>MOBILE</th>
									<td>{{ $mobile }}</td>

								</tr>
								<tr>
									<th>PHONE OFFICE</th>
									<td>{{ $phone_office }}</td>
								</tr>
								
							</tbody>
						</table>
					</div>
				</div>
			</fieldset>
		</div>
	</div>
</div>
<div class="modal-footer">
	@if($is_company==1)
		@if($is_approved == 0 && $can_approve==1)
			<button class="btn btn-success waves-effect waves-float waves-light" id="approve_btn" data-status="1" onclick="approveVendorBranch(this)" data-id="{{ encode($id) }}" style="">Approve </button>
			<button class="btn btn-danger waves-effect waves-float waves-light" id="reject_btn" data-status="2" onclick="approveVendorBranch(this,'Reject')" data-id="{{ encode($id) }}" style="">Reject</button>
		@endif
	@endif
	<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
</div>