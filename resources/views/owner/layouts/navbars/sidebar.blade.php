<nav class="navbar navbar-vertical fixed-left navbar-expand-md navbar-light bg-white rtl_sidebar" id="sidenav-main">
    <div class="container-fluid">
        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#sidenav-collapse-main"
            aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Brand -->
        <a class="navbar-brand pt-0" href="{{ url('owner/logout') }}" >
            <img src="{{ url('upload/'.$adminSetting->logo) }}" class="navbar-brand-img" alt="...">
        </a>
        <!-- User -->
        <ul class="nav align-items-center d-md-none">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <div class="media align-items-center">
                        <span class="avatar avatar-sm rounded-circle">
                            <img alt="Image placeholder" src="{{url('upload/',Auth::guard('owner')->user()->image )}}">
                        </span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class=" dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ __('Welcome!') }}</h6>
                    </div>
                    <a href="{{ url('owner/profile') }}" class="dropdown-item">
                        <i class="ni ni-single-02"></i>
                        <span>{{ __('My profile') }}</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ url('owner/logout') }}" class="dropdown-item">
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
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ $activePage == 'dashboard' ? 'active' : '' }}" href="{{ url('owner/dashboard') }}">
                        <i class="ni ni-tv-2 text-primary"></i> {{ __('Dashboard') }}
                    </a>
                </li>
                <li class="nav-item">
                        <a class="nav-link  {{ $activePage == 'bookuser' ? 'active' : '' }}" href="{{ url('owner/bookuser') }}">
                <i class="ni ni-bus-front-12 text-warning"></i> {{ __('Booked User') }}
                </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'space_zone' ? 'active' : '' }}" href="{{ url('owner/space_zone') }}">
                        <i class="ni ni-single-02 text-success"></i> {{ __('Space Zone') }}
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" href="javascript:;" data-toggle="collapse" data-target="#submenu-35" aria-expanded="false">
                        <i class="fas fa-parking text-info"></i> Parking Spaces
                    </a>
                    <ul class="list-unstyled ml-3 collapse " id="submenu-35" style="">
                        <li class="nav-item">
                            <a class="nav-link  {{ $activePage == 'spaces' ? 'active' : '' }}" href="{{ url('owner/spaces') }}">
                                <i class="fa fa-home"></i> Parking Spaces
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  {{ $activePage == 'space_zone' ? 'active' : '' }}" href="{{ url('owner/space_zone') }}">
                                <i class="ni ni-single-02 text-success"></i> {{ __('Space Zone/Floor Details') }}
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'spaces' ? 'active' : '' }}" href="{{ url('owner/spaces') }}">
                        <i class="ni fas fa-parking"></i> {{ __('Parking Space') }}
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'vehicle-type' ? 'active' : '' }}" href="{{ url('owner/vehicle-type') }}">
                        <i class="fas fa-car text-success"></i> {{ __('Vehicle Type') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'rate-card' ? 'active' : '' }}" href="{{ url('owner/rate-card') }}">
                        <i class="ni ni-single-copy-04 text-danger"></i> {{ __('Rate Card') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'transaction' ? 'active' : '' }}" href="{{ url('owner/transaction') }}">
                        <i class="ni ni-briefcase-24 text-primary"></i> {{ __('Transactions') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'cash-collection' ? 'active' : '' }}" href="{{ url('owner/cash-collection') }}">
                        <i class="fas fa-hand-holding-usd text-success"></i> {{ __('Cash Collection') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'security' ? 'active' : '' }}" href="{{ route('security.index') }}">
                        <i class="ni ni-spaceship text-info"></i> {{ __('Security Guard') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'membership' ? 'active' : '' }}" href="{{ url('owner/membership') }}">
                        <i class="ni ni-circle-08 text-danger"></i> {{ __('Membership') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'membership_history' ? 'active' : '' }}" href="{{ url('owner/membership_history') }}">
                        <i class="ni ni-single-copy-04 text-info"></i> {{ __('Membership History') }}
                    </a>
                </li>
            
                <!-- <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'transection' ? 'active' : '' }}" href="{{ url('owner/transection') }}">
                        <i class="ni ni-briefcase-24 text-warning"></i> {{ __('Transaction') }}
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'parkingimages' ? 'active' : '' }}" href="{{ url('owner/parkingimages') }}">
                        <i class="ni ni-image text-info"></i> {{ __('Images') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link  {{ $activePage == 'review' ? 'active' : '' }}" href="{{ url('owner/review') }}">
                        <i class="ni ni-satisfied text-dark"></i> {{ __('Review') }}
                    
                    </a>
                </li>
                <li class="nav-item">
                        <a class="nav-link  {{ $activePage == 'setting' ? 'active' : '' }}" href="{{ url('owner/setting') }}">
                <i class="ni ni-settings-gear-65 text-success"></i> {{ __('Settings') }}
                </a>
                </li>
            </ul>
        </div>
    </div>
</nav>