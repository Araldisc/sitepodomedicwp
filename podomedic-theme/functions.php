<?php
/**
 * PodoMedic Theme Functions and Definitions
 *
 * @package PodoMedic_Theme
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Define constantes do tema
 */
define('PODOMEDIC_VERSION', '1.0.0');
define('PODOMEDIC_DIR', get_template_directory());
define('PODOMEDIC_URI', get_template_directory_uri());

/**
 * Setup inicial do tema
 */
function podomedic_setup() {
    // Adiciona suporte a título dinâmico
    add_theme_support('title-tag');
    
    // Adiciona suporte a logos personalizados
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Adiciona suporte a imagens destacadas
    add_theme_support('post-thumbnails');
    
    // Registra menus de navegação
    register_nav_menus(array(
        'primary'   => __('Menu Principal', 'podomedic-theme'),
        'footer'    => __('Menu Rodapé', 'podomedic-theme'),
    ));
    
    // Adiciona suporte a HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Adiciona suporte a Customizer
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'podomedic_setup');

/**
 * Enqueue scripts e styles
 */
function podomedic_scripts() {
    // Carrega Google Fonts
    wp_enqueue_style(
        'podomedic-google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,700;0,800;0,900;1,500&display=swap',
        array(),
        null
    );
    
    // Carrega CSS principal
    wp_enqueue_style(
        'podomedic-style',
        PODOMEDIC_URI . '/assets/css/style.css',
        array('podomedic-google-fonts'),
        PODOMEDIC_VERSION
    );
    
    // Carrega Lucide Icons
    wp_enqueue_script(
        'lucide-icons',
        'https://unpkg.com/lucide@0.292.0/dist/umd/lucide.min.js',
        array(),
        '0.292.0',
        true
    );
    
    // Carrega script principal
    wp_enqueue_script(
        'podomedic-app',
        PODOMEDIC_URI . '/assets/js/app.js',
        array('lucide-icons', 'jquery'),
        PODOMEDIC_VERSION,
        true
    );
    
    // Localiza script com configurações do WordPress
    wp_localize_script('podomedic-app', 'podomedicConfig', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
    ));
}
add_action('wp_enqueue_scripts', 'podomedic_scripts');

/**
 * Registrar configurações do Customizer
 */
