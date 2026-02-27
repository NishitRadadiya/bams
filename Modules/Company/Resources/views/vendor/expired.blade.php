<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
@include('company::layouts.panels.header')
<title>Vendor Register | BAMS</title>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/form-validation.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/forms/select/select2.min.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- BEGIN: Body-->

<body class="horizontal-layout horizontal-menu  navbar-floating footer-static  " data-open="hover" data-menu="horizontal-menu" data-col="">

<div class="app-content content p-1">
	<center><h1>{{$message}}</h1></center>
</div>

</body>
</html>