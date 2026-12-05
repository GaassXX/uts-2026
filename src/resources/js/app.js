import './bootstrap';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

// Initialize Smooth Scroll with Lenis
const initLenis = () => {
    // Respect prefers-reduced-motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return null;
    }

    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        orientation: 'vertical',
        gestureOrientation: 'vertical',
        smoothWheel: true,
        wheelMultiplier: 1,
        touchMultiplier: 2,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);

    return lenis;
};

// Initialize GSAP Animations
const initAnimations = () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        // Immediately reveal all animated elements
        document.querySelectorAll('.hero-line, .hero-sub, [data-reveal]').forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        return;
    }

    // Hero title line-by-line staggered reveal
    const heroLines = document.querySelectorAll('.hero-line');
    if (heroLines.length > 0) {
        gsap.from(heroLines, {
            y: 70,
            opacity: 0,
            duration: 1.1,
            stagger: 0.15,
            ease: 'power3.out',
            clearProps: 'all',
        });
    }

    // Hero subtitle & actions reveal
    const heroSub = document.querySelectorAll('.hero-sub');
    if (heroSub.length > 0) {
        gsap.from(heroSub, {
            y: 30,
            opacity: 0,
            duration: 0.9,
            delay: 0.4,
            stagger: 0.12,
            ease: 'power3.out',
            clearProps: 'all',
        });
    }

    // Hero photo reveal
    const heroPhoto = document.querySelector('.hero-photo');
    if (heroPhoto) {
        gsap.from(heroPhoto, {
            scale: 0.92,
            opacity: 0,
            duration: 1.2,
            delay: 0.2,
            ease: 'power3.out',
            clearProps: 'all',
        });
    }

    // Global scroll reveal elements with [data-reveal]
    const revealElements = document.querySelectorAll('[data-reveal]');
    revealElements.forEach((el) => {
        if (el.dataset.revealed === '1') {
            return;
        }
        el.dataset.revealed = '1';
        const delay = parseFloat(el.getAttribute('data-delay') || '0');
        gsap.from(el, {
            scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                toggleActions: 'play none none none',
            },
            y: 40,
            opacity: 0,
            duration: 0.85,
            delay: delay,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initLenis();
    initAnimations();
});

// Re-run scroll animations safely if Livewire navigates or updates DOM
document.addEventListener('livewire:navigated', () => {
    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
    initAnimations();
    ScrollTrigger.refresh();
});
