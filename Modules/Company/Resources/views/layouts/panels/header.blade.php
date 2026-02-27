
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="NEPRA">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title>@yield('title') | BAMS </title>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">

	@yield('page-style')

	<link rel="icon" type="image/x-icon" href="{{ asset('images/BAMS.ico') }}">
	<!-- BEGIN: Vendor CSS-->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/vendors.min.css') }}">
	@stack('vendor-css')
	{{-- sweet alert  --}}
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/animate/animate.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/extensions/sweetalert2.min.css') }}">

	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/extensions/toastr.min.css') }}">
	<!-- END: Vendor CSS-->

	@stack('page-style-bottom')
	<!-- BEGIN: Theme CSS-->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap-extended.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/colors.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/components.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/themes/dark-layout.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/themes/bordered-layout.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/themes/semi-dark-layout.css') }}">

	<!-- BEGIN: Page CSS-->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/core/menu/menu-types/horizontal-menu.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/extensions/ext-component-toastr.css') }}">
	@stack('page-css')
	{{-- sweeet alert --}}
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/extensions/ext-component-sweet-alerts.css') }}">

	<!-- END: Page CSS-->

	<!-- BEGIN: Custom CSS-->
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/forms/wizard/bs-stepper.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-wizard.css') }}">

	<!-- END: Custom CSS-->

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD4_iLwWVQzAAjeMxccKcezee72_x33swY&libraries=places"></script>
	@yield('page-style-static')

	{{-- date picker --}}
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datepicker/vendors.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datepicker/pickadate.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datepicker/flatpickr.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/datepicker/form-flat-pickr.css') }}">

	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
	
	<style>
        :root {
            --primary-color: {!! $primaryColor !!};
        }
    </style>

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/theme.css') }}">
	
</head>
