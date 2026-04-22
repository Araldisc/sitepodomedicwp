/* ================================================================== */
/* SCRIPT PRINCIPAL: Preenche tudo com base no objeto UNIDADE          */
/* ================================================================== */

document.addEventListener('DOMContentLoaded', function () {
    const U = UNIDADE;

    // ── LOGO ──
    const navLogo = document.getElementById('nav-logo');
    navLogo.src = U.logoUrl;
    navLogo.onerror = function () { this.src = U.logoFallback; };

    // ── NOME E CIDADE NA NAVBAR ──
    document.getElementById('nav-nome').textContent = U.nome;
    document.getElementById('nav-cidade').textContent = U.cidade;

    // ── TODOS OS LINKS DE WHATSAPP ──
    document.getElementById('nav-cta').href = U.whatsappLink;
    document.getElementById('mobile-cta').href = U.whatsappLinkSimples;
    document.getElementById('hero-cta-whatsapp').href = U.whatsappLink;
    document.getElementById('btn-convenios').href = U.whatsappLinkSimples;
    document.getElementById('contato-whatsapp-btn').href = U.whatsappLinkSimples;
    document.getElementById('fab-whatsapp').href = U.whatsappLinkSimples;
    document.getElementById('footer-whatsapp').href = U.whatsappLinkSimples;

    // Links "Agendar Avaliação" dos cards de serviço
    document.querySelectorAll('[data-link="whatsapp"]').forEach(function (el) {
        el.href = U.whatsappLinkSimples;
    });

    // ── DEPOIMENTO ──
    document.getElementById('depoimento-cidade-texto').textContent = U.cidadeCurta;
    document.getElementById('depoimento-texto').textContent = '"' + U.depoimento.texto + '"';
    document.getElementById('depoimento-inicial').textContent = U.depoimento.autorInicial;
    document.getElementById('depoimento-autor').textContent = U.depoimento.autorNome;
    document.getElementById('depoimento-descricao').textContent = U.depoimento.autorDescricao;

    // ── FOTO DA CLÍNICA ──
    const fotoClinica = document.getElementById('foto-clinica');
    fotoClinica.src = U.fotoClinicaUrl;
    fotoClinica.alt = U.fotoClinicaAlt;

    // ── TEXTO DA CLÍNICA NA FOTO ──
    document.getElementById('clinica-cidade-titulo').textContent = U.cidadeCurta.toUpperCase();
    document.getElementById('clinica-endereco-resumido').textContent = U.enderecoResumido;

    // ── CONVÊNIO ──
    document.getElementById('texto-convenio').textContent = U.textoConvenio;

    // ── CONTATO: ENDEREÇO ──
    document.getElementById('contato-endereco-1').textContent = U.enderecoLinha1;
    document.getElementById('contato-endereco-2').textContent = U.enderecoLinha2;
    document.getElementById('contato-referencia').textContent = U.enderecoReferencia;

    // ── CONTATO: TELEFONE ──
    document.getElementById('contato-telefone').textContent = U.whatsappExibicao;

    // ── CONTATO: HORÁRIOS (Gerados dinamicamente) ──
    const horariosContainer = document.getElementById('horarios-container');
    horariosContainer.innerHTML = '';
    U.horarios.forEach(function (h, index) {
        const div = document.createElement('div');
        div.className = 'horario-item';

        if (index < U.horarios.length - 1) {
            div.className += ' horario-item--border';
        }

        if (h.fechado) {
            div.className += ' horario-item--fechado';
        } else if (h.destaque) {
            div.className += ' horario-item--destaque';
        }

        div.innerHTML = '<span>' + h.dias + '</span><span>' + h.horas + '</span>';
        horariosContainer.appendChild(div);
    });

    // ── FOOTER ──
    document.getElementById('footer-nome').textContent = U.nome;
    document.getElementById('footer-instagram').href = U.instagramUrl;
    document.getElementById('footer-franquia').href = U.franquiaUrl;
    document.getElementById('footer-copyright').textContent = '© ' + U.anoFooter + ' ' + U.nome + '. Todos direitos reservados.';
    document.getElementById('footer-cnpj').textContent = 'CNPJ: ' + U.cnpj;

    // ── INICIALIZA ÍCONES LUCIDE ──
    


    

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

        // ✅ Recria apenas o ícone do botão, não todos os ícones da página
        menuIcon.innerHTML = '';
        lucide.createIcons({
            nodes: [menuIcon]
        });
    }

    mobileToggle.addEventListener('click', toggleMenu);
    mobileLinks.forEach(function (link) {
        link.addEventListener('click', toggleMenu);
    });

    // ── ANIMAÇÃO NO SCROLL (Intersection Observer) ──
    // ✅ iOS Fix: desativa animação no iOS (conteúdo começa invisível e Observer
    // às vezes não dispara corretamente no Safari)
    if (isIOS || isSafari) {
        // No iOS mostra tudo diretamente sem animação
        document.querySelectorAll('.animate-on-scroll').forEach(function (element) {
            element.classList.add('is-visible');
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

        document.querySelectorAll('.animate-on-scroll').forEach(function (element) {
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
        // ✅ iOS/Safari: desativa parallax completamente
        heroContent.style.opacity = '1';
        heroContent.style.transform = 'none';
        heroContent.style.willChange = 'auto';

    } else if (heroContent && !isMobile) {
        // ✅ Desktop: parallax suave
        window.addEventListener('scroll', function () {
            if (!parallaxTicking) {
                requestAnimationFrame(updateParallax);
                parallaxTicking = true;
            }
        }, { passive: true });

    } else if (heroContent && isMobile) {
        // ✅ Mobile Android: apenas fade
        const mobileParallax = rafThrottle(function () {
            const scroll = window.scrollY;
            if (scroll < window.innerHeight) {
                const opacity = 1 - (scroll / (window.innerHeight * 0.85));
                heroContent.style.opacity = Math.max(0, opacity);
            }
        });

        window.addEventListener('scroll', mobileParallax, { passive: true });
    }


    // ── INICIALIZA ÍCONES LUCIDE ──
    lucide.createIcons();
});