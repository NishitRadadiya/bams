@push('vendor-css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/pickers/flatpickr/flatpickr.min.css') }}">
@endpush

@push('page-css')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/pickers/form-flat-pickr.css') }}">
{{-- <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/pickers/form-pickadate.css') }}"> --}}
@endpush

@push('page-style-static')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/forms/pickers/form-flat-pickr.css') }}">
@endpush

@push('vendor-js')
<script src="{{ asset('assets/vendors/js/pickers/flatpickr/flatpickr.min.js') }}"></script>
@endpush

@push('page-js')
{{-- <script src="{{ asset('assets/js/scripts/forms/pickers/form-pickers.js') }}"></script> --}}
@endpush
