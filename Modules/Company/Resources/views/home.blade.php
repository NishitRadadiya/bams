@extends('company::layouts.layout')
@section('title', 'Dashboard')
@section('content')
<div class="row mb-3"></div>
<div class="row">
	<div class="nav-align-top nav-tabs-shadow mb-4">
		<ul class="nav nav-pills mb-3" role="tablist">
			@if($isEnableBIDashboard==1)
		    <li class="nav-item w-50">
                <button
                  type="button"
                  class="nav-link active w-100"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-justified-home"
                  aria-controls="navs-justified-home"
                  aria-selected="true"
                >
                <i class="fa fa-home"></i> Home
                </button>
            </li>
            <li class="nav-item w-50">
                <button
                  type="button"
                  class="nav-link w-100"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-justified-profile"
                  aria-controls="navs-justified-profile"
                  aria-selected="false"
                >
                 <i class="fa fa-bar-chart"></i> BI Dashboard
                </button>
            </li>
		    @endif
		</ul>
		<div class="tab-content">
			<div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
				<div class="card">
					<div class="card-header"><h4 class="card-title">Dashboard</h4></div>
					<div class="card-body">
						@if (session()->has('message'))
				            <div class="alert alert-success alert-dismissible fade show" role="alert">
				                <div class="alert-body">
				                    {{ session()->get('message') }}
				                </div>
				                <button type="button" class="btn-close" data-bs-dismiss="alert"
				                    aria-label="Close"></button>
				            </div>
				        @endif
						<div class="card-text">
							<div class="form-modal-ex">
								<div class="row">
									<div class="col-md-3">
										<form>
											<x-select lable="Branches" name="secondary_branch" id="secondary_branch" :required="false">
												<option value="0">All Branches</option>
												<?php
													if(isset($UserBranches) && (!empty($UserBranches))) {
														foreach($UserBranches as $key=>$value) {
															echo '<option value="'.$value["id"].'">'.$value["ho_name"].'</option>';
														}
													}
												?>
											</x-select>
										</form>
									</div>
									<div class="col-md-9 mt-2">
										<div class="row pull-right">
											<div class="col-md-12">
												@if($pettycash_enable==1)
												<span class="mr-3">
													<a href="javascript:;" class="btn btn-primary waves-effect" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
														<i class="fa fa-plus"></i>&nbsp;{{ __('company::vendor.add_expense') }}
													</a>
												</span>
												@endif
												<span class="mr-3">
													<a href="javascript:;" class="btn btn-primary waves-effect" data-bs-toggle="modal" data-bs-target="#generateReferenceModal">
														<i class="fa fa-plus"></i>&nbsp;{{ __('company::vendor.generate_reference_no') }}
													</a>
												</span>
												@CompanyRole(2001)
													<span>
														<a href="{{ route('company.vendor.create') }}" class="btn btn-primary waves-effect">
															<i class="fa fa-plus"></i>&nbsp;{{ __('company::vendor.add_new_vendor') }}
														</a>
													</span>
												@endCompanyRole
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row dashboard_layout"></div>
			</div>
			@if($isEnableBIDashboard==1)
			<div class="tab-pane fade shadow p-3 mb-1 bg-white rounded" id="navs-justified-profile" role="tabpanel">
				<div class="card">
					<div class="card-body">
						<form>
							<div class="row">
								<div class="col-md-6 mt-2">
								</div>
			          <div class="col-md-2">
									<x-select lable="Branches" class="form-control select2" name="branch_id" id="branch_id" data-allow-clear="true" :required="false" >
										<option value="">Select:</option>
										<?php
											if(isset($UserBranches) && (!empty($UserBranches))) {
												foreach($UserBranches as $key=>$value) {
													echo '<option value="'.$value["id"].'">'.$value["ho_name"].'</option>';
												}
											}
										?>
									</x-select>
								</div>
			        	<div class="col-md-2">
			        		<label class="form-label" for="cost_type">Vendors</label>
									<select class="form-control select2" name="vendor_category" id="vendor_category" :required="false">
										<option value="10">Top 10</option>
										<option value="15">Top 15</option>
										<option value="20">Top 20</option>
									</select>
								</div>
							</div>
						</form>
					</div>
				</div>
				<div class="row">
		    		<div class="col-xl-6 col-12 mb-0">
	                  	<div class="card chartshadow">
		                    <div class="card-header header-elements text-center">
		                      <h5 class="card-title mb-1">Invoice Amount Outstanding (Based on no.of Days outstanding)</h5>
		                      <div class="card-action-element ms-auto py-0">
		                      </div>
		                    </div>
		                    <div class="card-body">
		                      <div id="barChart" height="155px"></div>
		                    </div>
	                  	</div>
                	</div>
                	<div class="col-xl-6 col-12 mb-0">
                		
	                  <div class="card chartshadow">
	                    <div class="card-header header-elements">
	                      <div class="d-flex flex-column">
	                        <p class="card-subtitle text-muted mb-1"></p>
	                        <h5 class="card-title fw-bold mb-1">Invoice Amount Outstanding (Vendor wise)</h5>
	                      </div>
	                      <div class="dropdown">
                      	</div>
	                    </div>
	                    <div class="card-body">
	                      <div id="lineBarChart"></div>
	                    </div>
	                  </div>
	                </div>
			    </div>
		  	</div>
		  	@endif
		</div>
	</div>
