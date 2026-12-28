@extends('layouts.app')

@section('title', $item['title'].' | News &amp; Events | Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')
@section('meta_description', $item['description'])

@section('content')
    <section class="contact-banner" aria-labelledby="news-detail-hero-title">
        <div class="contact-banner__inner">
            <img class="contact-banner__art" src="{{ asset('images/contact-banner-art.png') }}" alt="" width="2048" height="768" aria-hidden="true">
            <span class="contact-banner__fade" aria-hidden="true"></span>
            <h1 class="contact-banner__title" id="news-detail-hero-title">News &amp; Events</h1>
            <p class="contact-banner__text">Stay informed with the latest news, research updates and upcoming events from SCRVB.</p>
        </div>
    </section>

    <section class="news-detail" aria-label="{{ $item['title'] }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox news-detail__layout">
                        <article class="news-detail__main">
                            <div class="news-detail__media">
                                <span class="news-card__badge news-card__badge--{{ $item['badge_class'] }}">{{ $item['type'] }}</span>
                                <img src="{{ asset('images/'.$item['image']) }}" alt="{{ $item['title'] }}" width="794" height="472">
                            </div>

                            <h2 class="news-detail__title">{{ $item['title'] }}</h2>

                            @foreach ($item['body'] as $paragraph)
                                <p class="{{ $loop->first ? 'news-detail__lead' : 'news-detail__paragraph' }}">{{ $paragraph }}</p>
                            @endforeach

                            <div class="news-detail__highlights">
                                <h3 class="news-detail__highlights-title">Key Highlights</h3>
                                <ul class="news-detail__highlights-list">
                                    @foreach ($item['highlights'] as $highlight)
                                        <li class="news-detail__highlight">
                                            <span class="news-detail__highlight-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                                    <path d="M20 6 9 17l-5-5"/>
                                                </svg>
                                            </span>
                                            <span>{{ $highlight }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>

                        <aside class="news-detail__sidebar" aria-label="Event information">
                            <div class="news-detail__card news-detail__info">
                                <h2 class="news-detail__card-title">Event Details</h2>
                                <div class="news-detail__info-list">
                                    <div class="news-detail__info-row">
                                        <span class="news-detail__info-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                                <path d="M8 2v4"/>
                                                <path d="M16 2v4"/>
                                                <rect width="18" height="18" x="3" y="4" rx="2"/>
                                                <path d="M3 10h18"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="news-detail__info-label">Event Date</span>
                                            <span class="news-detail__info-value">{{ $item['date'] }}</span>
                                        </div>
                                    </div>

                                    <div class="news-detail__info-row">
                                        <span class="news-detail__info-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                                <circle cx="12" cy="12" r="10"/>
                                                <polyline points="12 6 12 12 16 14"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="news-detail__info-label">Event Time</span>
                                            <span class="news-detail__info-value">{{ $item['time'] }}</span>
                                        </div>
                                    </div>

                                    <div class="news-detail__info-row">
                                        <span class="news-detail__info-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                                <circle cx="12" cy="10" r="3"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <span class="news-detail__info-label">Event Location</span>
                                            <span class="news-detail__info-value">{{ $item['location'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="news-detail__card news-detail__recent">
                                <h2 class="news-detail__card-title">Recent Events &amp; News</h2>
                                <ul class="news-detail__recent-list">
                                    @foreach ($recent as $recentItem)
                                        <li class="news-detail__recent-item">
                                            <a class="news-detail__recent-link{{ $recentItem['slug'] === $item['slug'] ? ' is-current' : '' }}" href="{{ route('news-events.show', $recentItem['slug']) }}"@if ($recentItem['slug'] === $item['slug']) aria-current="page" @endif>
                                                <img class="news-detail__recent-img" src="{{ asset('images/'.$recentItem['image']) }}" alt="" width="68" height="48" aria-hidden="true">
                                                <span class="news-detail__recent-content">
                                                    <span class="news-detail__recent-badge news-detail__recent-badge--{{ $recentItem['badge_class'] }}">{{ $recentItem['type'] }}</span>
                                                    <span class="news-detail__recent-title">{{ $recentItem['title'] }}</span>
                                                    <span class="news-detail__recent-date">{{ $recentItem['date'] }}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="news-detail__card news-detail__follow">
                                <h2 class="news-detail__card-title">Follow Us On</h2>
                                <div class="news-detail__social">
                                    <a class="news-detail__social-link" href="#" aria-label="Facebook">
                                        <svg viewBox="0 0 34 34" aria-hidden="true">
                                            <circle cx="17" cy="17" r="17" fill="currentColor"/>
                                            <path d="M18.3333 18.625H21V15.625H18.3333V14.125C18.3333 13.3525 18.3333 12.625 19.8571 12.625H21V10.105C20.7516 10.0728 19.8137 10 18.8232 10C16.7547 10 15.2857 11.2427 15.2857 13.525V15.625H13V18.625H15.2857V25H18.3333V18.625Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <a class="news-detail__social-link" href="#" aria-label="LinkedIn">
                                        <svg viewBox="42 0 35 34" aria-hidden="true">
                                            <ellipse cx="59.5" cy="17" rx="17.5" ry="17" fill="currentColor"/>
                                            <path d="M58.5717 14.2268H61.3573V15.6143C61.7585 14.8163 62.7875 14.0993 64.3333 14.0993C67.2965 14.0993 68 15.6878 68 18.6023V24H65V19.266C65 17.6062 64.5988 16.6703 63.5773 16.6703C62.1605 16.6703 61.5717 17.679 61.5717 19.2653V24H58.5717V14.2268ZM53.4275 23.8725H56.4275V14.0993H53.4275V23.8725ZM56.8573 10.9125C56.8574 11.164 56.8075 11.4129 56.7105 11.6449C56.6136 11.877 56.4715 12.0874 56.2925 12.264C56.113 12.4426 55.9 12.5841 55.6658 12.6803C55.4316 12.7766 55.1807 12.8257 54.9275 12.825C54.4172 12.8239 53.9277 12.6227 53.564 12.2648C53.3857 12.0875 53.2441 11.8768 53.1474 11.6448C53.0506 11.4127 53.0005 11.1639 53 10.9125C53 10.4048 53.2025 9.91875 53.5648 9.56025C53.9275 9.20091 54.4176 8.99953 54.9283 9C55.4397 9 55.9302 9.20175 56.2925 9.56025C56.6547 9.91875 56.8573 10.4048 56.8573 10.9125Z" fill-rule="evenodd" clip-rule="evenodd" fill="white"/>
                                        </svg>
                                    </a>
                                    <a class="news-detail__social-link" href="#" aria-label="X">
                                        <svg viewBox="85 0 34 34" aria-hidden="true">
                                            <circle cx="102" cy="17" r="17" fill="currentColor"/>
                                            <path d="M106.812 10H109.113L104.088 15.9297L110 24H105.371L101.744 19.1064L97.5971 24H95.2946L100.669 17.6554L95 10.0011H99.7464L103.021 14.4732L106.812 10ZM106.004 22.5788H107.279L99.05 11.3473H97.6829L106.004 22.5788Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <a class="news-detail__social-link" href="#" aria-label="YouTube">
                                        <svg viewBox="127 0 35 34" aria-hidden="true">
                                            <ellipse cx="144.5" cy="17" rx="17.5" ry="17" fill="currentColor"/>
                                            <path d="M142.6 20.2857L147.53 17.5L142.6 14.7143V20.2857ZM153.582 13.015C153.705 13.4514 153.791 14.0364 153.848 14.7793C153.914 15.5221 153.943 16.1629 153.943 16.72L154 17.5C154 19.5336 153.848 21.0286 153.582 21.985C153.344 22.8207 152.793 23.3593 151.938 23.5914C151.492 23.7121 150.675 23.7957 149.421 23.8514C148.186 23.9164 147.056 23.9443 146.01 23.9443L144.5 24C140.519 24 138.04 23.8514 137.062 23.5914C136.207 23.3593 135.656 22.8207 135.418 21.985C135.295 21.5486 135.209 20.9636 135.152 20.2207C135.086 19.4779 135.057 18.8371 135.057 18.28L135 17.5C135 15.4664 135.152 13.9714 135.418 13.015C135.656 12.1793 136.207 11.6407 137.062 11.4086C137.508 11.2879 138.325 11.2043 139.579 11.1486C140.814 11.0836 141.944 11.0557 142.989 11.0557L144.5 11C148.481 11 150.96 11.1486 151.938 11.4086C152.793 11.6407 153.344 12.1793 153.582 13.015Z" fill="white"/>
                                        </svg>
                                    </a>
                                    <a class="news-detail__social-link" href="#" aria-label="Instagram">
                                        <svg viewBox="170 0 34 34" aria-hidden="true">
                                            <circle cx="187" cy="17" r="17" fill="currentColor"/>
                                            <path d="M191 8C193.76 8 196 10.24 196 13V21C196 23.76 193.76 26 191 26H183C180.24 26 178 23.76 178 21V13C178 10.24 180.24 8 183 8H187H191Z" fill="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
                                            <path d="M187 13C189.21 13 191 14.79 191 17C191 19.21 189.21 21 187 21C184.79 21 183 19.21 183 17C183 14.79 184.79 13 187 13Z" fill="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
                                            <circle cx="192" cy="12" r="1.5" fill="white"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </aside>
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
