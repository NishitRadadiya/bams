<div class="row overflow-auto pt-10">
	<div class="row">
		<div class="col-md-6">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::requisition.requisition_info') }}</legend>
					<table class="table table-borderless">
					<tr>
						<th>Company</th>
						<td id="company_name">{{ isset($data[0]["company_name"]) ? $data[0]["company_name"] : ''  }}</td>
					</tr>
					<tr>
						<th>Project</th>
						<td id="company_project">{{ isset($data[0]["project_title"]) ? $data[0]["project_title"] : ''  }}</td>
					</tr>
					<tr>
						<th>Branch Title</th>
						<td id="company_branch_title">{{ isset($data[0]["company_branch_title"]) ? $data[0]["company_branch_title"] : ''  }}</td>
					</tr>
					<tr>
						<th>Billing Address</th>
						<td id="company_address">{{ isset($data[0]["company_branch_address"]) ? $data[0]["company_branch_address"] : ''  }}</td>
					</tr>
					<tr>
						<th>Shipping Address</th>
						<td id="company_shipping_address">{{ isset($data[0]["shipping_address"]) ? $data[0]["shipping_address"] : ''  }}</td>
					</tr>
					<tr>
						<th>Requisition No</th>
						<td id="requisition_no">{{ isset($data[0]["requisition_no"]) ? $data[0]["requisition_no"] : ''  }}</td>
					</tr>
					<tr>
						<th>Requisition Title</th>
						<td id="title">{{ isset($data[0]["title"]) ? $data[0]["title"] : ''  }}</td>	
					</tr>
					@if(isset($data[0]["total_po_linked"]) && !empty($data[0]["total_po_linked"]))
					<tr>
						<th>PO No.</th>
						<td id="vendor_po">
							@php $i = 0; @endphp
							@foreach($data[0]["total_po_linked"] as $PO_KEY => $PO_VALUE)
								@php $comma = ($i > 0) ? "," : "" @endphp
								{{$comma}}<a title='' data-toggle='tooltip' class='text-primary view-details text-sm' onclick='javascript:return viewDetails(this);' data-url="{{url('/')}}/company/vendor/po/view-po/{{encode($PO_VALUE['po_id'])}}" data-title="PO No.# {{$PO_VALUE['po_number']}}" data-bs-original-title='View PO Details'><b class='text-sm'>{{$PO_VALUE['po_number']}}</b></a>
								@php $i++; @endphp
							@endforeach
						</td>	
					</tr>
					@endif
					</table>
				</fieldset>
			</div>
		</div>
		<div class="col-md-6">
			<div class="col-md-12">
				@if(isset($user_type) && $user_type == COMPANY_USER_TYPE)
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">{{ __('company::requisition.approval_matrix') }}</legend>
					<table class="table table-borderless">
						<tr>
							<th>Created By</th>
							<td>{{ !empty($data[0]["create_by_name"])?$data[0]["create_by_name"]:"-" }}</td>
						</tr>
							@if(isset($data[0]["verify_by_name"]) && (!empty($data[0]["verify_by_name"])))
								<tr>
									<th>Verified By</th>
									<td>{{ !empty($data[0]["verify_by_name"])?$data[0]["verify_by_name"]:"-" }}</td>
								</tr>
							@endif
							@if(isset($data[0]["status"]) && $data[0]["status"] == 1)
								@if(isset($data[0]["approve_by_name"]) && (!empty($data[0]["approve_by_name"])))
									<tr>
										<th>Approved By</th>
										<td>{{ !empty($data[0]["approve_by_name"])?$data[0]["approve_by_name"]:"-" }}</td>
									</tr>
								@endif
							@else
								@if(isset($data[0]["approve_by_name"]) && (!empty($data[0]["approve_by_name"])))
									<tr>
										<th>Rejected By</th>
										<td>{{ !empty($data[0]["approve_by_name"])?$data[0]["approve_by_name"]:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data[0]["checked_by_name"]) && (!empty($data[0]["checked_by_name"])))
								<tr>
									<th>Checked By</th>
									<td>{{ !empty($data[0]["checked_by_name"])?$data[0]["checked_by_name"]:"-" }}</td>
								</tr>
							@endif
							@if(isset($data[0]["status"]) && ($data[0]["status"] == 1))
								@if(isset($data[0]["remark"]) && (!empty($data[0]["remark"])))
									<tr>
										<th>Approve Remark</th>
										<td>{{ !empty($data[0]["remark"])?$data[0]["remark"]:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data[0]["status"]) && ($data[0]["status"] == 2))
								@if(isset($data[0]["remark"]) && (!empty($data[0]["remark"])))
									<tr>
										<th>Rejection Remark</th>
										<td>{{ !empty($data[0]["remark"])?$data[0]["remark"]:"-" }}</td>
									</tr>
								@endif
							@endif
					</table>
				</fieldset>
				@endif
			</div>
			@if(isset($data[0]['req_doc']) && !empty($data[0]['req_doc']))
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">Requisition Documents</legend>
						<table class="table table-borderless">
							<tr>
								<th>Document</th>
								@foreach($data[0]->req_doc as $doc)
									<td><a href='{{ $doc["url"] }}' target="_blank"><i class="fa fa-picture-o" aria-hidden='true'></i></a></td>
								@endforeach
							</tr>
						</table>
					</fieldset>
				</div>
			@endif
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::requisition.item_detail') }}</legend>
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead>
							<th>Item/Service</th>
							<th>Quantity</th>
							<th>HSN/SAC Code</th>
							<th>UOM</th>
							@if(isset($user_type) && $user_type == COMPANY_USER_TYPE)
								<th>Unit Rate</th>
							@endif
						</thead>
						<tbody id="contacts_data">
							@if(!empty($data[0]["vendorData"][0]["itemData"]))
								@foreach($data[0]["vendorData"][0]["itemData"] as $key=>$value)
									<tr>
										<td>{{ $value["name"] }} <br/><small>{{$value["description"]}}</small></td>
										<td>{{ $value["qty"] }}</td>
										<td>{{ $value["hsn_code"] }}</td>
										<td>{{ $value["uom_name"] }}</td>
										@if(isset($user_type) && $user_type == COMPANY_USER_TYPE)
											<td>{{ $value["unit_rate"] }}</td>
										@endif
									</tr>
								@endforeach
							@else
								<tr>
									<td colspan="4"> Record Not Found</td>
								</tr>
							@endif
						</tbody>
					</table>
				</div>
			</fieldset>
		</div>
	</div>
	@if(isset($user_type) && $user_type == COMPANY_USER_TYPE)
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::requisition.vendor_detail') }}</legend>
				<div class="table-responsive">
					<table class="table table-bordered">
						<thead>
						<tr>
							<th>Name</th>
							<th>Mobile No.</th>
							<th>Email</th>
						</tr>
						</thead>
						<tbody id="banks_data">
							@if(!empty($data[0]["vendorData"][0]))
								@foreach($data[0]["vendorData"] as $key=>$value)
									<tr>
										<td>{{ $value["vendor_name"] }}
											@if($value["is_msme_act"] == 1)
												<img src="{{asset('assets/images/icons/msme.png')}}" style="width: 2.8em;margin-left: 5px">
											@endif
										</td>
										<td>{{ $value["mobile"] }}</td>
										<td>{{ $value["email"] }}</td>
									</tr>
								@endforeach
							@endif
						</tbody>
					</table>
				</div>
			</fieldset>
		</div>
	</div>
	@endif
	@if(isset($data[0]['terms_condition']) && !empty($data[0]['terms_condition']))
	<div class="row">
		<fieldset class="fieldset-border">
			<legend class="fieldset-legend bg-dark">Company Terms and Condition</legend>
			<div class="row">
				<div class="col-md-12">
					{!! $data[0]['terms_condition'] !!}
				</div>
			</div>
		</fieldset>
	</div>
	@endif
</div>

<div class="modal-footer">
	@if(isset($data[0]["approve_flag"]) && ($data[0]["approve_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data[0]['id'])}}" data-approve-flag="{{$data[0]['approve_flag']}}" onclick="approve(this)">Approve</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data[0]['id'])}}" data-approve-flag="{{$data[0]['approve_flag']}}" onclick="approve(this,'Reject')">Reject</button>
	@endif
	@if(isset($data[0]["verify_flag"]) && ($data[0]["verify_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data[0]['id'])}}" data-verify-flag="{{$data[0]['verify_flag']}}" onclick="verify(this)">Verify</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data[0]['id'])}}" data-verify-flag="{{$data[0]['verify_flag']}}" onclick="verify(this,'Reject')">Reject</button>
	@endif
	@if(isset($data[0]["check_flag"]) && ($data[0]["check_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data[0]['id'])}}" data-checked-flag="{{$data[0]['check_flag']}}" onclick="check(this)">Check</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data[0]['id'])}}" data-checked-flag="{{$data[0]['check_flag']}}" onclick="check(this,'Reject')">Reject</button>
	@endif
	<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
</div>