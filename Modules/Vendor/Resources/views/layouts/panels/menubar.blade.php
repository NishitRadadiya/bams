@auth(VENDOR_GUARD_WEB)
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
                    <a href="{{ route('vendor.dashboard') }}" class="nav-link d-flex align-items-center"
                        target="_self">
                       <!--  <i data-feather="home"></i> -->
                        <span>{{ __('vendor::locale.dashboard') }}</span>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="{{ route('vendor.po.grn.list') }}" class="nav-link d-flex align-items-center"
                        target="_self">
                        <span>GRN</span>
                    </a>
                </li> -->
                @php
                    $menus = Session()->get('MENU');
					// @dd($menus)
                @endphp
                @isset($menus)
                    @foreach ($menus as $menu)
                        <li class="nav-item @if (isset($menu['children'])){{ 'dropdown' }}@endif" @if (isset($menu['children'])){{ 'data-menu=dropdown' }}@endif>
                        <a class="
                            @if (isset($menu['children'])){{ 'dropdown-toggle' }}@endif nav-link d-flex align-items-center"
                            href="{{ isset($menu['route']) ? url($menu['route']) : 'javascript:void(0);' }}"
                            @if (isset($menu['children'])){{ 'data-bs-toggle=dropdown' }}@endif aria-expanded="true">
                          <!--   <i data-feather="{{ $menu['icon'] }}"></i> -->
                            <span>{{ __('company::locale.' . $menu['title']) }}</span>
                            </a>
                            @if (isset($menu['children']))
                                @include('vendor::layouts.panels.submenu', ['menu' =>$menu['children']])
                            @endif
                        </li>
                    @endforeach
                @endisset
            </ul>
        </div>
    </div>
</div>
@endauth
