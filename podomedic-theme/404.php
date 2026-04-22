<?php
/**
 * Template para a página 404
 *
 * @package PodoMedic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main">
    <section class="error-404 not-found">
        <header class="page-header">
            <h1 class="page-title"><?php _e('404 - Página não encontrada', 'podomedic-theme'); ?></h1>
        </header>

        <div class="page-content">
            <p><?php _e('Ops! A página que você está procurando não foi encontrada.', 'podomedic-theme'); ?></p>
            
            <p><?php _e('Que tal voltar para a página inicial?', 'podomedic-theme'); ?></p>
            
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-highlight">
                <?php _e('Voltar ao início', 'podomedic-theme'); ?>
            </a>
        </div>
    </section>
</main>

<?php
get_footer();
