{{-- For Horizontal submenu --}}
<ul class="dropdown-menu" data-bs-popper="none">
    @foreach ($menu as $submenu)
        @php
            $custom_classes = '';
            if (isset($submenu['class'])) {
                $custom_classes = $submenu['class'];
            }
        @endphp

        <li class="{{ $custom_classes }} {{ Route::currentRouteName() === $submenu['route'] ? 'active' : '' }}"
            @if (isset($submenu['children'])){{ 'data-menu="dropdown-submenu"' }} @else {{ 'data-menu=""' }} @endif>
            <a class="dropdown-item d-flex align-items-center {{ $submenu['children'] ? 'dropdown-toggle' : '' }}"
                href="{{ isset($submenu['route']) ? url($submenu['route']) : 'javascript:void(0);' }}"
                {{ isset($submenu['children']) ? 'data-bs-toggle="dropdown"' : 'data-bs-toggle=""' }}>
                <i data-feather='circle'></i>
                <span>@if (trans('admin::locale.' . $submenu['title'])) {{ __('admin::locale.' . $submenu['title']) }} @else {{ $submenu['title'] }} @endif</span>
            </a>
            @if (isset($submenu['children']))
                @include('admin::layouts.panels.submenu', ['menu' =>$submenu['children']])
            @endif
        </li>

    @endforeach
</ul>
