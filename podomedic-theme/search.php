<?php
/**
 * Template para a página de busca
 *
 * @package PodoMedic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main">
    <?php if (have_posts()) : ?>
        <header class="page-header">
            <h1 class="page-title">
                <?php
                printf(
                    __('Resultados da busca por: %s', 'podomedic-theme'),
                    '<span>' . get_search_query() . '</span>'
                );
                ?>
            </h1>
        </header>

        <?php
        while (have_posts()) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                </header>

                <div class="entry-summary">
                    <?php the_excerpt(); ?>
                </div>
            </article>
            <?php
        endwhile;

        the_posts_navigation();

    else :
        ?>
        <header class="page-header">
            <h1 class="page-title"><?php _e('Nada encontrado', 'podomedic-theme'); ?></h1>
        </header>

        <div class="page-content">
            <p><?php _e('Desculpe, nenhum resultado foi encontrado para sua busca. Tente outros termos.', 'podomedic-theme'); ?></p>
            
            <?php
            get_search_form();
            ?>
        </div>
        <?php
    endif;
    ?>
</main>

<?php
get_footer();
