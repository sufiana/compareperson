<header class="navbar navbar-expand-lg navbar-light container d-block d-lg-flex" id="header-navbar">
    <a class="navbar-brand float-left float-lg-none" href="index.html" id="logo">
<!--        <img alt="" class="normal-logo logo-white" src="{{ asset('assets/themes') }}/img/logo.png" />-->
<!--        <img alt="" class="normal-logo logo-black" src="{{ asset('assets/themes') }}/img/logo-black.png" />-->
        PRIMA
    </a>
    <button aria-controls="navbar-ex1-collapse" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler float-right float-lg-none" data-target=".navbar-ex1-collapse" data-toggle="collapse" type="button">
        <span class="fa fa-bars"></span>
    </button>
    <ul class="nav navbar-nav ml-auto float-right float-lg-none" id="header-nav">
        <li class="dropdown profile-dropdown">
            <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                <img alt="" src="{{ asset('assets/themes') }}/img/samples/scarlet-159.png" />
                <span class="d-none d-md-block">{{ Auth::check() ? Auth::user()->username : '' }}</span><b class="caret"></b>
            </a>
            <ul class="dropdown-menu dropdown-menu-right">
                <li>
                    <a href="user-profile.html"><i class="fa fa-user"></i>Profile</a>
                </li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <li>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa fa-power-off"></i>{{ __('Logout') }}
                    </a>
                </li>
            </ul>
        </li>
        <li class="d-none d-sm-block">
            <a class="btn"><i class="fa fa-power-off"></i></a>
        </li>
    </ul>
</header>
