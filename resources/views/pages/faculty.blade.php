@extends('layouts.app')

@section('title', 'Faculty | Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)')
@section('meta_description', 'Meet the faculty and researchers at the Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB).')

@section('content')
    <section class="contact-banner" aria-labelledby="faculty-title">
        <div class="contact-banner__inner">
            <img class="contact-banner__art" src="{{ asset('images/contact-banner-art.png') }}" alt="" width="2048" height="768" aria-hidden="true">
            <span class="contact-banner__fade" aria-hidden="true"></span>
            <h1 class="contact-banner__title" id="faculty-title">Faculty</h1>
            <p class="contact-banner__text">Meet the scientists and educators advancing vaccine research, bioprocessing and biologicals at SCRVB.</p>
        </div>
    </section>

    <section class="faculty" aria-label="Faculty">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox faculty__inner">
                        <ul class="faculty__grid">
                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/girl-1.webp') }}" alt="Dr. Ananya Deshmukh" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Ananya Deshmukh</h3>
                                        <span class="faculty-card__role">Professor &amp; Director, Vaccine Research</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Ananya Deshmukh profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/boy-1.webp') }}" alt="Dr. Rajesh Kulkarni" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Rajesh Kulkarni</h3>
                                        <span class="faculty-card__role">Professor, Bioprocessing &amp; Purification</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Rajesh Kulkarni profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/girl-2.webp') }}" alt="Dr. Priya Nair" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Priya Nair</h3>
                                        <span class="faculty-card__role">Associate Professor, Immunology</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Priya Nair profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/boy-3.webp') }}" alt="Dr. Vikram Patil" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Vikram Patil</h3>
                                        <span class="faculty-card__role">Associate Professor, Protein Characterization</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Vikram Patil profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/girl-1.webp') }}" alt="Dr. Sneha Iyer" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Sneha Iyer</h3>
                                        <span class="faculty-card__role">Assistant Professor, Molecular Biology</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Sneha Iyer profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/boy-1.webp') }}" alt="Dr. Arjun Mehta" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Arjun Mehta</h3>
                                        <span class="faculty-card__role">Assistant Professor, Bioinformatics</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Arjun Mehta profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/girl-1.webp') }}" alt="Dr. Kavita Joshi" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Kavita Joshi</h3>
                                        <span class="faculty-card__role">Assistant Professor, Vaccine Development</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Kavita Joshi profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>

                            <li class="faculty-card">
                                <div class="faculty-card__media">
                                    <img class="faculty-card__img" src="{{ asset('images/faculty/boy-3.webp') }}" alt="Dr. Siddharth Rao" width="430" height="520" loading="lazy">
                                </div>
                                <div class="faculty-card__content">
                                    <div class="faculty-card__text">
                                        <h3 class="faculty-card__name">Dr. Siddharth Rao</h3>
                                        <span class="faculty-card__role">Assistant Professor, Clinical Research</span>
                                    </div>
                                </div>
                                <a class="faculty-card__link btn-scrvb" href="#" aria-label="View Dr. Siddharth Rao profile">
                                    <span>View Profile</span>
                                    @include('partials.arrow-icon')
                                </a>
                            </li>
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
