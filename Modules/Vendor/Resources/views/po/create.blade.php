@extends('vendor::layouts/layout')

@section('title', 'Po Register')

@section('content')
    <!-- Modern Horizontal Wizard -->
    <section class="vendor-section">
        <form id="form_po_register" action="{{ route('vendor.po-store') }}" method="POST"
            class="form-validation invoice-repeater">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title">{{ __('company::locale.po_register_info') }}</h4>
                        </div>
                        <div class="card-body my-2 py-50">
                            <span class="small error"></span>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="vendor_id"><small>Vendor</small></label>
                                    <select class="select2" name="vendor_id" disabled="readonly">
                                        <option value="{{ $vendor->id }}">{{ $vendor->name . ' - ' . $vendor->vendor_code }}</option>
                                    </select>
                                    <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">
                                    {{-- <x-select  lable="Vendor Branch" name="vendor_branch_id">
                                    </x-select> --}}
                                    <div class="col-md-12">
                                        <span>{{ __('admin::locale.vendor info') }} :</span>
                                        <div class="vendor_information pt-1 pb-1">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <x-select lable="{{ __('company::locale.branch_list') }}" name="branch_id">
                                    </x-select>
                                    <div class="col-md-12">
                                        <span>{{ __('company::locale.full_address') }} :</span>
                                        <h5 class="full_address pt-1"></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">{{ __('company::locale.po_item') }}</h4>
                </div>
                <div class="card-body">
                    <div class="col-md-12" id="invoice">
                        <div data-repeater-list="item">
                            <div class="invoice">
                                <div class="row mb-1 align-items-end po_data0" id="">
                                    <div class="col-md-2 col-12">
                                        <div class="mb-1">
                                            <label class="" for="Select">Select Item</label>
                                            {{-- <x-select name="item_id" class="select2"
											lable="{{ __('company::locale.item') }}"
											data-placeholder="Select an option"></x-select> --}}
                                            <select required class="form-control item-select2 item_id" placeholder='Select Item'
                                                name="item[0][item_id]" id="item_id_0" onchange="itemChange(this.value, 0)">
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1 col-12">
                                        <div class="mb-1">
                                            <label class="form-label" for="staticprice">HSN Code.</label>
                                            <input type="text" name="item[0][hsn]" id="hsn_0" readonly
                                                class="form-control-plaintext hsn_code" />
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-12 same_state">
                                        <div class="mb-1">
                                            <label class="form-label" for="staticprice">SGST (%)</label>
                                            <input type="text" readonly name="item[0][sgst]" id="sgst_0"
                                                class="form-control-plaintext sgst" />
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-12 same_state">
                                        <div class="mb-1">
                                            <label class="form-label" for="staticprice">CGST (%)</label>
                                            <input type="text" name="item[0][cgst]" id="cgst_0" readonly
                                                class="form-control-plaintext cgst" />
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-12 diff_state">
                                        <div class="mb-1">
                                            <label class="form-label" for="staticprice">IGST (%)</label>
                                            <input type="text" name="item[0][cgst]" id="igst_0" readonly
                                                class="form-control-plaintext igst" />
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-12">
                                        <div class="mb-1">
                                            <x-input name="item[0][qty]" id="qty_0"
                                                lable="{{ __('company::locale.qty') }}"
                                                onchange="qtyRateChange(this.value, 0)"
                                                onkeydown="ValidateDecimalInputs(this, 7, 2)">
                                            </x-input>
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-12">
                                        <div class="mb-1">
                                            <x-input name="item[0][rate]" id="rate_0"
                                                onkeyup="qtyRateChange(this.value, 0)"
                                                lable="{{ __('company::locale.rate') }}"
                                                onkeydown="ValidateDecimalInputs(this, 7, 2)"></x-input>
                                        </div>
                                    </div>

                                    <div class="col-md-1 col-12">
                                        <div class="mb-1">
                                            <label class="form-label" for="staticprice">Gross</label>
                                            <input type="text" name="item[0][gross]" id="gross_0" readonly
                                                class="form-control-plaintext igst" />
                                        </div>
                                    </div>

                                    <div class="col-md-1 col-12">
                                        <div class="mb-1">
                                            <label class="form-label" for="gstPrice">GST</label>
                                            <input type="text" name="item[0][gst]" id="gst_0" readonly
                                                class="form-control-plaintext igst" />
                                        </div>
                                    </div>

                                    <div class="col-md-1 col-12">
                                        <div class="mb-1">
                                            <label class="form-label" for="netPrice">Net.</label>
                                            <input type="text" name="item[0][net]" id="net_0" readonly
                                                class="form-control-plaintext igst" />
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-1 col-12 mb-50">
									<div class="mb-1">
										<button class="btn btn-outline-danger text-nowrap px-1" data-repeater-delete
											type="button">
											<i data-feather="x" class="me-25"></i>
										</button>
									</div>
								</div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 text-end">
                        <button id="add_more" class="btn btn-icon btn-primary" type="button" data-child="0">
                            <i data-feather="plus" class="me-25"></i>
                            <span>Add More</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">

                        <div class="card-header border-bottom">
                            <h4 class="card-title">{{ __('company::locale.po_summary') }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row ">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td><strong>Gross Amount</strong> </td>
                                            <td><strong id="grossAmt">0</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>GST Amount</strong> </td>
                                            <td><strong id="gstAmt">0</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>{{ __('company::locale.discount_amount') }}</strong> </td>

                                            <td><input type="text" id="discount" name="discount_amount"
                                                    class="form-control input-sm" data-numberonly></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Net Amount</strong> </td>
                                            <td><strong id="netAmt">0</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <x-button text="Save"></x-button>
                </div>
            </div>
        </form>
    </section>
    <!-- /Modern Horizontal Wizard -->

@endsection

@include('company::layouts.panels.formvalidation')

@push('vendor-js')
    <script src="{{ asset('assets/vendors/js/forms/repeater/jquery.repeater.min.js') }}"></script>
@endpush

@push('page-js')
    {{-- <script src="{{ asset('assets/js/scripts/forms/form-repeater.js') }}"></script> --}}
    <script>
        var vendor_gst_state_code = parseInt('{{ $vendor->gst_state_code ? $vendor->gst_state_code : 0 }}')
        var branch_gst_state_code
        var addMoreCount = 0
        @isset($vendor)
        $('.vendor_information').empty()
        $('.vendor_information').html(`<small>Address  : {{ $vendor->address }}</small></br>
								<small>City  : {{ $vendor->city_name }}</small></br>
								<small>State /Country  : {{ $vendor->state_name . ', ' . $vendor->country_name}}</small></br>
								<small>Mobile  : {{ $vendor->mobile }}</small></br>`);
        @endisset
        $(".item-select2").prop("disabled", true);
        function check_vendor_gst_and_branch_gst(){
            if((vendor_gst_state_code || vendor_gst_state_code == 0) && branch_gst_state_code){
                $(".item-select2").prop("disabled", false);
            }
        }

        $(function() {
            $('#vendor_branch_id').select2({
                templateSelection: function(data) {
                    check_vendor_gst_and_branch_gst();
                    $('.vendor_information').html(`<small>Address  : ${data.address}</small></br>
								<small>City  : ${data.city_name}</small></br>
								<small>State /Country  : ${data.state_country}</small></br>
								<small>Mobile  : ${data.mobile}</small></br>`);
                    return data.text;
                },
                ajax: {
                    url: "{{ route('vendor.vendor-branch.list') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: function(params) {
                        var query = {
                            name: params.term,
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(e) {
                                return {
                                    text: e.ho_name,
                                    id: e.id,
                                    state_country: e.state_name + ', ' + e.country_name,
                                    mobile: e.mobile,
                                    address: e.full_address,
                                    city_name: e.city_name,
                                }
                            })
                        }
                    }
                }
            });

            $('#branch_id').select2({
                templateSelection: function(data) {
                    branch_gst_state_code = data.gst_state_code;
                    check_vendor_gst_and_branch_gst();
                    $('.full_address').html(`<input type="hidden" name="branch_id" value="${data.id}"></br>
                        <small>${data.full_address}</small>`);
                    return data.text;
                },
                ajax: {
                    url: "{{ route('vendor.branch.list') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: "POST",
                    data: function(params) {
                        var query = {
                            search: params.term,
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(e) {
                                return {
                                    text: e.ho_name,
                                    id: e.id,
                                    full_address: e.full_address,
                                    gst_state_code:e.gst_state_code
                                }
                            })
                        }
                    }
                }
            });

            MyApp.Submit({
                form: "#form_po_register"
            });

        });
        $(document).ready(function() {
            $("#add_more").on('click', function() {
                addMoreCount++
                var i = $(this).attr('data-child');
                i++;

                $(this).attr('data-child', i);
                /*alert(i);*/
                var newRow = '<div class="row align-items-end po_data' + i + '" id=""></div>';
                //html = '<tr class="row_ist_id_'+i+'">';
                html = '<div class="row  mb-1  align-items-end po_data' + i + '">';
                html +=
                    '<div class="col-md-2 col-12"><div class="mb-1"><select required class="form-control item-select2" placeholder="Select Item" name="item[' +
                    i + '][item_id]" id="item_id_' + i + '" onchange="itemChange(this.value, ' + i +
                    ')" ></select></div></div>';
                html += '<div class="col-md-1 col-12"> <div class="mb-1"> <input type="text"  id="hsn_' +
                    i + '" name="item[' + i +
                    '][hsn]" readonly class="form-control-plaintext hsn_code" /> </div> </div>';
                html += '<div class="col-md-1 col-12"> <div class="mb-1"> <input type="text"  id="sgst_' +
                    i + '"  name="item[' + i +
                    '][sgst]" readonly class="form-control-plaintext sgst" /> </div> </div>';

                html += '<div class="col-md-1 col-12"> <div class="mb-1"><input type="text"  id="cgst_' +
                    i + '"  name="item[' + i +
                    '][cgst]"  readonly class="form-control-plaintext cgst" /> </div> </div>';
                html += '<div class="col-md-1 col-12"> <div class="mb-1"> <input type="text"  id="igst_' +
                    i + '"  name="item[' + i +
                    '][igst]"  readonly class="form-control-plaintext igst" /> </div> </div>';

                html +=
                    '<div class="col-md-1 col-12"> <div class="mb-1"> <input onkeydown="ValidateDecimalInputs(this, 7, 2)" required class="form-control" id="qty_' +
                    i + '" onkeyup="qtyRateChange(this.value, ' + i + ')" name="item[' + i +
                    '][qty]" lable="{{ __('company::locale.qty') }}" data-numberonly> </input> </div> </div>';
                html +=
                    '<div class="col-md-1 col-12"> <div class="mb-1"> <input  onkeydown="ValidateDecimalInputs(this, 7, 2)" required class="form-control" id="rate_' +
                    i + '"  onkeyup="qtyRateChange(this.value, ' + i + ')" name="item[' + i +
                    '][rate]" lable="{{ __('company::locale.rate') }}" data-numberonly></input> </div> </div>';

                html += '<div class="col-md-1 col-12"> <div class="mb-1">  <input type="text"  id="gross_' +
                    i + '"  name="item[' + i +
                    '][gross]"  readonly class="form-control-plaintext igst" /> </div> </div>';
                html += '<div class="col-md-1 col-12"> <div class="mb-1">  <input type="text"  id="gst_' +
                    i + '"  name="item[' + i +
                    '][gst]"  readonly class="form-control-plaintext igst" /> </div> </div>';
                html += '<div class="col-md-1 col-12"> <div class="mb-1">  <input type="text"  id="net_' +
                    i + '"  name="item[' + i +
                    '][net]"  readonly class="form-control-plaintext igst" /> </div> </div>';
                html +=
                    '<div class="col-md-1 col-12"> <div class="mb-1"> <button type="button" class="btn btn-outline-danger text-nowrap px-1 delete_row" data-delete="' +
                    i + '">x</button> </div> </div>';

                html += '</div>'
                $(".invoice").append(html);
                i++;

                itemSelect();
                // roleSelect();
            });
            itemSelect()

            $('.invoice').on('click', '.delete_row', function() {
                var delete_ist_row = $(this).attr('data-delete');
                //$(this).closest("tr").remove();
                $('.po_data' + delete_ist_row).remove();
                deleteRowAmtUpdate()
            })

            function itemSelect() {
                $('[id^=item_id_]').select2({
                    allowClear: true,
                    ajax: {
                        type: "POST",
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        url: "{{ route('vendor.item.list') }}",
                        dataType: 'json',
                        delay: 2,
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(itemData) {
                                    return {
                                        text: itemData.title,
                                        id: itemData.id
                                    }
                                })
                            };
                        },
                        cache: true
                    }
                });
            }

        })

        function itemChange(e, i) {
            if ((vendor_gst_state_code || vendor_gst_state_code == 0) && branch_gst_state_code) {
                $("#vendor_branch_id").select2({disabled:'readonly'});
                $("#branch_id").select2({disabled:'readonly'});
                $.ajax({
                    type: "POST",
                    url: "{{ route('vendor.item.list') }}",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        id: e
                    },
                    success: function(data) {
                        var item = data.data[0];
                        $('#hsn_' + i).val(item.hsn_code)
                        if (branch_gst_state_code == vendor_gst_state_code) {
                            $('#sgst_' + i).val(item.sgst)
                            $('#cgst_' + i).val(item.cgst)
                            $('#igst_' + i).val(0)
                        } else {

                            $('#sgst_' + i).val(0)
                            $('#cgst_' + i).val(0)
                            $('#igst_' + i).val(item.igst)
                        }
                        qtyRateChange(e, i)
                    }
                })
            } else {
                MyApp.alert({type:'error',message:'Please Select Vendor Name & Branch Name'});
                $("#vendor_branch_id").select2({disabled:false});
                $("#branch_id").select2({disabled:false});
            }
        }

        function deleteRowAmtUpdate() {

            var grossAmt = 0
            var gstAmt = 0
            var netAmt = 0
            var itemsLength = $('.invoice').find('.row').length
            var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)
            for (let index = 0; index <= addMoreCount; index++) {
                grossAmt = grossAmt + parseFloat($('#gross_' + index).val() ? $('#gross_' + index).val() : 0)
                gstAmt = gstAmt + parseFloat($('#gst_' + index).val() ? $('#gst_' + index).val() : 0)
                netAmt = netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
            }
            $('#grossAmt').html(grossAmt.toFixed(2))
            $('#gstAmt').html(gstAmt.toFixed(2))
            $('#netAmt').html((netAmt - discountAmt).toFixed(2))
        }

        function qtyRateChange(val, i) {
            var rate = parseFloat($('#rate_' + i).val() ? $('#rate_' + i).val() : 0)
            var qty = parseFloat($('#qty_' + i).val() ? $('#qty_' + i).val() : 0)
            var igst = parseFloat($('#igst_' + i).val() ? $('#igst_' + i).val() : 0)
            var cgst = parseFloat($('#cgst_' + i).val() ? $('#cgst_' + i).val() : 0)
            var sgst = parseFloat($('#sgst_' + i).val() ? $('#sgst_' + i).val() : 0)
            if (rate !== '' && qty !== '') {

                var itemsLength = $('.invoice').find('.row').length
                var gross = rate * qty
                var gst = 0
                if (branch_gst_state_code == vendor_gst_state_code) {
                    gst = gross * (cgst + sgst) / 100
                } else {
                    gst = gross * igst / 100
                }
                var net = gst + gross
                var grossAmt = 0
                var gstAmt = 0
                var netAmt = 0
                var discountAmt = parseFloat($('#discount').val() ? $('#discount').val() : 0)

                $('#gross_' + i).val(gross.toFixed(2))
                $('#gst_' + i).val(gst.toFixed(2))
                $('#net_' + i).val(net.toFixed(2))
                for (let index = 0; index <= addMoreCount; index++) {
                    grossAmt = grossAmt + parseFloat($('#gross_' + index).val() ? $('#gross_' + index).val() : 0)
                    gstAmt = gstAmt + parseFloat($('#gst_' + index).val() ? $('#gst_' + index).val() : 0)
                    netAmt = netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
                }
                $('#grossAmt').html(grossAmt.toFixed(2))
                $('#gstAmt').html(gstAmt.toFixed(2))
                $('#netAmt').html((netAmt - discountAmt).toFixed(2))

            }
        }

        function ValidateDecimalInputs(e, before_decimal, after_decimal) {
            var beforeDecimal = before_decimal;
            var afterDecimal = after_decimal;
            $('#' + e.id).on('input', function() {
                this.value = this.value
                    .replace(/[^\d.]/g, '')
                    .replace(new RegExp("(^[\\d]{" + beforeDecimal + "})[\\d]", "g"), '$1')
                    .replace(/(\..*)\./g, '$1')
                    .replace(new RegExp("(\\.[\\d]{" + afterDecimal + "}).", "g"), '$1');
            });
        }
        $('#discount').keyup(function() {
            var discount = parseFloat($(this).val() ? $(this).val() : 0)
            var itemsLength = $('.invoice').find('.row').length
            var netAmt = 0
            for (let index = 0; index <= addMoreCount; index++) {
                netAmt = netAmt + parseFloat($('#net_' + index).val() ? $('#net_' + index).val() : 0)
            }
            $('#netAmt').html((netAmt - discount).toFixed(2))
        })
    </script>
@endpush
