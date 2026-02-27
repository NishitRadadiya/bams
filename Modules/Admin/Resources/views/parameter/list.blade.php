@extends('admin::layouts/layout')

@section('title', 'Parameter')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="" id="search_form" method="post">
                        @csrf
                        <input type="hidden" name="company_id"
                            value="{{ Auth::guard(ADMIN_GUARD_WEB)->user()->company_id }}">

                        <div class="card card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <x-select lable="{{ __('admin::locale.parameter_type') }}" name="parameter_type"
                                        :required="false">
                                        <option value="">-- select --</option>
                                        @foreach ($pera_parent_list as $list)
                                            <option value="{{ $list->para_id }}">{{ $list->para_value }}</option>
                                        @endforeach
                                    </x-select>
                                </div>
                                <div class="col-md-3">
                                    <x-input lable="{{ __('admin::locale.parameter_value') }}" name="value"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-3">
                                    <x-input lable="{{ __('admin::locale.parameter_desc') }}" name="parameter_desc"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-3">
                                    <x-input type="date" lable="{{ __('admin::locale.start_date') }}" name="start_date"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-3">
                                    <x-input type="date" lable="{{ __('admin::locale.end_date') }}" name="end_date"
                                        :required="false">
                                    </x-input>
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

                                   <span class="float-end">
                                    <button type="button"
                                    class="btn btn-sm btn-outline-primary btn-addnewparameter waves-effect"><i
                                        class="fa fa-plus"></i> Add new
                                    Parameter</button>
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary btn-addnewparentparameter ps-1 waves-effect"><i
                                        class="fa fa-plus"></i> Add new Perent
                                    Parameter</button>
                                   </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <section id="basic-datatable">
        <div class="row">

            <div class="col-12">
                <div class="card">
                    <div class="card-body overflow-auto">
                        <table class="datatables-basic datatable table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Para ID</th>
                                    <th>TYPE</th>
                                    <th>Value</th>
                                    <th>Description</th>
                                    <th>Tech Description</th>
                                    <th>Create By/Date</th>
                                    <th>Updated By/Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- add new address modal -->
    <div class="modal fade" id="addNewParameterModal" tabindex="-1" aria-labelledby="addNewAddressTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-4 mx-50">
                    <p class="address-subtitle text-center mb-2 pb-75">Add Parameter</p>

                    <form action="{{ route('admin.parameter.store') }}" id="add-parameterForm" method="POST"
                        autocomplete="off" class="row gy-1 gx-2 form-validation">
                        @csrf
                        <div class="col-12 div_para_parent_id">
                            <x-select lable="{{ __('admin::locale.parameter_type') }}" name="para_parent_id" :required="false">
                                @foreach ($pera_parent_list as $list)
                                    <option value="{{ $list->para_id }}">{{ $list->para_value }}</option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="col-6">
                            <x-input name="para_value" lable="{{ __('admin::locale.parameter_value') }}"></x-input>
                        </div>
                        <div class="col-6">
                            <x-input name="para_sort_order" type="number" min="0"
                                lable="{{ __('admin::locale.parameter_short_order') }}"></x-input>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('admin::locale.parameter_desc') }}</label>
                            <textarea name="para_desc" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">{{ __('admin::locale.parameter_tech_desc') }}</label>
                            <textarea name="para_tech_desc" class="form-control" required></textarea>
                        </div>
                        <div class="col-12">
                            <x-select name="status" lable="{{ __('admin::locale.parameter_status') }}">
                                <option value="A">Active</option>
                                <option value="D">Deactive</option>
                            </x-select>
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-1 mt-2">Save Changes</button>
                            <button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal"
                                aria-label="Close">
                                Cancle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- / add new address modal -->
    <!-- add new edit modal -->
    <div class="modal fade" id="editParameterModal" tabindex="-1" aria-labelledby="editParameterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-transparent">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-5 px-sm-4 mx-50">
                    <p class="address-subtitle text-center mb-2 pb-75">update Parameter</p>

                    <form id="edit-form" action="{{ route('admin.parameter.update') }}" method="POST" autocomplete="off"
                        class="row gy-1 gx-2 form-validation">
                        @csrf
                        <input type="hidden" name="para_id">
                        <div class="col-12 div_para_parent_id">
                            <x-select lable="{{ __('admin::locale.parameter_type') }}" name="para_parent_id" :required="false">
                            </x-select>
                        </div>
                        <div class="col-6">
                            <x-input name="para_value" lable="{{ __('admin::locale.parameter_value') }}"></x-input>
                        </div>
                        <div class="col-6">
                            <x-input name="para_sort_order" type="number" min="0"
                                lable="{{ __('admin::locale.parameter_short_order') }}"></x-input>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('admin::locale.parameter_desc') }}</label>
                            <textarea name="para_desc" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">{{ __('admin::locale.parameter_tech_desc') }}</label>
                            <textarea name="para_tech_desc" class="form-control" required></textarea>
                        </div>
                        <div class="col-12">
                            <x-select name="status" lable="{{ __('admin::locale.parameter_status') }}">
                                <option value="A">Active</option>
                                <option value="D">Deactive</option>
                            </x-select>
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-1 mt-2">Save Changes</button>
                            <button type="reset" class="btn btn-outline-secondary mt-2" data-bs-dismiss="modal"
                                aria-label="Close">
                                Cancle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- / add new address modal -->