</div>
<div class="modal fade text-start" id="generateReferenceModal" tabindex="-1" aria-labelledby="myModalLabel33" style="display: none;" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		{{ Form::model('generateReferenceNo',['id'=>'generateReferenceNo','enctype'=>'multipart/form-data','autocomplate'=>'off']) }}
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel33">{{ __('company::vendor.generate_reference_no') }}</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="" method="POST" class="form-validation" autocomplete="off">
				<div class="modal-body">
					<div class="mb-1">
						<span class="text-danger"><strong>Note: </strong></span>Generate reference No. for company to register on BAMS
					</div>
					<div class="mb-1">
						<label class="form-label" for="vendor_name"> <span class="text-danger">*</span>Company / Firm Name</label>
						<input name="vendor_name" type="text" lable="Vendor Name" class="form-control"></input>
						<span class="text-danger custom" id="vendor_name_msg"></span>
					</div>
					<div class="mb-1">
						<label class="form-label" for="mobile"> <span class="text-danger">*</span>Mobile</label>
						<input name="mobile" lable="Mobile" type="text" minlength="10" class="form-control" maxlength="10" data-numberonly></input>
						<span class="text-danger custom" id="mobile_msg"></span>
					</div>
					<div class="mb-1">
						<label class="form-label" for="email"> <span class="text-danger">*</span>Email</label>
						<input name="email" lable="email" type="email" minlength="10" class="form-control"></input>
						<span class="text-danger custom" id="email_msg"></span>
					</div>
					<div class="mb-1">
						<label class="form-label" for="payment_terms"><span class="text-danger">*</span>{{ __('company::vendor.payment_terms') }}</label>
						<select class="select2 form-select" data-allow-clear="true" data-placeholder="Select Payment Terms" name="payment_terms" id="payment_terms" tabindex="0" aria-hidden="false">
							<option value="">Select Payment Terms</option>
							@if(isset($payment_terms))
								@foreach($payment_terms as $key => $value)
									<option value="{{$value['para_id']}}">{{$value['para_value']}}</option>
								@endforeach
							@endif
						</select>
						<span class="text-danger custom" id="payment_terms_msg"></span>
					</div>
				</div>
				<div class="modal-footer">
					<div class="text-center">
						<button type="submit" id="btn-save" class="btn btn-primary waves-effect waves-float waves-light">Generate</button>
					</div>
				</div>
			</form>
		</div>
		{{ Form::close() }}
	</div>
