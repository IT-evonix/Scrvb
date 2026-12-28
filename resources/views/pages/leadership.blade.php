@extends('layouts.app')

@section('title', $leader['title'].' | Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')
@section('meta_description', $leader['meta_description'])

@section('content')
    {{-- Banner --}}
    <section class="contact-banner" aria-labelledby="leader-page-title">
        <div class="contact-banner__inner">
            <img class="contact-banner__art" src="{{ asset('images/contact-banner-art.png') }}" alt="" width="2048" height="768" aria-hidden="true">
            <span class="contact-banner__fade" aria-hidden="true"></span>
            <h1 class="contact-banner__title" id="leader-page-title">{{ $leader['title'] }}</h1>
            <p class="contact-banner__text">{{ $leader['banner_text'] }}</p>
        </div>
    </section>

    {{-- Profile overview --}}
    <section class="leader" aria-labelledby="leader-name">
        <img class="leader__texture" src="{{ asset('images/virus-texture.png') }}" alt="" width="626" height="626" aria-hidden="true">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox leader__grid">
                        <aside class="leader__aside">
                            <figure class="leader__portrait">
                                <img class="leader__img" src="{{ asset($leader['image']) }}" alt="{{ $leader['image_alt'] }}" width="900" height="1125">
                            </figure>
                        </aside>

                        <div class="leader__content">
                            <h2 class="leader__name" id="leader-name">{{ $leader['name'] }}</h2>
                            <p class="leader__role">{{ $leader['designation'] }}</p>
                            <p class="leader__lead">{{ $leader['lead'] }}</p>

                            <blockquote class="leader__quote">
                                <img class="leader__quote-icon" src="{{ asset('images/icons/quotes.svg') }}" alt="" width="42" height="42" aria-hidden="true">
                                <p class="leader__quote-text">{{ $leader['quote'] }}</p>
                            </blockquote>

                            <div class="leader__actions">
                                @include('partials.button', ['label' => 'Contact SCRVB', 'variant' => 'red', 'href' => route('contact')])
                                @include('partials.button', ['label' => 'Meet Our Faculty', 'variant' => 'teal', 'href' => route('faculty')])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Leadership message --}}
    <section class="leader-message" aria-labelledby="leader-message-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox">
                        <div class="leader-message__main">
                            <h2 class="leader-message__title" id="leader-message-title">{{ $leader['message_heading'] }}</h2>
                            <span class="leader-message__line" aria-hidden="true"></span>

                            @foreach ($leader['message'] as $paragraph)
                                <p class="leader-message__text">{{ $paragraph }}</p>
                            @endforeach

                            <p class="leader-message__sign">
                                <span class="leader-message__sign-name">{{ $leader['name'] }}</span>
                                <span class="leader-message__sign-role">{{ $leader['designation'] }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Call to action --}}
    <section class="leader-cta" aria-labelledby="leader-cta-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox leader-cta__box">
                        <div class="leader-cta__content">
                            <h2 class="leader-cta__title" id="leader-cta-title">Let's advance vaccine research together</h2>
                            <p class="leader-cta__text">Partner with SCRVB on collaborative research, technical services and capacity building.</p>
                        </div>
                        <div class="leader-cta__actions">
                            @include('partials.button', ['label' => 'Collaborate with SCRVB', 'variant' => 'light', 'href' => route('contact'), 'class' => 'btn-scrvb--wide'])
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
