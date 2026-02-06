<?php /*<nav class="bg-white navbar navbar-vertical fixed-left navbar-expand-md navbar-light rtl_sidebar" id="sidenav-main">
    <div class="container-fluid">
        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main"
            aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Brand -->
        <a class="pt-0 navbar-brand" href="{{ route('home') }}" >
            <img src="{{ url('upload/'.$adminSetting->logo) }}" class="navbar-brand-img" alt="...">
        </a>
        <!-- User -->
        <ul class="nav align-items-center d-md-none">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="Image placeholder" src="{{ asset('upload') }}/default.jpg">
                        </span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class=" dropdown-header noti-title">
                        <h6 class="m-0 text-overflow">{{ __('Welcome!') }}</h6>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="ni ni-single-02"></i>
                        <span>{{ __('My profile') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i>
                        <span>{{ __('Logout') }}</span>
                    </a>
                </div>
            </li>
        </ul>
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
            <div class="navbar-collapse-header d-md-none">
                <div class="row">
                    <div class="col-6 collapse-brand">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('argon') }}/img/brand/blue.png">
                        </a>
                    </div>
                    <div class="col-6 collapse-close">
                        <button type="button" class="navbar-toggler" data-toggle="collapse"
                            data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                            aria-label="Toggle sidenav">
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
        <!-- Navigation -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('home') }}">
                        <i class="ni ni-tv-2 text-primary"></i> {{ __('Dashboard') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'facilities' ? 'active' : '' }}" href="{{ url('facilities') }}">
                        <i class="ni ni-spaceship text-info"></i> {{ __('Parking Facilities') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'vehicleType' ? 'active' : '' }}" href="{{ url('vehicle_type') }}">
                        <i class="ni ni-spaceship text-info"></i> {{ __('Vehicle Type') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'rateChartList' ? 'active' : '' }}" href="{{url('rate_chart') }}">
                        <i class="ni ni-single-copy-04 text-danger"></i> {{ __('Rate Chart') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'parkingOwner' ? 'active' : '' }}" href="{{ url('parkingOwner') }}">
                        <i class="ni ni-circle-08 text-danger"></i> {{ __('Parking Owner') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'parkingUser' ? 'active' : '' }}" href="{{ url('parkingUser') }}">
                        <i class="ni ni-single-02 text-success"></i> {{ __('Parking User') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'membership' ? 'active' : '' }}" href="{{ url('membership') }}">
                        <i class="ni ni-briefcase-24 text-warning"></i> {{ __('Membership') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'buyer_history' ? 'active' : '' }}" href="{{ url('membership_history') }}">
                        <i class="ni ni-cart text-info"></i> {{ __('Membership History') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('reports/*') ? 'active' : '' }}" href="#reportsSubmenu" data-toggle="collapse" aria-expanded="{{ request()->is('reports/*') ? 'true' : 'false' }}">
                        <i class="ni ni-chart-bar-32 text-primary"></i> {{ __('Reports') }}
                    </a>
                    <ul class="collapse list-unstyled ml-3 {{ request()->is('reports/*') ? 'show' : '' }}" id="reportsSubmenu">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/collection-report') ? 'active' : '' }}" href="{{ url('reports/collection-report') }}">
                                <i class="ni ni-money-coins text-success"></i> {{ __('Collection Report') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/parking-report') ? 'active' : '' }}" href="{{ url('reports/parking-report') }}">
                                <i class="ni ni-building text-primary"></i> {{ __('Parking Summary Report') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/expense-report') ? 'active' : '' }}" href="{{ url('reports/expense-report') }}">
                                <i class="ni ni-basket text-danger"></i> {{ __('Operator Expense Report') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/anpr-report') ? 'active' : '' }}" href="{{ url('reports/anpr-report') }}">
                                <i class="ni ni-camera-compact text-info"></i> {{ __('ANPR Comparison Report') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/enforcement-report') ? 'active' : '' }}" href="{{ url('reports/enforcement-report') }}">
                                <i class="ni ni-badge text-warning"></i> {{ __('Enforcement Report') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('reports/enforcement-summary-report') ? 'active' : '' }}" href="{{ url('reports/enforcement-summary-report') }}">
                                <i class="ni ni-paper-diploma text-success"></i> {{ __('Enforcement Summary Report') }}
                            </a>
                        </li>
                    </ul>
                </li>


                <!-- <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'pp' ? 'active' : '' }}" href="{{ url('pp') }}">
                        <i class="ni ni-world-2 text-primary"></i> {{ __('Privacy And policy ') }}
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'language' ? 'active' : '' }}" href="{{ url('languages') }}">
                        <i class="ni ni-diamond text-warning"></i> {{ __('Language') }}
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'template' ? 'active' : '' }}" href="{{ url('notification_template') }}">
                        <i class="ni ni-single-copy-04 text-danger"></i> {{ __('Notification Template') }}
                    </a>
                </li>
              
                <!-- <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'tc' ? 'active' : '' }}" href="{{ url('tc') }}">
                        <i class="ni ni-settings-gear-65 text-success"></i> {{ __('Terms and Condition') }}
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'faq' ? 'active' : '' }}" href="{{ url('faq') }}">
                        <i class="ni ni-settings-gear-65 text-success"></i> {{ __('FAQ') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'contactus' ? 'active' : '' }}" href="{{ url('contactus') }}">
                        <i class="ni ni-settings-gear-65 text-success"></i> {{ __('Contact Us') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'website_content' ? 'active' : '' }}" href="{{ url('website_content') }}">
                        <i class="ni ni-settings-gear-65 text-success"></i> {{ __('Website Content') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'setting' ? 'active' : '' }}" href="{{ url('setting') }}">
                        <i class="ni ni-settings-gear-65 text-success"></i> {{ __('Setting') }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav> */?>

