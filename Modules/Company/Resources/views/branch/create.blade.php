@extends('company::layouts/layout')

@section('title', 'Branch')

@section('content')
	<!-- Modern Horizontal Wizard -->
	<section class="vendor-section">
		<form id="form_branch" action="{{ route('company.branch-store') }}" method="POST" class="form-validation" autocomplete='off'>
			@csrf
			<input type="hidden" name="company_id" value="{{ Auth::guard(COMPANY_GUARD_WEB)->user()->company_id }}">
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
													value="1" checked="">
												<label class="form-check-label" for="hd_qtr_yes">Yes</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_head_qtr" id="hd_qtr_no"
													value="0">
												<label class="form-check-label" for="hd_qtr_no">NO</label>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.ho_name') }}" name="ho_name"></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.address1') }}" value="" name="address1"></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.address2') }}" value="" name="address2"></x-input>
								</div>
								<div class="col-md-6">
									<label class="form-label" for="id_country_id"> <span class="text-danger">*</span> {{ __('admin::company.country') }}</label>
									<select class="select2 form-select" name="country_id" id="country_id" data-allow-clear="true">
										<option value="">select country</option>
										@foreach ($countrys as $country)
											<option value="{{ $country['country_id'] }}" >{{ $country['country_name'] }}</option>
										@endforeach
									</select>
									<input type="hidden" name="country" value="" id="country">
								</div>
								<div class="col-md-6">
									<label class="form-label" for="id_state_id"> <span class="text-danger">*</span> {{ __('admin::company.state') }}</label>
									<select class="select2 form-select" name="state_id" id="state_id" data-allow-clear="true"></select>
									<input type="hidden" name="state" id="state">
								</div>
								<div class="col-md-6">
									<input type="hidden" name="city" value="" id="city">
									<x-select lable="{{ __('admin::company.city') }}" name="city_id"></x-select>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.zipcode') }}" minlength="6" maxlength="6"
										name="zipcode" data-numberonly>
									</x-input>
								</div>
								<div class="col-md-6">
										<x-input lable="{{ __('company::vendor.nearest_landmark') }}" name="nearest_landmark" id="nearest_landmark">
										</x-input>
										<input type="hidden" name="lat" id="lat">
										<input type="hidden" name="lon" id="lon">
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.gst_no') }}" name="gst_no" maxlength="15"
										minlength="15" required="">
									</x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.phone_office') }}" name="phone_office" maxlength="10"
										minlength="10" data-numberonly></x-input>
								</div>
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.fax') }}" name="fax" :required="false"></x-input>
								</div>
								{{-- <div class="col-md-4">
									<x-input type="email" lable="{{ __('admin::company.company_email') }}" name="company_email">
									</x-input>
								</div> --}}
								<div class="col-md-6">
									<x-input lable="{{ __('admin::company.company_mobile') }}" name="mobile"
										maxlength="10" minlength="10" data-numberonly></x-input>
								</div>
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
						<div class="col-12 text-center">
							<button type="submit" class="btn btn-primary waves-effect waves-float waves-light" name="submit" value="submit">Save</button>
							<a type="button" href="{{ route('company.branch') }}" class="btn btn-outline-danger btn-cancle waves-effect">Cancel</a>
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
		$(document).on('change', '#country_id', function(e) {
			var id 	= $('#country_id option:selected').val();
			var url = "{{ route('admin.country-by-state', ':id') }}";
			var list= '';
			if(id) {
				url = url.replace(':id', id);

				MyApp.Fatch({
					url: url
				}, function(response) {
					list += `<option value="">select state</option>`;
					if (response.status) {
						response.data.forEach(e => {
							list +=
								`<option value="${e.state_id}">${e.state_name}</option>`;
						});
					}
					$(document).find('#state_id').empty().html(list);
					$('#state').trigger('change');
					$('#state_id').trigger('change');
				});
			} else {
				list = `<option value="">select state</option>`;
				$(document).find('#state_id').empty().html(list);
				$('#state').trigger('change');
				$('#state_id').trigger('change');
			}
		});

		$(document).on('change', '#state_id', function(e) {
			var id 	= $('#state_id option:selected').val();
			var url = "{{ route('admin.state-by-city', ':id') }}";
			var list= '';
			if(id){
				url = url.replace(':id', id);
				MyApp.Fatch({
					url: url
				}, function(response) {
					list += `<option value="">select city</option>`;
					if (response.status) {
						response.data.forEach(e => {
							list += `<option value="${e.city_id}">${e.city}</option>`;
						});
					}
					$(document).find('#city_id').empty().html(list);
					$('#city').trigger('change');
					$('#city_id').trigger('change');
				});
			} else {
				list += `<option value="">select city</option>`;
				$(document).find('#city_id').empty().html(list);
				$('#city').trigger('change');
				$('#city_id').trigger('change');
			}
		});



		MyApp.Submit({form:"#form_branch"});

	});
</script>
@endpush
