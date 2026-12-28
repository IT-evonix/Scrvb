@extends('layouts.app')

@section('title', $title.' | SCRVB')
@section('meta_description', $title.' – Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB).')

@section('content')
    <section class="page-banner" aria-labelledby="page-title">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox page-banner__box">
                        <nav class="page-breadcrumb" aria-label="Breadcrumb">
                            <a href="{{ route('home') }}">Home</a>
                            <span aria-hidden="true">/</span>
                            <span aria-current="page">{{ $title }}</span>
                        </nav>
                        <h1 class="page-banner__title" id="page-title">{{ $title }}</h1>
                        <span class="page-banner__line" aria-hidden="true"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="page-placeholder">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="mainbox page-placeholder__box">
                        <span class="page-placeholder__badge">Coming Soon</span>
                        <h2 class="page-placeholder__heading">This section is being prepared</h2>
                        <p class="page-placeholder__text">The {{ $title }} page of the Symbiosis Centre for Research in Vaccines and Biologicals is currently under development. Detailed information about our research, facilities and collaboration opportunities will be available here shortly.</p>
                        <p class="page-placeholder__text">In the meantime, explore our home page or get in touch with the SCRVB team for any queries.</p>
                        <div class="page-placeholder__actions">
                            @include('partials.button', ['label' => 'Back to Home', 'variant' => 'red', 'href' => route('home')])
                            @include('partials.button', ['label' => 'Contact Us', 'variant' => 'teal', 'href' => route('contact')])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
