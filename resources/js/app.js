
import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {

    /* =========================
       HEADER SCROLL EFFECT
    ========================= */

    const header = document.querySelector('.site-header');

    function updateHeader() {
        if (!header) return;

        header.classList.toggle('is-scrolled', window.scrollY > 40);
    }

    updateHeader();

    window.addEventListener('scroll', updateHeader, {
        passive: true
    });


    /* =========================
       MOBILE NAVIGATION
    ========================= */

    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNavigation = document.querySelector('.main-nav');

    if (menuToggle && mobileNavigation) {

        function closeMobileMenu() {
            menuToggle.classList.remove('active');
            mobileNavigation.classList.remove('mobile-open');

            document.body.classList.remove('mobile-menu-active');

            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open navigation menu');
        }

        menuToggle.addEventListener('click', () => {

            const isOpen = !mobileNavigation.classList.contains('mobile-open');

            menuToggle.classList.toggle('active', isOpen);
            mobileNavigation.classList.toggle('mobile-open', isOpen);

            document.body.classList.toggle('mobile-menu-active', isOpen);

            menuToggle.setAttribute('aria-expanded', String(isOpen));

            menuToggle.setAttribute(
                'aria-label',
                isOpen ? 'Close navigation menu' : 'Open navigation menu'
            );

        });

        mobileNavigation.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 850) {
                closeMobileMenu();
            }
        });
    }


    /* =========================
       ANIMATION SELECTORS
    ========================= */

    const revealSelectors = [
        '.hero-content',
        '.hero-caption',
        '.hero-side-label',
        '.intro-top',
        '.intro-heading',
        '.intro-content',
        '.home-section-heading',
        '.home-service-card',
        '.home-project',
        '.home-why-content',
        '.home-why-details article',
        '.home-cta > *',

        // ABOUT PAGE
        '.about-section-label',
        '.about-story-heading',
        '.about-story-content',
        '.about-approach-image',
        '.about-approach-content',
        '.about-clients-heading',
        '.about-client-card',
        '.about-values-heading',
        '.about-values-grid article',
        '.about-cta > *',

        // SERVICES PAGE
        '.services-hero-bottom',
        '.services-intro-label',
        '.services-intro-content',
        '.main-services-heading',
        '.main-service-card',
        '.process-intro',
        '.process-item',
        '.services-cta-content',

        // PORTFOLIO PAGE
        '.portfolio-intro-label',
        '.portfolio-intro-content',
        '.portfolio-heading',
        '.portfolio-card',
        '.portfolio-statement',
        '.portfolio-cta-content',

        // CONTACT PAGE
        '.contact-intro-label',
        '.contact-intro-content',
        '.contact-details',
        '.booking-form-wrapper',
        '.contact-cta-content'
    ];

    const revealElements = document.querySelectorAll(
        revealSelectors.join(',')
    );

    revealElements.forEach((element, index) => {

        element.classList.add('home-reveal');

        if (
            element.matches(
                '.home-service-card, .home-project, .home-why-details article, .main-service-card, .portfolio-card, .about-client-card, .about-values-grid article, .process-item'
            )
        ) {
            element.style.setProperty(
                '--animation-delay',
                `${(index % 4) * 120}ms`
            );
        }

    });


    /* =========================
       SCROLL OBSERVER
    ========================= */

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {

        revealElements.forEach(element => {
            element.classList.add('home-visible');
        });

    } else {

        const observer = new IntersectionObserver((entries, observer) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {
                    entry.target.classList.add('home-visible');
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(element => {
            observer.observe(element);
        });

    }

});
