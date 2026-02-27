@extends('admin::layouts/layout')

@section('title', 'Company Update')

@section('content')
    <!-- Modern Horizontal Wizard -->
    <section class="modern-horizontal-wizard">
        @csrf
        <div class="bs-stepper wizard-modern horizontal-wizard-example">
            <div class="bs-stepper-header">
                <div class="step" data-target="#company-info-modern" role="tab" id="personal-info-modern-trigger">
                    <button type="button" class="step-trigger">
                        <span class="bs-stepper-box">
                            <i data-feather="user" class="font-medium-3"></i>
                        </span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('admin::company.companyinfo') }}</span>
                            <span class="bs-stepper-subtitle">{{ __('admin::company.companysubinfo') }}</span>
                        </span>
                    </button>
                </div>
                <div class="line">
                    <i data-feather="chevron-right" class="font-medium-2"></i>
                </div>
                <div class="step" data-target="#address-step-modern" role="tab" id="address-step-modern-trigger">
                    <button type="button" class="step-trigger">
                        <span class="bs-stepper-box">
                            <i data-feather="map-pin" class="font-medium-3"></i>
                        </span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('admin::company.companyaddress') }}</span>
                            <span class="bs-stepper-subtitle">{{ __('admin::company.companysubaddress') }}</span>
                        </span>
                    </button>
                </div>
                <div class="line">
                    <i data-feather="chevron-right" class="font-medium-2"></i>
                </div>
                <div class="step" data-target="#account-details-modern" role="tab"
                    id="account-details-modern-trigger">
                    <button type="button" class="step-trigger">
                        <span class="bs-stepper-box">
                            <i data-feather="file-text" class="font-medium-3"></i>
                        </span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('admin::company.accountdetails') }}</span>
                            <span class="bs-stepper-subtitle">{{ __('admin::company.setupaccountdetails') }}</span>
                        </span>
                    </button>
                </div>
            </div>
            <div class="bs-stepper-content">
                <div id="company-info-modern" class="content" role="tabpanel"
                    aria-labelledby="company-info-modern-trigger">
                    <div class="content-header">
                        <h5 class="mb-0">{{ __('admin::company.companyinfo') }}</h5>
                        <small>Enter Your Company Info.</small>
                    </div>
                    <form action="" method="POST" autocomplete="off">
                        @csrf

                        <input type="hidden" name="company_id" value="{{ $company->id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <x-select lable="{{ __('admin::company.modules') }}" id="modules_ids" name="modules_ids[]"
                                    multiple>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->module_id }}"
                                            {{ in_array($module->module_id, $company->modules_ids) ? 'selected' : '' }}>
                                            {{ $module->module_title }}</option>
                                    @endforeach
                                </x-select>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.company_name') }}"
                                    value="{{ $company->company_name }}" name="company_name"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.merchant_key') }}"
                                    value="{{ $company->merchant_key }}" name="merchant_key"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.company_owner_name') }}"
                                    value="{{ $company->company_owner_name }}" name="company_owner_name">
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.pan') }}" value="{{ $company->pan }}"
                                    name="pan" maxlength="10" minlength="10">
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.cin_no') }}"
                                    value="{{ isset($company->branches) ? $company->branches->cin_no :'' }}" name="cin_no" :required="false">
                                </x-input>
                            </div>
                        </div>
                    </form>
                    <div class="justify-content-between text-end">
                        <button class="btn d-none btn-outline-secondary btn-prev" disabled>
                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                        </button>
                        <a class="btn btn-danger" href="{{ route('admin.company-index') }}">Cancle</a>
                        <button class="btn btn-primary btn-next align-right">
                            <span class="align-middle d-sm-inline-block d-none">Next</span>
                            <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                        </button>
                    </div>
                </div>
                <div id="address-step-modern" class="content" role="tabpanel"
                    aria-labelledby="address-step-modern-trigger">
                    <div class="content-header">
                        <h5 class="mb-0">{{ __('admin::company.companyaddress') }}</h5>
                        <small>Enter Your Company Address.</small>
                    </div>
                    <form action="" id="address" method="POST"  autocomplete="off" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="branches_id" value="{{ ($company->branches) ? $company->branches->id :0 }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-1">
                                    <label>{{ __('admin::company.is_head_qtr') }}</label>
                                    <div class="demo-inline-spacing">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_yes"
                                                value="1" @if (($company->branches) ? $company->branches->is_head_qtr == true : false) checked @endif>
                                            <label class="form-check-label" for="hd_qtr_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_no"
                                                value="0" @if (($company->branches) ? $company->branches->is_head_qtr == false : true) checked @endif>
                                            <label class="form-check-label" for="hd_qtr_no">NO</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.ho_name') }}"
                                    value="{{ ($company->branches) ?$company->branches->ho_name : '' }}" name="ho_name"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.address1') }}"
                                    value="{{ ($company->branches) ?$company->branches->address1 : '' }}" name="address1"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.address2') }}"
                                    value="{{ ($company->branches) ? $company->branches->address2 :'' }}" name="address2"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-select lable="{{ __('admin::company.country') }}" name="country">
                                    @foreach ($countrys as $country)
                                        <option value="{{ $country['country_id'] }}" @if (($company->branches) ? $company->branches->country == $country['country_id'] : '') selected @endif>
                                            {{ $country['country_name'] }}
                                        </option>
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
                                <x-input lable="{{ __('admin::company.zipcode') }}"
                                    value="{{ ($company->branches) ?$company->branches->zipcode : ''}}" name="zipcode" maxlength="10" minlength="6"  data-numberonly>
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.gst_no') }}"
                                    value="{{ ($company->branches) ? $company->branches->gst_no : '' }}" name="gst_no" maxlength="15" minlength="15" :required="false">
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.phone_office') }}"
                                    name="phone_office" value="{{ ($company->branches) ?$company->branches->phone_office : '' }}" maxlength="10" minlength="10" data-numberonly></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.fax') }}" value="{{ ($company->branches) ? $company->branches->fax : ''}}"
                                    name="fax" :required="false"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input type="email" lable="{{ __('admin::company.company_email') }}"
                                    value="{{ $company->company_email }}" name="company_email"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.company_mobile') }}"
                                    value="{{  ($company->branches) ?$company->branches->mobile : ''}}" name="company_mobile" maxlength="10" minlength="10" data-numberonly></x-input>
                            </div>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary btn-prev">
                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                        </button>
                        <button class="btn btn-primary btn-next">
                            <span class="align-middle d-sm-inline-block d-none">Next</span>
                            <i data-feather="arrow-right" class="align-middle ms-sm-25 ms-0"></i>
                        </button>
                    </div>
                </div>
                <div id="account-details-modern" class="content" role="tabpanel"
                    aria-labelledby="account-details-modern-trigger">
                    <div class="content-header">
                        <h5 class="mb-0">{{ __('admin::company.accountdetails') }}</h5>
                        <small class="text-muted">Enter Company User Details.</small>
                    </div>
                    <form action="" method="POST"  autocomplete="off">
                        @csrf

                        <input type="hidden" name="users_companyuserid" value="{{ $company->users->companyuserid }}">
                        <div class="row">
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.username') }}"
                                    value="{{ $company->users->username }}" name="username"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input type="password" lable="{{ __('admin::company.password') }}" name="password"
                                    :required="false">
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input type="password" lable="{{ __('admin::company.confirm_password') }}"
                                    name="confirm_password" :required="false"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.firstname') }}"
                                    value="{{ $company->users->firstname }}" name="firstname"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.lastname') }}"
                                    value="{{ $company->users->lastname }}" name="lastname"></x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input lable="{{ __('admin::company.user_mobile') }}"
                                    value="{{ $company->users->mobile }}" name="mobile" maxlength="10"
                                    minlength="10" data-numberonly>
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-input type="email" lable="{{ __('admin::company.admin_email') }}"
                                    value="{{ $company->users->email }}" name="admin_email">
                                </x-input>
                            </div>
                            <div class="col-md-4">
                                <x-select lable="{{ __('admin::company.user_type') }}" name="user_type">
                                    @foreach ($groups as $group)
                                        <option value="{{ $group['group_id'] }}" @if ($company->users->user_type == $group['group_id'])  selected @endif>
                                            {{ $group['group_desc'] }}</option>
                                    @endforeach
                                </x-select>
                            </div>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary btn-prev">
                            <i data-feather="arrow-left" class="align-middle me-sm-25 me-0"></i>
                            <span class="align-middle d-sm-inline-block d-none">Previous</span>
                        </button>
                        <button type="submit" class="btn btn-success btn-submit">Submit</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- </form> --}}
    </section>
    <!-- /Modern Horizontal Wizard -->
@endsection

@include('admin::layouts.panels.form-wizaed')

@push('page-js')
    <script src="{{ asset('assets/js/scripts/forms/company-form-wizard.js') }}"></script>
    <script>
        var route = {
            company: {
                method:'POST',
                action: '{{ route('admin.company-update') }}'
            }
        }
    </script>
    <script>
        $(function() {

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
                            if (`{{ $company->branches->state }} == ${e.state_id}`) {
                                list +=
                                    `<option value="${e.state_id}" selected>${e.state_name}</option>`;
                            } else {
                                list +=
                                    `<option value="${e.state_id}">${e.state_name}</option>`;
                            }
                        });
                    }
                    $(document).find('#state').empty().html(list);
                    $('select#state').change();
                });
            });
            $('#country').change();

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
                            if (`{{ $company->branches->city_id }} == ${e.state_id}`) {
                                list +=
                                    `<option value="${e.city_id}" selected>${e.city}</option>`;
                            } else {
                                list +=
                                    `<option value="${e.city_id}">${e.city}</option>`;
                            }
                        });
                    }
                    $(document).find('#city').empty().html(list);
                });
            });


        });
    </script>
@endpush
