@extends('admin::layouts/layout')

@section('title', 'Company')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="" id="search_form" method="post">
                        @csrf
                        <div class="card card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <x-input lable="{{ __('admin::company.company_code') }}" name="company_code"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-3">
                                    <x-input lable="{{ __('admin::company.company_name') }}" name="company_name"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-3">
                                    <x-input lable="{{ __('admin::company.merchant_key') }}" name="merchant_key"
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

                                    <a href="{{ route('admin.company-create') }}"
                                        class="btn btn-sm btn-outline-primary float-end waves-effect"><i
                                            class="fa fa-plus"></i>
                                        Add new Company</a>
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
                    <div class="card-header">
                        <h4>Company List</h4>
                    </div>
                    <div class="card-body overflow-auto">
                        <table class="datatables-basic datatable table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>LOGO</th>
                                    <th>COMPANY NAME</th>
                                    <th>COMPANY EMAIL</th>
                                    <th>COMPANY CODE</th>
                                    <th>MARCHANT KEY</th>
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

    <!-- Modal -->
    <div class="modal fade text-start" id="FileUpload" tabindex="-1" aria-labelledby="myModalLabel22" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="ModalTitle_company_name"></h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="uploadLogo" action="{{ route('admin.company.uploadlogo') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id">
                    <div class="modal-body">
                        <p>Upload Company Logo</p>
                        <div class="row">
                            <div class="col-md-12 align-items-center" id="display-logo">
                                <div class="profile-img-container mb-1">
                                    <div class="profile-img px-auto">
                                        <img id="company_logo_preview" class="rounded img-fluid" src="{{ asset(NOIMG) }}"
                                            style="max-width: 200px; max-height: 200px" alt="Logo image" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <x-input type="file" lable="{{ __('admin::company.certificate_logo') }}"
                                    name="company_logo" accept="image/jpeg, image/png">
                                </x-input>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" data-bs-dismiss="modal">Upload</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade colorModal" id="colorModal" tabindex="-1" role="dialog" aria-labelledby="colorModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="colorModalLabel">Submit Company Color</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="colorForm">
                        <input type="hidden" name="id" id="rowId" value="">
                        <div class="form-group">
                            <label for="company_color">Company Color</label>
                            <input type="text" class="form-control" id="company_color" name="company_color" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitColor">Submit</button>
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
                    url: "{{ route('admin.company-list') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: function(d) {
                        d.company_code = $('input[name=company_code]').val(),
                            d.company_name = $('input[name=company_name]').val(),
                            d.merchant_key = $('input[name=merchant_key]').val(),
                            d.status = $('select[name=status] option:selected').val()
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'logo',
                        name: 'logo',
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'company_email',
                        name: 'company_email'
                    },
                    {
                        data: 'company_code',
                        name: 'company_code'
                    },
                    {
                        data: 'merchant_key',
                        name: 'merchant_key'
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
                    },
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

            MyApp.Delete({
                url: "{{ route('admin.company-destroy') }}",
            }, function(res) {
                table.draw();
            });



            $(document).on('click', '.company-logo', function() {
                let src = $(this).attr('src');
                $('#previewLogo').attr('src', src);
                $('#ModalTitle_company_name').text($(this).attr('data-name'));
                $('#display-logo').show();
                $('#FileUpload').modal('show');
            })


            $(document).on('click', '.btn-upload', function() {
                $('#ModalTitle_company_name').text($(this).attr('data-name'));
                $('#uploadLogo input[name="id"]').val($(this).val());
                $('#FileUpload').modal('show');
            });

            $('#uploadLogo').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: new FormData(this),
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        this.reset();
                        table.ajax.reload();
                        MyApp.alert({
                            type: 'success',
                            message: 'File has been uploaded successfully'
                        });
                    },
                    error: function(data) {
                        console.log(data);
                        MyApp.ajax({
                            type: 'error',
                            message: data
                        });
                    }
                });
            });


            /*  Logo Validation*/
            MyApp.fileValidation({
                Tag: '#company_logo',
                fileExtension: ['jpeg', 'jpg', 'png']
            });

        });

        $(document).on('click', '#btn-theme-color-change', function() {
            const companyId = $(this).attr("data-value");
            $.ajax({
                url: "{{ route('admin.api.company.get-primary-color', '') }}/" +
                companyId, 
                type: 'GET',
                success: function(response) {
                    const currentColor = response.primary_color ||
                    '#000000'; 

                    Swal.fire({
                        title: 'Primary Color Set',
                        html: `
                    <div style="display: flex; align-items: center;">
                        <label for="theme-value" style="margin-right: 10px;">Choose Your Primary Color:</label>
                        <input type="color" id="theme-value" class="swal2-input" style="border: none; width: 50px; height: 30px; padding: 0; margin: 0;" value="${currentColor}">
                    </div>
                `,
                        showCancelButton: true,
                        confirmButtonText: 'Submit',
                        cancelButtonText: 'Cancel',
                        preConfirm: () => {
                            const themeValue = document.getElementById('theme-value').value;

                            if (!themeValue) {
                                Swal.showValidationMessage('Please select a Primary Color');
                            }
                            return {
                                themeValue: themeValue
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const arg = {
                                company_id: companyId,
                                themeValue: result.value.themeValue
                            };
                            $.ajax({
                                url: "{{ route('admin.api.company.theme-color-save') }}",
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                type: 'POST',
                                data: arg,
                                success: function(response) {
                                    Swal.fire({
                                        icon: response.type,
                                        title: response.message,
                                        showConfirmButton: false,
                                        timer: 1500
                                    });
                                    table.ajax.reload();
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Oops...',
                                        text: 'Something went wrong! Please try again.',
                                    });
                                }
                            });
                        }
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Could not fetch the current primary color.',
                    });
                }
            });
        });
    </script>
@endpush
