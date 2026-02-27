@extends('admin::layouts.layout')

@section('title', 'User Rights')

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.user.changeGroupRights') }}" class="form-validation" method="POST" autocomplete="off">
                @csrf
                <div class="row mb-4">
                    <div class="col-md-4">
                        <x-select lable="Role" name="group_id">
                            <option value="">choose</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->group_id }}">{{ $group->group_desc }}</option>
                            @endforeach
                        </x-select>
                    </div>
                </div>
                <div class="row">
                    @foreach ($showRights as $module)
                        <div class="col-md-3">
                            <div class="card card-parmission mb-4">
                                <div class="card-header justify-content-start">
                                    <input class="form-check-input selectall" type="checkbox"
                                        id="select_all{{ $module->trngroupid }}" data-row="{{ $module->trngroupid }}" />
                                    <label class="card-title ps-1"
                                        for="select_all{{ $module->trngroupid }}">{{ $module->trngrouptitle }}</label>
                                </div>
                                <div class="card-body pt-2">
                                    @foreach ($module->transaction as $trn)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input checkbox{{ $module->trngroupid }}"
                                                type="checkbox" id="trnid_{{ $trn->trnid }}" value="{{ $trn->trnid }}" name="transactionIds[]" />
                                            <label class="form-check-label"
                                                for="trnid_{{ $trn->trnid }}">{{ $trn->trnname }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <x-button text="save changes"></x-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection


@include('admin::layouts.panels.formvalidation')


@section('page-style-static')
    <style>
        div.card-parmission {
            margin-bottom: 0;
            border: 1px solid rgba(99, 99, 248, 0.199);
        }

        div.card-parmission .card-header {
            background: linear-gradient(to right, rgba(99, 99, 248, 0.199), rgba(99, 99, 248, 0.199), rgba(255, 128, 255, 0.281));
        }

    </style>

@endsection

@push('page-js')
    <script>
        $(function() {
            $(document).on('change', '#group_id', function() {

                var group_id=$('#group_id option:selected').val();
                var url = "{{ route('admin.user-permissions', ":group_id") }}";
                url = url.replace(':group_id', group_id);

                fetch(url).then(response =>
                    response.json()).then(response => {
                    $('.form-check-input').each(function(i,c){
                        $(this).prop('checked',false);
                        response.data.forEach(element => {
                            $('#trnid_'+element).prop('checked', true);
                        });
                    });
                });
            });


            $(document).on('click','button.btn-reset',function(){
                $('select').select2({
                    placeholder: 'choose options',
                    minimumResultsForSearch: Infinity
                });
            });

            $('.selectall').each(function(e, item) {
                $('#' + item.id).on('click', function() {
                    dataId = $(this).attr('data-row');
                    if (this.checked) {
                        $('.checkbox' + dataId).each(function() {
                            this.checked = true;
                        });
                    } else {
                        $('.checkbox' + dataId).each(function() {
                            this.checked = false;
                        });
                    }
                });

                $('.form-check-input').on('click', function() {
                    dataIds = $(this).parents('.card-body').siblings().find('.selectall').attr('data-row');
                    if ($('.checkbox'+dataIds+':checked').length == $('.checkbox'+dataIds).length) {
                        $('#select_all'+dataIds).prop('checked', true);
                    } else {
                        $('#select_all'+dataIds).prop('checked', false);
                    }
                });
            });
        });
    </script>
@endpush