</div>
<div class="modal fade text-start" id="addExpenseModal" tabindex="-1" aria-labelledby="myModalLabel33" style="display: none;" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<form name="addExpense" id="addExpense" action="" enctype="multipart/form-data" method="POST">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel33">{{ __('company::vendor.add_expense') }}</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="row text-end my-2">
					<div class="col-md-3 text-start">
						<div class="mb-1">
							<label class="form-label" for="date"> <span class="text-danger">*</span>Expense Date (From to To)</label>
							<input type="text" id="fp-range" class="form-control flatpickr-range" name="expense_date" required />
							<input type="hidden" id="id" name="id" value="" />
							<span class="text-danger visible">{{ $errors->first('date') }}</span>
						</div>
					</div>
					<div class="col-md-7">
					</div>
					<div class="col-md-2">
						<button id="add_more" class="btn btn-icon btn-primary" type="button" data-child="0">
							<i data-feather="plus" class="me-25"></i>&nbsp;<span>Add More</span>
						</button>
					</div>
				</div>
				<!-- <div class="card-header border-bottom">
					<div class="col-md-3">
						<div class="mb-1">
							<label class="form-label" for="date"> <span class="text-danger">*</span>Expense Date (From to To)</label>
							<input type="text" id="fp-range" class="form-control flatpickr-range" name="expense_date" required />
							<span class="text-danger visible">{{ $errors->first('date') }}</span>
						</div>
					</div>
				</div> -->
				<div class="row table-responsive" id="item_detail">
					<table class="table m-0 p-0 table-bordered" id="">
						<thead>
							<th width="10%" style="white-space: nowrap;" class="text-center">Expense Type</th>
							<th width="10%" style="white-space: nowrap;" class="text-center">Expense</th>
							<th width="5%" class="text-center"><span class="text-danger">*</span>Amount</th>
							<th width="12%" class="text-center"><span class="text-danger">*</span>Expense Doc</th>
							<th width="5%" class="text-center"></th>
						</thead>
						<tbody class="item-body">
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<div class="text-center">
					<button type="submit" id="btn-save" class="btn btn-primary waves-effect waves-float waves-light">Submit</button>
				</div>
			</div>
		</div>
		</form>
	</div>
</div>
@endsection

@include('admin::layouts.panels.formvalidation')

