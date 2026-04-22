<?php
/**
 * Template Name: Landing Page PodoMedic
 * 
 * Template para página inicial tipo landing page
 * 
 * @package PodoMedic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Obtém configurações do Customizer
$nome = podomedic_get_option('podomedic_nome', 'PodoMedic');
$cidade = podomedic_get_option('podomedic_cidade', 'Brusque - SC');
$cidade_curta = podomedic_get_option('podomedic_cidade_curta', 'Brusque');
$estado = podomedic_get_option('podomedic_estado', 'SC');
$logo_url = podomedic_get_option('podomedic_logo_url', '');
if (empty($logo_url)) {
    $logo_url = podomedic_get_default_logo_url();
}
$cnpj = podomedic_get_option('podomedic_cnpj', '23.497.844/0001-95');
$ano_footer = podomedic_get_option('podomedic_ano_footer', date('Y'));
$franquia_url = podomedic_get_option('podomedic_franquia_url', 'https://podomedic.com.br/');

$whatsapp_numero = podomedic_get_option('podomedic_whatsapp_numero', '5547996173805');
$whatsapp_exibicao = podomedic_get_option('podomedic_whatsapp_exibicao', '(47) 99617-3805');
$whatsapp_mensagem = podomedic_get_option('podomedic_whatsapp_mensagem', 'Olá, gostaria de agendar uma avaliação gratuita na PodoMedic Brusque!');
$instagram_url = podomedic_get_option('podomedic_instagram_url', 'https://www.instagram.com/podomedic.brusque/');
$whatsapp_link = podomedic_get_whatsapp_link();
$whatsapp_link_simples = podomedic_get_whatsapp_link(true);

$endereco_linha1 = podomedic_get_option('podomedic_endereco_linha1', 'Rua Mathilde Hoffmann, 45 - Sala 02');
$endereco_linha2 = podomedic_get_option('podomedic_endereco_linha2', 'Centro 2, Brusque - SC, 88353-120');
$endereco_referencia = podomedic_get_option('podomedic_endereco_referencia', '(Ao lado do Gaúcho Lanches)');
$endereco_resumido = podomedic_get_option('podomedic_endereco_resumido', 'Rua Mathilde Hoffmann, 45');

$foto_clinica_url = podomedic_get_option('podomedic_foto_clinica_url', '');
if (empty($foto_clinica_url)) {
    $foto_clinica_url = podomedic_get_default_clinic_photo_url();
}
$foto_clinica_alt = podomedic_get_option('podomedic_foto_clinica_alt', 'Fachada da Clínica PodoMedic');

$depoimento_texto = podomedic_get_option('podomedic_depoimento_texto', 'Fui muito bem atendida na Podomedic! Equipe extremamente atenciosa, ambiente limpo e acolhedor. Saí super satisfeita com o resultado e com o cuidado em cada detalhe. Super recomendo!');
$depoimento_autor_nome = podomedic_get_option('podomedic_depoimento_autor_nome', 'Janaina dos Santos');
$depoimento_autor_inicial = podomedic_get_option('podomedic_depoimento_autor_inicial', 'J');
$depoimento_autor_descricao = podomedic_get_option('podomedic_depoimento_autor_descricao', 'Cliente Podomedic Brusque');

$texto_convenio = podomedic_get_option('podomedic_texto_convenio', 'Temos parceria e somos conveniados com diversos sindicatos da cidade de Brusque para promover descontos aos nossos pacientes associados. Consulte-nos!');

$horarios = podomedic_get_horarios();
?>

<div class="podomedic-wrapper">
    <!-- Luzes de fundo -->
    <div class="luz-bg-container z-0">
        <div class="luz-orb orb-1"></div>
        <div class="luz-orb orb-2"></div>
        <div class="luz-orb orb-3"></div>
    </div>

    <!-- Navegação -->
    <nav id="navbar" class="nav-wrapper">
        <div class="container container-nav">
            <div id="nav-container" class="nav-pill">
                <div class="nav-brand group-hover-trigger">
                    <div class="nav-logo-box">
                        <img id="nav-logo" alt="<?php echo esc_attr($nome); ?>" class="nav-logo-img" src="<?php echo esc_url($logo_url); ?>" onerror="this.src='<?php echo esc_url($logo_url); ?>'"/>
                    </div>
                    <div class="nav-titles">
                        <span id="nav-nome" class="nav-title-main"><?php echo esc_html($nome); ?></span>
                        <span id="nav-cidade" class="nav-title-sub"><?php echo esc_html($cidade); ?></span>
                    </div>
                </div>

                <div class="nav-links">
                    <a href="#home" class="nav-link"><?php _e('Início', 'podomedic-theme'); ?></a>
                    <a href="#servicos" class="nav-link"><?php _e('Tratamentos', 'podomedic-theme'); ?></a>
                    <a href="#clinica" class="nav-link"><?php _e('Estrutura', 'podomedic-theme'); ?></a>
                    <a href="#depoimentos" class="nav-link"><?php _e('Depoimentos', 'podomedic-theme'); ?></a>
                </div>

                <a id="nav-cta" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($whatsapp_link); ?>" class="nav-btn-highlight">
                    <?php _e('Avaliação Gratuita', 'podomedic-theme'); ?>
                </a>

                <button id="mobile-toggle" class="nav-mobile-btn" aria-label="<?php _e('Menu', 'podomedic-theme'); ?>">
                    <i data-lucide="menu" id="menu-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Menu Mobile -->
    <div id="mobile-menu" class="mobile-menu-overlay">
        <div class="mobile-menu-content">
            <a href="#home" class="mobile-link"><?php _e('Início', 'podomedic-theme'); ?></a>
            <a href="#servicos" class="mobile-link"><?php _e('Tratamentos', 'podomedic-theme'); ?></a>
            <a href="#clinica" class="mobile-link"><?php _e('Estrutura', 'podomedic-theme'); ?></a>
            <a href="#depoimentos" class="mobile-link"><?php _e('Depoimentos', 'podomedic-theme'); ?></a>
            <a id="mobile-cta" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($whatsapp_link_simples); ?>" class="btn-highlight w-full mt-6">
                <?php _e('Agendar Avaliação', 'podomedic-theme'); ?>
            </a>
        </div>
    </div>

    <main>
        <!-- Hero -->
        <section id="home" class="hero-section">
            <div class="container hero-content" id="hero-content">
                <div class="hero-badge animate-on-scroll">
                    <span class="hero-badge-dot"></span>
                    <span class="hero-badge-text"><?php _e('A MAIOR REDE DE CLÍNICAS DO SUL DO PAÍS', 'podomedic-theme'); ?></span>
                </div>

                <h1 class="hero-title animate-on-scroll">
                    <?php _e('SOMOS A SOLUÇÃO <br class="hero-break" />', 'podomedic-theme'); ?>
                    <span class="text-gradient"><?php _e('PARA OS SEUS PÉS.', 'podomedic-theme'); ?></span>
                </h1>

                <p class="hero-subtitle animate-on-scroll">
                    <?php 
                    printf(
                        __('Somos a %s a maior rede de clínicas de Podologia do sul do país.', 'podomedic-theme'),
                        '<strong>' . esc_html($nome) . '</strong>'
                    );
                    ?>
                </p>

                <div class="hero-actions animate-on-scroll">
                    <a id="hero-cta-whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($whatsapp_link); ?>" class="btn-highlight hero-btn group-hover-trigger">
                        <?php _e('Avaliação Gratuita', 'podomedic-theme'); ?>
                        <i data-lucide="arrow-up-right" class="icon-small ml-2 icon-move-up"></i>
                    </a>
                    <a href="https://www.trinks.com/podomedic" target="_blank" rel="noopener noreferrer" class="btn-white hero-btn group-hover-trigger">
                        <?php _e('Agende Online', 'podomedic-theme'); ?>
                        <i data-lucide="calendar" class="icon-small ml-2 icon-scale-up"></i>
                    </a>
                    <a href="#servicos" class="btn-outline hero-btn">
                        <?php _e('Nossos Tratamentos', 'podomedic-theme'); ?>
                    </a>
                </div>
            </div>
        </section>

        <!-- Serviços -->
        <section id="servicos" class="services-section">
            <div class="container relative z-10">
                <div class="section-heading text-center animate-on-scroll">
                    <h2 class="section-title"><?php _e('NOSSAS <span class="text-primary">ESPECIALIDADES</span>', 'podomedic-theme'); ?></h2>
                    <p class="section-subtitle mx-auto"><?php _e('Tratamos diversas podopatologias e promovemos a prevenção para manter seus pés saudáveis e sem dores.', 'podomedic-theme'); ?></p>
                </div>

                <div class="services-grid">
                    <!-- Card 1: Unha Encravada -->
                    <div class="animate-on-scroll" style="transition-delay: 0.1s">
                        <div class="glass-card service-card group-hover-trigger">
                            <div class="service-icon-box">
                                <i data-lucide="shield-check" class="base-icon"></i>
                            </div>
                            <span class="service-badge"><?php _e('Tratamento Completo', 'podomedic-theme'); ?></span>
                            <h3 class="service-title"><?php _e('Unha Encravada', 'podomedic-theme'); ?></h3>
                            <p class="service-desc"><?php _e('Iniciamos o processo e acompanhamos até a total cicatrização. Valor cobrado somente no início do tratamento.', 'podomedic-theme'); ?></p>
                            <a href="<?php echo esc_url($whatsapp_link_simples); ?>" target="_blank" rel="noopener noreferrer" class="service-link">
                                <?php _e('Agendar Avaliação', 'podomedic-theme'); ?> <i data-lucide="chevron-right" class="icon-tiny ml-1 icon-move-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: Calos e Calosidades -->
                    <div class="animate-on-scroll" style="transition-delay: 0.2s">
                        <div class="glass-card service-card group-hover-trigger">
                            <div class="service-icon-box">
                                <i data-lucide="footprints" class="base-icon"></i>
                            </div>
                            <span class="service-badge"><?php _e('Alívio Imediato', 'podomedic-theme'); ?></span>
                            <h3 class="service-title"><?php _e('Calos e Calosidades', 'podomedic-theme'); ?></h3>
                            <p class="service-desc"><?php _e('Remoção segura para devolver o conforto. Tratamos a causa para evitar dores e desconfortos ao caminhar.', 'podomedic-theme'); ?></p>
                            <a href="<?php echo esc_url($whatsapp_link_simples); ?>" target="_blank" rel="noopener noreferrer" class="service-link">
                                <?php _e('Agendar Avaliação', 'podomedic-theme'); ?> <i data-lucide="chevron-right" class="icon-tiny ml-1 icon-move-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3: Micoses e Verrugas -->
                    <div class="animate-on-scroll" style="transition-delay: 0.3s">
                        <div class="glass-card service-card group-hover-trigger">
                            <div class="service-icon-box">
                                <i data-lucide="sparkles" class="base-icon"></i>
                            </div>
                            <span class="service-badge"><?php _e('Laserterapia', 'podomedic-theme'); ?></span>
                            <h3 class="service-title"><?php _e('Micoses e Verrugas', 'podomedic-theme'); ?></h3>
                            <p class="service-desc"><?php _e('Tratamentos avançados para infecções, deformidade nas unhas e podopatologias complexas.', 'podomedic-theme'); ?></p>
                            <a href="<?php echo esc_url($whatsapp_link_simples); ?>" target="_blank" rel="noopener noreferrer" class="service-link">
                                <?php _e('Agendar Avaliação', 'podomedic-theme'); ?> <i data-lucide="chevron-right" class="icon-tiny ml-1 icon-move-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 4: Prevenção & Estética -->
                    <div class="animate-on-scroll" style="transition-delay: 0.4s">
                        <div class="glass-card service-card group-hover-trigger">
                            <div class="service-icon-box">
                                <i data-lucide="badge-check" class="base-icon"></i>
                            </div>
                            <span class="service-badge"><?php _e('Cuidado Delicado', 'podomedic-theme'); ?></span>
                            <h3 class="service-title"><?php _e('Prevenção & Estética', 'podomedic-theme'); ?></h3>
                            <p class="service-desc"><?php _e('Serviços de manicure e pedicure com extrema sensibilidade, ideal para cutículas finas, com biossegurança total.', 'podomedic-theme'); ?></p>
                            <a href="<?php echo esc_url($whatsapp_link_simples); ?>" target="_blank" rel="noopener noreferrer" class="service-link">
                                <?php _e('Agendar Avaliação', 'podomedic-theme'); ?> <i data-lucide="chevron-right" class="icon-tiny ml-1 icon-move-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Depoimentos -->
        <section id="depoimentos" class="testimonials-section z-10">
            <div class="container animate-on-scroll">
                <div class="testimonials-card border-accent bg-grad-secondary-transparent">
                    <div class="testimonials-grid">
                        <div class="testimonials-col-left">
                            <h2 class="testimonials-title"><?php _e('A VOZ DE QUEM <span class="text-accent">CONFIA.</span>', 'podomedic-theme'); ?></h2>
                            <p class="testimonials-subtitle"><?php printf(__('Veja o que nossos clientes dizem sobre o cuidado e carinho da nossa equipe em %s.', 'podomedic-theme'), '<strong>' . esc_html($cidade_curta) . '</strong>'); ?></p>
                        </div>
                        <div class="testimonials-col-right bg-white-5 border-white-10">
                            <div class="testimonials-stars">
                                <i data-lucide="star" class="icon-star"></i>
                                <i data-lucide="star" class="icon-star"></i>
                                <i data-lucide="star" class="icon-star"></i>
                                <i data-lucide="star" class="icon-star"></i>
                                <i data-lucide="star" class="icon-star"></i>
                            </div>
                            <p id="depoimento-texto" class="testimonials-quote"><?php echo '"' . esc_html($depoimento_texto) . '"'; ?></p>
                            <div class="testimonials-author-row">
                                <div id="depoimento-inicial" class="author-avatar bg-grad-primary-accent"><?php echo esc_html($depoimento_autor_inicial); ?></div>
                                <div class="author-details">
                                    <div id="depoimento-autor" class="author-name"><?php echo esc_html($depoimento_autor_nome); ?></div>
                                    <div id="depoimento-descricao" class="author-role"><?php echo esc_html($depoimento_autor_descricao); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Estrutura -->
        <section id="clinica" class="clinic-section animate-on-scroll z-10">
            <div class="clinic-bg-icon">
                <i data-lucide="footprints" class="bg-icon-svg text-secondary"></i>
            </div>

            <div class="container clinic-grid z-10">
                <div class="clinic-col-left">
                    <div class="clinic-badge">
                        <div class="badge-icon bg-secondary text-white">
                            <i data-lucide="award" class="icon-xs"></i>
                        </div>
                        <span class="badge-text"><?php _e('Conforto & Bem-Estar', 'podomedic-theme'); ?></span>
                    </div>

                    <h2 class="section-title clinic-title text-secondary">
                        <?php _e('ESTRUTURA <br /> PENSADA PARA <br /> <span class="text-gradient">VOCÊ.</span>', 'podomedic-theme'); ?>
                    </h2>

                    <div class="features-grid">
                        <div class="feature-item">
                            <div class="text-primary"><i data-lucide="wifi" class="icon-base"></i></div>
                            <div class="feature-label"><?php _e('Wi-Fi Grátis', 'podomedic-theme'); ?></div>
                        </div>
                        <div class="feature-item">
                            <div class="text-primary"><i data-lucide="car" class="icon-base"></i></div>
                            <div class="feature-label"><?php _e('Estacionamento', 'podomedic-theme'); ?></div>
                        </div>
                        <div class="feature-item">
                            <div class="text-primary"><i data-lucide="accessibility" class="icon-base"></i></div>
                            <div class="feature-label"><?php _e('Acesso para Deficientes', 'podomedic-theme'); ?></div>
                        </div>
                        <div class="feature-item">
                            <div class="text-primary"><i data-lucide="credit-card" class="icon-base"></i></div>
                            <div class="feature-label"><?php _e('Aceita Cartões', 'podomedic-theme'); ?></div>
                        </div>
                        <div class="feature-item col-span-full">
                            <div class="text-primary"><i data-lucide="badge-check" class="icon-base"></i></div>
                            <div class="feature-label"><?php _e('Atendimento Especializado (Idosos, Adultos e Crianças)', 'podomedic-theme'); ?></div>
                        </div>
                    </div>

                    <div class="convenio-box bg-secondary-5 border-secondary-10">
                        <p class="convenio-text">
                            <span class="text-primary"><?php _e('Benefício Exclusivo:', 'podomedic-theme'); ?></span> <span id="texto-convenio"><?php echo esc_html($texto_convenio); ?></span>
                        </p>
                    </div>

                    <div class="clinic-btn-wrapper">
                        <a id="btn-convenios" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($whatsapp_link_simples); ?>" class="btn-dark clinic-btn">
                            <?php _e('Consultar Convênios', 'podomedic-theme'); ?>
                        </a>
                    </div>
                </div>

                <div class="clinic-col-right group-hover-trigger">
                    <div class="clinic-img-wrapper border-secondary-10 shadow-lg">
                        <img id="foto-clinica" alt="<?php echo esc_attr($foto_clinica_alt); ?>" class="clinic-img" src="<?php echo esc_url($foto_clinica_url); ?>" />
                        <div class="clinic-img-overlay bg-grad-secondary-top"></div>
                        <div class="clinic-img-content">
                            <div class="img-content-inner text-shadow-lg">
                                <?php printf(__('CLÍNICA %s <br /><span class="img-content-sub text-shadow-md">%s</span>', 'podomedic-theme'), esc_html(strtoupper($cidade_curta)), esc_html($endereco_resumido)); ?>
                            </div>
                        </div>
                    </div>

                    <div class="clinic-floating-card shadow-2xl bg-grad-primary-accent text-secondary">
                        <div class="floating-title"><?php _e('Atendimento Pontual', 'podomedic-theme'); ?></div>
                        <p class="floating-text text-secondary-70"><?php _e('Profissionais qualificadas e muito atenciosas aguardando por você.', 'podomedic-theme'); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contato -->
        <section id="contato" class="contact-section z-10">
            <div class="container-small contact-grid">
                <div class="glass-card contact-card border-primary-20 flex-center animate-on-scroll">
                    <div class="card-bg-icon opacity-40"><i data-lucide="map-pin" class="text-primary icon-xl"></i></div>
                    <h2 class="section-title text-white flex-base text-left-if-desktop">
                        <?php _e('VENHA NOS <br class="hidden-md" /> <span class="text-gradient">VISITAR.</span>', 'podomedic-theme'); ?>
                    </h2>

                    <div class="contact-info-list z-10">
                        <div class="info-block text-left-if-desktop">
                            <div class="info-title text-accent">
                                <i data-lucide="map-pin" class="icon-xs mr-2"></i> <?php _e('Endereço', 'podomedic-theme'); ?>
                            </div>
                            <div class="info-value text-white-90">
                                <span id="contato-endereco-1"><?php echo esc_html($endereco_linha1); ?></span><br />
                                <span id="contato-endereco-2"><?php echo esc_html($endereco_linha2); ?></span><br />
                                <span id="contato-referencia" class="text-xs text-primary italic"><?php echo esc_html($endereco_referencia); ?></span>
                            </div>
                        </div>

                        <div class="info-block text-left-if-desktop">
                            <div class="info-title text-accent">
                                <i data-lucide="clock" class="icon-xs mr-2"></i> <?php _e('Horário de funcionamento', 'podomedic-theme'); ?>
                            </div>
                            <div id="horarios-container" class="info-value-list text-white-90">
                                <?php foreach ($horarios as $index => $h): 
                                    $classes = 'horario-item';
                                    if ($index < count($horarios) - 1) $classes .= ' horario-item--border';
                                    if ($h['fechado']) $classes .= ' horario-item--fechado';
                                    elseif ($h['destaque']) $classes .= ' horario-item--destaque';
                                ?>
                                <div class="<?php echo esc_attr($classes); ?>">
                                    <span><?php echo esc_html($h['dias']); ?></span>
                                    <span><?php echo esc_html($h['horas']); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-card contact-card border-accent-20 flex-center-center text-center animate-on-scroll" style="transition-delay: 0.2s">
                    <div class="accent-icon-box shadow-primary-30 bg-grad-primary-accent mb-6 md-mb-8">
                        <i data-lucide="phone" class="text-secondary icon-lg"></i>
                    </div>
                    <h3 class="section-subtitle-white text-white"><?php _e('DÚVIDAS OU AGENDAMENTOS?', 'podomedic-theme'); ?></h3>
                    <p class="desc-text text-white-60"><?php _e('Caso não encontre sua dúvida no site, clique no botão abaixo e fale diretamente com nossa recepção pelo WhatsApp.', 'podomedic-theme'); ?></p>
                    <div id="contato-telefone" class="phone-number text-gradient"><?php echo esc_html($whatsapp_exibicao); ?></div>
                    <a id="contato-whatsapp-btn" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($whatsapp_link_simples); ?>" class="btn-white-block w-full text-secondary shadow-primary-20">
                        <?php _e('Chamar no WhatsApp', 'podomedic-theme'); ?>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer-section bg-dark border-white-5 z-10">
        <div class="container footer-grid">
            <div class="footer-brand-col">
                <div class="footer-logo-row mb-6 md-mb-8">
                    <div class="footer-logo-box bg-grad-primary-accent">
                        <i data-lucide="footprints" class="text-secondary icon-xs"></i>
                    </div>
                    <div class="footer-logo-text">
                        <span id="footer-nome" class="footer-title"><?php echo esc_html($nome); ?></span>
                        <span class="footer-subtitle text-accent"><?php _e('Podologia', 'podomedic-theme'); ?></span>
                    </div>
                </div>
                <p class="footer-desc text-white-40"><?php _e('A maior rede de clínicas de Podologia do sul do país. <br class="hidden-md" /> Somos a solução para os seus pés.', 'podomedic-theme'); ?></p>
            </div>

            <div class="footer-links-col">
                <div class="link-list">
                    <a href="#home" class="footer-link"><?php _e('Início', 'podomedic-theme'); ?></a>
                    <a href="#servicos" class="footer-link"><?php _e('Tratamentos', 'podomedic-theme'); ?></a>
                    <a href="#clinica" class="footer-link"><?php _e('Estrutura', 'podomedic-theme'); ?></a>
                </div>
                <div class="link-list">
                    <a id="footer-instagram" href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener noreferrer" class="footer-link-accent"><?php _e('Instagram', 'podomedic-theme'); ?></a>
                    <a id="footer-whatsapp" href="<?php echo esc_url($whatsapp_link_simples); ?>" target="_blank" rel="noopener noreferrer" class="footer-link-accent"><?php _e('WhatsApp', 'podomedic-theme'); ?></a>
                </div>
            </div>

            <div class="footer-franchise text-right-if-desktop">
                <div class="franchise-title text-primary"><?php _e('Seja um Franqueado', 'podomedic-theme'); ?></div>
                <p class="franchise-desc text-white-40"><?php _e('Já pensou em abrir uma Clínica PodoMedic com margens de até 35% de lucratividade?', 'podomedic-theme'); ?></p>
                <a id="footer-franquia" href="<?php echo esc_url($franquia_url); ?>" target="_blank" rel="noopener noreferrer" class="franchise-link text-accent">
                    <?php _e('Saiba mais sobre a Franquia', 'podomedic-theme'); ?> <i data-lucide="external-link" class="icon-tiny ml-2"></i>
                </a>
            </div>
        </div>

        <div class="container footer-bottom border-white-5 text-white-20">
            <span id="footer-copyright" class="footer-copy"><?php echo '© ' . esc_html($ano_footer) . ' ' . esc_html($nome) . '. ' . __('Todos direitos reservados.', 'podomedic-theme'); ?></span>
            <div class="footer-cnpj"><span id="footer-cnpj"><?php echo __('CNPJ:', 'podomedic-theme') . ' ' . esc_html($cnpj); ?></span></div>
        </div>
    </footer>

    <!-- FAB WhatsApp -->
    <div class="fab-wrapper z-60 hidden-md">
        <a id="fab-whatsapp" target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($whatsapp_link_simples); ?>" class="fab-btn group-hover-trigger bg-grad-primary-accent shadow-primary-30">
            <i data-lucide="phone" class="icon-base"></i>
            <span class="fab-text"><?php _e('Agendar Avaliação', 'podomedic-theme'); ?></span>
        </a>
    </div>
</div>

<?php
get_footer();
