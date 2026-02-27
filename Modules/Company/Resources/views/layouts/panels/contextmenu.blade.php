@section('page-style')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/extensions/jquery.contextMenu.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/extensions/ext-component-toastr.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/plugins/extensions/ext-component-context-menu.css') }}">
@endsection


@push('page-js')
<script src="{{ asset('assets/vendors/js/ui/jquery.sticky.js') }}"></script>
<script src="{{ asset('assets/vendors/js/extensions/jquery.contextMenu.min.js') }}"></script>
<script src="{{ asset('assets/vendors/js/extensions/jquery.ui.position.min.js') }}"></script>

<script src="{{ asset('assets/js/scripts/extensions/ext-component-context-menu.js') }}"></script>
@endpush