function podomedic_customize_register($wp_customize) {
    
    // ==========================================
    // SEÇÃO: CONFIGURAÇÕES GERAIS
    // ==========================================
    $wp_customize->add_section('podomedic_general', array(
        'title'    => __('Configurações Gerais', 'podomedic-theme'),
        'priority' => 30,
    ));
    
    // Nome da Clínica
    $wp_customize->add_setting('podomedic_nome', array(
        'default'           => 'PodoMedic',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_nome', array(
        'label'   => __('Nome da Clínica', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'text',
    ));
    
    // Cidade (completa)
    $wp_customize->add_setting('podomedic_cidade', array(
        'default'           => 'Brusque - SC',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_cidade', array(
        'label'   => __('Cidade (completa)', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'text',
    ));
    
    // Cidade (curta)
    $wp_customize->add_setting('podomedic_cidade_curta', array(
        'default'           => 'Brusque',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_cidade_curta', array(
        'label'   => __('Cidade (curta)', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'text',
    ));
    
    // Estado
    $wp_customize->add_setting('podomedic_estado', array(
        'default'           => 'SC',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_estado', array(
        'label'   => __('Estado', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'text',
    ));
    
    // Logo URL
    $wp_customize->add_setting('podomedic_logo_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'podomedic_logo_url', array(
        'label'   => __('Logo da Clínica', 'podomedic-theme'),
        'section' => 'podomedic_general',
    )));
    
    // CNPJ
    $wp_customize->add_setting('podomedic_cnpj', array(
        'default'           => '23.497.844/0001-95',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_cnpj', array(
        'label'   => __('CNPJ', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'text',
    ));
    
    // Ano do Footer
    $wp_customize->add_setting('podomedic_ano_footer', array(
        'default'           => date('Y'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_ano_footer', array(
        'label'   => __('Ano do Footer', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'text',
    ));
    
    // URL da Franquia
    $wp_customize->add_setting('podomedic_franquia_url', array(
        'default'           => 'https://podomedic.com.br/',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_franquia_url', array(
        'label'   => __('URL da Franquia', 'podomedic-theme'),
        'section' => 'podomedic_general',
        'type'    => 'url',
    ));
    
    // ==========================================
    // SEÇÃO: WHATSAPP E CONTATO
    // ==========================================
    $wp_customize->add_section('podomedic_contact', array(
        'title'    => __('WhatsApp e Contato', 'podomedic-theme'),
        'priority' => 31,
    ));
    
    // WhatsApp Número
    $wp_customize->add_setting('podomedic_whatsapp_numero', array(
        'default'           => '5547996173805',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_whatsapp_numero', array(
        'label'   => __('WhatsApp (número completo)', 'podomedic-theme'),
        'section' => 'podomedic_contact',
        'type'    => 'text',
        'description' => __('Ex: 5547996173805', 'podomedic-theme'),
    ));
    
    // WhatsApp Exibição
    $wp_customize->add_setting('podomedic_whatsapp_exibicao', array(
        'default'           => '(47) 99617-3805',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_whatsapp_exibicao', array(
        'label'   => __('WhatsApp (para exibição)', 'podomedic-theme'),
        'section' => 'podomedic_contact',
        'type'    => 'text',
    ));
    
    // WhatsApp Mensagem Padrão
    $wp_customize->add_setting('podomedic_whatsapp_mensagem', array(
        'default'           => 'Olá, gostaria de agendar uma avaliação gratuita na PodoMedic Brusque!',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_whatsapp_mensagem', array(
        'label'   => __('Mensagem padrão do WhatsApp', 'podomedic-theme'),
        'section' => 'podomedic_contact',
        'type'    => 'textarea',
    ));
    
    // Instagram URL
    $wp_customize->add_setting('podomedic_instagram_url', array(
        'default'           => 'https://www.instagram.com/podomedic.brusque/',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_instagram_url', array(
        'label'   => __('Instagram URL', 'podomedic-theme'),
        'section' => 'podomedic_contact',
        'type'    => 'url',
    ));
    
    // ==========================================
    // SEÇÃO: ENDEREÇO
    // ==========================================
    $wp_customize->add_section('podomedic_address', array(
        'title'    => __('Endereço', 'podomedic-theme'),
        'priority' => 32,
    ));
    
    // Endereço Linha 1
    $wp_customize->add_setting('podomedic_endereco_linha1', array(
        'default'           => 'Rua Mathilde Hoffmann, 45 - Sala 02',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_endereco_linha1', array(
        'label'   => __('Endereço - Linha 1', 'podomedic-theme'),
        'section' => 'podomedic_address',
        'type'    => 'text',
    ));
    
    // Endereço Linha 2
    $wp_customize->add_setting('podomedic_endereco_linha2', array(
        'default'           => 'Centro 2, Brusque - SC, 88353-120',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_endereco_linha2', array(
        'label'   => __('Endereço - Linha 2', 'podomedic-theme'),
        'section' => 'podomedic_address',
        'type'    => 'text',
    ));
    
    // Endereço Referência
    $wp_customize->add_setting('podomedic_endereco_referencia', array(
        'default'           => '(Ao lado do Gaúcho Lanches)',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_endereco_referencia', array(
        'label'   => __('Ponto de referência', 'podomedic-theme'),
        'section' => 'podomedic_address',
        'type'    => 'text',
    ));
    
    // Endereço Resumido
    $wp_customize->add_setting('podomedic_endereco_resumido', array(
        'default'           => 'Rua Mathilde Hoffmann, 45',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_endereco_resumido', array(
        'label'   => __('Endereço resumido', 'podomedic-theme'),
        'section' => 'podomedic_address',
        'type'    => 'text',
    ));
    
    // ==========================================
    // SEÇÃO: HORÁRIOS DE FUNCIONAMENTO
    // ==========================================
    $wp_customize->add_section('podomedic_hours', array(
        'title'    => __('Horários de Funcionamento', 'podomedic-theme'),
        'priority' => 33,
    ));
    
    // Horário 1
    $wp_customize->add_setting('podomedic_horario1_dias', array(
        'default'           => 'Segunda a Sexta',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario1_dias', array(
        'label'   => __('Dia 1 - Dias', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_horario1_horas', array(
        'default'           => '09:00 às 19:00',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario1_horas', array(
        'label'   => __('Dia 1 - Horas', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_horario1_destaque', array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario1_destaque', array(
        'label'   => __('Dia 1 - Destaque?', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('podomedic_horario1_fechado', array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario1_fechado', array(
        'label'   => __('Dia 1 - Fechado?', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'checkbox',
    ));
    
    // Horário 2
    $wp_customize->add_setting('podomedic_horario2_dias', array(
        'default'           => 'Sábado',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario2_dias', array(
        'label'   => __('Dia 2 - Dias', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_horario2_horas', array(
        'default'           => '08:00 às 12:00',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario2_horas', array(
        'label'   => __('Dia 2 - Horas', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_horario2_destaque', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario2_destaque', array(
        'label'   => __('Dia 2 - Destaque?', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('podomedic_horario2_fechado', array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario2_fechado', array(
        'label'   => __('Dia 2 - Fechado?', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'checkbox',
    ));
    
    // Horário 3
    $wp_customize->add_setting('podomedic_horario3_dias', array(
        'default'           => 'Domingo',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario3_dias', array(
        'label'   => __('Dia 3 - Dias', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_horario3_horas', array(
        'default'           => 'Fechado',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario3_horas', array(
        'label'   => __('Dia 3 - Horas', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_horario3_destaque', array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario3_destaque', array(
        'label'   => __('Dia 3 - Destaque?', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('podomedic_horario3_fechado', array(
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_horario3_fechado', array(
        'label'   => __('Dia 3 - Fechado?', 'podomedic-theme'),
        'section' => 'podomedic_hours',
        'type'    => 'checkbox',
    ));
    
    // ==========================================
    // SEÇÃO: FOTO DA CLÍNICA
    // ==========================================
    $wp_customize->add_section('podomedic_clinic_photo', array(
        'title'    => __('Foto da Clínica', 'podomedic-theme'),
        'priority' => 34,
    ));
    
    $wp_customize->add_setting('podomedic_foto_clinica_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'podomedic_foto_clinica_url', array(
        'label'   => __('Foto da Clínica', 'podomedic-theme'),
        'section' => 'podomedic_clinic_photo',
    )));
    
    $wp_customize->add_setting('podomedic_foto_clinica_alt', array(
        'default'           => 'Fachada da Clínica PodoMedic',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_foto_clinica_alt', array(
        'label'   => __('Texto alternativo da foto', 'podomedic-theme'),
        'section' => 'podomedic_clinic_photo',
        'type'    => 'text',
    ));
    
    // ==========================================
    // SEÇÃO: DEPOIMENTO
    // ==========================================
    $wp_customize->add_section('podomedic_testimonial', array(
        'title'    => __('Depoimento', 'podomedic-theme'),
        'priority' => 35,
    ));
    
    $wp_customize->add_setting('podomedic_depoimento_texto', array(
        'default'           => 'Fui muito bem atendida na Podomedic! Equipe extremamente atenciosa, ambiente limpo e acolhedor. Saí super satisfeita com o resultado e com o cuidado em cada detalhe. Super recomendo!',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_depoimento_texto', array(
        'label'   => __('Texto do depoimento', 'podomedic-theme'),
        'section' => 'podomedic_testimonial',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('podomedic_depoimento_autor_nome', array(
        'default'           => 'Janaina dos Santos',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_depoimento_autor_nome', array(
        'label'   => __('Nome do autor', 'podomedic-theme'),
        'section' => 'podomedic_testimonial',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_depoimento_autor_inicial', array(
        'default'           => 'J',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_depoimento_autor_inicial', array(
        'label'   => __('Inicial do autor', 'podomedic-theme'),
        'section' => 'podomedic_testimonial',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('podomedic_depoimento_autor_descricao', array(
        'default'           => 'Cliente Podomedic Brusque',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_depoimento_autor_descricao', array(
        'label'   => __('Descrição do autor', 'podomedic-theme'),
        'section' => 'podomedic_testimonial',
        'type'    => 'text',
    ));
    
    // ==========================================
    // SEÇÃO: CONVÊNIOS
    // ==========================================
    $wp_customize->add_section('podomedic_convenios', array(
        'title'    => __('Convênios', 'podomedic-theme'),
        'priority' => 36,
    ));
    
    $wp_customize->add_setting('podomedic_texto_convenio', array(
        'default'           => 'Temos parceria e somos conveniados com diversos sindicatos da cidade de Brusque para promover descontos aos nossos pacientes associados. Consulte-nos!',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('podomedic_texto_convenio', array(
        'label'   => __('Texto sobre convênios', 'podomedic-theme'),
        'section' => 'podomedic_convenios',
        'type'    => 'textarea',
    ));
}
add_action('customize_register', 'podomedic_customize_register');

/**
 * Função helper para obter configurações do Customizer
 */
function podomedic_get_option($option_name, $default = '') {
    return get_theme_mod($option_name, $default);
}

/**
 * Gera array de horários
 */
function podomedic_get_horarios() {
    return array(
        array(
            'dias'     => podomedic_get_option('podomedic_horario1_dias', 'Segunda a Sexta'),
            'horas'    => podomedic_get_option('podomedic_horario1_horas', '09:00 às 19:00'),
            'destaque' => podomedic_get_option('podomedic_horario1_destaque', false),
            'fechado'  => podomedic_get_option('podomedic_horario1_fechado', false),
        ),
        array(
            'dias'     => podomedic_get_option('podomedic_horario2_dias', 'Sábado'),
            'horas'    => podomedic_get_option('podomedic_horario2_horas', '08:00 às 12:00'),
            'destaque' => podomedic_get_option('podomedic_horario2_destaque', true),
            'fechado'  => podomedic_get_option('podomedic_horario2_fechado', false),
        ),
        array(
            'dias'     => podomedic_get_option('podomedic_horario3_dias', 'Domingo'),
            'horas'    => podomedic_get_option('podomedic_horario3_horas', 'Fechado'),
            'destaque' => podomedic_get_option('podomedic_horario3_destaque', false),
            'fechado'  => podomedic_get_option('podomedic_horario3_fechado', true),
        ),
    );
}

/**
 * Gera link do WhatsApp
 */
function podomedic_get_whatsapp_link($simples = false) {
    $numero = podomedic_get_option('podomedic_whatsapp_numero', '5547996173805');
    $mensagem = podomedic_get_option('podomedic_whatsapp_mensagem', 'Olá, gostaria de agendar uma avaliação gratuita na PodoMedic Brusque!');
    
    if ($simples) {
        return 'https://wa.me/' . $numero;
    }
    
    return 'https://wa.me/' . $numero . '?text=' . urlencode($mensagem);
}

/**
 * Obtém URL padrão da logo do tema
 */
function podomedic_get_default_logo_url() {
    return PODOMEDIC_URI . '/assets/img/logo-podomedic.png';
}

/**
 * Obtém URL padrão da foto da clínica
 */
function podomedic_get_default_clinic_photo_url() {
    return PODOMEDIC_URI . '/assets/img/fachada-clinica.jpg';
}

/**
 * Inclui template parts
 */
function podomedic_get_template_part($slug, $name = null) {
    locate_template(array("template-parts/{$slug}-{$name}.php", "template-parts/{$slug}.php"), true, false);
}
