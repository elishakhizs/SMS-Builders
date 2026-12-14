
@extends('layouts.app')

@section('title', 'Contact Us')

@push('styles')
    @vite('resources/css/contact.css')
@endpush

@section('content')

<!-- CONTACT HERO -->
<section class="contact-hero">
    <div class="contact-hero-content">
        <span class="contact-hero-label">SMS BUILDERS · CAPE TOWN</span>

        <p class="eyebrow">LET'S TALK ABOUT YOUR PROJECT</p>

        <h1>
            Let's bring your<br>
            <span>next project</span> to life.
        </h1>

        <p class="contact-hero-description">
            Whether you're planning a new project or looking to transform
            an existing space, we'd love to hear from you.
        </p>

        <a href="#contact-form" class="contact-hero-link">
            START A CONVERSATION
            <span>↓</span>
        </a>
    </div>

    <div class="contact-hero-number">03</div>

    <div class="contact-hero-bottom">
        <span>CONSTRUCTION</span>
        <span>INTERIOR DESIGN</span>
        <span>PROPERTY SOLUTIONS</span>
    </div>
</section>


<!-- CONTACT INTRO -->
<section class="contact-intro">
    <div class="contact-intro-label">
        <p class="eyebrow">GET IN TOUCH</p>
        <span>01 / THE FIRST STEP</span>
    </div>

    <div class="contact-intro-content">
        <h2>
            Every great project starts with a
            <span>conversation.</span>
        </h2>

        <p>
            Tell us what you have in mind. Whether it's a renovation,
            a new construction project or an interior transformation,
            our team is ready to discuss your ideas.
        </p>
    </div>
</section>


<!-- CONTACT DETAILS AND FORM -->
<section class="contact-main">

    <div class="contact-details">
        <p class="eyebrow">CONTACT INFORMATION</p>

        <h2>Let's make something happen.</h2>

        <p class="contact-details-description">
            Reach out to discuss your requirements, arrange a consultation
            or organise a property inspection.
        </p>

        <div class="contact-detail-list">

            <div class="contact-detail-item">
                <span class="contact-detail-number">01</span>
                <div>
                    <span class="contact-detail-label">OFFICE ADDRESS</span>
                    <p>241 Voortrekker Road,<br>Maitland, Cape Town</p>
                </div>
            </div>

            <div class="contact-detail-item">
                <span class="contact-detail-number">02</span>
                <div>
                    <span class="contact-detail-label">PHONE / WHATSAPP</span>
                    <p>
                        <a href="tel:+27621949154">+27 62 194 9154</a>
                    </p>
                </div>
            </div>

            <div class="contact-detail-item">
                <span class="contact-detail-number">03</span>
                <div>
                    <span class="contact-detail-label">EMAIL</span>
                    <p>info@sms.com</p>
                </div>
            </div>

        </div>

        <div class="contact-details-footer">
            <span>SMS BUILDERS</span>
            <span>BUILDING WITH PURPOSE.</span>
        </div>
    </div>


    <div class="booking-form-wrapper" id="contact-form">

        <div class="booking-form-heading">
            <p class="eyebrow">BOOK A CONSULTATION</p>
            <h2>Tell us about your project.</h2>
            <p>
                Complete the form below and we'll get back to you
                to discuss the next steps.
            </p>
        </div>

        @if(session('success'))
            <div class="form-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full name *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Your full name"
                        required
                    >
                    @error('name')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                    >
                    @error('email')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone number *</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="+27 ..."
                        required
                    >
                    @error('phone')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="appointment_type">Consultation type *</label>
                    <select id="appointment_type" name="appointment_type" required>
                        <option value="">Select an option</option>
                        <option value="Office Consultation"
                            {{ old('appointment_type') == 'Office Consultation' ? 'selected' : '' }}>
                            Office Consultation
                        </option>
                        <option value="On-site Property Inspection"
                            {{ old('appointment_type') == 'On-site Property Inspection' ? 'selected' : '' }}>
                            On-site Property Inspection
                        </option>
                    </select>
                    @error('appointment_type')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="preferred_date">Preferred date</label>
                <input
                    type="date"
                    id="preferred_date"
                    name="preferred_date"
                    min="{{ date('Y-m-d') }}"
                    value="{{ old('preferred_date') }}"
                >
                @error('preferred_date')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="message">Tell us about your project</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Describe what you have in mind..."
                >{{ old('message') }}</textarea>
                @error('message')
                    <small>{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="contact-submit">
                SUBMIT CONSULTATION REQUEST
                <span>↗</span>
            </button>

            <p class="form-note">
                * Required fields. Your information will be used to respond
                to your enquiry.
            </p>
        </form>
    </div>

</section>


<!-- CONTACT CTA -->
<section class="contact-cta">
    <div class="contact-cta-content">
        <p class="eyebrow">YOUR IDEA. OUR EXPERTISE.</p>

        <h2>
            Ready to make<br>
            something <span>remarkable?</span>
        </h2>

        <a href="#contact-form" class="contact-cta-button">
            BOOK A CONSULTATION
            <span>↗</span>
        </a>
    </div>
</section>

@endsection
