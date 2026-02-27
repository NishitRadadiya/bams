@auth(COMPANY_GUARD_WEB)
<div class="horizontal-menu-wrapper">
	<div class="header-navbar navbar-expand-sm navbar navbar-horizontal navbar-shadow menu-border" role="navigation"
		data-menu="menu-wrapper" data-menu-type="floating-nav">
		<div class="navbar-header">
			<ul class="nav navbar-nav flex-row">
				<li class="nav-item me-auto">
					<a class="navbar-brand" href="{{ url('/') }}">
						<span class="brand-logo">
						</span>
						<h2 class="brand-text mb-0">{{ config('app.name', 'BAMS') }}</h2>
					</a>
				</li>
				<li class="nav-item nav-toggle">
					<a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse">
						<i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i>
					</a>
				</li>
			</ul>
		</div>
		<div class="shadow-bottom"></div>
		<!-- Horizontal menu content-->
		<div class="navbar-container main-menu-content" data-menu="menu-container">
			<ul class="nav navbar-nav" id="main-menu-navigation" data-menu="menu-navigation">
				<li class="nav-item">
					<a href="{{ route('company.dashboard') }}" class="nav-link d-flex align-items-center"
						target="_self">
						<span>{{ __('company::locale.dashboard') }}</span>
					</a>
				</li>
				@php
					$menus = Session()->get('MENU');
					$custom_classes = '';
					if (isset($menu['class'])) {
						$custom_classes = $menu['class'];
					}
				@endphp
				@isset($menus)
					@foreach ($menus as $menu)
						<li class="@if (isset($menu['children'])){{ 'dropdown' }} @endif nav-item" @if (isset($menu['children'])){{ 'data-menu=dropdown' }}@endif>
								<a class=" @if (isset($menu['children'])){{ 'dropdown-toggle' }}@endif nav-link d-flex align-items-center" href="#" @if (isset($menu['children'])){{ 'data-bs-toggle=dropdown' }}@endif ><span data-i18n="{{ __('company::locale.' . $menu['title']) }}">{{ __('company::locale.' . $menu['title']) }}</span></a>
								@if (isset($menu['children']))
									@include('company::layouts.panels.submenu', ['menu' =>$menu['children']])
								@endif
								
						</li>
					@endforeach
				@endisset
			 </ul>
		</div>

	</div>
	<div class="navbar-container main-menu-content" data-menu="menu-container">

	</div>
		{{--<div class="navbar-container main-menu-content" data-menu="menu-container">
			<ul class="nav navbar-nav" id="main-menu-navigation" data-menu="menu-navigation">

				<li class="nav-item">
					<a href="{{ route('company.dashboard') }}" class="nav-link d-flex align-items-center"
						target="_self">
						<i data-feather="home"></i>
						<span>{{ __('company::locale.dashboard') }}</span>
					</a>
				</li>
				@php
					$menus = Session()->get('MENU');
					$custom_classes = '';
					if (isset($menu['class'])) {
						$custom_classes = $menu['class'];
					}
				@endphp
				@isset($menus)
					@foreach ($menus as $menu)
						<li class="@if (isset($menu['children'])){{ 'dropdown' }}@endif nav-item" @if (isset($menu['children'])){{ 'data-menu=dropdown' }}@endif>
							<a href="{{ (isset($menu['route']) && $menu['route']!='javascript:void(0);') ? url($menu['route']) : '#' }}" class=" @if (isset($menu['children'])){{ 'dropdown-toggle' }}@endif nav-link d-flex align-items-center" @if (isset($menu['children'])){{ 'data-bs-toggle=dropdown' }}@endif aria-expanded="true"> <i data-feather="{{ $menu['icon'] }}"></i> <span>{{ __('company::locale.' . $menu['title']) }}</span> </a>
							@if (isset($menu['children']))
								@include('company::layouts.panels.submenu', ['menu' =>$menu['children']])
							@endif
						</li>
					@endforeach
				@endisset
			</ul>
		</div>--}}
</div>
@endauth
