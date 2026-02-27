@section('vendor-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/extensions/jquery.contextMenu.min.css') }}">
@endsection



@push('vendor-js')
    <script src="{{ asset('assets/vendors/js/extensions/jquery.contextMenu.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/js/extensions/jquery.ui.position.min.js') }}"></script>
@endpush
