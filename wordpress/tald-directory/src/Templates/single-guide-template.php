<?php
/**
 * Standalone editorial template for single TALD Legal Guide posts (post_type = post).
 * Replaces legacy Astra single-post styling (eliminating low-contrast yellow links/meta on white)
 * while preserving wp_head() / wp_footer() for native TALD SEO, JSON-LD Article schema, Site Kit, and GTM4WP.
 */

declare(strict_types=1);

use Tald\Directory\Render\ChromeRenderer;
use Tald\Directory\Render\DirectoryRenderer;

if (!defined('ABSPATH')) {
    exit;
}

$postId      = get_queried_object_id();
$postObj     = $postId ? get_post($postId) : null;
$wordCount   = $postObj instanceof \WP_Post ? str_word_count(wp_strip_all_tags($postObj->post_content)) : 0;
$readMinutes = max(2, (int) ceil($wordCount / 220));
$thumbUrl    = $postId ? (string) get_the_post_thumbnail_url($postId, 'full') : '';
$thumbId     = $postId ? (int) get_post_thumbnail_id($postId) : 0;
$thumbAlt    = $thumbId > 0 ? trim((string) get_post_meta($thumbId, '_wp_attachment_image_alt', true)) : '';
if ($thumbAlt === '' && $postObj instanceof \WP_Post) {
    $thumbAlt = get_the_title($postObj);
}

$relatedPosts = get_posts([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 3,
    'post__not_in'   => $postId ? [$postId] : [],
    'orderby'        => 'date',
    'order'          => 'DESC',
]);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('tald-body tald-single-guide'); ?>>
<?php wp_body_open(); ?>

<a href="#main-content" class="tald-skip-link">Skip to main content</a>

<?php echo ChromeRenderer::renderHeader(); ?>

<main id="main-content" class="tald-main">
    <?php while (have_posts()) : the_post(); ?>
        <div class="tald-root" data-tald-context="guide">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-article-title">
                <div class="tald-container tald-article-wrap">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="<?php echo esc_url(home_url('/truck-accident-guides/')); ?>">Legal Guides</a>
                        <span aria-hidden="true">/</span>
                        <span>Article</span>
                    </nav>

                    <div class="tald-article__meta">
                        <span class="tald-tag tald-tag--teal">Commercial Trucking Legal Guide</span>
                        <span>Updated <?php echo esc_html(get_the_modified_date('F j, Y')); ?></span>
                        <span aria-hidden="true">·</span>
                        <span><?php echo (int) $readMinutes; ?> min read</span>
                    </div>

                    <h1 id="tald-article-title" class="tald-hero__title"><?php the_title(); ?></h1>

                    <?php if (has_excerpt()) : ?>
                        <p class="tald-hero__subtitle" style="max-width:68ch;margin-bottom:0;">
                            <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?>
                        </p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="tald-section tald-section--tight-top">
                <div class="tald-container tald-article-wrap">
                    <?php if ($thumbUrl !== '') : ?>
                        <figure class="tald-article__hero-media">
                            <img
                                src="<?php echo esc_url($thumbUrl); ?>"
                                alt="<?php echo esc_attr($thumbAlt); ?>"
                                class="skip-lazy no-lazy"
                                data-no-lazy="1"
                                fetchpriority="high"
                                decoding="async"
                            >
                        </figure>
                    <?php endif; ?>

                    <article class="tald-article__content">
                        <?php the_content(); ?>
                    </article>

                    <aside class="tald-article__cta" aria-label="Free confidential truck accident case review">
                        <div>
                            <h2>Injured in a commercial truck collision?</h2>
                            <p>Preserve ECM black-box data, ELD driver logs, and carrier safety records before routine overwrite windows close. Request a confidential case review with verified plaintiff trucking counsel.</p>
                        </div>
                        <div class="tald-article__cta-actions">
                            <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake>
                                Request Free Case Review
                            </button>
                            <a href="<?php echo esc_url(home_url('/locations/')); ?>" class="tald-btn tald-btn--secondary">
                                Browse Corridor Directories
                            </a>
                        </div>
                    </aside>
                </div>
            </section>

            <?php if (!empty($relatedPosts)) : ?>
                <section class="tald-section tald-section--surface" aria-labelledby="tald-related-guides-heading">
                    <div class="tald-container">
                        <div class="tald-section-head">
                            <div>
                                <h2 id="tald-related-guides-heading" class="tald-section-title">More commercial trucking legal guides</h2>
                                <p class="tald-section-lead">Continue reading our evidence, deadline, and multi-party liability resources.</p>
                            </div>
                            <a href="<?php echo esc_url(home_url('/truck-accident-guides/')); ?>" class="tald-btn tald-btn--secondary tald-btn--sm">
                                View all guides →
                            </a>
                        </div>
                        <div class="tald-guides-grid tald-guides-grid--three">
                            <?php foreach ($relatedPosts as $rp) :
                                $rThumb = (string) get_the_post_thumbnail_url($rp->ID, 'large');
                                $rAlt   = get_the_title($rp);
                                ?>
                                <a href="<?php echo esc_url(get_permalink($rp)); ?>" class="tald-guide-card<?php echo $rThumb !== '' ? ' tald-guide-card--has-media' : ''; ?>">
                                    <?php if ($rThumb !== '') : ?>
                                        <div class="tald-guide-card__media">
                                            <img src="<?php echo esc_url($rThumb); ?>" alt="<?php echo esc_attr($rAlt); ?>" loading="lazy" decoding="async">
                                        </div>
                                    <?php endif; ?>
                                    <div class="tald-guide-card__body">
                                        <h3><?php echo esc_html(get_the_title($rp)); ?></h3>
                                        <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($rp->post_excerpt ?: $rp->post_content), 20)); ?></p>
                                        <span class="tald-guide-card__more">Read guide →</span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <section class="tald-section tald-section--tight-top" aria-label="Legal advertising disclosure">
                <div class="tald-container">
                    <div class="tald-disclosure-box">
                        <h3>Important Directory &amp; Legal Information Disclosure</h3>
                        <p>Truck Accident Lawyers Directory (TALD) publishes general educational guides for accident victims and families. Nothing in this guide constitutes legal advice or creates an attorney-client relationship. Confirm exact filing deadlines and legal rights with a licensed commercial trucking attorney in your crash jurisdiction.</p>
                    </div>
                </div>
            </section>
        </div>
    <?php endwhile; ?>
</main>

<?php echo ChromeRenderer::renderFooter(); ?>
<?php echo ChromeRenderer::renderMobileStickyBar(); ?>
<?php echo DirectoryRenderer::renderModals(); ?>

<?php wp_footer(); ?>
</body>
</html>
