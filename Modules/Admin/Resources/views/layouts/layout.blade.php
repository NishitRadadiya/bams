<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

@include('admin::layouts.panels.header')
<!-- BEGIN: Body-->

<body class="horizontal-layout horizontal-menu  navbar-floating footer-static  " data-open="hover"
    data-menu="horizontal-menu" data-col="">
    <!-- BEGIN: Header-->
    @include('admin::layouts.panels.navbar')
    <!-- END: Header-->

    <!-- BEGIN: Main Menu-->
    @include('admin::layouts.panels.menubar')
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div class="app-content content ">
        @yield('breadcrumbs')
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-fluid-xxl p-0">
            <div class="content-body">
                <div class="row">
                    <div class="col-md-12">
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <div class="alert-body">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @endif
                        @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <div class="alert-body">
                                {{ session()->get('message') }}
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                        @endif
                    </div>
                </div>
                @yield('content')
            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    @include('admin::layouts.panels.footer')
    <!-- END: Footer-->
    <div id="loader">
        <img src="{{ asset('assets/images/loader/loader.gif') }}">
    </div>
    @include('admin::layouts.panels.scripts')
</body>
<!-- END: Body-->

</html>