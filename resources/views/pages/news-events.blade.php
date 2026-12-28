@extends('layouts.app')

@section('title', 'News &amp; Events | Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')
@section('meta_description', 'Stay updated with the latest news and events from the Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB).')

@section('content')
    <section class="contact-banner" aria-labelledby="news-events-title">
        <div class="contact-banner__inner">
            <img class="contact-banner__art" src="{{ asset('images/contact-banner-art.png') }}" alt="" width="2048" height="768" aria-hidden="true">
            <span class="contact-banner__fade" aria-hidden="true"></span>
            <h1 class="contact-banner__title" id="news-events-title">News &amp; Events</h1>
            <p class="contact-banner__text">Stay informed with the latest news, research updates and upcoming events from SCRVB.</p>
        </div>
    </section>

    <section class="news-listing" aria-label="News and events listing">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox">
                        <ul class="news-listing__grid">
                            @foreach ($items as $item)
                                <li class="news-card">
                                    <div class="news-card__media">
                                        <span class="news-card__badge news-card__badge--{{ $item['badge_class'] }}">{{ $item['badge'] }}</span>
                                        <img class="news-card__img" src="{{ asset('images/'.$item['image']) }}" alt="{{ $item['title'] }}" width="397" height="236">
                                    </div>
                                    <h3 class="news-card__title">{{ $item['title'] }}</h3>
                                    <p class="news-card__desc">{{ $item['description'] }}</p>
                                    <a class="btn-scrvb{{ $item['button'] === 'red' ? '' : ' btn-scrvb--light' }}" href="{{ $item['url'] }}">
                                        <span>Explore More</span>
                                        @include('partials.arrow-icon')
                                    </a>
                                </li>
                            @endforeach
                        </ul>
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
