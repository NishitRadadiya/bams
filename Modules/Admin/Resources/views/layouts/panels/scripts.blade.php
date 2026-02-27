<!-- BEGIN: Vendor JS-->
<script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
@stack('vendor-js')
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
{{-- @stack('page-js') --}}
<script src="{{ asset('assets/vendors/js/extensions/toastr.min.js') }}"></script>
{{-- sweet alert js --}}
<script src="{{ asset('assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{ asset('assets/js/core/app-menu.js') }}"></script>
<script src="{{ asset('assets/js/core/app.js') }}"></script>
<!-- END: Theme JS-->

<script src="{{ asset('assets/js/MyApp.js') }}"></script>

@stack('page-js')
<script>
    $(window).on('load', function() {
        if (feather) {
            feather.replace({
                width: 14,
                height: 14
            });
        }
    })
</script>
