<nav class="header-navbar navbar-expand-lg navbar navbar-fixed align-items-center navbar-shadow navbar-brand-center">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon"
                            data-feather="menu"></i></a></li>
            </ul>
        </div>

        <div class="navbar-header pt-1 start-0 d-xl-block d-none">
            <ul class="nav navbar-nav">
                <li class="nav-item"><a class="navbar-brand"
                        href="{{ route('admin.dashboard') }}"><span class="brand-logo">
                            <img src="{{ $logo }}" class="img img-responsive" style="max-width: 15%">
                    </a></li>
            </ul>
        </div>

        @auth(ADMIN_GUARD_WEB)
            <ul class="nav navbar-nav align-items-center ms-auto">
                <li class="nav-item dropdown dropdown-language"><a class="nav-link dropdown-toggle" id="dropdown-flag"
                        href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                            class="flag-icon flag-icon-us"></i><span class="selected-language">English</span></a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-flag"><a class="dropdown-item"
                            href="#" data-language="en"><i class="flag-icon flag-icon-us"></i> English</a><a
                            class="dropdown-item" href="#" data-language="fr"><i class="flag-icon flag-icon-fr"></i>
                            French</a><a class="dropdown-item" href="#" data-language="de"><i
                                class="flag-icon flag-icon-de"></i> German</a><a class="dropdown-item" href="#"
                            data-language="pt"><i class="flag-icon flag-icon-pt"></i> Portuguese</a></div>
                </li>
                <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-style"><i class="ficon"
                            data-feather="moon"></i></a></li>
                <li class="nav-item nav-search"><a class="nav-link nav-link-search"><i class="ficon"
                            data-feather="search"></i></a>
                    <div class="search-input">
                        <div class="search-input-icon"><i data-feather="search"></i></div>
                        <input class="form-control input" type="text" placeholder="Explore Vuexy..." tabindex="-1"
                            data-search="search">
                        <div class="search-input-close"><i data-feather="x"></i></div>
                        <ul class="search-list search-list-main"></ul>
                    </div>
                </li>
                <li class="nav-item dropdown dropdown-user"><a class="nav-link dropdown-toggle dropdown-user-link"
                        id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="user-nav d-sm-flex d-none"><span
                                class="user-name fw-bolder">{{ auth()->guard(ADMIN_GUARD_WEB)->user()->username }}</span><span
                                class="user-status">{{session('ROLE_TYPE')}}</span></div><span class="avatar"><img
                                class="round" src="{{ asset('assets/images/portrait/small/avatar-s-11.jpg') }}"
                                alt="avatar" height="40" width="40"><span class="avatar-status-online"></span></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                        <!-- <a class="dropdown-item" href="#"><i class="me-50" data-feather="user"></i> Profile</a> -->
                        <div class="dropdown-divider"></div>
                        <!-- <a class="dropdown-item" href="#"><i class="me-50" data-feather="settings"></i> Settings</a> -->
                        <a class="dropdown-item" href="#"
                            onclick="event.preventDefault();document.querySelector('#admin-logout-form').submit();">
                            <i class="me-50" data-feather="power"></i> Logout
                        </a>
                        <form id="admin-logout-form" onsubmit="return confirm('Are You Sure Logout ?')"
                            action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
            </ul>
        @endauth
    </div>
</nav>