@push('page-js')
<style type="text/css">
.counter {
	background-color:#f1f1f1;
	padding: 20px 0;
	border-radius: 5px;
}
.count-title {
	font-size: 25px;
	font-weight: normal;
	margin-top: 10px;
	margin-bottom: 0;
	text-align: center;
}
.count-text {
	font-size: 13px;
	font-weight: bolder;
	margin-top: 10px;
	margin-bottom: 0;
	text-align: center;
}
.fa-2x {
	margin: 0 auto;
	float: none;
	display: table;
}
.mr-3 {
	margin-right: 3px
}
.modal-dialog {
  	max-width: 70% !important;
}
.bigdrop {
	min-width: 17% !important;
}
.chartshadow {
	box-shadow: 0px 4px 24px 20px rgba(34, 41, 47, 0.1) !important;
}
</style>
<script type="text/javascript">
	function expense(_this, i) {
		var val = $(_this).val();
		if(val==5) {
			$('#expense'+i).removeAttr('disabled');
		} else {
			$('#expense'+i).val('');
			$('label#expense'+i+'-error').hide();
			$('#expense'+i).removeClass('error');
			$('#expense'+i).attr('disabled', 'disabled');
		}
	}
	$(function() {
		$(".flatpickr-range").flatpickr({
			mode: "range",
			maxDate: "today"
		});
		var addMoreCount = 0;
		$(document).find("#add_more").on('click', function() {
			addMoreCount++
			var i 	= $(this).attr('data-child');
			html 	= `<tr class="item_data${i}" id="item_data">
						<td class="p-1" style="white-space: nowrap;">
							<div class="mb-1">
								<select class="form-control expense_id" data-allow-clear="false" data-placeholder="Select Expense Type" name="item[${i}][expense_id]" id="expense_id${i}" onchange="return expense(this, ${i});" required="">
									<option value=""></option>
									<?php foreach($expenses as $k=>$v){ ?>
										<option value="<?php echo $v->expense_id; ?>"><?php echo $v->expense_name; ?></option>
									<?php } ?>
								</select>
							</div>
							<span class="text-danger custom" id="expense_id"></span>
						</td>
						<td class="text-center">
							<div class="mb-1">
								<input required type="text" name="item[${i}][expense]" id="expense${i}" lable="Expense" minlength="1" class="form-control newexpense" disabled></input>
								<span class="text-danger custom" id="expense_msg"></span>
							</div>
						</td>
						<td class="text-center">
							<div class="mb-1">
								<input type="number" required name="item[${i}][amount]" lable="Amount" minlength="1" class="form-control"></input>
								<span class="text-danger custom" id="item[${i}][amount]"></span>
							</div>
						</td>
						<td class="text-center">
							<div class="mb-1">
								<input type="file" required name="item[${i}][expense_docs][]" id="expense_docs_${i}" lable="Expense Doc" class="form-control expensedocs" accept="image/*, application/pdf, application/vnd.ms-excel" multiple></input>
								<span class="text-danger custom" id="item[${i}][expense_docs][]"></span>
							</div>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-sm text-danger text-nowrap px-1 delete_row" data-delete="${i}"><i class="fa fa-trash fa-lg" aria-hidden="true"></i></button>
						</td>
					</tr>`;
			$(".item-body").append(html);
			$('#expense_id'+i).select2({width:'element', dropdownCssClass : 'bigdrop', tags: true});
			i++;
			$(this).attr('data-child', i);
		});
		$("#add_more").click();
		$(document).find('.item-body').on('click', '.delete_row', function() {
			var length = $('.delete_row').length;
			if(length == 1) {
				MyApp.alert({ type: 'error', message: 'Atleast one expense required.' })
			} else {
				$(this).closest('tr').remove();
			}
		});
		$('.btn-close').on('click',function(){
			$('#addExpense').trigger("reset");
			$('#fp-range').removeClass('error');
			$('label.error').remove();
			$('#fp-range')[0]._flatpickr.clear();
			$(".item-body").html('');
			$("#add_more").click();
		});

		$("form#generateReferenceNo").submit(function(event){
			event.preventDefault();
			$.ajax({
				type: "POST",
				url: '{{route("company.vendor.sendReferenceNo")}}',
				data: $(this).serialize(),
				success: function (response) {
					if (response.code == <?php echo SUCCESS ?>) {
						MyApp.alert({ type: response.type, message: response.msg })
						$('#generateReferenceNo')[0].reset();
						$("#payment_terms").val('');
						$("#generateReferenceModal").modal('hide');
					} else {
						MyApp.alert({ type: response.type, message: response.msg })
					}
				},
				error: function (errorResponse) {
					var i =0
					$.each(errorResponse.responseJSON.msg, function( index, value ) {
						$("#"+index+"_msg").html(value);
						$("#"+index+"_msg").css("color","#ff0000");
						i++;
					});
				}
			});
		});

		$('#addExpense').validate({
			errorPlacement: function(error, element) {
				error.appendTo( element.parent("div").find("span") );
			}
		});

		$("form#addExpense").submit(function(event){	
			event.preventDefault();

			var valid = $('#addExpense').valid();
			if(!valid) {return false;} 

			var form = $('form#addExpense')[0]; // You need to use standard javascript object here
			var formData = new FormData(form);
			$.ajax({
				type: "POST",
				url: '{{route("company.save.expense")}}',
				headers: {'X-CSRF-TOKEN': "{{ csrf_token() }}"},
				data: formData,
				cache: false,
                contentType: false,
                processData: false,
                beforeSend: function () {
					spinner.show();
					$(this).css({ 'opacity': '0.3' });
				},
				complete: function () {
					spinner.hide();
					$(this).css({ 'opacity': 'unset' });
				},
				success: function (response) {
					if (response.code == <?php echo SUCCESS ?>) {
						MyApp.alert({ type: response.type, message: response.msg })
						$('#addExpense')[0].reset();
						$("#addExpenseModal").modal('hide');
					} else {
						MyApp.alert({ type: response.type, message: response.msg })
					}
				},
				error: function (errorResponse) {
					var result = $.parseJSON(errorResponse.responseText);
							
					MyApp.alert({ type: 'error', message: result.msg.expense_docs[0] })
				}
			});
		});
	});
	const CallDashboardCount = () => {
	   CallBranchChangeAPI();
	}
	const CallBranchChangeAPI = (branch_id=0) => {
		var data = 'branch_id='+branch_id;
		$.ajax({
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			type: "POST",
			url: '{{route("company.user.dashboard")}}',
			data: data,
			success: function (response) {
				$('.dashboard_layout').html(response);
			}
		});
	}
	$("#secondary_branch").change(function(event){
		var branch_id = $(this).val() ? $(this).val():0;
		CallBranchChangeAPI(branch_id);
	});
	CallDashboardCount();
	$("#generateReferenceModal").on("hidden.bs.modal", function(){
		$(".text-danger custom").html("");
	});

