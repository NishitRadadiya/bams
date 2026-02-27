@auth(COMPANY_GUARD_WEB)
	<nav class="header-navbar navbar-expand-lg navbar navbar-fixed align-items-center navbar-shadow navbar-brand-center">
		<div class="navbar-container d-flex content">
			<div class="bookmark-wrapper d-flex align-items-center">
				<ul class="nav navbar-nav d-xl-none">
					<li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
				</ul>
			</div>
			<div class="navbar-header start-0 d-xl-block d-none">
				<ul class="nav navbar-nav">
					<li class="nav-item">
						<a class="navbar-brand" href="{{ route('company.dashboard') }}">
							<span class="brand-logo">
								<img src="{{ $logo }}" class="img img-responsive" style="max-width: 15%">
							</span>
						</a>
					</li>
				</ul>
			</div>
			<ul class="nav navbar-nav align-items-center ms-auto">
				<li class="nav-item m-r-5" data-toggle="tooltip" title="Download BAMS From Apple Store" data-placement="bottom">
					<a href="{{IOS_URL}}" target="_blank" class="nav-link dropdown-toggle text-primary fa-2x">
						<span class="">
							<i class="fab fa-app-store" aria-hidden="true"></i>
						</span>
					</a>
				</li>
				<li class="nav-item m-r-5" data-toggle="tooltip" title="Download BAMS From Google Play Store" data-placement="bottom">
					<a href="{{ANDROID_URL}}" target="_blank" class="nav-link dropdown-toggle text-primary fa-2x">
						<span class="">
							<i class="fab fa-google-play" aria-hidden="true"></i>
						</span>
					</a>
				</li>
				<li class="nav-item dropdown" data-toggle="tooltip" title="BAMS Help Manual"><a class="nav-link dropdown-toggle" id="dropdown-flag" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<span class="selected-language text-primary view-details text-sm font-weight-bold fa-2x"><i class="fa fa-question-circle" aria-hidden="true"></i></span></a>
					<div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-flag">
						<a class="dropdown-item font-weight-bold" target="_blank" href="<?php echo url('/')."/".VENDOR_TRAINING_DOC_NAME; ?>" data-language="en">
							<b>Vendor Registration Doc.</b>
						</a>
						<a class="dropdown-item font-weight-bold" href="<?php echo url('/')."/".VIDEO_LINK; ?>" target="_blank"  data-language="de" ><b>Vendor Registration Tutorial</b></a>
						<a class="dropdown-item font-weight-bold" href="<?php echo url('/')."/".VENDOR_TRINING_QUOTATION_DOC; ?>" target="_blank"  data-language="de" ><b>Submit Quotation Doc.</b></a>
						<a class="dropdown-item font-weight-bold" href="<?php echo url('/')."/".VENDOR_TRINING_PO_ACKNOWLADGEMENT_DOC; ?>" target="_blank"  data-language="de" ><b>PO Acknowledge Doc.</b></a>
						<a class="dropdown-item font-weight-bold" href="<?php echo url('/')."/".VENDOR_TRINING_INVOICE_UPLOAD_DOC; ?>" target="_blank"  data-language="de" ><b>Invoice Upload Doc.</b></a>
						<a class="dropdown-item font-weight-bold" href="<?php echo url('/')."/".TRANSPORTER_PO_TO_INVOICE; ?>" target="_blank"  data-language="de" ><b>Transporter PO To Invoice</b></a>
					</div>
				</li>
				<li class="nav-item dropdown dropdown-notification me-25" data-toggle="tooltip" title="BAMS Notifications">
					<a class="nav-link" href="#" data-bs-toggle="dropdown">
						<i class="ficon" data-feather="bell"></i>
						<span class="badge rounded-pill bg-danger badge-up" id="total_count" style="display: none;">0</span>
					</a>
					<ul class="dropdown-menu dropdown-menu-media dropdown-menu-end">
						<li class="dropdown-menu-header">
							<div class="dropdown-header d-flex">
								<h4 class="notification-title mb-0 me-auto">Notifications</h4>
							</div>
						</li>
						<li class="scrollable-container media-list">
							<a class="d-flex" href="#">
								<div class="list-item d-flex align-items-start">
									<div class="list-item-body flex-grow-1" id="page_data"></div>
								</div>
							</a>
						</li>
						<li class="dropdown-menu-footer"><a class="btn btn-primary w-100" href="{{ route('company.users.list-notification') }}">Read all notifications</a></li>
					</ul>
				</li>
				<li class="nav-item dropdown dropdown-user">
					<a class="nav-link dropdown-toggle dropdown-user-link"
						id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<div class="user-nav d-sm-flex d-none">
							<span class="user-name fw-bolder">{{ auth()->guard(COMPANY_GUARD_WEB)->user()->firstname.' '.auth()->guard(COMPANY_GUARD_WEB)->user()->lastname }}</span>
							<span class="user-status">{{ auth()->guard(COMPANY_GUARD_WEB)->user()->orange_hrms_code }}</span>
						</div>
						<span class="avatar">
							@php
								if (session()->has('PROFILE_PHOTO') && checkIfImage(session()->has('PROFILE_PHOTO'))) {
									$PROFILE_URL = session()->get('PROFILE_PHOTO');
								} else {
									$PROFILE_URL = asset('/assets/images/portrait/small/user.png');
								}
							@endphp
							<img class="round" src="{{$PROFILE_URL}}" alt="avatar" height="40" width="40">
							<span class="avatar-status-online"></span>
						</span>
					</a>

					<div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
						<a class="dropdown-item" href="{{ route('company.myprofile.view-profile') }}">
							<i class="me-50" data-feather="user"></i> My Profile
						</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="#"
							onclick="event.preventDefault();document.querySelector('#admin-logout-form').submit();">
							<i class="me-50" data-feather="power"></i> Logout
						</a>
						<form id="admin-logout-form" onsubmit="return confirm('Are You Sure Logout ?')"
							action="{{ route('company.logout') }}" method="POST" style="display: none;">
							@csrf
						</form>
					</div>
				</li>
			</ul>

		</div>
	</nav>
@endauth

@guest(COMPANY_GUARD_WEB)
	<nav class="header-navbar navbar-expand-lg navbar navbar-fixed align-items-center navbar-shadow navbar-brand-center">
		<div class="navbar-container d-flex content">
			<div class="bookmark-wrapper d-flex align-items-center">
				<ul class="nav navbar-nav d-xl-none">
					<li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
				</ul>
			</div>

			<div class="navbar-header ps-1 start-0 d-xl-block d-none">
				<ul class="nav navbar-nav">
					<li class="nav-item">
						<a class="navbar-brand" href="javascript:void(0)">
							<span class="brand-logo">
								<img src="{{asset(MAIN_LOGO) }}" class="img img-responsive style="max-width: 15%">
							</span>
						</a>
					</li>
				</ul>
			</div>
		</div>
	</nav>
@endguest@