
@extends('layouts.app')

@section('title', 'SMS Builders | Construction & Interior Design')

@section('description', 'Professional construction and interior design solutions for residential and commercial spaces in Cape Town.')

@push('styles')
    @vite('resources/css/home.css')
@endpush

@section('content')

<!-- HERO -->
<section class="hero">
    <div class="hero-background"> <img src="/images/services/sms-hero.jpg" alt="SMS Builders Hero Image"></div>
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <span class="eyebrow">SMS BUILDERS · CAPE TOWN</span>

        <h1>
            BUILDING SPACES.
            <span>SHAPING LIFESTYLES.</span>
        </h1>

        <p class="hero-description">
            Bringing construction and interior design together
            to create exceptional residential and commercial spaces.
            From concept to completion, we build with purpose.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('portfolio') }}" class="btn-primary">
                EXPLORE OUR PROJECTS
                <span>→</span>
            </a>
        </div>

        <div class="hero-caption">
            <span>01 — DESIGN</span>
            <span>02 — CONSTRUCTION</span>
            <span>03 — TRANSFORMATION</span>
        </div>
    </div>

    <div class="hero-side-label">
        SMS BUILDERS
    </div>
</section>


<!-- INTRODUCTION -->
<section class="home-intro">
    <div class="intro-top">
        <span class="eyebrow">01 / WHO WE ARE</span>
        <span class="intro-line"></span>
        <span class="intro-number">01</span>
    </div>

    <div class="intro-grid">
        <div class="intro-heading">
            <h2>
                Every space has a story.
                <span>Let's build yours.</span>
            </h2>
        </div>

        <div class="intro-content">
            <h3>Building with vision. Creating with purpose.</h3>

            <p>
                SMS Builders brings construction and interior design
                together to transform residential and commercial spaces.
                We believe every project deserves thoughtful planning,
                attention to detail and a commitment to quality.
            </p>

            <a href="{{ route('about') }}" class="text-link">
                DISCOVER OUR STORY →
            </a>
        </div>
    </div>
</section>


<!-- SERVICES -->
<section class="home-services">
    <div class="home-section-heading">
        <div>
            <span class="eyebrow">02 / WHAT WE DO</span>
            <h2>Our areas of <span>expertise.</span></h2>
        </div>

        <a href="{{ route('services') }}" class="text-link">
            VIEW ALL SERVICES →
        </a>
    </div>

    <div class="home-services-grid">
        @forelse($services as $index => $service)
            <article class="home-service-card"
                @if($service->image)
                    style="background-image: url('{{ asset($service->image) }}')"
                @endif
            >
                <div class="home-service-overlay">
                    <div class="home-service-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <div class="home-service-content">
                        <span class="eyebrow">
                            {{ strtoupper($service->category ?? 'SMS BUILDERS') }}
                        </span>

                        <h3>{{ $service->name }}</h3>

                        <p>{{ $service->description }}</p>

                        <a href="{{ route('contact') }}">
                            DISCUSS YOUR PROJECT →
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <p>Our services are currently being updated.</p>
        @endforelse
    </div>
</section>


<!-- PORTFOLIO -->
<section class="home-portfolio">
    <div class="home-section-heading">
        <div>
            <span class="eyebrow">03 / SELECTED WORK</span>
            <h2>Spaces brought <span>to life.</span></h2>
        </div>

        <a href="{{ route('portfolio') }}" class="text-link">
            VIEW OUR WORK →
        </a>
    </div>

    <div class="home-project-grid">

        <!-- PROJECT 01 -->
        <article class="home-project home-project-large">

            <div class="home-project-image">
                <img
                    src="{{ asset('images/services/lounge.jpeg') }}"
                    alt="SMS Builders residential construction and interior design project"
                    loading="lazy"
                >

                <span>PROJECT 01</span>
            </div>

            <div class="home-project-info">
                <div>
                    <h3>Residential Projects</h3>
                    <p>Construction & Interior Design</p>
                </div>
                <span>01</span>
            </div>

        </article>


        <!-- PROJECT 02 -->
        <article class="home-project">

            <div class="home-project-image">
                <img
                    src="{{ asset('images/services/saloon.jpeg') }}"
                    alt="SMS Builders commercial construction and interior design project"
                    loading="lazy"
                >

                <span>PROJECT 02</span>
            </div>

            <div class="home-project-info">
                <div>
                    <h3>Commercial Spaces</h3>
                    <p>Construction & Interior Design</p>
                </div>
                <span>02</span>
            </div>

        </article>

    </div>
</section>


<!-- WHY CHOOSE US -->
<section class="home-why">
    <div class="home-why-content">
        <span class="eyebrow">04 / THE SMS APPROACH</span>

        <h2>
            More than construction.
            <span>A vision made real.</span>
        </h2>

        <p>
            We combine creative thinking, careful planning
            and practical execution to help bring your
            ideas to life.
        </p>

        <a href="{{ route('about') }}" class="btn-primary">
            GET TO KNOW US →
        </a>
    </div>

    <div class="home-why-details">
        <article>
            <span>01</span>
            <div>
                <h3>Thoughtful Planning</h3>
                <p>Understanding your vision and project requirements.</p>
            </div>
        </article>

        <article>
            <span>02</span>
            <div>
                <h3>Design Focus</h3>
                <p>Creating spaces that balance appearance and function.</p>
            </div>
        </article>

        <article>
            <span>03</span>
            <div>
                <h3>Quality Execution</h3>
                <p>Turning plans into spaces built with purpose.</p>
            </div>
        </article>
    </div>
</section>


<!-- FINAL CTA -->
<section class="home-cta">
    <span class="eyebrow">05 / YOUR NEXT PROJECT STARTS HERE</span>

    <h2>
        Have a vision?
        <span>Let's build it.</span>
    </h2>

    <p>
        Tell us about your next construction or interior design project.
    </p>

    <a href="{{ route('contact') }}" class="btn-primary">
        BOOK A CONSULTATION →
    </a>
</section>

@endsection
