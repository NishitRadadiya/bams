@extends('company::layouts/layout')

@section('title', 'Vendor Registration')

@section('content')
    <!-- Modern Horizontal Wizard -->
    <section class="vendor-section">
        <form id="vendor_form" action="{{ route('company.vendor.store') }}" method="POST" class="form-validation"
            enctype="multipart/form-data">
            @csrf
            @isset($vendor)
                <input type="hidden" value="{{ $vendor->id }}" name="id">
            @endisset
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">{{ __('company::vendor.vendor_detail') }}</h4>
                </div>
                <div class="card-body my-2 py-50">
                    <div class="row">
                        <div class="col-md-4">
                            <x-input lable="{{ __('company::vendor.name') }}"
                                value="{{ isset($vendor) ? $vendor->name : '' }}" name="name"></x-input>
                        </div>
                        <div class="col-md-4">
                            <x-select lable="{{ __('company::vendor.organization_type') }}" name="organization_type">
                            </x-select>
                        </div>
                        <div class="col-md-4">
                            <x-input lable="{{ __('company::vendor.address') }}"
                                value="{{ isset($vendor) ? $vendor->address : '' }}" name="address"></x-input>
                        </div>
                        <div class="col-md-4">
                            <x-select lable="{{ __('admin::company.country') }}" name="country">
                                <option value="">select country</option>
                                @foreach ($countrys as $country)
                                    <option value="{{ $country['country_id'] }}"
                                        {{ isset($vendor) && $vendor->country == $country['country_id'] ? 'selected' : '' }}>
                                        {{ $country['country_name'] }}</option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="col-md-4">
                            <x-select lable="{{ __('admin::company.state') }}" name="state"></x-select>
                        </div>
                        <div class="col-md-4">
                            <x-select lable="{{ __('admin::company.city') }}" name="city"></x-select>
                        </div>
                        <div class="col-md-4">
                            <x-input lable="{{ __('admin::company.zipcode') }}" maxlength="7" minlength="6"
                                name="zipcode" value="{{ isset($vendor) ? $vendor->zipcode : '' }}" data-numberonly>
                            </x-input>
                        </div>
                        <div class="col-md-4">
                            <x-input lable="{{ __('company::vendor.nearest_leadmark') }}"
                                value="{{ isset($vendor) ? $vendor->nearest_landmark : '' }}" name="nearest_landmark">
                            </x-input>
                        </div>

                        <div class="col-md-4">
                            <x-input lable="{{ __('company::vendor.mobile') }}" maxlength="10" minlength="10"
                                name="mobile" value="{{ isset($vendor) ? $vendor->mobile : '' }}" data-numberonly>
                            </x-input>
                        </div>
                        <div class="col-md-4">
                            <x-input type="email" lable="{{ __('company::vendor.email') }}" name="email"
                                value="{{ isset($vendor) ? $vendor->email : '' }}"></x-input>
                        </div>
                        <div class="col-md-4">
                            <x-input lable="{{ __('admin::company.username') }}" name="username"
                                value="{{ isset($vendor) ? $vendor->username : '' }}"></x-input>
                        </div>
                        <div class="col-md-4">
                            <x-input type="password" lable="{{ __('admin::company.password') }}" name="password"
                                :required="false">
                            </x-input>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">{{ __('company::vendor.vendor_attechement') }}</h4>
                </div>
                <div class="card-body my-2 py-50">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label>{{ __('company::vendor.msme_act') }}</label>
                                <div class="demo-inline-spacing">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="is_msme_act" id="is_msme_act_yes"
                                            value="1" @if (isset($vendor->is_msme_act) && $vendor->is_msme_act == true) checked @endif>
                                        <label class="form-check-label" for="is_msme_act_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="is_msme_act" id="is_msme_act_no"
                                            value="0" @if (isset($vendor->is_msme_act) && $vendor->is_msme_act == false) checked @endif>
                                        <label class="form-check-label" for="is_msme_act_no">NO</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <x-input type="file" lable="{{ __('company::vendor.msme_docs') }}" name="msme_docs"
                                :required="false" accept="image/jpeg, image/png,application/pdf">
                            </x-input>
                        </div>
                        <div class="col-md-4">
                            <div class="profile-img-container mb-1 p-1">
                                <div class="profile-img px-auto">
                                    <img src="{{ isset($vendor) && !empty($vendor->msme_docs) ? $vendor->msme_docs : asset(NOIMG) }}"
                                        id="previewMsme_img" class="rounded img-fluid"
                                        style="max-width: 200px; max-height: 200px"
                                        alt="MSME Act Attement Document image" />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <x-input lable="{{ __('company::vendor.gst_no') }}"
                                value="{{ isset($vendor) ? $vendor->gst_no : '' }}" name="gst_no" maxlength="15"
                                minlength="15" :required="false"></x-input>
                        </div>
                        <div class="col-md-4">
                            <x-input type="file" lable="{{ __('company::vendor.gst_docs') }}" name="gst_docs"
                                accept="image/jpeg, image/png,application/pdf" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-4">
                            <div class="profile-img-container mb-1 p-1">
                                <div class="profile-img px-auto">
                                    <img src="{{ isset($vendor) && !empty($vendor->gst_docs) ? $vendor->gst_docs : asset(NOIMG) }}"
                                        id="previewGst_img" class="rounded img-fluid"
                                        style="max-width: 200px; max-height: 200px" alt="GST Document image" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <x-input lable="{{ __('company::vendor.pan_no') }}" name="pan_no"
                                value="{{ isset($vendor) ? $vendor->pan_no : '' }}" maxlength="15" minlength="10">
                            </x-input>
                        </div>
                        <div class="col-md-4">
                            <x-input type="file" lable="{{ __('company::vendor.pan_docs') }}" name="pan_docs"
                                accept="image/jpeg, image/png,application/pdf" :required="false">
                            </x-input>
                        </div>
                        <div class="col-md-4">
                            <div class="col-md-4">
                                <div class="profile-img-container mb-1 p-1">
                                    <div class="profile-img px-auto">
                                        <img src="{{ isset($vendor->pan_docs) && !empty($vendor->pan_docs) ? $vendor->pan_docs : asset(NOIMG) }}"
                                            id="previewPan_img" class="rounded img-fluid"
                                            style="max-width: 200px; max-height: 200px" alt="PANCARD Document image" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">{{ __('company::vendor.contact_person') }}</h4>
                    <button class="btn btn-icon btn-primary add-item waves-effect waves-float waves-light" type="button"
                        data-repeater-create>
                        <i data-feather='plus'></i>
                        <span>Add New</span>
                    </button>
                    <span class="badge rounded-pill bg-primary badge-up vendor-person-count">1</span>
                </div>
                <div class="card-body item-repeater my-2 py-50">
                    <div data-vendor-item-list>
                        <div data-vendor-item>
                            @if (isset($vendor->persons) && !empty($vendor->persons))
                                @foreach ($vendor->persons as $user)
                                    <div class="row border-bottom pb-1 pt-1 overflow-auto">
                                        <div class="col-md-5">
                                            <x-input lable="{{ __('company::vendor.name') }}"
                                                value="{{ isset($user) ? $user->contact_name : '' }}"
                                                name="contact_name[]">
                                            </x-input>
                                        </div>
                                        <div class="col-md-3">
                                            <x-input lable="{{ __('company::vendor.mobile') }}" name="contact_mobile[]"
                                                value="{{ isset($user) ? $user->contact_mobile : '' }}" maxlength="10"
                                                minlength="10" data-numberonly>
                                            </x-input>
                                        </div>
                                        <div class="col-md-3">
                                            <x-input type="email" lable="{{ __('company::vendor.email') }}"
                                                value="{{ isset($user) ? $user->contact_email : '' }}"
                                                name="contact_email[]"></x-input>
                                        </div>
                                        <div class="col-md-1">
                                            <div class="pt-2">
                                                <button class="btn btn-outline-danger text-nowrap px-1 waves-effect"
                                                    data-repeater-delete="" type="button">
                                                    <i data-feather='x'></i>
                                                    <span>Delete</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row border-bottom pb-1 pt-1 overflow-auto">
                                    <div class="col-md-5">
                                        <x-input lable="{{ __('company::vendor.name') }}"
                                            value="{{ isset($user) ? $user->contact_name : '' }}" name="contact_name[]"
                                            :required="false">
                                        </x-input>
                                    </div>
                                    <div class="col-md-3">
                                        <x-input lable="{{ __('company::vendor.mobile') }}" name="contact_mobile[]"
                                            value="{{ isset($user) ? $user->contact_mobile : '' }}" maxlength="10"
                                            minlength="10" :required="false" data-numberonly>
                                        </x-input>
                                    </div>
                                    <div class="col-md-3">
                                        <x-input type="email" lable="{{ __('company::vendor.email') }}"
                                            value="{{ isset($user) ? $user->contact_email : '' }}" name="contact_email[]"
                                            :required="false"></x-input>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="pt-2">
                                            <button class="btn btn-outline-danger text-nowrap px-1 waves-effect"
                                                data-repeater-delete="" type="button">
                                                <i data-feather='x'></i>
                                                <span>Delete</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">{{ __('company::vendor.bank_details') }}</h4>
                    <button class="btn btn-icon btn-primary add-item waves-effect waves-float waves-light" type="button"
                        data-repeater-create-bank>
                        <i data-feather='plus'></i>
                        <span>Add New</span>
                    </button>
                    <span class="badge rounded-pill bg-primary badge-up vendor-bank-count">1</span>
                </div>
                <div class="card-body item-repeater my-2 py-50">
                    <div data-vendor-item-list-bank>
                        @if (isset($vendor->banks) && !empty($vendor->banks))
                            @foreach ($vendor->banks as $bank)
                                <div data-vendor-item-bank>
                                    <div class="row border-bottom pb-1 pt-1 overflow-auto">
                                        <div class="col-md-4">
                                            <x-input lable="{{ __('company::vendor.name_of_blank') }}"
                                                value="{{ isset($bank->name_of_bank) ? $bank->name_of_bank : '' }}"
                                                name="name_of_bank[]">
                                            </x-input>
                                        </div>
                                        <div class="col-md-4">
                                            <x-input lable="{{ __('company::vendor.bank_branch') }}"
                                                value="{{ isset($bank->bank_branch) ? $bank->bank_branch : '' }}"
                                                name="bank_branch[]">
                                            </x-input>
                                        </div>
                                        <div class="col-md-4">
                                            <x-input lable="{{ __('company::vendor.branch_address') }}"
                                                value="{{ isset($bank->branch_address) ? $bank->branch_address : '' }}"
                                                name="branch_address[]"></x-input>
                                        </div>
                                        <div class="col-md-4">
                                            <x-select lable="{{ __('company::vendor.account_type') }}"
                                                value="{{ isset($bank->account_type) ? $bank->account_type : '' }}"
                                                name="account_type[]" data-account-type></x-select>
                                        </div>
                                        <div class="col-md-4">
                                            <x-input lable="{{ __('company::vendor.branch_account_no') }}"
                                                value="{{ isset($bank->branch_account_no) ? $bank->branch_account_no : '' }}"
                                                name="branch_account_no[]" data-numberonly></x-input>
                                        </div>

                                        <div class="col-md-4">
                                            <x-input lable="{{ __('company::vendor.ifsc_code') }}"
                                                value="{{ isset($bank->ifsc_code) ? $bank->ifsc_code : '' }}"
                                                name="ifsc_code[]"></x-input>
                                        </div>
                                        <div class="col-md-4"> :
                                            <x-input type="file" lable="{{ __('company::vendor.bank_docs') }}"
                                                name="bank_docs[]" accept="image/jpeg, image/png" :required="false">
                                            </x-input>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="profile-img-container mb-1 p-1">
                                                <div class="profile-img px-auto">
                                                    <img src="{{ isset($bank->bank_docs) && !empty($bank->bank_docs) ? $bank->bank_docs : asset(NOIMG) }}"
                                                        id="previewBank_img" class="rounded img-fluid"
                                                        style="max-width: 200px; max-height: 200px"
                                                        alt="GST Document image" />
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div    class="col-md-12"> <     div    class="pt-2"> <     button class="btn btn-outline-danger text-nowrap px-1 waves-effect" data   -repeater-delete-bank="" type="button"> <     i      data-feather='x'></i> <     span   >Delete</span> </    button> </    div    > </    div    > --}}
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div data-vendor-item-bank>
                                <div class="row border-bottom pb-1 pt-1 overflow-auto">
                                    <div class="col-md-4">
                                        <x-input lable="{{ __('company::vendor.name_of_blank') }}" name="name_of_bank[]"
                                            :required="false"> </x-input>
                                    </div>
                                    <div class="col-md-4">
                                        <x-input lable="{{ __('company::vendor.bank_branch') }}" name="bank_branch[]"
                                            :required="false"> </x-input>
                                    </div>
                                    <div class="col-md-4">
                                        <x-input lable="{{ __('company::vendor.branch_address') }}" name="branch_address[]"
                                            :required="false"></x-input>
                                    </div>
                                    <div class="col-md-4">
                                        <x-select lable="{{ __('company::vendor.account_type') }}" name="account_type[]"
                                            :required="false" data-account-type></x-select>
                                    </div>
                                    <div class="col-md-4">
                                        <x-input lable="{{ __('company::vendor.branch_account_no') }}"
                                            name="branch_account_no" :required="false" data-numberonly></x-input>
                                    </div>

                                    <div class="col-md-4">
                                        <x-input lable="{{ __('company::vendor.ifsc_code') }}" name="ifsc_code[]"
                                            :required="false"></x-input>
                                    </div>
                                    <div class="col-md-4"> :
                                        <x-input type="file" lable="{{ __('company::vendor.bank_docs') }}"
                                            name="bank_docs[]" accept="image/jpeg, image/png" :required="false"></x-input>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="profile-img-container mb-1 p-1">
                                            <div class="profile-img px-auto">
                                                <img src="{{ isset($vendor->banks->bank_docs) && !empty($vendor->banks->bank_docs)? asset('storage/vendor/' . $vendor->banks->bank_docs): asset(NOIMG) }}"
                                                    id="previewBank_img" class="rounded img-fluid"
                                                    style="max-width: 200px; max-height: 200px" alt="GST Document image" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <x-button text="save changes"></x-button>
                </div>
            </div>

        </form>
    </section>
    <!-- /Modern Horizontal Wizard -->
