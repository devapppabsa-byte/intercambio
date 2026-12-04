import { tsParticles } from '@tsparticles/engine';
import { loadSlim } from '@tsparticles/slim';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

(function () {
    document.documentElement.classList.add('has-js');

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReducedMotion) {
        const christmasLights = document.createElement('script');
        christmasLights.src = 'https://christmas-scripts.arnaullopart.com/christmas-lights.min.js?startDate=12-01&endDate=01-15&positions=top,bottom&theme=dark';
        christmasLights.async = false;
        christmasLights.dataset.christmasLights = 'true';
        document.body.appendChild(christmasLights);
    }

    const particlesElement = document.getElementById('tsparticles');

    if (particlesElement && !prefersReducedMotion) {
        const initializeParticles = async function () {
            const isMobile = window.matchMedia('(max-width: 768px)').matches;

            await loadSlim(tsParticles);

            await tsParticles.load({
                id: 'tsparticles',
                options: {
                    fullScreen: { enable: false },
                    detectRetina: true,
                    fpsLimit: 60,
                    background: { color: 'transparent' },
                    particles: {
                        number: {
                            value: isMobile ? 18 : 32,
                            density: { enable: true, width: 1400, height: 900 },
                        },
                        shape: {
                            type: 'emoji',
                            options: {
                                emoji: {
                                    value: ['🎉', '✨', '❄️', '🎊', '⭐'],
                                    font: '"Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji", sans-serif',
                                    padding: 0,
                                },
                            },
                        },
                        size: { value: { min: 12, max: 22 } },
                        opacity: {
                            value: { min: 0.28, max: 0.78 },
                            animation: {
                                enable: true,
                                speed: 0.45,
                                sync: false,
                                startValue: 'random',
                                destroy: 'none',
                            },
                        },
                        move: {
                            enable: true,
                            speed: { min: 0.3, max: 1.1 },
                            direction: 'bottom',
                            random: true,
                            straight: false,
                            outModes: { default: 'out' },
                        },
                    },
                    interactivity: {
                        events: {
                            onHover: { enable: false },
                            onClick: { enable: false },
                        },
                    },
                },
            });
        };

        initializeParticles().catch(function () {
            particlesElement.remove();
        });
    }

    const toggle = document.querySelector('.nav-toggle');
    const menu = document.getElementById('mobile-menu');

    if (toggle && menu) {
        const ornament = toggle.querySelector('.ornament');

        const setMenu = function (open, animate = true) {
            if (open) {
                menu.hidden = false;
                menu.classList.add('open');

                if (animate) {
                    gsap.fromTo(menu, { autoAlpha: 0, y: -12 }, {
                        autoAlpha: 1,
                        y: 0,
                        duration: 0.28,
                        ease: 'power2.out',
                        clearProps: 'transform',
                    });
                    gsap.from(menu.querySelectorAll('a, button'), {
                        opacity: 0,
                        y: 8,
                        duration: 0.28,
                        stagger: 0.05,
                        ease: 'power2.out',
                        delay: 0.04,
                    });
                    if (ornament) {
                        gsap.to(ornament, { scale: 1.08, rotate: 12, duration: 0.45, ease: 'back.out(2)' });
                    }
                } else {
                    menu.style.opacity = '1';
                    menu.style.visibility = 'visible';
                    menu.style.transform = 'none';
                }
            } else {
                const finish = function () {
                    menu.hidden = true;
                    menu.classList.remove('open');
                    gsap.set(menu, { clearProps: 'opacity,visibility,transform' });
                };

                if (animate) {
                    gsap.to(menu, { autoAlpha: 0, y: -10, duration: 0.2, ease: 'power2.in', onComplete: finish });
                    if (ornament) {
                        gsap.to(ornament, { scale: 1, rotate: 0, duration: 0.35, ease: 'power2.out', clearProps: 'transform' });
                    }
                } else {
                    finish();
                }
            }

            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        };

        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true', !prefersReducedMotion);
        });

        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                setMenu(false, !prefersReducedMotion);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                setMenu(false, !prefersReducedMotion);
                toggle.focus();
            }
        });
    }

    const revealTargets = document.querySelectorAll('.reveal');

    if (prefersReducedMotion) {
        revealTargets.forEach(function (element) {
            element.classList.add('is-visible');
        });
        return;
    }

    const heroTargets = document.querySelectorAll('.hero-copy, .scene');
    const scrollTargets = Array.from(revealTargets).filter(function (element) {
        return !element.classList.contains('hero-copy') && !element.classList.contains('scene');
    });

    gsap.set(scrollTargets, { opacity: 0, y: 26 });
    gsap.set(heroTargets, { opacity: 1, y: 0 });

    if (scrollTargets.length > 0) {
        ScrollTrigger.batch(scrollTargets, {
            start: 'top 85%',
            once: true,
            interval: 0.1,
            batchMax: 4,
            onEnter: function (batch) {
                gsap.to(batch, {
                    opacity: 1,
                    y: 0,
                    duration: 0.85,
                    ease: 'power3.out',
                    stagger: 0.12,
                    overwrite: true,
                });

                const nodes = batch
                    .map(function (element) {
                        return element.querySelector('.garland-node');
                    })
                    .filter(Boolean);

                if (nodes.length > 0) {
                    gsap.fromTo(nodes, { scale: 0.72, rotate: -10 }, {
                        scale: 1,
                        rotate: 0,
                        duration: 0.7,
                        ease: 'back.out(2)',
                        stagger: 0.1,
                        overwrite: true,
                    });
                }
            },
        });
    }

    if (document.querySelector('.hero')) {
        gsap.timeline({ defaults: { ease: 'power3.out' } })
            .from('.hero-copy > *', { opacity: 0, y: 24, duration: 0.7, stagger: 0.09 }, 0)
            .from('.scene-svg', { opacity: 0, scale: 0.94, rotate: -2, duration: 1 }, 0.1)
            .from('.hero-festoon .bulb', { opacity: 0, y: -14, duration: 0.5, stagger: 0.05 }, 0);
    }

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function () {
            ScrollTrigger.refresh();
        });
    }
})();
