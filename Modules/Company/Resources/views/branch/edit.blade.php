@extends('company::layouts/layout')

@section('title', 'Branch Update')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="form_update_branch" action="{{ route('company.branch-update') }}" method="POST" class="form-validation">
			@csrf
			<input type="hidden" name="id" value="{{ $id }}">
			<div class="card">
				<div class="card-header border-bottom">
					<h4 class="card-title">{{ __('admin::company.companyaddress') }}</h4>
				</div>
				<div class="card-body my-2 py-50">
					<div class="row">
						<div class="col-md-6">
							<div class="row">
								<div class="col-md-6">
									<div class="mb-1">
										<label>{{ __('admin::company.is_head_qtr') }}</label>
										<div class="demo-inline-spacing">
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_yes"
													value="1" @if ($branch->is_head_qtr == true) checked @endif>
												<label class="form-check-label" for="hd_qtr_yes">Yes</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_no"
													value="0" @if ($branch->is_head_qtr == false) checked @endif>
												<label class="form-check-label" for="hd_qtr_no">NO</label>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.ho_name') }}" value="{{ $branch->ho_name }}" name="ho_name"></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.address1') }}" value="{{ $branch->address1 }}" name="address1"></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.address2') }}" value="{{ $branch->address2 }}" name="address2"></x-input>
								</div>
								<div class="col-md-6">
									<label class="form-label" for="id_country_id"> <span class="text-danger">*</span> {{ __('admin::company.country') }}</label>
									<select class="select2 form-select" name="country_id" id="country_id" data-allow-clear="true" placeholder="Select Country">
										<option value="">select country</option>
										@foreach ($countrys as $country)
											<option value="{{ $country['country_id'] }}" @if ($branch->country == $country['country_id']) selected @endif>{{ $country['country_name'] }}</option>
										@endforeach
									</select>
									<input type="hidden" name="country" value="{{$branch->country}}" id="country" required="">
								</div>
								<div class="col-md-6">
									<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.state') }}</label>
									<select class="select2 form-select" name="state_id" id="state_id" data-allow-clear="true" placeholder="Select State" required="">
										<option value="">select state</option>
										@if(!empty($states))
											@foreach ($states as $state)
												<option value="{{ $state['state_id'] }}" @if ($branch->state == $state['state_id']) selected @endif>{{ $state['state_name'] }}</option>
											@endforeach
										@endif
									</select>
									<input type="hidden" name="state" value="{{$branch->state_name}}" id="state">
								</div>
								<div class="col-md-6">
									<label class="form-label" for="city_id"> <span class="text-danger">*</span> {{ __('admin::company.city') }}</label>
									<select class="select2 form-select" name="city_id" id="city_id" data-allow-clear="true" placeholder="Select State" required="">
										<option value="">select city</option>
										@if(!empty($cities))
											@foreach ($cities as $city)
												<option value="{{ $city['city_id'] }}" @if ($branch->city == $city['city_id']) selected @endif>{{ $city['city'] }}</option>
											@endforeach
										@endif
									</select>
									</select>
									<input type="hidden" name="city" value="{{$branch->city_name}}" id="city">
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.zipcode') }}" value="{{ $branch->zipcode }}"
										maxlength="10" minlength="6" name="zipcode" data-numberonly>
									</x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('company::vendor.nearest_landmark') }}" value="{{$branch->nearest_landmark}}" name="nearest_landmark" id="nearest_landmark">
									</x-input>
									<input type="hidden" name="lat" id="lat" value="{{$branch->lat}}">
									<input type="hidden" name="lon" id="lon" value="{{$branch->lon}}">
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.gst_no') }}" value="{{ $branch->gst_no }}"
										name="gst_no" maxlength="15" minlength="15" :required="false">
									</x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.phone_office') }}"
										value="{{ $branch->phone_office }}" name="phone_office" maxlength="10" minlength="10"
										data-numberonly></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.fax') }}" value="{{ $branch->fax }}" name="fax"
										:required="false"></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.company_mobile') }}" value="{{ $branch->mobile }}"
										name="mobile" maxlength="10" minlength="10" data-numberonly></x-input>
								</div>
								<input type="hidden" name="company_id" value="{{ $branch->company_id }}">
							</div>
						</div>
						<div class="col-md-6">
							<div class="pac-container">
								<input id="searchInput" class="form-control" type="text" placeholder="Search Location">
							</div>
							<div id="map" class="mar-btm" style="height:435px;"></div>
						</div>
					</div>
					<div class="row">
						<div class="col-12 pt-1">
							<x-button text="save changes"></x-button>
						</div>
					</div>
				</div>
			</div>
		</form>
	</section>
	<!-- /Modern Horizontal Wizard -->
@endsection

@include('admin::layouts.panels.formvalidation')

@push('page-js')
<script src="{{ asset('assets/js/jquery.serializejson.js') }}"></script>
<script src="{{ asset('/js/map.js') }}"></script>
	<script>
		$(function() {
			var branch_state_id = '{{ $branch->state }}';
			var branch_city_id 	= '{{ $branch->city }}';

			$('#country_id').change();

			$(document).on('change', '#country_id', function(e) {

				var id 	= $('#country_id option:selected').val();
				var url = "{{ route('admin.country-by-state', ':id') }}";
				var list= '';
				if(id){
					url = url.replace(':id', id);

					MyApp.Fatch({ url: url }, function(response) {
						list += `<option value="">select state</option>`;
						if (response.status) {
							response.data.forEach(e => {
								if (branch_state_id == `${e.state_id}`) {
									list +=
										`<option value="${e.state_id}" selected>${e.state_name}</option>`;
								} else {
									list +=
										`<option value="${e.state_id}">${e.state_name}</option>`;
								}
							});
						}
						$(document).find('#state_id').empty().html(list);
						$('#state').trigger('change');
						$('select#state_id').change();
					});
				} else {
					list += `<option value="">select state</option>`;
					$(document).find('#state_id').empty().html(list);
					$('#state').trigger('change');
					$('select#state_id').change();
				}
			});

			$(document).on('change', '#state_id', function(e) {
				var id 	= $('#state_id option:selected').val();
				var url = "{{ route('admin.state-by-city', ':id') }}";
				var list= '';
				if(id) {
					url = url.replace(':id', id);
					MyApp.Fatch({ url: url }, function(response) {
						list += `<option value="">select city</option>`;
						if (response.status) {
							response.data.forEach(e => {
								if (branch_city_id == `${e.city_id}`) {
									list +=
										`<option value="${e.city_id}" selected>${e.city}</option>`;
								} else {
									list +=
										`<option value="${e.city_id}">${e.city}</option>`;
								}
							});
						}
						$(document).find('#city_id').empty().html(list);
					});
				} else {
					list += `<option value="">select city</option>`;
					$(document).find('#city_id').empty().html(list);
					$('#city').trigger('change');
					$('#city_id').trigger('change');
				}
			});

			MyApp.Submit({
				form: "#form_update_branch"
			},function(response){
				if(response.status){
					setTimeout(() => {
						window.history.back();
					}, 1500);
				}
			});

		});
	</script>
@endpush
