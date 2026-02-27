{{-- For Horizontal submenu 

{{--<ul class="dropdown-menu " data-bs-popper="none">
	@foreach ($menu as $submenu)
		@php
			$custom_classes = '';
			if (isset($submenu['class'])) {
				$custom_classes = $submenu['class'];
			}
		@endphp

		<li class="{{ isset($submenu['children']) && !empty($submenu['children']) ? 'dropdown dropdown-submenu' : ''}} {{ $custom_classes }} {{ Route::currentRouteName() === $submenu['route'] ? 'active' : '' }}"
			@if (isset($submenu['children']) && !empty($submenu['children']))
				{{ 'data-menu=dropdown-submenu' }}
			@else
				{{ 'data-menu=' }} @endif>
			<a class="dropdown-item d-flex align-items-center {{ $submenu['children'] ? 'dropdown-toggle' : '' }}" href="{{ (isset($submenu['route']) && $submenu['route']!='javascript:void(0);') ? url($submenu['route']) : 'javascript:void(0);' }}" {{ isset($submenu['children']) ? 'data-bs-toggle=dropdown' : 'data-bs-toggle=""' }}> <i data-feather='circle'></i> <span>@if (trans('company::locale.' . $submenu['title'])) {{ __('company::locale.' . $submenu['title']) }} @else {{ $submenu['title'] }} @endif</span> </a>
			@if (!empty($submenu['children']) && isset($submenu['children']) && !empty($submenu['children']))
				@include('company::layouts.panels.submenu', ['menu' =>$submenu['children']])
			@endif
		</li>

	@endforeach
</ul>--}}

<ul class="dropdown-menu" data-bs-popper="none">
	@if(isset($menu) && !empty($menu))
		@foreach ($menu as $submenu)
			<li 
				class="{{ isset($submenu['children']) && !empty($submenu['children']) ? 'dropdown dropdown-submenu' : ''}}" 
				data-menu="{{ isset($submenu['children']) && !empty($submenu['children']) ? 'dropdown-submenu' : ''}}">
				<a 
					class="dropdown-item d-flex align-items-center {{ isset($submenu['children']) && !empty($submenu['children']) ? 'dropdown-toggle' : ''}}" 
					href="{{ (isset($submenu['route']) && $submenu['route']!='javascript:void(0);') ? url($submenu['route']) : 'javascript:void(0);' }}" 
					data-bs-toggle="{{ isset($submenu['children']) && !empty($submenu['children']) ? 'dropdown' : ''}}"
					data-i18n="Menu Levels">
					<span data-i18n="@if (trans('company::locale.' . $submenu['title'])) {{ __('company::locale.' . $submenu['title']) }} @else {{ $submenu['title'] }} @endif">
						@if (trans('company::locale.' . $submenu['title'])) {{ __('company::locale.' . $submenu['title']) }} @else {{ $submenu['title'] }} @endif
					</span>
				</a>
				@if (!empty($submenu['children']) && isset($submenu['children']) && !empty($submenu['children']))
					@include('company::layouts.panels.submenu', ['menu' =>$submenu['children']])
				@endif
			</li>
		@endforeach
	@endif
</ul>
