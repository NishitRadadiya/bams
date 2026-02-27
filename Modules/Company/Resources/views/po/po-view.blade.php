<?php
if(isset($data->requisition_id) && (!empty($data->requisition_id))) {
	$routeRequisitionDetail 	= (($user_type == COMPANY_USER_TYPE) ? route('company.users.requsition.show',['requisition_id'=>encode($data->requisition_id)]) : route('vendor.requsition.show',['requisition_id'=>encode($data->requisition_id)]));
}
if(isset($data->quotation_id) && (!empty($data->quotation_id))) {
	$routeQuotationDetail 		= (($user_type == COMPANY_USER_TYPE) ? route('company.users.quotation.view-quotation',['id'=>encode($data->quotation_id)]) : route('vendor.quotation.view-quotation',['id'=>encode($data->quotation_id)]));
}
$po_email = (isset($data->po_email) && !empty($data->po_email) ? explode(',',$data->po_email):array());
?>
<div class="row overflow-auto pt-10">
	@if(isset($data->approverMatrixData) && !empty($data->approverMatrixData))
	<div class="row d-flex justify-content-center">
		<div class="col-md-12">
			<section class="horizontal-wizard">
				<div class="bs-stepper horizontal-wizard-example">
					<div class="bs-stepper-header d-flex justify-content-center" role="tablist">
						@foreach($data->approverMatrixData as $matrix)
						 	@php
					        	$checked_Difference 	= "";
					        	$verify_Difference 		= "";
					        	$approved_Difference 	= "";
					        	$created_at 			= (isset($data->created_at) && !empty($data->created_at)) ? $data->created_at : "";
					        	$checked_at 			= (isset($data->checked_at) && !empty($data->checked_at)) ? $data->checked_at : "";
					        	$verify_at 				= (isset($data->verify_at) && !empty($data->verify_at)) ? $data->verify_at : "";
					        	$approve_at 			= (isset($data->approved_at) && !empty($data->approved_at)) ? $data->approved_at : "";
					        	$capex_approved_at 		= (isset($data->capex_approved_at) && !empty($data->capex_approved_at)) ? $data->capex_approved_at : "";
					        	$CheckedClass 			= ($data->is_checked == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
					        	$VerifyClass 			= ($data->is_verify == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
					        	$ApproveClass 			= ($data->is_approve == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
					        	$CapexClass 			= ($data->is_capex_approve == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
					        	$MatrixName 			= $matrix['name'];
					        	$MatrixLevel 			= (isset($matrix['level'])) ? $matrix['level'] : 0;
							@endphp

							@if(isset($matrix['level']) && $matrix['level'] != 1)
								<div class="line">
									<i data-feather="chevron-right" class="font-medium-2"></i>
								</div>
							@endif
							<div class="step" data-target="#account-details" role="tab" id="account-details-trigger">
								<button type="button" class="step-trigger">
									@if($MatrixLevel == 1)
									<span class="bs-stepper-box bg-success text-white" data-toggle="tooltip" title="Creator">CR</span>
									<span class="bs-stepper-label">
					                    <span class="bs-stepper-title">{{$MatrixName}} 
					                    </span>
					                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($created_at)}} 
					                    </span>
				                	</span>
									@elseif($MatrixLevel == 2)
										<span class="bs-stepper-box <?php if($data->is_checked == 1){ echo 'bg-success text-white ';}else{ echo "$CheckedClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_checked == PO_REJECTED_STATUS){ echo $data->remark;}else{ echo 'Checker'; } ?>">CK</span>
										<span class="bs-stepper-label">
						                    <span class="bs-stepper-title">{{$MatrixName}} 
						                    	@if($data->is_checked == PO_REJECTED_STATUS) 
						                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
												@endif
						                    </span>
						                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($checked_at)}} 
						                    	@if(!empty($created_at) && !empty($checked_at))
						                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($created_at,$checked_at)}}
						                    	</span>
						                    	@endif
						                    </span>
					                	</span>
									@elseif($MatrixLevel == 3)
										<span class="bs-stepper-box <?php if($data->is_verify == 1){ echo 'bg-success text-white ';}else{ echo "$VerifyClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_verify == PO_REJECTED_STATUS){ echo $data->remark;}else{ echo 'Verifier'; } ?>">V</span>
										<span class="bs-stepper-label">
						                    <span class="bs-stepper-title">{{$MatrixName}} &nbsp;
						                    	@if($data->is_verify == PO_REJECTED_STATUS) 
						                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
												@endif
						                    </span>
						                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($verify_at)}}
						                    	@if(!empty($verify_at))
						                    		<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">
														@if(!empty($checked_at))
							                    			{{DIFF_IN_DAYS($checked_at,$verify_at)}}
														@else
															{{DIFF_IN_DAYS($created_at,$verify_at)}}
														@endif
						                    		</span>
						                    	@endif
						                    </span>
					                	</span>
					                @elseif($MatrixLevel == 6)
										<span class="bs-stepper-box <?php if($data->is_ho_approve == 1){ echo 'bg-success text-white ';}else{ echo "$VerifyClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_ho_approve == PO_REJECTED_STATUS){ echo $data->remark;}else{ echo 'HO Verifier'; } ?>">HO</span>
										<span class="bs-stepper-label">
						                    <span class="bs-stepper-title">{{$MatrixName}} &nbsp;
						                    	@if($data->is_ho_approve == PO_REJECTED_STATUS) 
						                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
												@endif
						                    </span>
						                    <span class="bs-stepper-subtitle text-black">{{$matrix['action_time']}}
						                    	@if(!empty($matrix['time_diff']))
						                    		<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">
														{{$matrix['time_diff']}}
						                    		</span>
						                    	@endif
						                    </span>
					                	</span>
									@elseif($MatrixLevel == 4)
										<span class="bs-stepper-box <?php if($data->is_approve == 1){ echo 'bg-success text-white';}else{ echo "$ApproveClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_approve == PO_REJECTED_STATUS){ echo $data->remark;}else{ echo 'Approver'; } ?>">A</span>
					                	<span class="bs-stepper-label">
						                    <span class="bs-stepper-title">{{$MatrixName}} 
												@if($data->is_approve == PO_REJECTED_STATUS) 
						                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
												@endif
						                    </span>
						                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($approve_at)}}
						                    	@if(!empty($verify_at) && !empty($approve_at))
							                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($verify_at,$approve_at)}}
							                    	</span>
						                    	@elseif(!empty($created_at) &&  !empty($approve_at))
						                    		<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($created_at,$approve_at)}}
							                    	</span>
												@endif
						                    </span>
					                	</span>
					                	@if($data->is_approve == 1 && $data->cost_type == OPEX_PARAMETER)
							        		<div class="line">
							            		<i data-feather="chevron-right" class="font-medium-2"></i>
							        		</div>
						                	<span class="bs-stepper-box <?php if($data->is_approve == 1){ echo 'bg-success text-white';}else{ echo 'bg-secondary text-white';} ?>" data-toggle="tooltip" title="Turn Around Time">TAT</span>
						                	<span class="bs-stepper-label">
							                    <span class="badge badge bg-info">{{DIFF_IN_DAYS($created_at,$approve_at)}}</span>
							                </span>
					                	@endif
									@elseif($MatrixLevel == 5)
										<span class="bs-stepper-box <?php if($data->is_capex_approve == 1){ echo 'bg-success text-white';}else{ echo "$CapexClass text-white";} ?>" data-toggle="tooltip" title="<?php if($data->is_capex_approve == PO_REJECTED_STATUS){ echo $data->remark;}else{ echo 'Cepex Approver'; } ?>">Cex</span>
					                	<span class="bs-stepper-label">
						                    <span class="bs-stepper-title">{{$MatrixName}} 
												@if($data->is_capex_approve == PO_REJECTED_STATUS) 
						                    		<span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
												@endif
						                    </span>
						                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($capex_approved_at)}}
						                    	@if(!empty($approve_at) && !empty($capex_approved_at))
							                    	<span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($approve_at,$capex_approved_at)}}
							                    	</span>
						                    	@endif
						                    </span>
					                	</span>
					                	@if($data->is_capex_approve == 1)
							        		<div class="line">
							            		<i data-feather="chevron-right" class="font-medium-2"></i>
							        		</div>
						                	<span class="bs-stepper-box <?php if($data->is_capex_approve == 1){ echo 'bg-success text-white';}else{ echo 'bg-secondary text-white';} ?>" data-toggle="tooltip" title="Turn Around Time">TAT</span>
						                	<span class="bs-stepper-label">
							                    <span class="badge badge bg-info">{{DIFF_IN_DAYS($created_at,$capex_approved_at)}}</span>
							                </span>
					                	@endif
					                @endif

									<span class="bs-stepper-label">
										
										<span class="bs-stepper-subtitle"></span>
									</span>
								</button>
							</div>
						@endforeach

					</div>
				</div>
			</section>
		</div>
	</div>
	@endif
	<div class="row">
		<div class="col-md-8">
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">Vendor Detail</legend>
					<table class="table table-borderless">
						<tr>
							<th class="align-top text-right" width="20%">Vendor</th>
							<td class="align-top">{{$data->name}}
								@if($data->is_msme_act == 1)
									<img src="{{asset('assets/images/icons/msme.png')}}" style="width: 2.8em;margin-left: 5px">
								@endif
							</td>
						</tr>
						<tr>
							<th class="align-top text-right">Mobile</th>
							<td class="align-top">{{$data->mobile}}</td>
						</tr>
						<tr>
							<th class="align-top text-right">Address</th>
							<td class="align-top">{{$data->vendor_branch_address}}</td>
						</tr>
						<tr>
							<th class="align-top text-right">Payment Terms</th>
							<td class="align-top">
								{!! (isset($data->payment_terms_name) && !empty($data->payment_terms_name))?$data->payment_terms_name:"N/A" !!}
							</td>
						</tr>
						@if(isset($data->requisition_no) && (!empty($data->requisition_no)))
						<tr>
							<th class="align-top text-right">Requisition No.</th>
							<td class="align-top"><a title="View Requsition Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return requisitionViewDetails(this);" data-url="{{$routeRequisitionDetail}}" data-title="{{__('company::requisition.requisition_num_title')}}#{{$data->requisition_no}}"><b class="text-sm">{{$data->requisition_no}}</b></a></td>
						</tr>
						@endif
						@if(isset($data->quotation_no) && (!empty($data->quotation_no)))
						<tr>
							<th class="align-top text-right">Quotation No.</th>
							<td class="align-top"><a title="View Quotation Details" data-toggle='tooltip' class="text-primary view-details text-sm" onclick="javascript:return quotationViewDetails(this);" data-url="{{$routeQuotationDetail}}" data-title="{{__('company::quotation.quotation_no_title')}}#{{$data->quotation_no}}"><b class="text-sm">{{$data->quotation_no}}</b></a></td>
						</tr>
						@endif
						@if(isset($data->invoice_id) && (!empty($data->invoice_id)))
							<tr>
								<th class="align-top text-right">Invoice No.</th>
								<td class="align-top">
									{!!$data['invoice_num_url']!!}
								</td>
							</tr>
						@endif
					</table>
				</fieldset>
			</div>
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">Branch Details</legend>
					<table class="table table-borderless">
					<tr>
						<th class="align-top text-right" width="20%">Branch</th>
						<td class="align-top" id="company_name">{{$data->branch_name}}</td>
					</tr>
					<tr>
						<th class="align-top text-right">Address</th>
						<td class="align-top" id="company_address">{{$data->full_address}}</td>
					</tr>
					@if(isset($data->shipping_address) && !empty($data->shipping_address))
					<tr>
						<th class="align-top text-right">Shipping Address</th>
						<td class="align-top" id="company_address">{{$data->shipping_address}}</td>
					</tr>
					@endif
					</table>
				</fieldset>
			</div>
			<div class="col-md-12">
				<fieldset class=" fieldset-border">
					<legend class="fieldset-legend bg-dark">Internal Stackholders</legend>
					<br>
					@if(isset($data->internal_users) && !empty($data->internal_users))
						@foreach($data->internal_users as $user)
							<span class="badge bg-primary mb-1 m-r-1">{!! ucfirst(trim($user['name'])) !!}</span>
						@endforeach
					@endif
				</fieldset>
			</div>
		</div>
		<div class="col-md-4">
			@if(isset($data->po_expiry) && !empty($data->po_expiry))
			<div class="col-md-12">
				<fieldset class="fieldset-border">
					<legend class="fieldset-legend bg-dark">PO Details</legend>
					<table class="table table-borderless">
						<tr>
							<th class="align-top">Project</th>
							<td class="align-top">{{$data->project_title}}</td>
						</tr>
						<tr>
							<th class="align-top">PO Expiry Date</th>
							<td class="align-top">{{$data->po_expiry}}</td>
						</tr>
						<tr>
							<th class="align-top">OPEN PO</th>
							<td class="align-top">{{ ($data->is_open_po == 1?"YES":"NO") }}</td>
						</tr>
						<tr>
							<th class="align-top">
								<a title="Reverse Charge Mechanism" data-toggle="tooltip" class="text-primary view-details" data-service-type="W"><b class="text-sm">RCM Applicable</b></a>
							</th>
							<td class="align-top">{{ ($data->rcm_applicable == 1?"YES":"NO") }}</td>
						</tr>
						@if(!empty($po_email) && $user_type == COMPANY_USER_TYPE)
							<tr>
								<th class="align-top">Email</th>
								<td class="align-top">
									@foreach($po_email as $email)
										{!! $email."<br>" !!}
									@endforeach
								</td>
							</tr>
						@endif
						@if(!empty($data->is_open_po) && $data->is_open_po == 1 && $user_type == COMPANY_USER_TYPE)
							<tr>
								<th>Amendment Count</th>
								<td class="align-top">
									@if($data->amendedCount > 0)
										<a title="Amend Item Detail" data-toggle="tooltip" data-title="Ammendment List" class="text-primary view-details" data-service-type="W" onclick="javascript:return amendModal(this);" data-url="{{ route('company.po.amend-view',['id'=>encode($data->id)]) }}">
											<span class="badge badge-center bg-warning bg-glow">
												{{$data->amendedCount}}
											</span>
										</a>
									@else
										{{ $data->amendedCount}}
									@endif
								</td>
							</tr>
						@endif
						@if($user_type == COMPANY_USER_TYPE)
						<tr>
							<th>Business Segment</th>
							<td class="align-top">
								<span class="badge badge-center bg-warning bg-glow">
									@if(!empty($data->business_segment)){{$data->business_segment_name}}@else{{'N/A'}}@endif
								</span>
							</td>
						</tr>
						@endif
					</table>
				</fieldset>
			</div>
			@endif
			@if(isset($data->documentList) && !empty($data->documentList[0]['document_url']))
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">PO Documents</legend>
						<table class="table table-borderless">
							@foreach($data->documentList as $doc)
								<tr>
									<th>Document</th>
									<td><a href='{{ $doc["document_url"][0]["url"] }}' target="_blank"><i class="fa fa-picture-o" aria-hidden='true'></i></a></td>
								</tr>
							@endforeach
						</table>
					</fieldset>
				</div>
			@endif
		

			  <!-- @if (isset($data->documentList) && !empty($data->documentList[0]['document_url']))
                <div class="col-md-12">
                    <fieldset class="fieldset-border">
                        <legend class="fieldset-legend bg-dark">PO Documents</legend>
                        @if ($data['transporter_po_from_lr']->isNotEmpty())
                            <table class="table table-borderless">
                                @foreach ($data['transporter_po_from_lr'] as $doc)
                                    @php
                                        $filename = basename($doc->s3url);
                                    @endphp
                                    <tr>
                                        <th>Document</th>
                                        <td>
                                            <a target="_blank" href="{{ $doc->s3url }}" rel="noopener noreferrer">
                                                <i class="fa fa-picture-o" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        @else
                            <table class="table table-borderless">
                                @foreach ($data->documentList as $doc)
                                    <tr>
                                        <th>Document</th>
                                        <td>
                                            <a href="{{ $doc['document_url'][0]['url'] }}" target="_blank"
                                                rel="noopener noreferrer">
                                                <i class="fa fa-picture-o" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif
                    </fieldset>
                </div>
            @endif -->
			@if(isset($user_type) && $user_type == COMPANY_USER_TYPE)
				<div class="col-md-12">
					<fieldset class="fieldset-border">
						<legend class="fieldset-legend bg-dark">Approval Matrix</legend>
						<table class="table table-borderless">
							<tr>
								<th>Created By</th>
								<?php $creater_title = "Department:-".$data->creater_department_name." Designation:-".$data->creater_designation_name." Mobile:-".$data->creater_mobile; ?>
								<td><a title="{{$creater_title}}" data-toggle="tooltip" class="text-primary view-details text-sm" data-service-type="W" ><b class="text-sm">{{ !empty($data->create_by_name)?$data->create_by_name:"-" }}</b></a></td>
							</tr>
							@if(isset($data->is_checked) && $data->is_checked == 1)
								@if(isset($data->checked_by_name) && (!empty($data->checked_by_name)))
									<tr>
										<th>Checked By</th>
										<td>{{ !empty($data->checked_by_name)?$data->checked_by_name:"-" }}</td>
									</tr>
								@endif
							@elseif(isset($data->is_checked) && ($data->is_checked == 2))
								@if(isset($data->checked_by_name) && (!empty($data->checked_by_name)))
									<tr>
										<th>Rejected By</th>
										<td>{{ !empty($data->checked_by_name)?$data->checked_by_name:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data->is_ho_approve) && $data->is_ho_approve == 1)
								@if(isset($data->ho_approver_name) && (!empty($data->ho_approver_name)))
									<tr>
										<th>HO Verified By</th>
										<td>{{ !empty($data->ho_approver_name)?$data->ho_approver_name:"-" }}</td>
									</tr>
								@endif
							@elseif(isset($data->is_ho_approve) && ($data->is_ho_approve == 2))
								@if(isset($data->ho_approver_name) && (!empty($data->ho_approver_name)))
									<tr>
										<th>Rejected By</th>
										<td>{{ !empty($data->ho_approver_name)?$data->ho_approver_name:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data->is_verify) && $data->is_verify == 1)
								@if(isset($data->verify_by_name) && (!empty($data->verify_by_name)))
									<tr>
										<th>Verified By</th>
										<td>{{ !empty($data->verify_by_name)?$data->verify_by_name:"-" }}</td>
									</tr>
								@endif
							@elseif(isset($data->is_verify) && ($data->is_verify == 2))
								@if(isset($data->verify_by_name) && (!empty($data->verify_by_name)))
									<tr>
										<th>Rejected By</th>
										<td>{{ !empty($data->verify_by_name)?$data->verify_by_name:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data->is_approve) && $data->is_approve == 1)
								@if(isset($data->approve_by_name) && (!empty($data->approve_by_name)))
									<tr>
										<th>Approved By</th>
										<td>{{ !empty($data->approve_by_name)?$data->approve_by_name:"-" }}</td>
									</tr>
								@endif
							@elseif(isset($data->is_approve) && ($data->is_approve == 2))
								@if(isset($data->approve_by_name) && (!empty($data->approve_by_name)))
									<tr>
										<th>Rejected By</th>
										<td>{{ !empty($data->approve_by_name)?$data->approve_by_name:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data->is_capex_approve) && ($data->is_capex_approve == 1) && ($data->approved_by != $data->capex_approved_by))
								@if(isset($data->capex_approved_by_name) && (!empty($data->capex_approved_by_name)))
									<tr>
										<th>Capex Approved By</th>
										<td>{{ !empty($data->capex_approved_by_name)?$data->capex_approved_by_name:"-" }}</td>
									</tr>
								@endif
							@elseif(isset($data->is_capex_approve) && ($data->is_capex_approve == 2) && ($data->approved_by != $data->capex_approved_by))
								@if(isset($data->capex_approved_by_name) && (!empty($data->capex_approved_by_name)))
									<tr>
										<th>Capex Rejected By</th>
										<td>{{ !empty($data->capex_approved_by_name)?$data->capex_approved_by_name:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data->is_approve) && $data->is_approve == 2)
								@if(isset($data->remark) && (!empty($data->remark)))
									<tr>
										<th>Rejection Remark</th>
										<td>{{ !empty($data->remark)?$data->remark:"-" }}</td>
									</tr>
								@endif
							@elseif(isset($data->is_approve) && (($data->is_approve == 1 || $data->is_verify == 1 || $data->is_checked == 1) || $data->is_capex_approve != 2 ))
								@if($data->cost_type == CAPEX_PARAMETER && ($data->is_capex_approve != 2))
									@if(isset($data->remark) && (!empty($data->remark)))
										<tr>
											<th>Remark</th>
											<td>{{ !empty($data->remark)?$data->remark:"-" }}</td>
										</tr>
									@endif
								@elseif($data->cost_type == OPEX_PARAMETER && $data->status != 2)
									@if(isset($data->remark) && (!empty($data->remark)))
										<tr>
											<th>Remark</th>
											<td>{{ !empty($data->remark)?$data->remark:"-" }}</td>
										</tr>
									@endif
								@endif
							@endif
							@if(isset($data->is_capex_approve) && ($data->is_capex_approve == 1))
								@if(isset($data->capex_remark) && (!empty($data->capex_remark)))
									<tr>
										<th>Remark</th>
										<td>{{ !empty($data->capex_remark)?$data->capex_remark:"-" }}</td>
									</tr>
								@endif
							@endif
							@if(isset($data->material_received) && ($data->material_received == 1))
								@if(isset($data->material_received_remark) && (!empty($data->material_received_remark)))
									<tr>
										<th>Material/Service Received Remark</th>
										<td>{{ !empty($data->material_received_remark)?$data->material_received_remark:"-" }}</td>
									</p>
								@endif
								@if(isset($data->material_doc) && !empty($data->material_doc))
									@foreach($data->material_doc as $doc)
										<tr>
											<th>GRN Document</th>
											<td><a href='{{ $doc["url"] }}' target="_blank"><i class="fa fa-picture-o" aria-hidden='true'></i></a></td>
										</tr>
									@endforeach
								@endif
							@endif
							@if(isset($data->status) && ($data->status == 3))
								<tr>
									<th>Closed By</th>
									<td>{{ !empty($data->closed_by_name)?$data->closed_by_name:"-" }}</td>
								</tr>
								<tr>
									<th>Closing Remark</th>
									@if(isset($data->closed_remark) && (!empty($data->closed_remark)))
										<td>{{ !empty($data->closed_remark)?$data->closed_remark:"-" }}</td>
									@endif
								</tr>
							@endif
						</table>
					</fieldset>
				</div>
			@endif
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">{{ __('company::quotation.item_detail') }}</legend>
				<div class="table-responsive">
					<table class="table table-bordered">
					<thead>
						<th>No.</th>
						<th>Item/Service</th>
						<th>HSN/SAC Code</th>
						<th>QTY</th>
						<th>RATE</th>
						<th>UOM</th>
						<th>Gross Amt.</th>
						@if(isset($data->regional_segment) && $data->regional_segment != 2)
							@if($data->same_state_flag=='1')
								<th>SGST(%)</th>
								<th>CGST(%)</th>
							@else
								<th>IGST(%)</th>
							@endif
							<th>GST Amt.</th>
						@endif
						<th>Net Amt.</th>
					</thead>
					<tbody id="contacts_data">
						@isset($data->vendor_po_item)
							@foreach ($data->vendor_po_item as $RowID=>$item)
							<tr class="details">
								<td>{{$RowID+1}}</td>
								<td>{{$item->title}}<br/><small>{{$item->description}}</small></td>
								<td class="text-center">{{$item->hsn_code}}</td>
								<td class="text-center">{{$item->po_qty}}</td>
								<td class="text-right">{{$item->rate}}</td>
								<td>{{$item->uom_name}}</td>
								<td class="text-right">{{number_format((float)$item->gross_amount, 4, '.', '')}}</td>
								@if(isset($data->regional_segment) && $data->regional_segment != 2)
									@if($item->same_state_flag=='1')
										<td class="text-center">@if(!empty($item->sgst)) {{ $item->sgst }} @else {{ 'NA' }} @endif</td>
										<td class="text-center">@if(!empty($item->cgst)) {{ $item->cgst }} @else {{ 'NA' }} @endif</td>
									@else
										<td class="text-center">@if(!empty($item->igst)) {{ $item->igst }} @else {{ 'NA' }} @endif</td>
									@endif
									<td class="text-right">@if(!empty($item->gst_amount)) {{ $item->gst_amount }} @else {{ 'NA' }} @endif</td>
								@endif
								<td class="text-right">{{number_format((float)$item->net_amount, 4, '.', '')}}</td>
							</tr>
							@endforeach
							@php
								$colspan = ($data->regional_segment == 2) ? 9:(($data->same_state_flag=='1')?12:11);
							@endphp
							<tr class="details">
								<td colspan="{{$colspan-2}}" class="text-right"><b>Gross Amount ({{$data->currency_symbol}})</b></td>
								<td class="text-right">{{number_format((float)$data->gross_amount, 4, '.', '')}}</td>
							</tr>
							@if(isset($data->regional_segment) && $data->regional_segment != 2)
								<tr class="details">
									<td colspan="{{$colspan-2}}" class="text-right"><b>GST Amount ({{$data->currency_symbol}})</b></td>
									<td class="text-right">{{ number_format((float)$data->gst_amount, 4, '.', '') }}</td>
								</tr>
							@endif
							<tr class="details">
								<td colspan="{{$colspan-2}}" class="text-right"><b>Total Amount ({{$data->currency_symbol}})</b></td>
								<td class="text-right">{{number_format((float)$data->net_amount, 4, '.', '')}}</td>
							</tr>
							@if(isset($data->advance_type) && (!empty($data->advance_type)))
								<tr class="details">
									<td colspan="{{$colspan-2}}" class="text-right"><b>Advance Amount ({{$data->currency_symbol}})</b></td>
									<td class="text-right">{{number_format((float)$data->adv_per_amount, 4, '.', '')}}</td>
								</tr>
							@endif
							@if(isset($data->advance_type) && (!empty($data->advance_type)))
								<tr class="details">
									<td colspan="{{$colspan-2}}" class="text-right"><b>Net Amount ({{$data->currency_symbol}})</b></td>
									<td class="text-right">{{$data->total_amount}}</td>
								</tr>
							@else
								<tr class="details">
									<td colspan="{{$colspan-2}}" class="text-right"><b>Net Amount ({{$data->currency_symbol}})</b></td>
									<td class="text-right">{{number_format($data->total_amount, 4, '.', '')}}</td>
								</tr>
							@endif
							<tr class="details">
								<td colspan="{{$colspan}}" class="text-left"><b>Total Amount Chargeable (In Words) :</b> {{getIndianCurrency($data->net_amount,$data->currency_name)}}</td>
							</tr>
						@endisset
					</tbody>
					</table>
				</div>
			</fieldset>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<fieldset class=" fieldset-border">
				<legend class="fieldset-legend bg-dark">Services</legend>
				<br>
				@if(isset($data->vendor_services) && !empty($data->vendor_services))
					@foreach($data->vendor_services as $service)
						<span class="badge bg-primary mb-1 m-r-1">{!! ucfirst(trim($service->service_name)) !!}</span>
					@endforeach
				@else
					<span class="badge bg-secondary">No Service</span>
				@endif
			</fieldset>
		</div>
	</div>
	@if(!empty($data->terms_condition))
	<div class="row">
		<div class="col-md-12">
			<fieldset class="fieldset-border">
				<legend class="fieldset-legend bg-dark">Terms and Condition</legend>
				<div class="row">
					<div class="col-md-12">
						{!! $data->terms_condition !!}
					</div>
				</div>
			</fieldset>
		</div>
	</div>
	@endif