/*==============Invoice Chart===============*/

	var labels = '';
	var users  = '';

	const CallDashboardChart = () => {
	   CallSlotDateChangeAPI();
	}
	const CallSlotDateChangeAPI = (slot_id=0) => {
		var data = 'slot_id='+slot_id;
		$.ajax({
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			type: "POST",
			url: '{{route("company.user.chart")}}',
			async: false,
			data: data,
			success: function (response) {
				labels = response.labels;
				users  = response.data;
			}
		});
	}
	CallDashboardChart();
	const horizontalBarChartEl = document.querySelector('#barChart'),
    horizontalBarChartConfig = {
      chart: {
        height: 450,
        type: 'bar',
        parentHeightOffset: 0,
        stacked: false,
        toolbar: {
          show: false
        }
      },
      plotOptions: {
        bar: {
          horizontal: false,
          barHeight: '20%',
          columnWidth: "10%"
        }
      },
      grid: {
        xaxis: {
          lines: {
            show: true
          }
        },
        padding: {
          bottom: -12
        }
      },
      colors: '#5e50ee',
      dataLabels: {
        enabled: false
      },
      series: [
        {
          name: 'Amount Outstanding (INR)',
          data: users
        }
      ],
      xaxis: {
      	seriesName: 'Outstanding Days Range',
        categories: labels,
        axisBorder: {
          show: true
        },
        axisTicks: {
          show: true
        },
        labels: {
          style: {
            colors: '#5e50ee',
            fontSize: '15px'
          }
        },
        title: {
        	text: "Outstanding Days Range"
      	}
      },
      yaxis: {
      	seriesName: 'Amount Outstanding (INR)',
      	axisTicks: {
	        show: true
	    },
	    axisBorder: {
	        show: true,
	    },
        title: {
        	text: "Amount Outstanding (INR)"
      	}
      }
    };
  if (typeof horizontalBarChartEl !== undefined && horizontalBarChartEl !== null) {
    const horizontalBarChart = new ApexCharts(horizontalBarChartEl, horizontalBarChartConfig);
    horizontalBarChart.render();
  }

