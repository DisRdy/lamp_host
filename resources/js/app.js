/**
 * LAMP Hosting — Vanilla JavaScript
 * Handles: navbar scroll, mobile menu, smooth scroll, pricing toggle,
 * contact form simulation, and scroll-reveal animations.
 */

document.addEventListener('DOMContentLoaded', () => {
    // ─── Navbar Scroll Behaviour ───
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('glass', 'py-3');
            navbar.classList.remove('bg-transparent', 'py-5');
        } else {
            navbar.classList.remove('glass', 'py-3');
            navbar.classList.add('bg-transparent', 'py-5');
        }
    });

    // ─── Mobile Menu Toggle ───
    const hamburger = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconMenu = document.getElementById('icon-menu');
    const iconClose = document.getElementById('icon-close');
    let menuOpen = false;

    hamburger.addEventListener('click', () => {
        menuOpen = !menuOpen;
        if (menuOpen) {
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
            iconMenu.classList.add('hidden');
            iconClose.classList.remove('hidden');
        } else {
            mobileMenu.style.maxHeight = '0';
            iconMenu.classList.remove('hidden');
            iconClose.classList.add('hidden');
        }
    });

    // ─── Smooth Scroll for Nav Links ───
    document.querySelectorAll('[data-scroll]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const target = document.querySelector(btn.getAttribute('data-scroll'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                // Close mobile menu if open
                if (menuOpen) {
                    menuOpen = false;
                    mobileMenu.style.maxHeight = '0';
                    iconMenu.classList.remove('hidden');
                    iconClose.classList.add('hidden');
                }
            }
        });
    });

    // ─── Pricing Toggle (Monthly ↔ Yearly) ───
    const pricingToggle = document.getElementById('pricing-toggle');
    const toggleKnob = document.getElementById('toggle-knob');
    const labelMonthly = document.getElementById('label-monthly');
    const labelYearly = document.getElementById('label-yearly');
    const yearlyBadge = document.getElementById('yearly-badge');
    let isYearly = false;

    function formatIDR(value) {
        return 'Rp' + new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(value);
    }

    function updatePricing() {
        document.querySelectorAll('.pricing-amount').forEach(el => {
            const monthly = parseInt(el.dataset.monthly);
            const yearly = parseInt(el.dataset.yearly);
            el.textContent = formatIDR(isYearly ? yearly / 12 : monthly);
        });
        document.querySelectorAll('.yearly-total').forEach(el => {
            el.classList.toggle('hidden', !isYearly);
        });

        if (isYearly) {
            toggleKnob.classList.remove('translate-x-0');
            toggleKnob.classList.add('translate-x-7');
            labelMonthly.classList.remove('text-[#F4F7FF]');
            labelMonthly.classList.add('text-[#A7B1C8]');
            labelYearly.classList.remove('text-[#A7B1C8]');
            labelYearly.classList.add('text-[#F4F7FF]');
            yearlyBadge.classList.remove('hidden');
        } else {
            toggleKnob.classList.remove('translate-x-7');
            toggleKnob.classList.add('translate-x-0');
            labelMonthly.classList.remove('text-[#A7B1C8]');
            labelMonthly.classList.add('text-[#F4F7FF]');
            labelYearly.classList.remove('text-[#F4F7FF]');
            labelYearly.classList.add('text-[#A7B1C8]');
            yearlyBadge.classList.add('hidden');
        }
    }

    if (pricingToggle) {
        pricingToggle.addEventListener('click', () => {
            isYearly = !isYearly;
            updatePricing();
        });
    }

    // ─── Contact Form Simulation ───
    const contactForm = document.getElementById('contact-form');
    const formSuccess = document.getElementById('form-success');

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('contact-submit');
            const submitText = submitBtn.querySelector('.submit-text');
            const sendingText = submitBtn.querySelector('.sending-text');
            const submitIcon = submitBtn.querySelector('.submit-icon');

            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            submitIcon.classList.add('hidden');
            sendingText.classList.remove('hidden');

            setTimeout(() => {
                contactForm.classList.add('hidden');
                formSuccess.classList.remove('hidden');
            }, 1500);
        });
    }

    // ─── Scroll-Reveal (IntersectionObserver) ───
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = parseInt(entry.target.dataset.delay || '0');
                setTimeout(() => {
                    entry.target.classList.add('revealed');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    revealEls.forEach(el => observer.observe(el));
});
