
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SMS Builders') | Construction & Interior Design</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/services/favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/services/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/services/favicon.png') }}">

    <meta name="description" content="SMS Builders - Construction and interior design for residential and commercial spaces.">

    @vite([
        'resources/css/app.css',
        'resources/css/global.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body>

    
    <header class="site-header">

        <a href="{{ route('home') }}" class="logo">
            <img src="/images/services/logo.png" alt="SMS Builders">
        </a>


        <!-- MOBILE MENU BUTTON -->
        <button
            class="mobile-menu-toggle"
            type="button"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="mobile-navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mobile-navigation">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('portfolio') }}">Our Work</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>

        <a href="{{ route('contact') }}" class="header-cta">
            BOOK A CONSULTATION
        </a>

    </header>


    <main>
        @yield('content')
    </main>

    <footer class="site-footer">

        <div class="footer-main">

            <div>
                <h2>SMS <span>BUILDERS</span></h2>
                <p>Thoughtful design. Quality construction. Lasting spaces.</p>
            </div>

            <div>
                <h3>EXPLORE</h3>

                <div class="footer-links">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('about') }}">About Us</a>
                    <a href="{{ route('services') }}">Our Services</a>
                    <a href="{{ route('portfolio') }}">Portfolio</a>
                </div>
            </div>

            <div>
                <h3>GET IN TOUCH</h3>
                <p>241 Voortrekker Road,<br>Maitland, Cape Town</p>
                <a href="{{ route('contact') }}">Book a consultation</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} SMS Builders. All rights reserved.</p>
            <p> <a href="https://www.heflexitservice.co.za" target="_blank" rel="noopener noreferrer">Designed by Heflex</a></p>
            <p>Construction & Interior Design</p>
        </div>

    </footer>

    <!-- FLOATING WHATSAPP BUTTON -->

    <a
        href="https://wa.me/27621949154"
        class="whatsapp-float"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat with us on WhatsApp"
    >
        <span class="whatsapp-label">Chat with us</span>

        <svg viewBox="0 0 32 32" aria-hidden="true">
            <path
                fill="white"
                d="M16 3C8.83 3 3 8.82 3 15.99c0 2.29.6 4.54 1.75 6.51L3 29l6.68-1.75A12.94 12.94 0 0 0 16 28.5h.01C23.17 28.5 29 22.67 29 15.5S23.17 3 16 3zm0 23.35c-1.97 0-3.9-.53-5.59-1.53l-.4-.24-3.96 1.04 1.06-3.86-.26-.42A10.78 10.78 0 0 1 5.2 16c0-5.95 4.84-10.8 10.8-10.8S26.8 10.05 26.8 16 21.95 26.35 16 26.35zm5.93-8.08c-.32-.16-1.9-.94-2.2-1.05-.3-.1-.52-.16-.74.16-.21.32-.84 1.05-1.03 1.26-.19.21-.38.24-.7.08-.32-.16-1.35-.5-2.58-1.6-.95-.85-1.59-1.9-1.78-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.57.16-.19.21-.32.32-.53.1-.21.05-.4-.03-.57-.08-.16-.74-1.78-1.02-2.44-.27-.64-.54-.55-.74-.56h-.63c-.21 0-.55.08-.84.4-.29.32-1.1 1.08-1.1 2.63s1.13 3.05 1.29 3.26c.16.21 2.22 3.39 5.38 4.76.75.32 1.34.51 1.8.65.76.24 1.45.2 2 .12.61-.09 1.9-.78 2.17-1.53.27-.75.27-1.39.19-1.53-.08-.13-.29-.21-.61-.37z"
            />
        </svg>
    </a>

</body>
</html>
