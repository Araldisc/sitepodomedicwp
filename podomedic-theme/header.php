<?php
/**
 * The header template
 *
 * @package PodoMedic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr(podomedic_get_option('podomedic_nome', 'PodoMedic')); ?> <?php echo esc_attr(podomedic_get_option('podomedic_cidade', 'Brusque - SC')); ?> - A maior rede de clínicas de podologia do sul do Brasil.">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    
    <?php wp_head(); ?>
</head>
<body <?php body_class('pm-body'); ?>>
<?php wp_body_open(); ?>