<nav class="bg-white navbar navbar-vertical fixed-left navbar-expand-md navbar-light rtl_sidebar" id="sidenav-main">
    <div class="container-fluid">
        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main"
            aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Brand -->
        <a class="pt-0 navbar-brand" href="{{ route('home') }}" >
            <img src="{{ url('upload/'.$adminSetting->logo) }}" class="navbar-brand-img" alt="...">
        </a>
        <!-- User -->
        <ul class="nav align-items-center d-md-none">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="Image placeholder" src="{{ asset('upload') }}/default.jpg">
                        </span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class=" dropdown-header noti-title">
                        <h6 class="m-0 text-overflow">{{ __('Welcome!') }}</h6>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="ni ni-single-02"></i>
                        <span>{{ __('My profile') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i>
                        <span>{{ __('Logout') }}</span>
                    </a>
                </div>
            </li>
        </ul>
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
            <div class="navbar-collapse-header d-md-none">
                <div class="row">
                    <div class="col-6 collapse-brand">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('argon') }}/img/brand/blue.png">
                        </a>
                    </div>
                    <div class="col-6 collapse-close">
                        <button type="button" class="navbar-toggler" data-toggle="collapse"
                            data-target="#sidenav-collapse-main" aria-controls="sidenav-main" aria-expanded="false"
                            aria-label="Toggle sidenav">
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Dynamic Admin Menu Navigations By Role -->
            <ul class="navbar-nav">
                {{-- Show Admin Menus only if user has permission --}}
                @if(auth()->user()->hasRole('Super Admin'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('menus') ? 'active' : '' }}" href="/menus">
                        <i class="fas fa-bars text-primary"></i>  Admin Menus
                    </a>
                </li>
                @endif

                @foreach($menus as $menu)
                    @php
                        $menuRoute = is_string($menu->route) ? trim($menu->route, '/') : '#';
                        $isActiveMenu = request()->is($menuRoute) || ($menu->submenus->count() && request()->is($menuRoute.'/*'));
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $isActiveMenu ? 'active' : '' }}" 
                        href="{{ $menuRoute !== '#' ? url($menuRoute) : '#' }}" 
                        @if($menu->submenus->count()) data-toggle="collapse" data-target="#submenu-{{ $menu->id }}" aria-expanded="{{ $isActiveMenu ? 'true' : 'false' }}" @endif>
                            <i class="{{ $menu->icon }}"></i> {{ __($menu->name) }}
                        </a>

                        @if($menu->submenus->count())
                            <ul class="collapse list-unstyled ml-3 {{ $isActiveMenu ? 'show' : '' }}" id="submenu-{{ $menu->id }}">
                                @foreach($menu->submenus as $submenu)
                                    @php 
                                        $submenuRoute = is_string($submenu->route) ? trim($submenu->route, '/') : '#';
                                    @endphp
                                    <li class="nav-item">
                                        <a class="nav-link {{ request()->is($submenuRoute) ? 'active' : '' }}" 
                                        href="{{ $submenuRoute !== '#' ? url($submenuRoute) : '#' }}">
                                            <i class="{{ $submenu->icon }}"></i> {{ __($submenu->name) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
