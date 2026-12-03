import { tsParticles } from '@tsparticles/engine';
import { loadSlim } from '@tsparticles/slim';

(function () {
    document.documentElement.classList.add('has-js');

    const particlesElement = document.getElementById('tsparticles');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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
        const setMenu = function (open) {
            if (open) {
                menu.hidden = false;
                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        menu.classList.add('open');
                    });
                });
            } else {
                menu.classList.remove('open');
                window.setTimeout(function () {
                    if (!menu.classList.contains('open')) {
                        menu.hidden = true;
                    }
                }, 240);
            }

            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        };

        toggle.addEventListener('click', function () {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
        });

        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                setMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                setMenu(false);
                toggle.focus();
            }
        });
    }

    const revealTargets = document.querySelectorAll('.reveal');

    if (!('IntersectionObserver' in window)) {
        revealTargets.forEach(function (element) {
            element.classList.add('is-visible');
        });
        return;
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.18 });

    revealTargets.forEach(function (element) {
        observer.observe(element);
    });
})();
