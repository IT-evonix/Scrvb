<header class="site-header-wrap">
    <div class="topbar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox topbar__inner">
                        <a class="topbar__pill topbar__pill--mail" href="mailto:{{ config('site.contact.email') }}">
                            <img src="{{ asset('images/icons/mail-white.svg') }}" alt="" width="19" height="15">
                            <span>{{ config('site.contact.email') }}</span>
                        </a>
                        <a class="topbar__pill topbar__pill--phone" href="{{ config('site.contact.phone_href') }}">
                            <img src="{{ asset('images/icons/topbar-phone.svg') }}" alt="" width="17" height="17">
                            <span>{{ config('site.contact.phone') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="site-header" id="site-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox site-header__inner">
                        <a class="site-logo" href="{{ route('home') }}" aria-label="SCRVB – Home">
                            <img src="{{ asset('images/logo.png') }}" alt="Symbiosis Centre for Research in Vaccines and Biologicals" width="559" height="58">
                        </a>

                        <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation menu">
                            <span class="nav-toggle__bar"></span>
                            <span class="nav-toggle__bar"></span>
                            <span class="nav-toggle__bar"></span>
                        </button>

                        <nav class="main-nav" id="main-nav" aria-label="Primary navigation">
                            <ul class="main-nav__list">
                                @foreach (config('site.nav') as $item)
                                    @php($isActive = request()->routeIs($item['route']))
                                    <li class="main-nav__item">
                                        <a href="{{ route($item['route']) }}"
                                           class="main-nav__link{{ $isActive ? ' is-active' : '' }}"
                                           @if ($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
