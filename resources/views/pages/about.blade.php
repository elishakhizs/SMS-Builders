
@extends('layouts.app')

@push('styles')
    @vite('resources/css/about.css')
@endpush

@section('content')

<!-- ABOUT HERO -->
<section class="about-hero">
    <div class="about-hero-content">
        <p class="eyebrow">ABOUT SMS BUILDERS</p>

        <h1>
            Building spaces.<br>
            Creating possibilities.
        </h1>

        <p>
            We bring construction and interior design together
            to create spaces that reflect purpose, quality and
            thoughtful design.
        </p>
    </div>
</section>


<!-- COMPANY INTRODUCTION -->
<section class="about-intro">

    <div class="about-intro-label">
        <p class="eyebrow">WHO WE ARE</p>
        <span>01 / OUR STORY</span>
    </div>

    <div class="about-intro-content">
        <h2>
            More than building. It's about bringing your vision to life.
        </h2>

        <p>
            SMS Builders works across construction and interior design,
            helping residential and commercial clients transform their
            ideas into considered, functional spaces.
        </p>

        <p>
            From the initial conversation to the details that shape
            the finished space, our focus is on understanding each
            project's needs and delivering solutions with care.
        </p>
    </div>

</section>


<!-- OUR APPROACH -->
<section class="about-approach">

    <div class="about-approach-image">
        <img
            src="{{ asset('images/services/sms.jpeg') }}"
            alt="SMS Builders construction project"
        >
    </div>

    <div class="about-approach-content">
        <p class="eyebrow">02 / OUR APPROACH</p>

        <h2>
            Thoughtful planning.<br>
            Purposeful execution.
        </h2>

        <p>
            Every project begins with a conversation. We take the time
            to understand your space, your requirements and what you
            want to achieve.
        </p>

        <p>
            Our approach brings practical construction considerations
            and design thinking together to help create spaces that
            work beautifully for the people who use them.
        </p>

        <a href="{{ route('contact') }}" class="btn-primary">
            DISCUSS YOUR PROJECT
        </a>
    </div>

</section>


<!-- WHO WE SERVE -->
<section class="about-clients">

    <div class="about-clients-heading">
        <p class="eyebrow">03 / WHO WE WORK WITH</p>

        <h2>
            Spaces for living.<br>
            Spaces for business.
        </h2>
    </div>

    <div class="about-client-grid">

        <article>
            <span>01</span>
            <h3>Residential</h3>
            <p>
                Working with homeowners to shape spaces around
                everyday living, comfort and personal style.
            </p>
        </article>

        <article>
            <span>02</span>
            <h3>Commercial</h3>
            <p>
                Supporting businesses with spaces designed around
                their operations, identity and practical needs.
            </p>
        </article>

    </div>

</section>


<!-- CTA -->
<section class="about-cta">
    <p class="eyebrow">LET'S START A CONVERSATION</p>

    <h2>Have a project in mind?</h2>

    <a href="{{ route('contact') }}" class="btn-primary">
        BOOK A CONSULTATION
    </a>
</section>

@endsection