/*================Vendor Chart================*/

  var vendorLabels 		= '';
	var vendorData   		= '';
	var weightedDays 		= '';
	var arrayResult = [];
	const CallDashboardLineChart = () => {
	   CallDataChangeAPI();
	}
	const CallDataChangeAPI = (limit=10,branch_id=0) => {
		var data 				 		= 'limit='+limit+'&branch_id='+branch_id;
		$.ajax({
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			type: "POST",
			url: '{{route("company.user.linechart")}}',
			async: false,
			data: data,
			success: function (response) {
				vendorLabels = response.vendorLabels;
				vendorData   = response.vendorInvoiceData;
				weightedDays = response.weightedDays;

				arrayResult['vendorLabels'] = vendorLabels;
				arrayResult['vendorData']   = vendorData;
				arrayResult['weightedDays'] = weightedDays;
			}
		});
		return arrayResult;
	}

	CallDashboardLineChart();
	const lineChartConfig = {
	    chart: {
	      height: 450,
	      type: 'line',
	      parentHeightOffset: 0,
	      stacked: false,
	      zoom: {
	        enabled: false
	      },
	      toolbar: {
	        show: false
	      },
	      title: 'Invoice Amount Outstanding'
	    },
	    series: [
	      {
	      	name: 'Amount Outstanding (High to Low)',
	      	type: 'column',
	      	data: vendorData
	      },
	      {
	      	name: 'Weighted Average of Days Pending',
	      	type: 'line',
		    	data: weightedDays
		    }
	    ],
	    markers: {
	      strokeWidth: 7,
	      strokeOpacity: 1,
	      strokeColors: ['#FF8C00'],
	      colors: ['#5e50ee']
	    },
	    onItemHover: {
	        highlightDataSeries: false
	    },
	    dataLabels: {
	      enabled: false
	    },
	    stroke: {
	    	curve: 'straight'
	    },
	    colors: ['#5e50ee', '#FF8C00'],
	    grid: {
	      xaxis: {
	    	lines: {
	        	show: true
	      	}
	      },
	      padding: {
	      	top: -20
	      }
	    },
	    tooltip: {
	      custom: function ({ series, seriesIndex, dataPointIndex, w }) {
	      	if(series && seriesIndex==1) {
	      		return '<div class="px-3 py-2">' + '<span>' + series[seriesIndex][dataPointIndex] + ' Days</span>' + '</div>';
	      	} else {
	      		return '<div class="px-3 py-2">' + '<span>' + series[seriesIndex][dataPointIndex] + ' Million</span>' + '</div>';
	      	}
	      }
	    },
	    plotOptions: {
	    bar: {
	      columnWidth: "30%"
	    },
	    line: {
	        expandOnClick: false
	    }
	  },
	    xaxis: {
	      categories: vendorLabels,
	      axisBorder: {
	        show: false
	      },
	      axisTicks: {
	        show: false
	      },
	      labels: {
	        style: {
	          colors: '#5e50ee',
	          fontSize: '15px'
	        }
	      }
	    },
	    yaxis: [
	      {
	        seriesName: 'Amount Outstanding (High to Low)',
	        axisTicks: {
	        show: true
	      },
	      axisBorder: {
	        show: true,
	      },
	      title: {
	        text: "Amount Outstanding in Million (INR)"
	      }
	    },
	    {
	      opposite: true,
	      seriesName: 'Weighted Average of Days Pending',
	      axisTicks: {
	        show: true
	      },
	      axisBorder: {
	        show: true,
	      },
	      title: {
	        text: "Weightage Average of Outstanding Days"
	      }
	    }
	    ]
	  };

  const lineChart = new ApexCharts(document.querySelector('#lineBarChart'), lineChartConfig);
  lineChart.render();

	$('#vendor_category').change(function() {
		var limit 		   		= $(this).val();
		var branch_id   		= $('#branch_id').val();
		var result 			 		= CallDataChangeAPI(limit,branch_id);
		var vendorData 	 		= result.vendorData;
		var weightedDays 		= result.weightedDays;
		var vendorLabels 		= result.vendorLabels;
	  lineChart.updateOptions({
	  	series:[
			  {
		    	name: 'Amount Outstanding (High to Low)',
		    	type: 'column',
		    	data: vendorData
		    },
		    {
		    	name: 'Weighted Average of Days Pending',
		    	type: 'line',
		    	data: weightedDays
		    }
		  ],
		  xaxis: {
	      categories: vendorLabels
	    }
	 	});
	});
	$('#branch_id').change(function() {
		var branch_id 			= $(this).val();
		var limit 	  			= $('#vendor_category').val();
		var result 			 		= CallDataChangeAPI(limit,branch_id);
		var vendorData 	 		= result.vendorData;
		var weightedDays 		= result.weightedDays;
		var vendorLabels 		= result.vendorLabels;
	  lineChart.updateOptions({
	  	series:[
			  {
		    	name: 'Amount Outstanding (High to Low)',
		    	type: 'column',
		    	data: vendorData
		    },
		    {
		    	name: 'Weighted Average of Days Pending',
		    	type: 'line',
		    	data: weightedDays
		    }
		  ],
		  xaxis: {
	      categories: vendorLabels
	    }
	 	});
	});
</script>
@endpush