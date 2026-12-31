<?php
/**
 * Full-bleed standalone WordPress page template for TALD Directory pages.
 * Keeps wp_head() / wp_footer() intact for Yoast SEO, Site Kit, GTM4WP, CookieYes, and LiteSpeed Cache
 * while eliminating Astra/Elementor chrome and layout bloat.
 */

declare(strict_types=1);

use Tald\Directory\Render\ChromeRenderer;
use Tald\Directory\Render\DirectoryRenderer;

if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('tald-body'); ?>>
<?php wp_body_open(); ?>

<a href="#main-content" class="tald-skip-link">Skip to main content</a>

<?php echo ChromeRenderer::renderHeader(); ?>

<main id="main-content" class="tald-main">
    <?php
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>

<?php echo ChromeRenderer::renderFooter(); ?>
<?php echo ChromeRenderer::renderMobileStickyBar(); ?>
<?php echo DirectoryRenderer::renderModals(); ?>

<?php wp_footer(); ?>
</body>
</html>
