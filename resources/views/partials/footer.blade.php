<footer class="site-footer">
    <div class="footer-red">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox footer-red__inner">
                        <a class="footer-logo" href="{{ route('home') }}" aria-label="SCRVB – Home">
                            <img src="{{ asset('images/logo.png') }}" alt="Symbiosis Centre for Research in Vaccines and Biologicals" width="609" height="63">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <img class="footer-red__decor" src="{{ asset('images/footer-decor.png') }}" alt="" width="88" height="109" aria-hidden="true">
    </div>

    <div class="footer-main">
        <div class="footer-main__faint" aria-hidden="true">
            <img class="footer-main__faint-img footer-main__faint-img--1" src="{{ asset('images/footer-faint.jpg') }}" alt="" width="1070" height="602">
            <img class="footer-main__faint-img footer-main__faint-img--2" src="{{ asset('images/footer-faint.jpg') }}" alt="" width="1070" height="602">
        </div>
        <div class="footer-main__fade" aria-hidden="true"></div>
        <div class="footer-main__left" aria-hidden="true">
            <img class="footer-hex footer-hex--1" src="{{ asset('images/footer-hex.png') }}" alt="" width="242" height="353">
            <img class="footer-hex footer-hex--2" src="{{ asset('images/footer-hex.png') }}" alt="" width="242" height="353">
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox footer-main__box">
                        <div class="footer-contact">
                            <div class="footer-address">
                                <img class="footer-address__icon" src="{{ asset('images/icons/pin-white.svg') }}" alt="" width="21" height="28">
                                <p class="footer-address__text">{{ config('site.contact.address') }}</p>
                            </div>

                            <div class="footer-map">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.773688163057!2d73.72652967372086!3d18.539126368609857!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bddd711d91a7%3A0x3237bf0430dace6f!2sSymbiosis%20Medical%20College%20for%20Women%20(SMCW)!5e0!3m2!1sen!2sin!4v1798016084468!5m2!1sen!2sin"
                                    width="328"
                                    height="169"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    title="Google Map showing the location of Symbiosis Medical College for Women (SMCW), Lavale, Pune"
                                ></iframe>
                            </div>

                            <div class="footer-info">
                                <div class="footer-info__row">
                                    <span class="footer-info__icon"><img src="{{ asset('images/icons/mail-white.svg') }}" alt="" width="19" height="15"></span>
                                    <a href="mailto:{{ config('site.contact.email') }}">{{ config('site.contact.email') }}</a>
                                </div>
                                <div class="footer-info__row">
                                    <span class="footer-info__icon"><img src="{{ asset('images/icons/topbar-phone.svg') }}" alt="" width="17" height="17"></span>
                                    <a href="{{ config('site.contact.phone_href') }}">{{ config('site.contact.phone') }}</a>
                                </div>
                            </div>

                            <div class="footer-social">
                                <a class="footer-social__link" href="#" aria-label="Facebook">
                                    <svg viewBox="0 0 34 34" aria-hidden="true">
                                        <circle cx="17" cy="17" r="17" fill="#2E2E2E"/>
                                        <path d="M18.3333 18.625H21V15.625H18.3333V14.125C18.3333 13.3525 18.3333 12.625 19.8571 12.625H21V10.105C20.7516 10.0728 19.8137 10 18.8232 10C16.7547 10 15.2857 11.2427 15.2857 13.525V15.625H13V18.625H15.2857V25H18.3333V18.625Z" fill="white"/>
                                    </svg>
                                </a>
                                <a class="footer-social__link footer-social__link--wide" href="#" aria-label="LinkedIn">
                                    <svg viewBox="42 0 35 34" aria-hidden="true">
                                        <ellipse cx="59.5" cy="17" rx="17.5" ry="17" fill="#2E2E2E"/>
                                        <path d="M58.5717 14.2268H61.3573V15.6143C61.7585 14.8163 62.7875 14.0993 64.3333 14.0993C67.2965 14.0993 68 15.6878 68 18.6023V24H65V19.266C65 17.6062 64.5988 16.6703 63.5773 16.6703C62.1605 16.6703 61.5717 17.679 61.5717 19.2653V24H58.5717V14.2268ZM53.4275 23.8725H56.4275V14.0993H53.4275V23.8725ZM56.8573 10.9125C56.8574 11.164 56.8075 11.4129 56.7105 11.6449C56.6136 11.877 56.4715 12.0874 56.2925 12.264C56.113 12.4426 55.9 12.5841 55.6658 12.6803C55.4316 12.7766 55.1807 12.8257 54.9275 12.825C54.4172 12.8239 53.9277 12.6227 53.564 12.2648C53.3857 12.0875 53.2441 11.8768 53.1474 11.6448C53.0506 11.4127 53.0005 11.1639 53 10.9125C53 10.4048 53.2025 9.91875 53.5648 9.56025C53.9275 9.20091 54.4176 8.99953 54.9283 9C55.4397 9 55.9302 9.20175 56.2925 9.56025C56.6547 9.91875 56.8573 10.4048 56.8573 10.9125Z" fill-rule="evenodd" clip-rule="evenodd" fill="white"/>
                                    </svg>
                                </a>
                                <a class="footer-social__link" href="#" aria-label="X">
                                    <svg viewBox="85 0 34 34" aria-hidden="true">
                                        <circle cx="102" cy="17" r="17" fill="#2E2E2E"/>
                                        <path d="M106.812 10H109.113L104.088 15.9297L110 24H105.371L101.744 19.1064L97.5971 24H95.2946L100.669 17.6554L95 10.0011H99.7464L103.021 14.4732L106.812 10ZM106.004 22.5788H107.279L99.05 11.3473H97.6829L106.004 22.5788Z" fill="white"/>
                                    </svg>
                                </a>
                                <a class="footer-social__link footer-social__link--wide" href="#" aria-label="YouTube">
                                    <svg viewBox="127 0 35 34" aria-hidden="true">
                                        <ellipse cx="144.5" cy="17" rx="17.5" ry="17" fill="#2E2E2E"/>
                                        <path d="M142.6 20.2857L147.53 17.5L142.6 14.7143V20.2857ZM153.582 13.015C153.705 13.4514 153.791 14.0364 153.848 14.7793C153.914 15.5221 153.943 16.1629 153.943 16.72L154 17.5C154 19.5336 153.848 21.0286 153.582 21.985C153.344 22.8207 152.793 23.3593 151.938 23.5914C151.492 23.7121 150.675 23.7957 149.421 23.8514C148.186 23.9164 147.056 23.9443 146.01 23.9443L144.5 24C140.519 24 138.04 23.8514 137.062 23.5914C136.207 23.3593 135.656 22.8207 135.418 21.985C135.295 21.5486 135.209 20.9636 135.152 20.2207C135.086 19.4779 135.057 18.8371 135.057 18.28L135 17.5C135 15.4664 135.152 13.9714 135.418 13.015C135.656 12.1793 136.207 11.6407 137.062 11.4086C137.508 11.2879 138.325 11.2043 139.579 11.1486C140.814 11.0836 141.944 11.0557 142.989 11.0557L144.5 11C148.481 11 150.96 11.1486 151.938 11.4086C152.793 11.6407 153.344 12.1793 153.582 13.015Z" fill="white"/>
                                    </svg>
                                </a>
                                <a class="footer-social__link" href="#" aria-label="Instagram">
                                    <svg viewBox="170 0 34 34" aria-hidden="true">
                                        <circle cx="187" cy="17" r="17" fill="#2E2E2E"/>
                                        <path d="M191 8C193.76 8 196 10.24 196 13V21C196 23.76 193.76 26 191 26H183C180.24 26 178 23.76 178 21V13C178 10.24 180.24 8 183 8H187H191Z" fill="#2E2E2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
                                        <path d="M187 13C189.21 13 191 14.79 191 17C191 19.21 189.21 21 187 21C184.79 21 183 19.21 183 17C183 14.79 184.79 13 187 13Z" fill="#2E2E2E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
                                        <circle cx="192" cy="12" r="1.5" fill="white"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="footer-menus">
                            @foreach (config('site.footer_menus') as $menu)
                                <div class="footer-col">
                                    <h2 class="footer-col__title">{{ $menu['title'] }}</h2>
                                    <span class="footer-col__line" aria-hidden="true"></span>
                                    <ul class="footer-links">
                                        @foreach ($menu['links'] as $link)
                                            @php($href = isset($link['route']) ? route($link['route']) : $link['url'])
                                            <li>
                                                <a href="{{ $href }}">
                                                    <img src="{{ asset('images/icons/chevron-white.svg') }}" alt="" width="5" height="8">
                                                    <span>{{ $link['label'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox footer-bottom__inner">
                        <p class="footer-bottom__copy">Copyright ©2026 SCRVB. All rights reserved.</p>
                        <div class="footer-bottom__credit">
                            <span>Crafted by</span>
                            <img src="{{ asset('images/evonax.png') }}" alt="Evonax" width="87" height="21">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
