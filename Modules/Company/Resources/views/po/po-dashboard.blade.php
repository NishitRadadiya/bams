@extends('company::layouts/layout')

@section('title', 'Purchase Order')
<style>
    iframe {
        width: 100%;
        height: 100%;
        border: none;
        display: none;
    }
</style>
@section('content')
    <div class="col-12 pb-1 text-right">
        <a class="filter" href="javascript:void(0)"><i class="fa fa-solid fa-filter"></i>Filter</a>
    </div>
    <div class="card">
        <div class="card-body filter-body">
            <div class="row">
                <div class="col-12">
                    <form action="" id="search_form" method="post">
                        @csrf
                        <input type="hidden" name="company_id"
                            value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">

                        <div class="card card-body">
                            <div class="row">
                                <div class="col-md-2">
                                    <x-input lable="{{ __('company::locale.po_number') }}" name="po_number"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-2">
                                    <x-input lable="{{ __('company::locale.vendor_name') }}" name="name"
                                        :required="false">
                                    </x-input>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-1">
                                        <label class="form-label" for="cost_type">Expense Type</label>
                                        <select class="form-control select2" data-allow-clear="true"
                                            data-placeholder="Select Option" name="cost_type" id="cost_type">
                                            <option value="">Select Option</option>
                                            @foreach ($CostTypeList as $key => $value)
                                                <option value="{{ $value['para_id'] }}">{{ $value['para_value'] }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger visible">{{ $errors->first('cost_type') }}</span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label" for="fp-range">{{ __('company::vendor_po.date') }}</label>
                                    <input type="text" id="fp-range" class="form-control flatpickr-range"
                                        name="vendorpo_datepicker" />
                                </div>

                                <div class="col-md-4">{{-- Added By Nishit @since 04-03-2025 --}}
									<label for="branches">Branch</label>
									<select class="form-control select2" data-allow-clear="true" data-placeholder="Select Allowed Branches" name="branch_id" id="branch_id" >
										<option value = ''>All</option>
									@if (isset($CompanyBranchData) && !empty($CompanyBranchData))
										@foreach($CompanyBranchData as $key=>$value)
											<option value="{{$value["id"]}}">{{$value['ho_name']}}</option>
										@endforeach
									@endif
									</select>
								</div>{{--END--}}
                                <div class="col-md-3 p-t-25">
                                    <button type="button" class="btn btn-sm btn-search btn-primary">
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <button type="reset" class="btn btn-sm btn-reset btn-primary">
                                        <i class="fa fa-refresh"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-export btn-primary">
                                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row">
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
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="overflow-auto">
                                    <table class="datatables-basic datatable table" style="font-weight: bold !important;">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>COST TYPE</th>
                                                <th>PO NO.</th>
                                                <th>VENDOR NAME</th>
                                                <th>NET AMT.</th>
                                                <th>Branch</th> {{-- Added By Nishit @since 04-03-2025 --}}
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <iframe id="pdfViewer"
                                    src="https://bams.letsrecycle.in/storage/vendor_po/38045/media-8c04fb776570b072d25f640fec98f583436f4ce9.pdf"
                                    style="width: 100%; height: 500px; border: none;" frameborder="0"></iframe>
                                <div id="errorMessage"
                                    style="color: red; display: none; margin-top: 50px; text-align: center;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@include('admin::layouts.panels.datatable')

@include('admin::layouts.panels.formvalidation')

@include('admin::layouts.panels.pickers')
<script src="{{ asset('assets/js/scripts/forms/company-form-wizard.js') }}"></script>
@push('page-js')
    <script type="text/javascript">
        var table;
        $(".filter-body").css("display", "none");
        $(document).on('click', '.filter', function() {
            $(".filter-body").slideToggle("slow");
        });
        $(function() {
            table = $('.datatable').DataTable({
                "order": [
                    [0, "desc"]
                ],
                processing: true,
                serverSide: true,
                "searching": false,
                dom: '<"top"li>rt<"bottom"fp><"clear">',
                ajax: {
                    url: "{{ route('company.po.dashboard') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    type: "POST",
                    data: function(d) {
                        var vendorpo_data = $('input[name=vendorpo_datepicker]').val();
                        var start_date = vendorpo_data.split("to")[0];
                        var end_date = vendorpo_data.split("to")[1];
                        d.web = 1,
                            d.po_number = $('input[name=po_number]').val(),
                            d.vendor_code = $('input[name=vendor_code]').val(),
                            d.keyword = $('input[name=name]').val(),
                            d.stage_name = $('select[name=date_status] option:selected').val(),
                            d.cost_type = $('select[name=cost_type] option:selected').val(),
                            d.msme_act = $('select[name=msme_act] option:selected').val(),
                            d.start_date = start_date,
                            d.end_date = end_date,
                            // d.is_approval 			= $('select[name=is_approval] option:selected').val(),
                            d.action_by_me = $('select[name=action_by_me] option:selected').val(),
                            d.is_open_po = $('select[name=is_open_po] option:selected').val(),
                            d.rcm_applicable = $('select[name=rcm_applicable] option:selected').val(),
                            d.branch_id 		= $('select[name=branch_id] option:selected').val(),/**Added By Nishit @since 04-03-2025*/
                            d.shipping_address_id = $(
                                'select[name=shipping_address_id] option:selected').val(),
                            d.company_project_id = $('select[name=company_project_id] option:selected')
                            .val()
                    }
                },
                columns: [
                   
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'cost_type',
                        name: 'cost_type'
                    },
                    {
                        data: 'po_number',
                        name: 'po_number'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'net_amount',
                        name: 'net_amount'
                    },
                    { data: 'BranchName', name: 'BranchName' },/**Added By Nishit @since 04-03-2025*/
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                createdRow: function(row, data, index) {
                    if (data.special_approval_po_color_code != "") {
                        $('td', row).css('background-color', data
                            .special_approval_po_color_code); 
                    }
                },
            });
            // Add event listener for opening and closing details
            $('.datatable tbody').on('click', 'td.dt-control', function() {
                var tr = $(this).closest('tr');
                var row = table.row(tr);
                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    $(this).html('<i class="fa fa-plus-square text-primary"></i>');
                } else {
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                    $(this).html('<i class="fa fa-minus-square text-primary"></i>');
                }
            });

            function format(d) {
                return (
                    '<table cellpadding="3" cellspacing="0" border="0" width="100%" class="table table-responsive table-bordered">' +
                    '<tr class="bg-primary text-white">' +
                    '<th>Gross Amount</th>' +
                    '<th>GST Amount</th>' +
                    '<th>Total Paid Amount</th>' +
                    '<th>Created By</th>' +
                    '<th>Last Action By</th>' +
                    '<th>Last Action On</th>' +
                    '</tr>' +
                    '<tr>' +
                    '<td>' + (d.gross_amount ? d.gross_amount : 0) + '</td>' +
                    '<td>' + (d.gst_amount ? d.gst_amount : 0) + '</td>' +
                    '<td>' + d.total_paid_amt + '</td>' +
                    '<td>' + d.create_by_name + '</td>' +
                    '<td>' + d.status_by + '</td>' +
                    '<td>' + d.status_at + '</td>' +
                    '</tr>' +
                    '</table>');
            }
            $(document).on('click', '.btn-search', function() {
                table.draw()
            });
            $(document).on('click', '.btn-export', function() {
                var vendorpo_data = $('input[name=vendorpo_datepicker]').val();
                var start_date = vendorpo_data.split("to")[0];
                var end_date = vendorpo_data.split("to")[1];
                var url = "{{ route('company.po.export') }}";
                var web = 1;
                var po_number = $('input[name=po_number]').val();
                var vendor_code = $('input[name=vendor_code]').val();
                var keyword = $('input[name=name]').val();
                var stage_name = $('select[name=date_status] option:selected').val();
                var start_date = start_date;
                var end_date = end_date;
                var is_approval = $('select[name=is_approval] option:selected').val();
                var is_open_po = $('select[name=is_open_po] option:selected').val();
                var msme_act = $('select[name=msme_act] option:selected').val();
                var rcm_applicable = $('select[name=rcm_applicable] option:selected').val();
                var shipping_address_id = $('select[name=shipping_address_id] option:selected').val();
                var company_project_id = $('select[name=company_project_id] option:selected').val();
                $.ajax({
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: {
                        po_number: po_number,
                        keyword: keyword,
                        vendor_code: vendor_code,
                        stage_name: stage_name,
                        is_approval: is_approval,
                        is_open_po: is_open_po,
                        rcm_applicable: rcm_applicable,
                        shipping_address_id: shipping_address_id,
                        company_project_id: company_project_id,
                        start_date: start_date,
                        end_date: end_date
                    },
                    beforeSend: function() {
                        $('.btn-export').prop('disabled', true);
                        spinner.show();
                        $(this).css({
                            'opacity': '0.3'
                        });
                    },
                    complete: function() {
                        spinner.hide();
                        $(this).css({
                            'opacity': 'unset'
                        });
                    },
                    success: function(success) {
                        var a = document.createElement("a");
                        a.href = success.file;
                        a.download = success.name;
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        $('.btn-export').prop("disabled", false);
                    },
                    error: function(success) {
                        $('.btn-export').prop("disabled", false);
                    }
                });
            });
            
            $(document).on('click', '.btn-reset', function() {
                $('input[name=po_number]').val('');
                $('input[name=vendor_code]').val('');
                $('input[name=name]').val('');
                $('select[name=cost_type]').val(null).trigger('change').select2();
                $('select[name=cost_type]').find('option').removeAttr('selected');
                $('select[name=is_approval]').val(null).trigger('change').select2();
                $('select[name=is_approval]').find('option').removeAttr('selected');
                $('select[name=is_open_po]').val(null).trigger('change').select2();
                $('select[name=is_open_po]').find('option').removeAttr('selected');
                $('select[name=rcm_applicable]').val(null).trigger('change').select2();
                $('select[name=rcm_applicable]').find('option').removeAttr('selected');
                $('select[name=shipping_address_id]').val(null).change();
                $('select[name=shipping_address_id]').find('option').removeAttr('selected');
                $('select[name=company_project_id]').val(null).change();
                $('select[name=company_project_id]').find('option').removeAttr('selected');
                $('select[name=action_by_me]').val(null).select2();
                $('select[name=action_by_me]').find('option').removeAttr('selected');
                $('select[name=date_status]').val(null).trigger('change').select2();
                $('#fp-range')[0]._flatpickr.clear();
                table.draw()
            });

            $(document).on('click', '#po-dashboard', function(e) {
                e.preventDefault(); // Prevent the default action

                const poId = $(this).attr("data-value"); // Get the ID from the button's data attribute

                $.ajax({
                    url: '{{ route('company.po.get-po-document') }}', // Use the named route
                    type: 'POST',
                    data: {
                        po_id: poId,
                        _token: '{{ csrf_token() }}' // Include CSRF token for security
                    },
                    success: function(response) {
                        if (response.success) {
                            // Set the URL as the src of the iframe
                            $('#pdfViewer').attr('src', response.url).show();
                            $('#errorMessage').hide(); // Hide any previous error messages
                        } else {
                            // Show a message if no document is found
                            $('#errorMessage').hide()
                                .show(); // Update the message in the UI
                            $('#pdfViewer')
                                .hide(); // Hide the PDF viewer if no document is found
                        }
                    },
                    error: function(xhr) {
                        console.error('An error occurred:', xhr.responseText);
                        $('#errorMessage').text(
                                'An error occurred while fetching the document.')
                            .show(); // Show error message in the UI
                        $('#pdfViewer').hide(); // Hide the PDF viewer on error
                    }
                });
            });
        });

    </script>
@endpush
