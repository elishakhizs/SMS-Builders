
@extends('layouts.app')

@section('title', 'Our Services')

@push('styles')
    @vite('resources/css/service.css')
@endpush

@section('content')

<!-- SERVICES HERO -->
<section class="services-hero">

    <div class="services-hero-overlay"></div>

    <div class="services-hero-content">
        <span class="services-eyebrow">SMS BUILDERS / OUR EXPERTISE</span>

        <h1>
            Creating spaces.
            <span>Building possibilities.</span>
        </h1>

        <p>
            Bringing construction and interior design together
            to transform residential and commercial spaces
            with purpose, quality and thoughtful execution.
        </p>

        <a href="{{ route('contact') }}" class="services-hero-link">
            DISCUSS YOUR PROJECT <span>↗</span>
        </a>
    </div>

    <div class="services-hero-bottom">
        <span>CAPE TOWN, SOUTH AFRICA</span>
        <span>CONSTRUCTION & INTERIOR DESIGN</span>
        <span>01 — SERVICES</span>
    </div>

    <div class="services-hero-number">01</div>

</section>


<!-- SERVICES INTRODUCTION -->
<section class="services-intro">

    <div class="services-intro-label">
        <p class="eyebrow">WHAT WE DO</p>
        <span>01 / OUR EXPERTISE</span>
    </div>

    <div class="services-intro-content">

        <h2>
            Two disciplines.
            <span>One complete vision.</span>
        </h2>

        <div class="services-intro-bottom">
            <p>
                Every successful space begins with an idea.
                SMS Builders combines construction and interior
                design to help clients bring their property
                visions to life.
            </p>

            <p>
                Our approach considers both the structure
                and the experience of the finished space,
                creating solutions that balance functionality,
                quality and design.
            </p>
        </div>

    </div>

</section>


<!-- MAIN SERVICES -->
<section class="main-services">

    <div class="main-services-heading">
        <div>
            <p class="eyebrow">02 / WHAT WE OFFER</p>
            <h2>Our areas of <span>expertise.</span></h2>
        </div>

        <p>
            Explore the services we offer and discover
            how we can help bring your next project to life.
        </p>
    </div>


    <div class="main-services-grid">

        @forelse($services as $index => $service)

            <article class="main-service-card">

                <div class="service-card-image">

                    @if($service->image)
                        <img
                            src="{{ asset($service->image) }}"
                            alt="{{ $service->name }}"
                            loading="lazy"
                        >
                    @else
                        <div class="service-image-placeholder">
                            <span>SMS BUILDERS</span>
                        </div>
                    @endif

                    <span class="service-image-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                </div>


                <div class="service-card-content">

                    <div class="service-card-meta">
                        <span>
                            {{ strtoupper($service->category ?? 'OUR SERVICES') }}
                        </span>

                        <span>0{{ ($index + 1) }}</span>
                    </div>

                    <h3>{{ $service->name }}</h3>

                    <p>{{ $service->description }}</p>

                    <a href="{{ route('contact') }}" class="service-link">
                        DISCUSS THIS SERVICE
                        <span>↗</span>
                    </a>

                </div>

            </article>

        @empty

            <div class="no-services">
                <p class="eyebrow">OUR SERVICES</p>
                <h3>We're updating our services.</h3>
                <p>
                    Contact SMS Builders to discuss your
                    construction or interior design project.
                </p>

                <a href="{{ route('contact') }}" class="service-link">
                    CONTACT US ↗
                </a>
            </div>

        @endforelse

    </div>

</section>


<!-- OUR PROCESS -->
<section class="service-process">

    <div class="process-intro">
        <p class="eyebrow">03 / OUR PROCESS</p>

        <h2>
            A considered approach.
            <span>From start to finish.</span>
        </h2>

        <p>
            We believe good projects begin with understanding.
            Our process focuses on communication, planning
            and a clear direction for every project.
        </p>
    </div>


    <div class="process-list">

        <article class="process-item">
            <span class="process-number">01</span>

            <div class="process-item-content">
                <h3>Initial Consultation</h3>
                <p>
                    We listen to your ideas, understand your
                    property and discuss your project requirements.
                </p>
            </div>

            <span class="process-arrow">↗</span>
        </article>


        <article class="process-item">
            <span class="process-number">02</span>

            <div class="process-item-content">
                <h3>Project Discussion</h3>
                <p>
                    We explore the scope, expectations and
                    direction of your proposed project.
                </p>
            </div>

            <span class="process-arrow">↗</span>
        </article>


        <article class="process-item">
            <span class="process-number">03</span>

            <div class="process-item-content">
                <h3>Planning & Next Steps</h3>
                <p>
                    We establish a considered way forward
                    based on your project's requirements.
                </p>
            </div>

            <span class="process-arrow">↗</span>
        </article>

    </div>

</section>


<!-- SERVICES CTA -->
<section class="services-cta">

    <div class="services-cta-content">

        <p class="eyebrow">04 / START YOUR PROJECT</p>

        <h2>
            Your next project
            <span>starts with a conversation.</span>
        </h2>

        <p>
            Whether you're planning a construction project
            or transforming an existing space, let's talk
            about what you have in mind.
        </p>

        <a href="{{ route('contact') }}" class="services-cta-button">
            BOOK A CONSULTATION <span>↗</span>
        </a>

    </div>

    <div class="services-cta-mark">SMS</div>

</section>

@endsection
