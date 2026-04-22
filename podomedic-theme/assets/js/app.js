/* ================================================================== */
/* SCRIPT PRINCIPAL: Preenche tudo com base nas configurações do WP    */
/* ================================================================== */

document.addEventListener('DOMContentLoaded', function () {
    // Inicializa ícones Lucide
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // ── DETECÇÃO DE DISPOSITIVO ──
    const isMobile = /Android|iPhone|iPad|iPod|Opera Mini|IEMobile/i.test(navigator.userAgent)
        || window.matchMedia('(max-width: 768px)').matches;
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent);
    const isSafari = /^((?!chrome|android).)*safari/i.test(navigator.userAgent);

    // ── UTILITÁRIO: requestAnimationFrame Throttle ──
    function rafThrottle(callback) {
        let rafId = null;
        return function (...args) {
            if (rafId) return;
            rafId = requestAnimationFrame(() => {
                callback.apply(this, args);
                rafId = null;
            });
        };
    }

    // ── NAVBAR: Scroll Effect ──
    const navbar = document.getElementById('navbar');
    const navContainer = document.getElementById('nav-container');
    let navTicking = false;

    function updateNavbar() {
        const scrollY = window.scrollY;

        if (scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }

        navTicking = false;
    }

    window.addEventListener('scroll', function () {
        if (!navTicking) {
            requestAnimationFrame(updateNavbar);
            navTicking = true;
        }
    }, { passive: true });

    // ── MENU MOBILE ──
    const mobileToggle = document.getElementById('mobile-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const mobileLinks = document.querySelectorAll('.mobile-link');
    let isMenuOpen = false;

    function toggleMenu() {
        isMenuOpen = !isMenuOpen;

        if (isMenuOpen) {
            mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
            mobileMenu.classList.add('opacity-100', 'pointer-events-auto');
            menuIcon.setAttribute('data-lucide', 'x');
            mobileToggle.setAttribute('aria-expanded', 'true');
        } else {
            mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
            menuIcon.setAttribute('data-lucide', 'menu');
            mobileToggle.setAttribute('aria-expanded', 'false');
        }

        // Recria apenas o ícone do botão
        menuIcon.innerHTML = '';
        if (typeof lucide !== 'undefined') {
            lucide.createIcons({
                nodes: [menuIcon]
            });
        }
    }

    if (mobileToggle) {
        mobileToggle.addEventListener('click', toggleMenu);
        mobileLinks.forEach(function (link) {
            link.addEventListener('click', toggleMenu);
        });
    }

    // ── ANIMAÇÃO NO SCROLL (Intersection Observer) ──
    // Correção para iOS: garante que todos os elementos sejam visíveis
    const allAnimatedElements = document.querySelectorAll('.animate-on-scroll');
    
    if (isIOS || isSafari) {
        // iOS/Safari: mostra tudo imediatamente sem animação
        allAnimatedElements.forEach(function (element) {
            element.classList.add('is-visible');
            element.style.opacity = '1';
            element.style.visibility = 'visible';
        });
    } else {
        const observerOptions = {
            root: null,
            rootMargin: isMobile ? '0px 0px -5% 0px' : '0px',
            threshold: isMobile ? 0.05 : 0.1
        };

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        allAnimatedElements.forEach(function (element) {
            observer.observe(element);
        });
    }

    // ── HERO PARALLAX ──
    const heroContent = document.getElementById('hero-content');
    let parallaxTicking = false;

    function updateParallax() {
        const scroll = window.scrollY;

        if (scroll < window.innerHeight) {
            const opacity = 1 - (scroll / (window.innerHeight * 0.85));
            const translateY = scroll * 0.4;

            heroContent.style.opacity = Math.max(0, opacity);
            heroContent.style.transform = 'translateY(' + translateY + 'px)';
        }

        parallaxTicking = false;
    }

    if (heroContent && (isIOS || isSafari)) {
        // iOS/Safari: desativa parallax completamente
        heroContent.style.opacity = '1';
        heroContent.style.transform = 'none';
        heroContent.style.willChange = 'auto';

    } else if (heroContent && !isMobile) {
        // Desktop: parallax suave
        window.addEventListener('scroll', function () {
            if (!parallaxTicking) {
                requestAnimationFrame(updateParallax);
                parallaxTicking = true;
            }
        }, { passive: true });

    } else if (heroContent && isMobile) {
        // Mobile Android: apenas fade
        const mobileParallax = rafThrottle(function () {
            const scroll = window.scrollY;
            if (scroll < window.innerHeight) {
                const opacity = 1 - (scroll / (window.innerHeight * 0.85));
                heroContent.style.opacity = Math.max(0, opacity);
            }
        });

        window.addEventListener('scroll', mobileParallax, { passive: true });
    }
});
