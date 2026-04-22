<?php
/**
 * The footer template
 *
 * @package PodoMedic_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
    <script>
        // Inicializa ícones Lucide após o carregamento do DOM
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
<?php wp_footer(); ?>
</body>
</html>
