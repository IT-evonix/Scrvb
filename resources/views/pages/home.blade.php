@extends('layouts.app')

@section('title', 'Home | Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')
@section('meta_description', 'Symbiosis Centre for Research in Vaccines & Biologicals (SCRVB) advances vaccine and biological research through scientific innovation, specialized research infrastructure and industry–academia collaboration.')

@section('content')
    {{-- Hero --}}
    <section class="hero" aria-label="Advancing Research in Vaccines and Biologicals">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox hero__box">
                        <h1 class="hero__title">Advancing Research in Vaccines and Biologicals</h1>
                        <p class="hero__subtitle">Bridging scientific innovation, bioprocessing and translational research through industry–academia collaboration</p>
                        @include('partials.button', ['label' => 'Explore More', 'variant' => 'red', 'href' => route('about')])
                    </div>
                </div>
            </div>
        </div>
        <nav class="hero__social" aria-label="Follow SCRVB on social media">
            <a class="hero__social-link hero__social-link--facebook" href="#" aria-label="Facebook">
                <svg viewBox="0 0 29 29" aria-hidden="true">
                    <g transform="translate(-4 0)">
                        <path fill="#ffffff" d="M22.0075 15.9995L22.452 13.104H19.6735V11.225C19.6735 10.433 20.0615 9.6605 21.306 9.6605H22.569V7.1955C22.569 7.1955 21.423 7 20.327 7C18.039 7 16.5435 8.387 16.5435 10.8975V13.1045H14V16H16.5435V23H19.6735V16L22.0075 15.9995Z"/>
                    </g>
                </svg>
            </a>
            <a class="hero__social-link hero__social-link--instagram" href="#" aria-label="Instagram">
                <svg viewBox="0 0 29 29" aria-hidden="true">
                    <g transform="translate(-4 -41)">
                        <path fill="#ffffff" d="M18.9978 51.8952C16.7264 51.8952 14.8932 53.7285 14.8932 56C14.8932 58.2715 16.7264 60.1048 18.9978 60.1048C21.2693 60.1048 23.1025 58.2715 23.1025 56C23.1025 53.7285 21.2693 51.8952 18.9978 51.8952ZM18.9978 58.6678C17.5289 58.6678 16.3301 57.469 16.3301 56C16.3301 54.531 17.5289 53.3322 18.9978 53.3322C20.4668 53.3322 21.6656 54.531 21.6656 56C21.6656 57.469 20.4668 58.6678 18.9978 58.6678ZM23.2707 50.7705C22.7403 50.7705 22.312 51.1988 22.312 51.7291C22.312 52.2595 22.7403 52.6878 23.2707 52.6878C23.801 52.6878 24.2293 52.2615 24.2293 51.7291C24.2294 51.6032 24.2048 51.4784 24.1566 51.3621C24.1085 51.2457 24.0379 51.1399 23.9489 51.0509C23.8598 50.9618 23.7541 50.8912 23.6377 50.8431C23.5213 50.795 23.3966 50.7703 23.2707 50.7705ZM26.9991 56C26.9991 54.8953 27.0091 53.8005 26.9471 52.6978C26.885 51.4169 26.5928 50.2801 25.6562 49.3435C24.7176 48.4049 23.5829 48.1147 22.302 48.0526C21.1973 47.9906 20.1026 48.0006 18.9999 48.0006C17.8951 48.0006 16.8004 47.9906 15.6977 48.0526C14.4168 48.1147 13.2801 48.4069 12.3435 49.3435C11.4049 50.2821 11.1147 51.4169 11.0526 52.6978C10.9906 53.8025 11.0006 54.8973 11.0006 56C11.0006 57.1027 10.9906 58.1995 11.0526 59.3022C11.1147 60.5831 11.4069 61.7199 12.3435 62.6565C13.2821 63.5951 14.4168 63.8853 15.6977 63.9474C16.8024 64.0094 17.8971 63.9994 18.9999 63.9994C20.1046 63.9994 21.1993 64.0094 22.302 63.9474C23.5829 63.8853 24.7196 63.5931 25.6562 62.6565C26.5948 61.7179 26.885 60.5831 26.9471 59.3022C27.0111 58.1995 26.9991 57.1047 26.9991 56ZM25.238 60.7192C25.0919 61.0834 24.9157 61.3556 24.6336 61.6358C24.3514 61.918 24.0812 62.0941 23.717 62.2402C22.6643 62.6585 20.1646 62.5644 18.9978 62.5644C17.8311 62.5644 15.3294 62.6585 14.2767 62.2422C13.9125 62.0961 13.6403 61.92 13.3601 61.6378C13.078 61.3556 12.9018 61.0854 12.7557 60.7212C12.3395 59.6665 12.4335 57.1668 12.4335 56C12.4335 54.8332 12.3395 52.3315 12.7557 51.2788C12.9018 50.9146 13.078 50.6424 13.3601 50.3622C13.6423 50.082 13.9125 49.9039 14.2767 49.7578C15.3294 49.3415 17.8311 49.4356 18.9978 49.4356C20.1646 49.4356 22.6663 49.3415 23.719 49.7578C24.0832 49.9039 24.3554 50.08 24.6356 50.3622C24.9177 50.6444 25.0939 50.9146 25.24 51.2788C25.6562 52.3315 25.5622 54.8332 25.5622 56C25.5622 57.1668 25.6562 59.6665 25.238 60.7192Z"/>
                    </g>
                </svg>
            </a>
            <a class="hero__social-link hero__social-link--youtube" href="#" aria-label="YouTube">
                <svg viewBox="0 0 29 29" aria-hidden="true">
                    <g transform="translate(-4 -81)">
                        <path fill="#ffffff" d="M28 95.9397C28 95.8923 28 95.8384 27.998 95.7759C27.996 95.6014 27.992 95.4054 27.9879 95.1964C27.9719 94.5953 27.9438 93.9963 27.8996 93.4318C27.8393 92.654 27.7509 92.0055 27.6304 91.5186C27.5032 91.0105 27.2538 90.547 26.9073 90.1746C26.5607 89.8022 26.1291 89.5339 25.6556 89.3964C25.0871 89.2327 23.9741 89.1314 22.4071 89.0689C21.6618 89.0388 20.8643 89.0194 20.0667 89.0086C19.7875 89.0043 19.5283 89.0022 19.2953 89H18.7047C18.4717 89.0022 18.2125 89.0043 17.9333 89.0086C17.1357 89.0194 16.3382 89.0388 15.5929 89.0689C14.0259 89.1336 12.9109 89.2348 12.3444 89.3964C11.8707 89.5335 11.4389 89.8018 11.0923 90.1742C10.7458 90.5467 10.4965 91.0103 10.3696 91.5186C10.2471 92.0055 10.1607 92.654 10.1004 93.4318C10.0562 93.9963 10.0281 94.5953 10.0121 95.1964C10.006 95.4054 10.004 95.6014 10.002 95.7759C10.002 95.8384 10 95.8923 10 95.9397V96.0603C10 96.1077 10 96.1616 10.002 96.2241C10.004 96.3986 10.008 96.5946 10.0121 96.8036C10.0281 97.4047 10.0562 98.0037 10.1004 98.5682C10.1607 99.346 10.2491 99.9945 10.3696 100.481C10.6268 101.513 11.3821 102.328 12.3444 102.604C12.9109 102.767 14.0259 102.869 15.5929 102.931C16.3382 102.961 17.1357 102.981 17.9333 102.991C18.2125 102.996 18.4717 102.998 18.7047 103H19.2953C19.5283 102.998 19.7875 102.996 20.0667 102.991C20.8643 102.981 21.6618 102.961 22.4071 102.931C23.9741 102.866 25.0891 102.765 25.6556 102.604C26.6179 102.328 27.3732 101.516 27.6304 100.481C27.7529 99.9945 27.8393 99.346 27.8996 98.5682C27.9438 98.0037 27.9719 97.4047 27.9879 96.8036C27.994 96.5946 27.996 96.3986 27.998 96.2241C27.998 96.1616 28 96.1077 28 96.0603V95.9397ZM26.5536 96.0517C26.5536 96.097 26.5536 96.1465 26.5516 96.2047C26.5496 96.3727 26.5455 96.558 26.5415 96.7584C26.5275 97.3315 26.4993 97.9046 26.4571 98.4367C26.4029 99.1305 26.3266 99.6993 26.2321 100.081C26.1076 100.578 25.742 100.973 25.2799 101.104C24.858 101.225 23.7953 101.322 22.3509 101.38C21.6196 101.41 20.8321 101.429 20.0467 101.44C19.7714 101.444 19.5163 101.447 19.2873 101.447H18.7127L17.9533 101.44C17.1679 101.429 16.3824 101.41 15.6491 101.38C14.2047 101.319 13.14 101.225 12.7201 101.104C12.258 100.97 11.8924 100.578 11.7679 100.081C11.6734 99.6993 11.5971 99.1305 11.5429 98.4367C11.5007 97.9046 11.4746 97.3315 11.4585 96.7584C11.4525 96.558 11.4504 96.3706 11.4484 96.2047C11.4484 96.1465 11.4464 96.0948 11.4464 96.0517V95.9483C11.4464 95.903 11.4464 95.8535 11.4484 95.7953C11.4504 95.6273 11.4545 95.442 11.4585 95.2416C11.4725 94.6685 11.5007 94.0954 11.5429 93.5632C11.5971 92.8695 11.6734 92.3007 11.7679 91.9194C11.8924 91.4217 12.258 91.0274 12.7201 90.896C13.142 90.7753 14.2047 90.6784 15.6491 90.6202C16.3804 90.59 17.1679 90.5706 17.9533 90.5599C18.2286 90.5556 18.4837 90.5534 18.7127 90.5534H19.2873L20.0467 90.5599C20.8321 90.5706 21.6176 90.59 22.3509 90.6202C23.7953 90.6805 24.86 90.7753 25.2799 90.896C25.742 91.0295 26.1076 91.4217 26.2321 91.9194C26.3266 92.3007 26.4029 92.8695 26.4571 93.5632C26.4993 94.0954 26.5254 94.6685 26.5415 95.2416C26.5475 95.442 26.5496 95.6294 26.5516 95.7953C26.5516 95.8535 26.5536 95.9052 26.5536 95.9483V96.0517ZM17.2121 98.887L21.8728 95.9785L17.2121 93.113V98.887Z"/>
                    </g>
                </svg>
            </a>
        </nav>
    </section>

    {{-- About SCRVB --}}
    <section class="about" aria-labelledby="about-heading">
        <img class="about__swirl" src="{{ asset('images/swirl-lines.png') }}" alt="" width="589" height="294" aria-hidden="true">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox about__grid">
                        <div class="about__left">
                            <div class="about__intro">
                                <p class="about__kicker">Advancing Research in</p>
                                <h2 class="about__title" id="about-heading">Vaccines &amp; Biologicals</h2>
                                <span class="about__line" aria-hidden="true"></span>
                            </div>

                            <div class="about__media">
                                <figure class="about__photo">
                                    <img src="{{ asset('images/about-photo.png') }}" alt="Symbiosis International University and Serum Institute of India representatives at the MoU signing establishing SCRVB" width="857" height="450">
                                    <figcaption class="about__caption">Symbiosis International University (SIU) and Serum Institute of India Pvt. Ltd. (SIIPL) signed an MoU to establish the state-of-the-art Symbiosis Centre for Research on Vaccines and Biologicals (SCRVB)</figcaption>
                                </figure>

                                <span class="about__notch" aria-hidden="true"></span>

                                <div class="about__badge">
                                    <p class="about__badge-est">Established in<br> <strong>2025</strong></p>
                                    <p class="about__badge-uni">"Symbiosis International<br> (Deemed University)"</p>
                                </div>
                            </div>
                        </div>

                        <div class="about__right">
                            <h2 class="about__heading">About SCRVB</h2>
                            <p class="about__text">The Symbiosis Centre for Research in Vaccines &amp; Biologicals (SCRVB), established through an industry–academia collaboration between Serum Institute of India Pvt. Ltd. and Symbiosis International (Deemed University), is dedicated to advancing research in vaccines, biologicals and biopharmaceutical technologies.</p>
                            <p class="about__text">The Centre aims to facilitate collaborative research, technology development, bioprocessing, protein characterization and capacity building to address emerging scientific and industrial requirements.</p>
                            <div class="about__cta">
                                @include('partials.button', ['label' => 'Explore More', 'variant' => 'red', 'href' => route('about')])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision --}}
    <section class="vision" aria-label="The Vision of SCRVB">
        <img class="vision__bg" src="{{ asset('images/vision-bg.png') }}" alt="" width="1600" height="800" aria-hidden="true">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox vision__box">
                        <img class="vision__quotes" src="{{ asset('images/icons/quotes.svg') }}" alt="" width="84" height="84" aria-hidden="true">
                        <p class="vision__text"><span class="vision__lead">The Vision of SCRVB is</span><span class="vision__rest"> To advance vaccine and biological research through scientific innovation, specialized research infrastructure and industry–academia collaboration.</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Scientific Research Focus --}}
    <section class="focus" aria-labelledby="focus-heading">
        <span class="focus__glow" aria-hidden="true"></span>
        <img class="focus__texture focus__texture--1" src="{{ asset('images/virus-texture.png') }}" alt="" width="623" height="623" aria-hidden="true">
        <img class="focus__texture focus__texture--2" src="{{ asset('images/virus-texture-flip.png') }}" alt="" width="609" height="623" aria-hidden="true">
        <img class="focus__texture focus__texture--3" src="{{ asset('images/virus-texture-flip.png') }}" alt="" width="609" height="623" aria-hidden="true">
        <div class="focus__illustration">
            <img src="{{ asset('images/research-focus.webp') }}" alt="Scientific research illustration with a bioreactor, vaccine vial, microscope, DNA helix and protein structures" width="587" height="558">
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox focus__box">
                        <div class="focus__content">
                            <h2 class="focus__heading" id="focus-heading">Scientific Research Focus</h2>
                            <span class="focus__line" aria-hidden="true"></span>
                            <ul class="focus__items">
                                @foreach (config('site.focus_areas') as $area)
                                    <li class="focus__item">
                                        <span class="focus__circle">
                                            <img src="{{ asset('images/icons/'.$area['icon']) }}" alt="" width="46" height="46">
                                        </span>
                                        <span class="focus__label">{{ $area['label'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Industry Collaboration and R & D Support --}}
    <section class="industry" aria-labelledby="industry-heading">
        <img class="industry__virus" src="{{ asset('images/virus-object.webp') }}" alt="" width="260" height="493" aria-hidden="true">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox industry__box">
                        <h2 class="industry__title" id="industry-heading">Industry Collaboration and R &amp; D Support</h2>
                        <span class="industry__line" aria-hidden="true"></span>
                        <p class="industry__text">SCRVB envisages works with Biopharmaceutical and biotechnology industries to provide technical services, research support and collaborative R&amp;D for vaccine-related research and processes under “Industry Collaboration &amp; Research Support Model”</p>
                        <p class="industry__text">The objective of SCRVB is to bridge industry requirements with scientific expertise and specialized research infrastructure, to support vaccine and biopharmaceutical research and technology development.</p>

                        <div class="industry__cards">
                            @foreach (config('site.industry_cards') as $card)
                                <article class="industry-card">
                                    <span class="industry-card__icon">
                                        <img src="{{ asset('images/icons/'.$card['icon']) }}" alt="" width="60" height="60">
                                    </span>
                                    <div class="industry-card__body">
                                        <h3 class="industry-card__title">{{ $card['title'] }}</h3>
                                        <p class="industry-card__desc">{{ $card['description'] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="industry__cta">
                            @include('partials.button', ['label' => 'Collaborate with SCRVB', 'variant' => 'red', 'href' => route('contact'), 'class' => 'btn-scrvb--wide'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Facilities --}}
    <section class="facilities" aria-labelledby="facilities-heading">
        <img class="facilities__pattern facilities__pattern--1" src="{{ asset('images/hex-tile-90.png') }}" alt="" width="367" height="251" aria-hidden="true">
        <img class="facilities__pattern facilities__pattern--2" src="{{ asset('images/hex-tile-90.png') }}" alt="" width="367" height="251" aria-hidden="true">
        <img class="facilities__pattern facilities__pattern--3" src="{{ asset('images/hex-tile-90.png') }}" alt="" width="367" height="251" aria-hidden="true">
        <img class="facilities__microscope" src="{{ asset('images/facilities-microscope.png') }}" alt="" width="438" height="531" aria-hidden="true">

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox facilities__box">
                        <div class="facilities__header">
                            <p class="facilities__kicker">Cutting-Edge Instrumentation to</p>
                            <h2 class="facilities__title" id="facilities-heading">Drive Innovative Research and Development</h2>
                            <span class="facilities__line" aria-hidden="true"></span>
                            <p class="facilities__sub">State-of-the-art instruments supporting innovative research</p>
                        </div>

                        <a class="btn-scrvb btn-scrvb--teal facilities__cta" href="{{ route('facilities') }}">
                            <span>Explore More</span>
                            @include('partials.arrow-icon')
                        </a>

                        <div class="facilities__controls">
                            <button type="button" class="slider-arrow" data-carousel-prev="facilities" aria-label="Show previous facilities">
                                <img src="{{ asset('images/icons/arrow-prev-white.svg') }}" alt="" width="15" height="30">
                            </button>
                            <button type="button" class="slider-arrow" data-carousel-next="facilities" aria-label="Show next facilities">
                                <img src="{{ asset('images/icons/arrow-next-white.svg') }}" alt="" width="15" height="30">
                            </button>
                        </div>

                        <div class="facilities__viewport" data-carousel="facilities" aria-label="Facilities carousel">
                            <ul class="facilities__track" data-carousel-track>
                                @foreach (config('site.facilities') as $facility)
                                    <li class="facility-card" data-carousel-item>
                                        <img class="facility-card__img{{ $facility['fit'] === 'fill' ? ' facility-card__img--fill' : '' }}" src="{{ asset('images/'.$facility['image']) }}" alt="{{ $facility['label'] }}" width="258" height="304">
                                        <div class="facility-card__caption"><span>{{ $facility['label'] }}</span></div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- News & Updates --}}
    <section class="news" aria-labelledby="news-heading">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox news__box">
                        <h2 class="news__heading" id="news-heading">News &amp; Updates</h2>
                        <span class="news__line" aria-hidden="true"></span>

                        <div class="news__viewport" data-carousel="news" aria-label="News and updates carousel">
                            <ul class="news__track" data-carousel-track>
                                @foreach (config('site.news') as $item)
                                    <li class="news-card" data-carousel-item>
                                        <div class="news-card__media">
                                            <img class="news-card__img" src="{{ asset('images/'.$item['image']) }}" alt="{{ $item['title'] }}" width="397" height="236">
                                        </div>
                                        <h3 class="news-card__title">{{ $item['title'] }}</h3>
                                        <p class="news-card__desc">{{ $item['description'] }}</p>
                                        <a class="btn-scrvb{{ $item['button'] === 'red' ? '' : ' btn-scrvb--light' }}" href="{{ route('research') }}">
                                            <span>Explore More</span>
                                            @include('partials.arrow-icon')
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="news__nav">
                            <button type="button" class="slider-arrow" data-carousel-prev="news" aria-label="Show previous news">
                                <img src="{{ asset('images/icons/arrow-prev-grey.svg') }}" alt="" width="15" height="30">
                            </button>
                            <button type="button" class="slider-arrow" data-carousel-next="news" aria-label="Show next news">
                                <img src="{{ asset('images/icons/arrow-next-grey.svg') }}" alt="" width="15" height="30">
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @push('scripts')
        <script src="{{ asset('js/vendor/gsap.min.js') }}" defer></script>
        <script src="{{ asset('js/vendor/ScrollTrigger.min.js') }}" defer></script>
    @endpush
@endsection