@endsection

@include('admin::layouts.panels.datatable')
@include('admin::layouts.panels.formvalidation')
@push('page-js')
    <script>
        $(function() {
            var table = $('.datatable').DataTable({
                processing: true,
                serverSide: true,
                "searching": false,
				"lengthMenu": [10, 25, 50, "All"],
                ajax: {
                    url: "{{ route('admin.parameter.list') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: function(d) {
                            d.para_parent_id = $('select[name=parameter_type] option:selected').val(),
                            d.para_value = $('input[name=value]').val(),
                            d.para_desc = $('input[name=parameter_desc]').val(),
                            d.start_date = $('input[name=start_date]').val(),
                            d.end_date = $('input[name=end_date]').val(),
                            d.status = $('select[name=status] option:selected').val()
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'para_id',
                        name: 'para_id'
                    },
                    {
                        data: 'para_parent_name',
                        name: 'para_parent_name'
                    },
                    {
                        data: 'para_value',
                        name: 'para_value'
                    },
                    {
                        data: 'para_desc',
                        name: 'para_desc'
                    },
                    {
                        data: 'para_tech_desc',
                        name: 'para_tech_desc'
                    },
                    {
                        data: 'create_by_wit_date',
                        name: 'create_by_wit_date'
                    },
                    {
                        data: 'update_by_with_date',
                        name: 'update_by_with_date'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all"
                }]
            });

            $(document).on('click', '.btn-search', function() {
				table.draw()
			});
			$(document).on('click', '.btn-reset', function() {
				$('select').select2().change();
			});


            $(document).on('click', '.btn-addnewparameter', function() {
                validator = $("form#add-parameterForm").validate();
                validator.resetForm();
                $("input ,select ,textarea").removeClass("error");
                $('#addNewParameterModal .div_para_parent_id').hide();
                $('#para_parent_id').select2('destroy');
                $("#addNewParameterModal").modal('show');
            });
            $(document).on('click', '.btn-addnewparentparameter', function() {
                validator = $("form#add-parameterForm").validate();
                validator.resetForm();
                $("input ,select ,textarea").removeClass("error");
                $('#addNewParameterModal .div_para_parent_id').show();
                $('#para_parent_id').select2({
                    dropdownParent: $('#addNewParameterModal')
                });
                $('#addNewParameterModal .div_para_parent_id').find('select').attr('required', 'required');
                $("#addNewParameterModal").modal('show');
            });


            $(document).on('click', '.btn-edit', function(e) {
                MyApp.Ajax({
                    url: "{{route('admin.parameter.list')}}",
                    arg:{
                        id:$(this).val()
                    },
                    method:"POST"
                }, function(data) {
                    let response=data.data[0];
                    $('.div_para_parent_id').hide();
                    if (response.para_parent_id > 0) {
                        $('.div_para_parent_id').show();
                        let para_parent_id = response.para_parent_id
                        MyApp.Ajax({
                            url: "{{route('admin.parameter.getParentParaType')}}",
                            arg:{
                                id: response.para_parent_id
                            },
                            method:"POST"
                        }, function(res) {
                            MyApp.SelectSkaleton({
                                data: res,
                                Target: '#edit-form select[name="para_parent_id"]'
                            });
                            $('#edit-form select[name="para_parent_id"]').select2({
                                dropdownParent: $('#editParameterModal')
                            });
                        });
                    }

                    $('#edit-form input[name="para_id"]').val(response.para_id);
                    $('#edit-form select[name="para_parent_id"] option[value="' + response
                        .para_parent_id + '"]').prop('selected', true).change();
                    $('#edit-form input[name="para_value"]').val(response.para_value);
                    $('#edit-form input[name="para_sort_order"]').val(response.para_sort_order);
                    $('#edit-form textarea[name="para_desc"]').val(response.para_desc);
                    $('#edit-form textarea[name="para_tech_desc"]').val(response.para_tech_desc);
                    $('#edit-form select[name="status"] option[value="' + response.status + '"]')
                        .prop('selected', true).change();
                });
                $("#editParameterModal").modal('show');
            });


            MyApp.Delete({
                url:"{{route('admin.parameter.destroy')}}"
            },function(res){
                setTimeout(() => {
                    location.reload();
                }, 1500);
            });

        });
    </script>
@endpush