@endsection

@include('admin::layouts.panels.formvalidation')


@push('page-js')
    <script src="{{ asset('assets/js/jquery.serializejson.js') }}"></script>
    <script>
        $(function() {
            let contactPersonSerialize = function() {
                let contact = [];
                $("input[name='contact_name[]']").each(function(i, item) {
                    var mobile = $("input[name='contact_mobile[]']").eq(i).val();
                    var email = $("input[name='contact_email[]']").eq(i).val();
                    contact.push({
                        name: $(this).val(),
                        mobile: mobile,
                        email: email
                    });
                });
                return contact;
            }

            let mergeData = function() {
                let data = [];
                data.append(contactPersonSerialize());
                return data;
            }

            MyApp.Submit({
                form: '#vendor_form',
            }, function(response) {
                console.log(response);
            });

            //PERSON ADD MORE
            $(document).on('click', '[data-repeater-create]', function() {
                if (($('[data-repeater-delete]').length) < 3) {
                    let item = $('[data-vendor-item-list]').find('[data-vendor-item]').first();
                    $(document).find('[data-vendor-item-list]').append(item.html());
                    $('.vendor-person-count').html($('[data-repeater-delete]').length);
                } else {
                    MyApp.alert({
                        type: 'info',
                        message: 'Sorry ,You can add maximum ' + $('[data-repeater-delete]')
                            .length + ' Contact details.'
                    });
                }
            });

            $(document).on('click', '[data-repeater-delete]', function() {
                if (($('[data-repeater-delete]').length) > 1) {
                    $(this).parents('div.row').remove();
                    $('.vendor-item-count').html($('[data-repeater-delete]').length);
                } else {
                    MyApp.alert({
                        type: 'info',
                        message: 'You can not remove minimum  ' + $('[data-repeater-delete]')
                            .length +
                            ' contact details.'
                    });
                }
            });

            let AccountTypeSkaleton = function(Target) {
                MyApp.Ajax({
                    url: '{{ route('company.parameter-show') }}',
                    method: 'POST',
                    arg: {
                        perent_id: '{{ PARAMETER_TYPE_BANK }}'
                    }
                }, function(response) {
                    var list = `<option value="">select Account Type</option>`;
                    if (response) {
                        if (response.status) {
                            response.data.forEach(e => {
                                list +=
                                    `<option value="${e.para_id}">${e.para_desc}</option>`;
                            });
                        }
                    }
                    $(document).find(Target).empty().html(list);
                    @isset($vendor->banks->account_type)
                        $(Target).val('{{ $vendor->banks->account_type }}').trigger('change');
                    @endisset
                });
            }


            AccountTypeSkaleton($('[data-account-type]'));
            // if ($('[data-account-type]').hasClass("select2-hidden-accessible")) {
            //     $('[data-account-type]').select2('destroy');
            // }

            /* BANK ADD MORE */
            $(document).on('click', '[data-repeater-create-bank]', function() {
                if (($('[data-repeater-delete-bank]').length) < 2) {
                    let item = $('[data-vendor-item-list-bank]').find('[data-vendor-item-bank]').first();
                    $(document).find('[data-vendor-item-list-bank]').append(item.html());
                    $('.vendor-bank-count').html($('[data-repeater-delete-bank]').length);
                    // AccountTypeSkaleton($('[data-account-type]'));
                } else {
                    MyApp.alert({
                        type: 'info',
                        message: ' Add Only ' + $('[data-repeater-delete-bank]').length + ' Banks'
                    });
                }
            });

            $(document).on('click', '[data-repeater-delete-bank]', function() {
                if (($('[data-repeater-delete-bank]').length) > 1) {
                    $(this).parents('div.row').remove();
                    $('.vendor-item-count').html($('[data-repeater-delete-bank]').length);
                } else {
                    MyApp.alert({
                        type: 'info',
                        message: ' Vendor Banks ' + $('[data-repeater-delete-bank]').length +
                            ' is Complsory.'
                    });
                }
            });


            var organizationSelect = $('#organization_type');
            MyApp.Fatch({
                url: '{{ route('organization.list') }}'
            }, function(response) {
                var list = `<option value="">select state</option>`;
                if (response) {
                    response.forEach(e => {
                        list +=
                            `<option value="${e.id}">${e.organization_type}</option>`;
                    });
                }
                $(document).find('#organization_type').empty().html(list);
                @isset($vendor->organization_type)
                    $('select#organization_type').val('{{ $vendor->organization_type }}').trigger('change');
                @endisset
            });


            $(document).on('change', '#country', function(e) {
                var id = $('#country option:selected').val();
                var url = "{{ route('admin.country-by-state', ':id') }}";
                url = url.replace(':id', id);
                MyApp.Fatch({
                    url: url
                }, function(response) {
                    var list = `<option value="">select state</option>`;
                    if (response.status) {
                        response.data.forEach(e => {
                            list +=
                                `<option value="${e.state_id}">${e.state_name}</option>`;
                        });
                    }
                    $(document).find('#state').empty().html(list);
                    @isset($vendor->state)
                        $('select#state').val('{{ $vendor->state }}').trigger('change');
                    @endisset
                });
            });
            @isset($vendor->country)
                $('#country').change();
            @endisset

            $(document).on('change', '#state', function(e) {
                var id = $('#state option:selected').val();
                var url = "{{ route('admin.state-by-city', ':id') }}";
                url = url.replace(':id', id);

                MyApp.Fatch({
                    url: url
                }, function(response) {
                    var list = `<option value="">select city</option>`;
                    if (response.status) {
                        response.data.forEach(e => {
                            if (e.city_id ==
                                '{{ isset($vendor->city) && !empty($vendor->city) ? $vendor->city : '' }}'
                            ) {
                                list +=
                                    `<option value="${e.city_id}" selected>${e.city}</option>`;
                            }
                            list += `<option value="${e.city_id}">${e.city}</option>`;
                        });
                    }
                    $(document).find('#city').empty().html(list);
                    @isset($vendor->city)
                        $('select#city').trigger('change');
                    @endisset
                });
            });


            $('input[name="is_msme_act"]').click(function(e) {
                if ($(this).val() == true) {
                    $('#msme_docs').prop('required', true);
                } else {
                    $('#msme_docs').prop('required', false);
                }
            });

            $('#gst_docs').change(function(e) {
                Required(this, '#gst_no');
            });

            $('#gst_no').keyup(function(e) {
                Required(this, '#gst_docs');
            });
            $('#gst_docs').change(function(e) {
                Required(this, '#gst_no');
            });

            $('#pan_no').keyup(function(e) {
                Required(this, '#pan_docs');
            });
            $('#pan_docs').change(function(e) {
                Required(this, '#pan_no');
            });

            MyApp.fileValidation({
                Tag: '#msme_docs'
            }, function(response) {
                var reader = new FileReader();
                reader.onload = function() {
                    // $('#gst-docs_div').show();
                    $("#previewMsme_img").attr("src", reader.result);
                }
                reader.readAsDataURL(response);
            });

            MyApp.fileValidation({
                Tag: '#gst_docs'
            }, function(response) {
                var reader = new FileReader();
                reader.onload = function() {
                    // $('#gst-docs_div').show();
                    $("#previewGst_img").attr("src", reader.result);
                }
                reader.readAsDataURL(response);
            });

            MyApp.fileValidation({
                Tag: '#pan_docs'
            }, function(response) {
                var reader = new FileReader();
                reader.onload = function() {
                    // $('#gst-docs_div').show();
                    $("#previewPan_img").attr("src", reader.result);
                }
                reader.readAsDataURL(response);
            });

            MyApp.fileValidation({
                Tag: '#bank_docs'
            }, function(response) {
                var reader = new FileReader();
                reader.onload = function() {
                    // $('#gst-docs_div').show();
                    $("#previewBank_img").attr("src", reader.result);
                }
                reader.readAsDataURL(response);
            });

        });
    </script>
@endpush
