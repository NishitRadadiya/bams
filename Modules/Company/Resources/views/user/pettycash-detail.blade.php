@extends('company::layouts/layout')

@section('title', 'User')

@section('content')
	<?php 
    $user_id      = (isset($data["user_id"])) ?   $data["user_id"] : 0;
    $record_id    = (isset($data['data'][0]["record_id"]))   ?   $data['data'][0]["record_id"] : 0;
    $main_balance = (isset($data['data'][0]["main_balance"]))   ?   $data['data'][0]["main_balance"] : 0;
    $created_by   = isset($data['created_by_name'])?   $data['created_by_name'] : "-";
    $date         = isset($data['pettycash_date']) ?   $data['pettycash_date'] : "-";
    $status       = (isset($data["status"])) ?   $data["status"] : 0;
    if($status==0) {
      $currentStatus = 'Pending';
    } else if($status==4) {
      $currentStatus = 'Checked';
    } else if($status==5) {
      $currentStatus = 'Verified';
    } else if($status==1) {
      $currentStatus = 'Approved';
    } else {
      $currentStatus = 'Rejected';
    }
    $total_amount = (isset($data["total_amount"])) ?   $data["total_amount"] : 0;
    $created_at   = (isset($data["created_at"])) ?   $data["created_at"] : "";
    $created_by   = (isset($data["created_by"])) ?   $data["created_by"] : "";
    $created_by_name   = (isset($data["created_by_name"])) ?   $data["created_by_name"] : "";
    $is_checked   = (isset($data["is_checked"])) ?   $data["is_checked"] : "";
    $checked_at   = (isset($data["checked_at"])) ?   $data["checked_at"] : "";
    $checked_by   = (isset($data["checked_by"])) ?   $data["checked_by"] : "";
    $checked_by_name   = (isset($data["checked_by_name"])) ?   $data["checked_by_name"] : "";
    $is_verify   = (isset($data["is_verify"])) ?   $data["is_verify"] : "";
    $verify_at   = (isset($data["verify_at"])) ?   $data["verify_at"] : "";
    $verified_by   = (isset($data["verify_by"])) ?   $data["verify_by"] : "";
    $verified_by_name   = (isset($data["verified_by_name"])) ?   $data["verified_by_name"] : "";
    $is_approve   = (isset($data["is_approve"])) ?   $data["is_approve"] : "";
    $approved_at   = (isset($data["approved_at"])) ?   $data["approved_at"] : "";
    $approved_by   = (isset($data["approved_by"])) ?   $data["approved_by"] : "";
    $approved_by_name   = (isset($data["approved_by_name"])) ?   $data["approved_by_name"] : "";
    $accounting_at   = (isset($data["accounting_at"])) ?   $data["accounting_at"] : "";
    $accounting_by   = (isset($data["accounting_by"])) ?   $data["accounting_by"] : "";
    $accounting_by_name   = (isset($data["accounting_by_name"])) ?   $data["accounting_by_name"] : "";
    $date         = (isset($data["pettycash_date"])) ?   $data["pettycash_date"] : "";
    $accounting_done   = (isset($data["accounting_done"])) ?   $data["accounting_done"] : "";
    $real_total_amount = (isset($data["real_total_amount"])) ?   $data["real_total_amount"] : "";
    if($accounting_done==0) {
      $accountingStatus = 'Pending';
    } else if($accounting_done==1) {
      $accountingStatus = 'Approved';
    } else {
      $accountingStatus = 'Rejected';
    }
    $isAccountingRight   = (isset($data["isAccountingRight"])) ?   $data["isAccountingRight"] : "";
    $isApproveRight   = (isset($data["isApproveRight"])) ?   $data["isApproveRight"] : "";
    $reject_remark   = (isset($data["reject_remark"])) ?   $data["reject_remark"] : "";
    $accounting_remark   = (isset($data["accounting_remark"])) ?   $data["accounting_remark"] : "";
    $actionValue  = ""; 

    $can_check      = (isset($data["checked_flag"])) ?   $data["checked_flag"] : "";
    $can_verify     = (isset($data["verify_flag"])) ?   $data["verify_flag"] : "";
    $can_approve    = (isset($data["approve_flag"])) ?   $data["approve_flag"] : "";
    $can_accounting = (isset($data["accounting_flag"])) ?   $data["accounting_flag"] : "";

    $num = ($can_check!=1 && $can_verify!=1 && $can_approve!=1 && $can_accounting!=1)?12:9;

    $approverMatrixData = (isset($data["approverMatrixData"])) ?   $data["approverMatrixData"] : "";
	 ?>
  
  <div class="card">
  </div>
  <div class="card">
  </div>
  <div class="card">
  </div>
    
	<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row overflow-auto pt-10">
      @if(isset($approverMatrixData) && !empty($approverMatrixData))
      <div class="row d-flex justify-content-center">
        <div class="col-md-12">
          <section class="horizontal-wizard">
            <div class="bs-stepper horizontal-wizard-example">
              <div class="bs-stepper-header d-flex justify-content-center" role="tablist">
                @foreach($approverMatrixData as $matrix)
                  @php
                        $checked_Difference   = "";
                        $verify_Difference    = "";
                        $approved_Difference  = "";
                        $CheckedClass       = ($is_checked == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
                        $VerifyClass      = ($is_verify == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
                        $ApproveClass       = ($is_approve == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
                        $MatrixName       = $matrix['name'];
                        $MatrixLevel      = (isset($matrix['level'])) ? $matrix['level'] : 0;
                        $accountingClass    = ($accounting_done == INVOICE_REJECT_STATUS) ? "bg-danger" : "bg-secondary";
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
                        <span class="bs-stepper-box <?php if($is_checked == 1){ echo 'bg-success text-white ';}else{ echo "$CheckedClass text-white";} ?>" data-toggle="tooltip" title="<?php if($is_checked == PO_REJECTED_STATUS){ echo $reject_remark;}else{ echo 'Checker'; } ?>">CK</span>
                        <span class="bs-stepper-label">
                                    <span class="bs-stepper-title">{{$MatrixName}} 
                                      @if($is_checked == PO_REJECTED_STATUS) 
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
                                <span class="bs-stepper-box <?php if($is_verify == 1){ echo 'bg-success text-white ';}else{ echo "$VerifyClass text-white";} ?>" data-toggle="tooltip" title="<?php if($is_verify == PO_REJECTED_STATUS){ echo $reject_remark;}else{ echo 'Verifier'; } ?>">V</span>
                                    <span class="bs-stepper-label">
                                      <span class="bs-stepper-title">{{$MatrixName}} &nbsp;
                                        @if($is_verify == PO_REJECTED_STATUS) 
                                          <span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
                                        @endif
                                      </span>
                                      <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($verify_at)}}
                                        @if(!empty($verify_at))
                                          <span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">
                                            @if(!empty($checked_at))
                                                    {{DIFF_IN_DAYS($checked_at,$verify_at)}}
                                            @else
                                              {{DIFF_IN_DAYS($date,$verify_at)}}
                                            @endif
                                          </span>
                                        @endif
                                      </span>
                                    </span>
                                   
                      @elseif($MatrixLevel == 4)
                        <span class="bs-stepper-box <?php if($is_approve == 1){ echo 'bg-success text-white';}else{ echo "$ApproveClass text-white";} ?>" data-toggle="tooltip" title="<?php if($is_approve == PO_REJECTED_STATUS){ echo $reject_remark;}else{ echo 'Approver'; } ?>">A</span>
                                <span class="bs-stepper-label">
                                    <span class="bs-stepper-title">{{$MatrixName}} 
                                @if($is_approve == PO_REJECTED_STATUS) 
                                        <span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
                                @endif
                                    </span>
                                    <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($approved_at)}}
                                      @if(!empty($verify_at) && !empty($approved_at))
                                        <span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($verify_at,$approved_at)}}
                                        </span>
                                      @elseif(!empty($date) &&  !empty($approved_at))
                                        <span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($date,$approved_at)}}
                                        </span>
                                      @endif
                                    </span>
                                </span>
                      @elseif($MatrixLevel == 7)
                        <span class="bs-stepper-box <?php if($accounting_done == 1){ echo 'bg-success text-white';}else{ echo "$accountingClass text-white";} ?>" data-toggle="tooltip" title="<?php if($accounting_done == INVOICE_REJECT_STATUS){ echo $reject_remark;}else{ echo 'Accounting'; } ?>">AC</span>
                                  <span class="bs-stepper-label">
                                      <span class="bs-stepper-title">{{$MatrixName}} 
                              @if($accounting_done == INVOICE_REJECT_STATUS) 
                                          <span class="badge bg-danger" data-toggle="tooltip" title="" data-bs-original-title="Rejected">R</span> 
                              @endif
                                      </span>
                                      <span class="bs-stepper-subtitle text-black">{{INDIAN_DATE_TIME($accounting_at)}}
                                        @if(!empty($approved_at) && !empty($accounting_at))
                                          <span class="badge badge bg-info" data-toggle="tooltip" title="" data-bs-original-title="" aria-describedby="">{{DIFF_IN_DAYS($approved_at,$accounting_at)}}
                                          </span>
                                        @endif
                                      </span>
                                  </span>

                      <span class="bs-stepper-label">
                        
                        <span class="bs-stepper-subtitle"></span>
                      </span>
                    @endif
                    </button>
                  </div>
                @endforeach

              </div>
            </div>
          </section>
        </div>
      </div>
      @endif
    </div>
    <div class="row invoice-add">
      <!-- Invoice Add-->
      <div class="col-lg-{{$num}} mb-lg-0 mb-4">
        <div class="card invoice-preview-card">
          <div class="card-body">
          	<div class="row mb-2">
              <div class="col">
                Remaining Balance : {{$main_balance}}
              </div>
              <div class="col">
                Created By : {{$created_by_name}}
              </div>
              <div class="col">
                Created Date : {{$date}}
              </div>
              <div class="col">
               Current Status : {{$currentStatus}}
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-md-3">
                {{(!empty($checked_by_name)?'Checked By : '.$checked_by_name:'')}}
              </div>
              <div class="col-md-3">
                <?php echo (!empty($checked_at))?'Checked Date : '.date('Y-m-d', strtotime($checked_at)):''; ?>
              </div>
              <div class="col-md-3">
                {{(!empty($verified_by_name)?'Verify By : '.$verified_by_name:'')}}
              </div>
              <div class="col-md-3">
                <?php echo (!empty($verify_at))?'Verify Date : '.date('Y-m-d', strtotime($verify_at)):''; ?>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-md-3">
                @if($status==2 && $accounting_done == 2)
                  {{'Rejected By : '.$accounting_by_name}}
                @elseif($status==2)
                  {{'Rejected By : '.$approved_by_name}}
                @else
                  {{((!empty($approved_by_name) && $is_approve==1)?'Approved By : '.$approved_by_name:'')}}
                @endif
              </div>
              <div class="col-md-3">

                @if($status==2)
                {{'Rejected Date : '.date('Y-m-d', strtotime($approved_at))}}
                @else
                {{(!empty($approved_at))?'Approved Date : '.date('Y-m-d', strtotime($approved_at)):'';}}
                @endif
              </div>
              <div class="col-md-3">
                {{(!empty($accounting_by_name)?'Accounting By : '.$accounting_by_name:'')}}
              </div>
              <div class="col-md-3">
                <?php echo (!empty($accounting_at))?'Accounting Date : '.date('Y-m-d', strtotime($accounting_at)):''; ?>
              </div>
            </div>
            <div class="row">
              <div class="col">
                {{(!empty($accounting_done)?'Accounting Status : '.$accountingStatus:'')}}
              </div>
            </div>
          <hr class="my-3 mx-n4" />
	          <div class="mb-3" data-repeater-list="group-a">
                <table class="datatables-basic datatable table">
          			<thead>
          				<tr>
          					<th>Expense</th>
          					<th>Amount</th>
          					<th>Document</th>
          				</tr>
          			</thead>
            			<tbody>
            				@foreach($data['data'] as $key => $value)
            					<tr>
                        <?php
                          $expense_name = ($value['expense_id']==5)?$value['expense_name'].' ('.$value['other_expense'].')':$value['expense_name'];
                        ?>
            						<td>{{$expense_name}}</td>
            						<td>{{$value['amount']}}</td>
                        <td>
                            @if(!empty($value['media_data']))
                          @foreach($value['media_data'] as $k => $v)
                            <a href="{{ $v['url'] }}" target="_blank"><i class="fa fa-file" aria-hidden="true" ></i></a> &nbsp;

                          @endforeach
                           @endif
                        </td>
            					</tr>
            				@endforeach
            			</tbody>
			          <tfoot>
				
      					<tr>
      						<th> Total Amount</th>
      						<th>{{$real_total_amount}}</th>
      						<th></th>	
      					</tr>
      				
      				
      			</tfoot>
      		</table>
              </div>
            <hr class="my-3 mx-n4" />
            <div class="row p-0 p-sm-4">
              <div class="col-md-12 mb-md-0 mb-3">
                @if($status==2)
                <div class="row mb-4">
                  <div class="col-md-12">
                    Reject Remark : {{$reject_remark}}
                  </div>
                </div>
                @endif
                @if($accounting_done==1)
                <div class="row">
                  <div class="col-md-12">
                    Accounting Remark : {{$accounting_remark}}
                  </div>
                </div>
                @endif
              </div>
            </div>
