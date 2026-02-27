@extends('vendor::layouts/layout')

@section('title', 'Item List')

@section('content')
    <section id="basic-datatable">
        <div class="row">
            <form action="" id="search_form" method="post">
                @csrf
                <div class="card card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <x-input lable="{{ __('company::item.item') }}" name="item" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-3">
                            <x-input lable="{{ __('company::item.hsn_code') }}" name="hsn_code" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-3">
                            <x-select lable="{{ __('company::item.is_approve') }}" name="is_approval" :required="false">
                                <option value="">select option</option>
                                <option value="0">Panding</option>
                                <option value="1">Approve</option>
                                <option value="2">Reject</option>
                            </x-select>
                        </div>
                        <div class="col-md-3">
                            <x-select lable="{{ __('admin::company.status') }}" name="status" :required="false">
                                <option value="">select option</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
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
                            @CompanyRole(6001)
                            <button type="button" class="btn btn-sm btn-outline-primary float-end waves-effect btn-add-new-item">
                                <i class="fa fa-plus"></i> Add new Item
                            </button>
                            @endCompanyRole
                        </div>
                    </div>
                </div>
            </form>
            <div class="col-12">
                <div class="card">
                    <div class="card-header">{{ __('admin::locale.Item List') }}</div>
                    <div class="card-body overflow-auto">
                        <table class="datatables-basic datatable table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>ITEM TITLE</th>
                                    <th>HSN CODE</th>
                                    <th>SGST(%)</th>
                                    <th>CGST(%)</th>
                                    <th>IGST(%)</th>
                                    <th>CREATED BY</th>
                                    <th>APPROVE/REJECT BY</th>
                                    <th>IS APPROVE</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade text-start" id="item-modal" tabindex="-1" aria-labelledby="" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ __('company::item.add_new_item') }}</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('vendor.item.store') }}" id="form-item-store" method="post" class="form-validation" autocomplete="off">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <x-input lable="{{ __('company::item.item') }}" name="title">
                                </x-input>
                            </div>
                            <div class="col-md-12">
                                <x-input lable="{{ __('company::item.hsn_code') }}" minlength="6" maxlength="8" name="hsn_code">
                                </x-input>
                            </div>
                            <div class="col-md-12">
                                <x-input lable="{{ __('company::item.sgst') }}" minlength="1" maxlength="4" min="0" name="sgst">
                                </x-input>
                            </div>
                            <div class="col-md-12">
                                <x-input lable="{{ __('company::item.cgst') }}" minlength="1" maxlength="4" min="0" name="cgst">
                                </x-input>
                            </div>
                            <div class="col-md-12">
                                <x-input lable="{{ __('company::item.igst') }}" minlength="1" maxlength="4" min="0" name="igst">
                                </x-input>
                            </div>
                            <div class="col-md-12">
                                <x-button></x-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection

@include('admin::layouts.panels.datatable')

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
                    url: "{{ route('vendor.item.list') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: function(d) {
                        d.title = $('input[name=item]').val(),
                            d.hsn_code = $('input[name=hsn_code]').val(),
                            d.is_approval = $('select[name=is_approval] option:selected').val(),
                            d.status = $('select[name=status] option:selected').val()
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'hsn_code',
                        name: 'hsn_code'
                    },
                    {
                        data: 'sgst',
                        name: 'sgst'
                    },
                    {
                        data: 'cgst',
                        name: 'cgst'
                    },
                    {
                        data: 'igst',
                        name: 'igst'
                    },
                    {
                        data: 'created_by_name',
                        name: 'created_by_name'
                    },
                    {
                        data: 'approve_rejected_by_name',
                        name: 'approve_rejected_by_name'
                    },
                    {
                        data: 'is_approve_span',
                        name: 'is_approve_span'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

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
                url: "{{ route('vendor.change.status') }}"
            }, function(response) {
                table.ajax.reload();
            });

            MyApp.Submit({
                form: "#form-item-store"
            },function(){
                $("#item-modal").modal('hide');
                table.draw();
            });

            $(document).on('click','.btn-edit',function(){
                MyApp.Ajax({
                    url: "{{ route('vendor.item.list') }}",
                    arg:{
                        id:$(this).attr('data-value')
                    },
                    method:'POST'
                },function(response){
                    const data=response.data[0];
                    $("#item-modal").modal('show');
                    var form = $('#form-item-store');
                    form.find("input[name=id]").remove();
                    form.append(`<input type="hidden" name="id" value="${data.id}">`)
                    $(form).find('#title').val(data.title);
                    $(form).find('#hsn_code').val(data.hsn_code);
                    $(form).find('#sgst').val(data.sgst);
                    $(form).find('#cgst').val(data.cgst);
                    $(form).find('#igst').val(data.igst);
                });
            });

           $(document).on('click','.btn-add-new-item',function(){
                $("#item-modal").modal('show');
           });

        });
    </script>
@endpush
