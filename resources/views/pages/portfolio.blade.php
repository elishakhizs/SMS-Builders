
@extends('layouts.app')

@section('title', 'Our Portfolio')

@push('styles')
    @vite('resources/css/portfolio.css')
@endpush

@section('content')

<!-- PORTFOLIO HERO -->
<section class="portfolio-hero">

    <div class="portfolio-hero-content">

        <p class="eyebrow">SMS BUILDERS / OUR PORTFOLIO</p>

        <h1>
            Spaces brought
            <span>to life.</span>
        </h1>

        <p>
            Explore our work across construction and interior design.
            Every project begins with an idea and takes shape through
            thoughtful planning and execution.
        </p>

        <a href="#portfolio-gallery" class="portfolio-explore-link">
            EXPLORE OUR WORK <span>↓</span>
        </a>

    </div>

    <div class="portfolio-hero-number">02</div>

    <div class="portfolio-hero-bottom">
        <span>CAPE TOWN, SOUTH AFRICA</span>
        <span>CONSTRUCTION & INTERIOR DESIGN</span>
        <span>OUR SELECTED WORK</span>
    </div>

</section>


<!-- PORTFOLIO INTRODUCTION -->
<section class="portfolio-intro">

    <div class="portfolio-intro-label">
        <p class="eyebrow">OUR WORK</p>
        <span>01 / SELECTED PROJECTS</span>
    </div>

    <div class="portfolio-intro-content">

        <h2>
            Every space tells
            <span>a different story.</span>
        </h2>

        <p>
            From residential spaces to commercial environments,
            our portfolio reflects the variety of projects and
            ideas we work with.
        </p>

    </div>

</section>


<!-- PROJECT GALLERY -->
<section class="portfolio-gallery" id="portfolio-gallery">

    <div class="portfolio-heading">

        <div>
            <p class="eyebrow">02 / SELECTED WORK</p>
            <h2>Projects & <span>possibilities.</span></h2>
        </div>

        <p>
            A closer look at some of the spaces,
            environments and work associated with SMS Builders.
        </p>

    </div>


    <div class="portfolio-grid">


        <!-- PROJECT 01 -->
        <article class="portfolio-card portfolio-card-large">

            <div class="portfolio-image">
                <img
                    src="{{ asset('images/services/lounge.jpeg') }}"
                    alt="SMS Builders residential lounge project"
                    loading="lazy"
                >

                <span class="portfolio-image-number">01</span>
            </div>

            <div class="portfolio-card-info">

                <div>
                    <p class="eyebrow">RESIDENTIAL</p>
                    <h3>Residential Project</h3>
                </div>

                <span class="portfolio-card-arrow">↗</span>

            </div>

        </article>


        <!-- PROJECT 02 -->
        <article class="portfolio-card">

            <div class="portfolio-image">
                <img
                    src="{{ asset('images/services/lounge2.jpeg') }}"
                    alt="SMS Builders interior design project"
                    loading="lazy"
                >

                <span class="portfolio-image-number">02</span>
            </div>

            <div class="portfolio-card-info">

                <div>
                    <p class="eyebrow">INTERIOR DESIGN</p>
                    <h3>Interior Design Project</h3>
                </div>

                <span class="portfolio-card-arrow">↗</span>

            </div>

        </article>


        <!-- PROJECT 03 -->
        <article class="portfolio-card">

            <div class="portfolio-image">
                <img
                    src="{{ asset('images/services/saloon.jpeg') }}"
                    alt="SMS Builders commercial project"
                    loading="lazy"
                >

                <span class="portfolio-image-number">03</span>
            </div>

            <div class="portfolio-card-info">

                <div>
                    <p class="eyebrow">COMMERCIAL</p>
                    <h3>Commercial Project</h3>
                </div>

                <span class="portfolio-card-arrow">↗</span>

            </div>

        </article>


        <!-- PROJECT 04 -->
        <article class="portfolio-card portfolio-card-large">

            <div class="portfolio-image">
                <img
                    src="{{ asset('images/services/saloon2.jpeg') }}"
                    alt="SMS Builders commercial interior"
                    loading="lazy"
                >

                <span class="portfolio-image-number">04</span>
            </div>

            <div class="portfolio-card-info">

                <div>
                    <p class="eyebrow">COMMERCIAL</p>
                    <h3>Commercial Project</h3>
                </div>

                <span class="portfolio-card-arrow">↗</span>

            </div>

        </article>


        <!-- PROJECT 05 -->
        <article class="portfolio-card portfolio-card-wide">

            <div class="portfolio-image">
                <img
                    src="{{ asset('images/services/technician.jpeg') }}"
                    alt="SMS Builders technician at work"
                    loading="lazy"
                >

                <span class="portfolio-image-number">05</span>
            </div>

            <div class="portfolio-card-info">

                <div>
                    <p class="eyebrow">TECHNICAL WORK</p>
                    <h3>Technician at Work</h3>
                </div>

                <span class="portfolio-card-arrow">↗</span>

            </div>

        </article>


    </div>

</section>


<!-- PORTFOLIO STATEMENT -->
<section class="portfolio-statement">

    <p class="eyebrow">THE SMS BUILDERS APPROACH</p>

    <h2>
        Good spaces are not
        <span>just built. They're considered.</span>
    </h2>

    <p>
        We believe every project deserves attention to detail,
        thoughtful decisions and an understanding of how a
        space should look, feel and function.
    </p>

</section>


<!-- PORTFOLIO CTA -->
<section class="portfolio-cta">

    <div class="portfolio-cta-content">

        <p class="eyebrow">03 / YOUR PROJECT STARTS HERE</p>

        <h2>
            Your project
            <span>could be next.</span>
        </h2>

        <p>
            Have an idea for a residential or commercial space?
            Let's discuss what you have in mind.
        </p>

        <a href="{{ route('contact') }}" class="portfolio-cta-button">
            DISCUSS YOUR PROJECT <span>↗</span>
        </a>

    </div>

    <div class="portfolio-cta-mark">SMS</div>

</section>

@endsection