</div>
        </div>
      </div>
      <!-- /Invoice Add-->

      <!-- Invoice Actions -->
      <div class="col-lg-3 col-12 invoice-actions">
          @if($can_check == 1)
            <div class="card mb-4">
              <div class="card-body">
                 <button class="btn btn-primary d-grid w-100 mb-2" data-status="1" data-check="1" data-id="{{$record_id}}" data-user-id="{{$created_by}}" onclick="approvePettycash(this,'check')">
                  <span class="d-flex align-items-center justify-content-center text-nowrap"><i class="ti ti-send ti-xs me-1"></i>Check</span>
                 </button>
                 <button type="button" data-status="2" data-check="1" data-user-id="{{$created_by}}" data-id="{{$record_id}}" data-amount="{{$total_amount}}" class="btn btn-danger d-grid w-100" onclick="approvePettycash(this,'reject')">Reject</button>
              </div>
            </div>
          @elseif($can_verify == 1)
            <div class="card mb-4">
              <div class="card-body">
                 <button class="btn btn-primary d-grid w-100 mb-2" data-status="1" data-verify="1" data-id="{{$record_id}}" data-user-id="{{$created_by}}" onclick="approvePettycash(this,'verify')">
                  <span class="d-flex align-items-center justify-content-center text-nowrap"><i class="ti ti-send ti-xs me-1"></i>Verify</span>
                 </button>
                 <button type="button" data-status="2" data-verify="1" data-user-id="{{$created_by}}" data-id="{{$record_id}}" data-amount="{{$total_amount}}" class="btn btn-danger d-grid w-100" onclick="approvePettycash(this,'reject')">Reject</button>
              </div>
            </div>
          @elseif($can_approve==1)
            <div class="card mb-4">
              <div class="card-body">
                 <button class="btn btn-primary d-grid w-100 mb-2" data-status="1" data-approve="1" data-id="{{$record_id}}" data-user-id="{{$created_by}}" onclick="approvePettycash(this,'approve')">
                  <span class="d-flex align-items-center justify-content-center text-nowrap"><i class="ti ti-send ti-xs me-1"></i>Approve</span>
                 </button>
                 <button type="button" data-status="2" data-approve="1" data-user-id="{{$created_by}}" data-id="{{$record_id}}" data-amount="{{$total_amount}}" class="btn btn-danger d-grid w-100" onclick="approvePettycash(this,'reject')">Reject</button>
              </div>
            </div>
          @elseif($can_accounting==1)
            <div class="card mb-4">
              <div class="card-body">
                <button class="btn btn-primary d-grid w-100 mb-2" data-status="1" data-account="1" data-id="{{$record_id}}" data-user-id="{{$created_by}}" onclick="approvePettycash(this,'approve')">
                  <span class="d-flex align-items-center justify-content-center text-nowrap"><i class="ti ti-send ti-xs me-1"></i>Accounting & Approve</span>
                 </button>
                 <button type="button" data-status="2" data-user-id="{{$created_by}}" data-account="1" data-id="{{$record_id}}" data-amount="{{$total_amount}}" class="btn btn-danger d-grid w-100" onclick="approvePettycash(this,'reject')">Reject</button>
                </div>
            </div>
          @endif
      </div>
      <!-- /Invoice Actions -->
    </div>
  </div>
    
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')
@push('page-js')
  <script type="text/javascript">
    function approvePettycash(e,cbt='Approve') {
      var check       = $(e).attr('data-check');
      var verify      = $(e).attr('data-verify');
      var approve     = $(e).attr('data-approve');
      var account     = $(e).attr('data-account');
      var status      = $(e).attr('data-status');

      Swal.fire({
        title: 'Confirmation',
        text: 'Are you sure you want to '+cbt+' this Petty Cash?',
        input: (status==2 || account==1) ? 'textarea' : '',
        inputAttributes: {
          name: 'remark',
        },
        inputPlaceholder: "Enter Remark",
        showCancelButton: true,
        confirmButtonText: 'Yes, '+cbt+' it!',
        customClass: {
          confirmButton: 'btn btn-primary',
          cancelButton: 'btn btn-outline-danger ms-1'
        },
        buttonsStyling: false,
        preConfirm: (value) => {
          if(status==2 || account==1) {
            var remark = $("textarea[name='remark']").val().trim();
            if(remark == '') {
              Swal.showValidationMessage(
                `Please Enter Remark.`
              )
            } else if(remark.length < 3) {
              Swal.showValidationMessage(
                  `Please Enter Full Remark`
              )
            }
          }
        }        
      }).then(function (result) {
        if(result.isConfirmed) {
          var notification_to   = $(e).attr('data-user-id');
          var id          = $(e).attr('data-id');
          var amount      = $(e).attr('data-amount');
          var remark      = result.value;
          $.ajax({
            url:"{{ route('company.user.approvePettycash') }}",
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            data: {'id': id,'user_id':notification_to, 'check' : check, 'verify' : verify, 'approve' : approve, 'account' : account, 'status': status, 'amount': amount, "remark" : remark},
            beforeSend: function () {
              spinner.show();
              $(this).css({ 'opacity': '0.3' });
            },
            complete: function () {
              spinner.hide();
              $(this).css({ 'opacity': 'unset' });
            },
            success: function(result) {
              $('#openViewModal').modal('hide');
              MyApp.alert({ type: result.type, message: result.msg })
              location.reload();
            },
            error: function (errorResponse) {
              var result = $.parseJSON(errorResponse.responseText);
            
              $.each(result.errors, function( index, value ) {
                MyApp.alert({ type: result.type, message: value })
              });
            }
          })
        }
      })
    }
  </script>
@endpush