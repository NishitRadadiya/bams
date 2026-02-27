@extends('company::layouts/layout')

@section('title', 'PO Register List')

@section('content')
    <section id="basic-datatable">
        <div class="row">
            <form action="" id="search_form" method="post">
                @csrf
                <input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">

                <div class="card card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <x-input lable="{{ __('company::locale.po_number') }}" name="po_number" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-3">
                            <x-input lable="{{ __('company::locale.vendor_code') }}" name="vendor_code" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-3">
                            <x-input lable="{{ __('company::locale.vendor_name') }}" name="name" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-3">
                            <x-select lable="{{ __('company::locale.is_approve') }}" name="is_approval" :required="false">
                                <option value="">select option</option>
                                <option value="0">Panding</option>
                                <option value="1">Approve</option>
                                <option value="2">Reject</option>
                            </x-select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 pb-1 text-center">
                            <button type="button" class="btn btn-sm btn-search btn-primary">
                                <i class="fa fa-search"></i>
                                <span>Search</span>
                            </button>
                            <button type="reset" class="btn btn-sm btn-reset btn-primary">
                                <i class="fa fa-refresh"></i>
                                <span>Reset</span>
                            </button>
                            @CompanyRole(2005)
                            <a href="{{ route('company.po.create') }}"
                                class="btn btn-sm btn-outline-primary float-end waves-effect"><i class="fa fa-plus"></i>
                                Add new
                                PO</a>
                            @endCompanyRole
                        </div>
                    </div>
                </div>
            </form>
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('company::locale.po_register_list') }}</h4>
                    </div>
                    <div class="card-body overflow-auto">
                        <table class="datatables-basic datatable table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>PO NO.</th>
                                    <th>GROSS AMOUNT.</th>
                                    <th>GST AMOUNT</th>
                                    <th>DISCOUNT AMOUNT</th>
                                    <th>NET AMOUNT</th>
                                    <th>VENDOR CODE</th>
                                    <th>VENDOR NAME</th>
                                    <th>CREATED BY</th>
                                    <th>APPROVE BY</th>
                                    <th>IS APPROVE</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.contextmenu')

@include('admin::layouts.panels.formvalidation')

@push('page-js')
    <script type="text/javascript">
        $(function() {
            var table = $('.datatable').DataTable({
                processing: true,
                serverSide: true,
                "searching": false,
                "lengthMenu": [10, 25, 50, "All"],
                ajax: {
                    url: "{{ route('company.po.list') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    type: "POST",
                    data: function(d) {
                        d.web = 1,
                            d.po_number = $('input[name=po_number]').val(),
                            d.vendor_code = $('input[name=vendor_code]').val(),
                            d.vendor_name = $('input[name=vendor_name]').val(),
                            d.is_approval = $('select[name=is_approval] option:selected').val()
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'po_number',
                        data: 'po_number',
                    },
                    {
                        data: 'gross_amount',
                        data: 'gross_amount',
                    },
                    {
                        data: 'gst_amount',
                        data: 'gst_amount',
                    },
                    {
                        data: 'discount_amount',
                        data: 'discount_amount',
                    },
                    {
                        data: 'net_amount',
                        data: 'net_amount',
                    },
                    {
                        data: 'vendor_code',
                        data: 'vendor_code',
                    },
                    {
                        data: 'name',
                        data: 'name',
                    },
                    {
                        data: 'created_by_name',
                        data: 'created_by_name',
                    },
                    {
                        data: 'approved_by',
                        data: 'approved_by',
                    },
                    {
                        data: 'is_approve',
                        data: 'is_approve',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            $('#city').select2({
                ajax: {
                    url: "{{ route('admin.city.byname') }}",
                    dataType: 'json',
                    type: "POST",
                    data: function(params) {
                        var query = {
                            city: params.term
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(city) {
                                return {
                                    text: city.city,
                                    id: city.city_id
                                }
                            })
                        }
                    },
                    cache: true
                },
                minimumInputLength: 1,
                allowClear: true,
            });

            $('#state').select2({
                ajax: {
                    url: "{{ route('admin.state.byname') }}",
                    dataType: 'json',
                    type: "POST",
                    data: function(params) {
                        var query = {
                            state: params.term
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(state) {
                                return {
                                    text: state.state_name,
                                    id: state.state_id
                                }
                            })
                        }
                    },
                    cache: true
                },
                minimumInputLength: 1,
                allowClear: true,
            });

            $(document).on('click', '.btn-search', function() {
                table.draw()
            });
            $(document).on('click', '.btn-reset', function() {
                $('select').select2().change();
            });

            MyApp.Delete({
                url: '{{ route('company.branch-destroy') }} '
            }, function(response) {
                table.ajax.reload();
            });
        });
    </script>
@endpush