</div>
<div class="modal-footer">
	@if(isset($data["approve_flag"]) && ($data["approve_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data->id)}}" data-approve-flag="{{$data['approve_flag']}}" onclick="approvePo(this)" data-title="PO No. #{{$data->po_number}}">Approve</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data->id)}}" data-approve-flag="{{$data['approve_flag']}}" onclick="approvePo(this,'Reject')" data-title="PO No. #{{$data->po_number}}">Reject</button>
	@endif
	@if(isset($data["ho_approve_flag"]) && ($data["ho_approve_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data->id)}}" data-ho-approve-flag="{{$data['ho_approve_flag']}}" onclick="hoApprovePo(this)" data-title="PO No. #{{$data->po_number}}">Ho Verify</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data->id)}}" data-ho-approve-flag="{{$data['ho_approve_flag']}}" onclick="hoApprovePo(this,'Reject')" data-title="PO No. #{{$data->po_number}}">Reject</button>
	@endif
	@if(isset($data["verify_flag"]) && ($data["verify_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data->id)}}" data-verify-flag="{{$data['verify_flag']}}" onclick="verifyPO(this)" data-title="PO No. #{{$data->po_number}}">Verify</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data->id)}}" data-verify-flag="{{$data['verify_flag']}}" onclick="verifyPO(this,'Reject')" data-title="PO No. #{{$data->po_number}}">Reject</button>
	@endif
	@if(isset($data["check_flag"]) && ($data["check_flag"]))
		<button class="btn btn-success waves-effect waves-float waves-light" id="close_btn" data-status="1" data-id="{{encode($data->id)}}" data-check-flag="{{$data['check_flag']}}" onclick="checkPO(this)" data-title="PO No. #{{$data->po_number}}">Check</button>
		<button class="btn btn-danger waves-effect waves-float waves-light" id="close_btn" data-status="2" data-id="{{encode($data->id)}}" data-check-flag="{{$data['check_flag']}}" onclick="checkPO(this,'Reject')" data-title="PO No. #{{$data->po_number}}">Reject</button>
	@endif
	<button class="btn btn-primary close" id="close_btn" data-bs-dismiss="modal">Close</button>
</div>