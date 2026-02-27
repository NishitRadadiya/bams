<div class="Counter">	
	<div class="row">
		@CompanyRole(2006,2010)
		<div class="col-xl-6">
			<div class="card">
				<div class="card-header mb-1">
					<h4 class="card-title">Action By Me</h4>
				</div>
				<div class="card-body">
					<div class="row text-center">
						@CompanyRole(2010)
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.po.invoice-list',['status' => encode(0),'location' => encode($branch_id),'action_by_me' => encode(USER_ACTION_BY_ME_YES),'msmeActive' => encode(1)])}}">
								<div class="card counter" data-toggle="tooltip" title="Invoice of MSME Vendor">
									<img src="{{asset('assets/images/icons/msme.png')}}" style="width: 2.8em; margin: auto;">
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$msme_invoice_count}}</h2>
								</div>
							</a>
						</div>
						@endCompanyRole
						@CompanyRole(2010)
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.po.invoice-list',['status' => encode(0),'location' => encode($branch_id),'action_by_me' => encode(USER_ACTION_BY_ME_YES)])}}">
								<div class="card counter" data-toggle="tooltip" title="Invoice">
									<i class="fa fa-file-invoice fa-beat fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$action_by_invoice_count}}</h2>
								</div>
							</a>
						</div>
						@endCompanyRole
						@CompanyRole(2006)
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.po.list',['status' => encode(0),'location' => encode($branch_id),'action_by_me' => encode(USER_ACTION_BY_ME_YES)])}}">
								<div class="card counter" data-toggle="tooltip" title="Purchase Order">
									<i class="fa fas fa-solid fa-receipt fa-beat fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$action_by_po_count}}</h2>
									
								</div>
							</a>
						</div>
						@endCompanyRole
					</div>
				</div>
			</div>
		</div>
		@endCompanyRole
		@CompanyRole(2027)
		@if($isInvoiceAccountingRight == 1)
		<div class="col-xl-6">
			<div class="card">
				<div class="card-header mb-1">
					<h4 class="card-title">Action for Accounting</h4>
				</div>
				<div class="card-body">
					<div class="row text-center">
						<div class="col-xl-3 col-sm-6 col-6 mb-2 mb-sm-0">
							<a href="{{route('company.po.accounting-list',['payment_due' => encode(1),'location' => encode($branch_id)])}}">
								<div class="card counter" data-toggle="tooltip" title="Today's Payment Due">
									<i class="fa fa fa-inr fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">
										{{ GetCurrecyFormatter($today_payment_date_count) }}
									</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6 col-6 mb-2 mb-sm-0">
							<a href="{{route('company.po.accounting-list',['payment_due' => encode(2),'location' => encode($branch_id)])}}">
									<div class="card counter" data-toggle="tooltip" title="Payment Overdue">
										<i class="fa fa fa-inr fa-2x"></i>
										<h2 class="timer count-title count-number fw-bolder mb-0 text-danger" data-to="100" data-speed="1500">
											{{ GetCurrecyFormatter($payment_OverDue_count) }}
										</h2>
									</div>
								</a>
							</div>
							<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
								<a href="{{route('company.po.accounting-list',['payment_due' => encode(0),'location' => encode($branch_id),'msmeActive' => encode(1)])}}">
									<div class="card counter" data-toggle="tooltip" title="Accounting Pending of MSME Vendor">
										<img src="{{asset('assets/images/icons/msme.png')}}" style="width: 2.8em; margin: auto;">
										<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$pending_msme_accounting_count}}</h2>
									</div>
								</a>
							</div>
							<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
								<a href="{{route('company.po.accounting-list',['payment_due' => encode(0),'location' => encode($branch_id)])}}">
									<div class="card counter" data-toggle="tooltip" title="Accounting Pending">
										<i class="fa fa-book fa-2x"></i>
										<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$pending_accounting_count}}</h2>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		@endif
		@endCompanyRole
	</div>
	<div class="row">
		@CompanyRole(8001)
		<div class="col-xl-6">
			<div class="card">
				<div class="card-header mb-1">
					<h4 class="card-title">Requisition</h4>
				</div>
				<div class="card-body">
					<div class="row text-center">
						<div class="col-xl-3 col-sm-6 col-6 mb-2 mb-sm-0">
							<a href="{{route('company.users.requsition.list',['status' => encode(0),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Pending">
									<i class="fa fa-clock-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$requisition_pending_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6 col-6 mb-2 mb-sm-0">
							<a href="{{route('company.users.requsition.list',['status' => encode(1),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Approved">
									<i class="fa fa-handshake-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$requisition_approve_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6 col-6 mb-2 mb-sm-0">
							<a href="{{route('company.users.requsition.list',['status' => encode(2),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Rejected">
									<i class="fa fa-ban fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$requisition_reject_count}}</h2>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endCompanyRole
		@CompanyRole(9001)
		<div class="col-xl-6">
			<div class="card">
				<div class="card-header mb-1">
					<h4 class="card-title">Quotation</h4>
				</div>
				<div class="card-body">
					<div class="row text-center">
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.users.quotation.index')}}">
								<div class="card counter"data-toggle="tooltip" title="Total Quotation">
									<i class="fa fa-users fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$quotation_count}}</h2>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endCompanyRole
	</div>
	<div class="row">
		@CompanyRole(2006)
		<div class="col-xl-6">
			<div class="card">
				<div class="card-header mb-1">
					<h4 class="card-title">Purchase Order </h4>
				</div>
				<div class="card-body">
					<div class="row text-center">
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(0),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Pending">
									<i class="fa fa-clock-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$po_pending_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(4),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Checked">
									<i class="fa fa-hand-peace-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$po_checked_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(5),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Verified">
									<i class="fa fa-solid fa-check-circle fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$po_verified_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(1),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Approved">
									<i class="fa fa-handshake-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$po_approve_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(2),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Rejected">
									<i class="fa fa-ban fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$po_reject_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(3),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Closed">
									<i class="fas fa-calendar-check fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$po_closed_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(6),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Expired">
									<i class="fa fa-calendar-times-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$po_expired_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(7),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Extended">
									<i class="fas fa-external-link-square-alt fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$po_extended_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-3 col-6">
							<a href="{{route('company.po.list',['status' => encode(8),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Completed">
									<i class="fa fa-flag-checkered fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$po_completed_count}}</h2>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endCompanyRole
		@CompanyRole(2010)
		<div class="col-xl-6">
			<div class="card">
				<div class="card-header mb-1">
					<h4 class="card-title">Invoice</h4>
				</div>
				<div class="card-body">
					<div class="row text-center">
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.po.invoice-list',['status' => encode(0),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Pending">
									<i class="fa fa-clock-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="1700" data-speed="1500">{{$invoice_pending_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.po.invoice-list',['status' => encode(1),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Approved">
									<i class="fa fa-handshake-o fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="100" data-speed="1500">{{$invoice_approve_count}}</h2>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6 col-12 mb-2 mb-sm-0">
							<a href="{{route('company.po.invoice-list',['status' => encode(2),'location' => encode($branch_id)])}}">
								<div class="card counter"data-toggle="tooltip" title="Rejected">
									<i class="fa fa-ban fa-2x"></i>
									<h2 class="timer count-title count-number fw-bolder mb-0" data-to="11900" data-speed="1500">{{$invoice_reject_count}}</h2>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endCompanyRole
	</div>
</div>
<script type="text/javascript">
	$('.count-number').each(function () {
		$(this).prop('Counter',0).animate({Counter: $(this).text()}, {duration: 1000,easing: 'swing',step: function (now) { $(this).text(Math.ceil(now).toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,")); } });
	});
</script>