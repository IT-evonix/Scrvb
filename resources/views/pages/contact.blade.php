@extends('layouts.app')

@section('title', 'Contact Us | Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')
@section('meta_description', 'Get in touch with the Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB) for inquiries, research collaborations and assistance.')

@section('content')
    {{-- Banner --}}
    <section class="contact-banner" aria-labelledby="contact-title">
        <div class="contact-banner__inner">
            <img class="contact-banner__art" src="{{ asset('images/contact-banner-art.png') }}" alt="" width="2048" height="768" aria-hidden="true">
            <span class="contact-banner__fade" aria-hidden="true"></span>
            <h1 class="contact-banner__title" id="contact-title">Contact Us</h1>
            <p class="contact-banner__text">Let's start a conversation. Reach out to us for inquiries and assistance. We look forward to hearing from you.</p>
        </div>
    </section>

    {{-- Contact information cards --}}
    <section class="contact-info" aria-label="Contact information">
        <div class="contact-info__inner">
            <div class="contact-info__container">
                <ul class="contact-cards">
                    <li class="contact-card">
                        <span class="contact-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                        </span>
                        <img class="contact-card__accent" src="{{ asset('images/contact-card-accent.png') }}" alt="" width="34" height="82" aria-hidden="true">
                        <h2 class="contact-card__title">Email Us</h2>
                        <p class="contact-card__text">
                            <a href="mailto:officeassistant@scrvb.siu.edu.in">officeassistant@scrvb.siu.edu.in</a>
                        </p>
                    </li>

                    <li class="contact-card">
                        <span class="contact-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>
                                <path d="M14 4a6 6 0 0 1 6 6"/>
                                <path d="M14 8a2 2 0 0 1 2 2"/>
                            </svg>
                        </span>
                        <img class="contact-card__accent" src="{{ asset('images/contact-card-accent.png') }}" alt="" width="34" height="82" aria-hidden="true">
                        <h2 class="contact-card__title">Call Us</h2>
                        <p class="contact-card__text">+91 20 XXXX XXXX</p>
                    </li>

                    <li class="contact-card">
                        <span class="contact-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>
                        <img class="contact-card__accent" src="{{ asset('images/contact-card-accent.png') }}" alt="" width="34" height="82" aria-hidden="true">
                        <h2 class="contact-card__title">Our Address</h2>
                        <p class="contact-card__text">Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB), 5th Floor Symbiosis Medical College For Women (SMCW) Building, Hill Base Campus, Symbiosis International (Deemed) University, Gram: Lavale, Tai: Mulshi, Dist: Pune 412115, Maharashtra, India.</p>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Location map --}}
    <section class="contact-map" aria-label="SCRVB location on Google Maps">
        <iframe
            class="contact-map__frame"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.773688163057!2d73.72652967372086!3d18.539126368609857!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bddd711d91a7%3A0x3237bf0430dace6f!2sSymbiosis%20Medical%20College%20for%20Women%20(SMCW)!5e0!3m2!1sen!2sin!4v1798016084468!5m2!1sen!2sin"
            width="1530"
            height="469"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"
            title="Google Map showing the location of Symbiosis Medical College for Women (SMCW), Lavale, Pune"
        ></iframe>
    </section>
    @push('scripts')
        <script src="{{ asset('js/vendor/gsap.min.js') }}" defer></script>
        <script src="{{ asset('js/vendor/ScrollTrigger.min.js') }}" defer></script>
    @endpush
@endsection
