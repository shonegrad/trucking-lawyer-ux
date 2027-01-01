<?php

declare(strict_types=1);

namespace Tald\Directory\SEO;

use Tald\Directory\Core\Settings;

/**
 * Native, lightweight SEO engine for Truck Accident Lawyers Directory (TALD).
 *
 * Designed as a 100%+ replacement for Yoast SEO Free:
 * - Automatically stays dormant on frontend/sitemaps while Yoast SEO is active (zero duplicate tags).
 * - Takes over seamlessly the moment Yoast SEO is deactivated.
 * - Reads `_tald_seo_*` meta first and falls back to existing `_yoast_wpseo_*` meta so zero
 *   titles, descriptions, OG tags, canonicals, or noindex flags are ever lost.
 * - Serves Yoast-compatible `/sitemap_index.xml`, `/page-sitemap.xml`, and `/post-sitemap.xml`
 *   so existing Google Search Console submissions remain unbroken.
 */
final class SeoManager
{
    public const META_FIELDS = [
        '_tald_seo_title'               => ['type' => 'string',  'yoast' => '_yoast_wpseo_title'],
        '_tald_seo_description'         => ['type' => 'string',  'yoast' => '_yoast_wpseo_metadesc'],
        '_tald_seo_focus_keyword'       => ['type' => 'string',  'yoast' => '_yoast_wpseo_focuskw'],
        '_tald_seo_canonical'           => ['type' => 'string',  'yoast' => '_yoast_wpseo_canonical'],
        '_tald_seo_noindex'             => ['type' => 'string',  'yoast' => '_yoast_wpseo_meta-robots-noindex'],
        '_tald_seo_nofollow'            => ['type' => 'string',  'yoast' => '_yoast_wpseo_meta-robots-nofollow'],
        '_tald_seo_cornerstone'         => ['type' => 'string',  'yoast' => '_yoast_wpseo_is_cornerstone'],
        '_tald_seo_og_title'            => ['type' => 'string',  'yoast' => '_yoast_wpseo_opengraph-title'],
        '_tald_seo_og_description'      => ['type' => 'string',  'yoast' => '_yoast_wpseo_opengraph-description'],
        '_tald_seo_og_image'            => ['type' => 'string',  'yoast' => '_yoast_wpseo_opengraph-image'],
        '_tald_seo_twitter_title'       => ['type' => 'string',  'yoast' => '_yoast_wpseo_twitter-title'],
        '_tald_seo_twitter_description' => ['type' => 'string',  'yoast' => '_yoast_wpseo_twitter-description'],
        '_tald_seo_twitter_image'       => ['type' => 'string',  'yoast' => '_yoast_wpseo_twitter-image'],
        '_tald_seo_lang'                => ['type' => 'string',  'yoast' => ''],
        '_tald_seo_hreflang_alt'        => ['type' => 'string',  'yoast' => ''],
    ];

    public static function isYoastActive(): bool
    {
        return defined('WPSEO_VERSION') || class_exists('WPSEO_Options');
    }

    public function init(): void
    {
        // Always register REST-visible SEO meta + migration handler so MCP and Admin stay ready.
        add_action('init', [$this, 'registerMeta']);
        add_action('admin_post_tald_migrate_yoast_meta', [$this, 'handleMigrateYoastMeta']);

        // When Yoast is still active, stay dormant on frontend/sitemaps to prevent duplicate output.
        if (self::isYoastActive()) {
            return;
        }

        // Document title, robots, canonical, OG/Twitter tags.
        add_filter('pre_get_document_title', [$this, 'filterDocumentTitle'], 99);
        add_filter('wp_robots', [$this, 'filterWpRobots'], 99);
        add_filter('language_attributes', [$this, 'filterLanguageAttributes'], 99);
        remove_action('wp_head', 'rel_canonical');
        remove_action('wp_head', 'wp_shortlink_wp_head', 10);
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
        add_action('wp_head', [$this, 'outputHeadMeta'], 2);

        // Redirect attachment pages to parent post or home (matches Yoast media redirect).
        add_action('template_redirect', [$this, 'redirectAttachments'], 1);

        // Serve Yoast-compatible XML sitemaps + robots.txt + disable duplicate WP core sitemap.
        add_filter('wp_sitemaps_enabled', '__return_false', 99);
        add_action('template_redirect', [$this, 'maybeServeSitemap'], 0);
        add_filter('robots_txt', [$this, 'filterRobotsTxt'], 99, 2);

        // Lightweight WP Admin metabox & SEO status column (only shown when TALD SEO owns SEO).
        add_action('add_meta_boxes', [$this, 'addMetaBox']);
        add_action('save_post', [$this, 'saveMetaBox'], 10, 2);
        foreach (['post', 'page'] as $pt) {
            add_filter("manage_{$pt}_posts_columns", [$this, 'addAdminColumn']);
            add_action("manage_{$pt}_posts_custom_column", [$this, 'renderAdminColumn'], 10, 2);
        }
    }

    public function registerMeta(): void
    {
        foreach (['post', 'page'] as $postType) {
            foreach (self::META_FIELDS as $key => $cfg) {
                register_post_meta($postType, $key, [
                    'type'              => 'string',
                    'single'            => true,
                    'show_in_rest'      => true,
                    'auth_callback'     => static fn(): bool => current_user_can('edit_posts'),
                    'sanitize_callback' => static function ($val) use ($key): string {
                        $str = trim((string) $val);
                        if (str_ends_with($key, '_canonical') || str_ends_with($key, '_image')) {
                            return $str === '' ? '' : esc_url_raw($str);
                        }
                        if (in_array($key, ['_tald_seo_noindex', '_tald_seo_nofollow', '_tald_seo_cornerstone'], true)) {
                            return ($str === '1' || $str === 'true') ? '1' : '0';
                        }
                        return sanitize_text_field($str);
                    },
                ]);
            }
        }
    }

    /**
     * Reads a TALD SEO meta key, transparently falling back to legacy Yoast postmeta.
     */
    public static function getPostSeoValue(int $postId, string $taldKey): string
    {
        $val = get_post_meta($postId, $taldKey, true);
        if (is_string($val) && trim($val) !== '') {
            return trim($val);
        }
        $yoastKey = self::META_FIELDS[$taldKey]['yoast'] ?? '';
        if ($yoastKey !== '') {
            $legacy = get_post_meta($postId, $yoastKey, true);
            if (is_string($legacy) && trim($legacy) !== '') {
                return trim($legacy);
            }
        }
        return '';
    }

    public static function isPostNoindex(int $postId): bool
    {
        $raw = self::getPostSeoValue($postId, '_tald_seo_noindex');
        return $raw === '1' || $raw === 'true';
    }

    public static function isPostNofollow(int $postId): bool
    {
        $raw = self::getPostSeoValue($postId, '_tald_seo_nofollow');
        return $raw === '1' || $raw === 'true';
    }

    public static function resolveTitle(?int $postId = null): string
    {
        $brand = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $short = (string) Settings::get('brand_short', 'TALD');

        if ($postId === null && is_singular()) {
            $postId = get_queried_object_id();
        }

        if ($postId && $postId > 0) {
            $custom = self::getPostSeoValue($postId, '_tald_seo_title');
            if ($custom !== '') {
                return self::expandPlaceholders($custom, $postId);
            }
            $postTitle = wp_strip_all_tags((string) get_the_title($postId));
            if ((int) get_option('page_on_front') === $postId) {
                return $brand . ' — Verified US & North American Trucking Counsel';
            }
            return $postTitle !== '' ? "{$postTitle} | {$short}" : $brand;
        }

        if (is_front_page() || is_home()) {
            return $brand . ' — Verified US & North American Trucking Counsel';
        }
        if (is_category() || is_tag() || is_tax()) {
            $term = get_queried_object();
            if ($term instanceof \WP_Term) {
                return "{$term->name} | {$brand}";
            }
        }
        if (is_search()) {
            return 'Search: ' . get_search_query() . " | {$short}";
        }
        if (is_404()) {
            return "Page Not Found | {$short}";
        }

        return $brand;
    }

    public static function resolveDescription(?int $postId = null): string
    {
        if ($postId === null && is_singular()) {
            $postId = get_queried_object_id();
        }

        if ($postId && $postId > 0) {
            $custom = self::getPostSeoValue($postId, '_tald_seo_description');
            if ($custom !== '') {
                return self::expandPlaceholders($custom, $postId);
            }
            $post = get_post($postId);
            if ($post instanceof \WP_Post) {
                $source = trim($post->post_excerpt) !== ''
                    ? $post->post_excerpt
                    : strip_shortcodes(excerpt_remove_blocks($post->post_content));
                $clean = trim((string) preg_replace('/\s+/', ' ', wp_strip_all_tags($source)));
                if ($clean !== '') {
                    return mb_strlen($clean) > 158 ? rtrim(mb_substr($clean, 0, 155)) . '…' : $clean;
                }
            }
        }

        return 'Browse vetted, plaintiff-only commercial truck accident trial lawyers across major U.S. and Canadian freight corridors. Free, confidential 3-field case review.';
    }

    public static function resolveCanonical(?int $postId = null): string
    {
        if ($postId === null && is_singular()) {
            $postId = get_queried_object_id();
        }

        if ($postId && $postId > 0) {
            $custom = self::getPostSeoValue($postId, '_tald_seo_canonical');
            if ($custom !== '') {
                return $custom;
            }
            $permalink = get_permalink($postId);
            if (is_string($permalink) && $permalink !== '') {
                return $permalink;
            }
        }

        if (is_front_page()) {
            return home_url('/');
        }
        if (is_category() || is_tag() || is_tax()) {
            $term = get_queried_object();
            if ($term instanceof \WP_Term) {
                $link = get_term_link($term);
                if (is_string($link)) {
                    return $link;
                }
            }
        }
        return '';
    }

    public static function resolveOgImage(?int $postId = null): string
    {
        if ($postId === null && is_singular()) {
            $postId = get_queried_object_id();
        }

        if ($postId && $postId > 0) {
            $custom = self::getPostSeoValue($postId, '_tald_seo_og_image');
            if ($custom !== '') {
                return $custom;
            }
            $thumb = get_the_post_thumbnail_url($postId, 'full');
            if (is_string($thumb) && $thumb !== '') {
                return $thumb;
            }
        }

        $defaultImg = (string) Settings::get('default_og_image', '');
        if ($defaultImg !== '') {
            return $defaultImg;
        }

        return TALD_DIR_URL . 'assets/images/hero-truck.webp';
    }

    private static function expandPlaceholders(string $text, int $postId): string
    {
        $brand = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $title = wp_strip_all_tags((string) get_the_title($postId));
        return str_replace(
            ['%%title%%', '%%sitename%%', '%%sep%%', '%%page%%'],
            [$title, $brand, '|', ''],
            $text
        );
    }

    public function filterDocumentTitle(string $title): string
    {
        return self::resolveTitle();
    }

    public function filterLanguageAttributes(string $output): string
    {
        if (!is_singular()) {
            return $output;
        }
        $postId = get_queried_object_id();
        $lang   = $postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_lang') : '';
        if ($lang !== '' && preg_match('/^[a-z]{2}(-[A-Z]{2})?$/', $lang)) {
            if (preg_match('/lang="[^"]*"/', $output)) {
                return (string) preg_replace('/lang="[^"]*"/', 'lang="' . esc_attr($lang) . '"', $output);
            }
            return trim($output . ' lang="' . esc_attr($lang) . '"');
        }
        return $output;
    }

    /**
     * Integrates directly with WordPress core's wp_robots filter so only ONE robots meta tag prints.
     *
     * @param array<string, mixed> $robots
     * @return array<string, mixed>
     */
    public function filterWpRobots(array $robots): array
    {
        // Always noindex thin/duplicate archive surfaces.
        if (is_author() || is_search() || is_404() || is_date() || is_attachment()) {
            return [
                'noindex'  => true,
                'follow'   => true,
            ];
        }

        if (is_singular()) {
            $postId = get_queried_object_id();
            if ($postId > 0 && self::isPostNoindex($postId)) {
                return [
                    'noindex'  => true,
                    'nofollow' => self::isPostNofollow($postId),
                    'follow'   => !self::isPostNofollow($postId),
                ];
            }
            $robots['index']             = true;
            $robots['follow']            = !($postId > 0 && self::isPostNofollow($postId));
            $robots['nofollow']          = ($postId > 0 && self::isPostNofollow($postId));
            $robots['max-image-preview'] = 'large';
            $robots['max-snippet']       = '-1';
            $robots['max-video-preview'] = '-1';
            return $robots;
        }

        $robots['index']             = true;
        $robots['follow']            = true;
        $robots['max-image-preview'] = 'large';
        $robots['max-snippet']       = '-1';
        $robots['max-video-preview'] = '-1';
        return $robots;
    }

    public function outputHeadMeta(): void
    {
        $postId      = is_singular() ? get_queried_object_id() : 0;
        $brand       = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $title       = self::resolveTitle($postId ?: null);
        $description = self::resolveDescription($postId ?: null);
        $canonical   = self::resolveCanonical($postId ?: null);
        $isNoindex   = is_author() || is_search() || is_404() || is_date() || ($postId > 0 && self::isPostNoindex($postId));

        $ogTitle = ($postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_og_title') : '') ?: $title;
        $ogDesc  = ($postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_og_description') : '') ?: $description;
        $ogImage = self::resolveOgImage($postId ?: null);
        $ogType  = (is_front_page() || is_home()) ? 'website' : 'article';

        $twTitle = ($postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_twitter_title') : '') ?: $ogTitle;
        $twDesc  = ($postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_twitter_description') : '') ?: $ogDesc;
        $twImage = ($postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_twitter_image') : '') ?: $ogImage;

        echo "\n<!-- TALD Native SEO Engine -->\n";
        if ($description !== '') {
            echo '<meta name="description" content="' . esc_attr($description) . "\" />\n";
        }
        if ($canonical !== '' && !$isNoindex) {
            echo '<link rel="canonical" href="' . esc_url($canonical) . "\" />\n";
        }

        // Optional bidirectional hreflang alternates (format: "en-US|https://...,es-US|https://...")
        $pageLang    = $postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_lang') : '';
        $hreflangRaw = $postId > 0 ? self::getPostSeoValue($postId, '_tald_seo_hreflang_alt') : '';
        if ($hreflangRaw !== '' && $canonical !== '' && !$isNoindex) {
            $selfLang = $pageLang !== '' ? $pageLang : 'en-US';
            echo '<link rel="alternate" hreflang="' . esc_attr($selfLang) . '" href="' . esc_url($canonical) . "\" />\n";
            $xDefault = $selfLang === 'en-US' ? $canonical : '';
            foreach (explode(',', $hreflangRaw) as $pair) {
                $parts = array_map('trim', explode('|', $pair, 2));
                if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
                    echo '<link rel="alternate" hreflang="' . esc_attr($parts[0]) . '" href="' . esc_url($parts[1]) . "\" />\n";
                    if (strtolower($parts[0]) === 'en-us' && $xDefault === '') {
                        $xDefault = $parts[1];
                    }
                }
            }
            if ($xDefault !== '') {
                echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($xDefault) . "\" />\n";
            }
        }

        // Open Graph
        $ogLocale = $pageLang !== '' ? str_replace('-', '_', $pageLang) : get_locale();
        echo '<meta property="og:locale" content="' . esc_attr($ogLocale) . "\" />\n";
        echo '<meta property="og:type" content="' . esc_attr($ogType) . "\" />\n";
        echo '<meta property="og:title" content="' . esc_attr($ogTitle) . "\" />\n";
        if ($ogDesc !== '') {
            echo '<meta property="og:description" content="' . esc_attr($ogDesc) . "\" />\n";
        }
        if ($canonical !== '') {
            echo '<meta property="og:url" content="' . esc_url($canonical) . "\" />\n";
        }
        echo '<meta property="og:site_name" content="' . esc_attr($brand) . "\" />\n";
        if ($ogImage !== '') {
            echo '<meta property="og:image" content="' . esc_url($ogImage) . "\" />\n";
        }

        if ($postId > 0 && $ogType === 'article') {
            $published = get_post_time('c', true, $postId);
            $modified  = get_post_modified_time('c', true, $postId);
            if ($published) {
                echo '<meta property="article:published_time" content="' . esc_attr($published) . "\" />\n";
            }
            if ($modified) {
                echo '<meta property="article:modified_time" content="' . esc_attr($modified) . "\" />\n";
            }
        }

        // Twitter / X Card
        echo "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n";
        echo '<meta name="twitter:title" content="' . esc_attr($twTitle) . "\" />\n";
        if ($twDesc !== '') {
            echo '<meta name="twitter:description" content="' . esc_attr($twDesc) . "\" />\n";
        }
        if ($twImage !== '') {
            echo '<meta name="twitter:image" content="' . esc_url($twImage) . "\" />\n";
        }
        echo "<!-- /TALD Native SEO Engine -->\n";
    }

    public function redirectAttachments(): void
    {
        // Clean legacy /elementor-597/ Cookie Policy URL -> /cookie-policy/ (301 permanent).
        $reqUri  = isset($_SERVER['REQUEST_URI']) && is_string($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
        $reqPath = trim((string) wp_parse_url($reqUri, PHP_URL_PATH), '/');
        if ($reqPath === 'elementor-597') {
            $cookiePage = get_page_by_path('cookie-policy', OBJECT, 'page');
            if ($cookiePage instanceof \WP_Post && $cookiePage->post_status === 'publish') {
                wp_safe_redirect(get_permalink($cookiePage), 301);
                exit;
            }
        }

        if (!is_attachment()) {
            return;
        }
        $post   = get_post();
        $target = ($post instanceof \WP_Post && $post->post_parent > 0)
            ? get_permalink($post->post_parent)
            : home_url('/');
        wp_safe_redirect(is_string($target) && $target !== '' ? $target : home_url('/'), 301);
        exit;
    }

    public function filterRobotsTxt(string $output, bool $public): string
    {
        if (!$public) {
            return $output;
        }
        $sitemapUrl = home_url('/sitemap_index.xml');
        return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n\nSitemap: {$sitemapUrl}\n";
    }

    /**
     * Serves Yoast-compatible XML sitemaps (`/sitemap_index.xml`, `/page-sitemap.xml`,
     * `/post-sitemap.xml`) and 301-redirects `/wp-sitemap.xml` to `/sitemap_index.xml`.
     */
    public function maybeServeSitemap(): void
    {
        $reqUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $path   = (string) parse_url($reqUri, PHP_URL_PATH);
        $path   = '/' . ltrim($path, '/');

        if (in_array($path, ['/wp-sitemap.xml', '/sitemap.xml'], true)) {
            wp_safe_redirect(home_url('/sitemap_index.xml'), 301);
            exit;
        }

        if (!in_array($path, ['/sitemap_index.xml', '/page-sitemap.xml', '/post-sitemap.xml'], true)) {
            return;
        }

        status_header(200);
        header('Content-Type: application/xml; charset=UTF-8');
        header('X-Robots-Tag: noindex, follow', true);
        header('Cache-Control: public, max-age=3600');

        if ($path === '/sitemap_index.xml') {
            echo $this->renderSitemapIndex();
            exit;
        }

        $postType = $path === '/page-sitemap.xml' ? 'page' : 'post';
        echo $this->renderPostTypeSitemap($postType);
        exit;
    }

    private function renderSitemapIndex(): string
    {
        $pageLastMod = $this->getLatestModifiedIso('page');
        $postLastMod = $this->getLatestModifiedIso('post');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $xml .= "\t<sitemap>\n\t\t<loc>" . esc_url(home_url('/page-sitemap.xml')) . "</loc>\n";
        if ($pageLastMod !== '') {
            $xml .= "\t\t<lastmod>" . esc_html($pageLastMod) . "</lastmod>\n";
        }
        $xml .= "\t</sitemap>\n";
        $xml .= "\t<sitemap>\n\t\t<loc>" . esc_url(home_url('/post-sitemap.xml')) . "</loc>\n";
        if ($postLastMod !== '') {
            $xml .= "\t\t<lastmod>" . esc_html($postLastMod) . "</lastmod>\n";
        }
        $xml .= "\t</sitemap>\n";
        $xml .= "</sitemapindex>\n";
        return $xml;
    }

    private function renderPostTypeSitemap(string $postType): string
    {
        $posts = get_posts([
            'post_type'              => $postType,
            'post_status'            => 'publish',
            'posts_per_page'         => 1000,
            'orderby'                => 'modified',
            'order'                  => 'DESC',
            'no_found_rows'          => true,
            'update_post_term_cache' => false,
        ]);

        $frontId = (int) get_option('page_on_front');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Put front page first inside page-sitemap.xml.
        if ($postType === 'page' && $frontId > 0) {
            usort($posts, static function (\WP_Post $a, \WP_Post $b) use ($frontId): int {
                if ($a->ID === $frontId) {
                    return -1;
                }
                if ($b->ID === $frontId) {
                    return 1;
                }
                return strcmp($b->post_modified_gmt, $a->post_modified_gmt);
            });
        }

        foreach ($posts as $p) {
            if (!$p instanceof \WP_Post) {
                continue;
            }
            if (self::isPostNoindex($p->ID)) {
                continue;
            }
            $loc = get_permalink($p);
            if (!is_string($loc) || $loc === '') {
                continue;
            }
            $lastmod = get_post_modified_time('c', true, $p);
            $xml    .= "\t<url>\n\t\t<loc>" . esc_url($loc) . "</loc>\n";
            if ($lastmod) {
                $xml .= "\t\t<lastmod>" . esc_html($lastmod) . "</lastmod>\n";
            }
            $xml .= "\t</url>\n";
        }

        $xml .= "</urlset>\n";
        return $xml;
    }

    private function getLatestModifiedIso(string $postType): string
    {
        $latest = get_posts([
            'post_type'      => $postType,
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'orderby'        => 'modified',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ]);
        if (!empty($latest) && $latest[0] instanceof \WP_Post) {
            return (string) get_post_modified_time('c', true, $latest[0]);
        }
        return '';
    }

    public function addMetaBox(): void
    {
        foreach (['post', 'page'] as $pt) {
            add_meta_box(
                'tald_native_seo',
                'TALD SEO & Social Metadata',
                [$this, 'renderMetaBox'],
                $pt,
                'normal',
                'high'
            );
        }
    }

    public function renderMetaBox(\WP_Post $post): void
    {
        wp_nonce_field('tald_seo_meta_save', 'tald_seo_meta_nonce');
        $title     = self::getPostSeoValue($post->ID, '_tald_seo_title');
        $desc      = self::getPostSeoValue($post->ID, '_tald_seo_description');
        $kw        = self::getPostSeoValue($post->ID, '_tald_seo_focus_keyword');
        $canonical = self::getPostSeoValue($post->ID, '_tald_seo_canonical');
        $ogTitle   = self::getPostSeoValue($post->ID, '_tald_seo_og_title');
        $ogDesc    = self::getPostSeoValue($post->ID, '_tald_seo_og_description');
        $ogImage   = self::getPostSeoValue($post->ID, '_tald_seo_og_image');
        $noindex   = self::isPostNoindex($post->ID);
        $nofollow  = self::isPostNofollow($post->ID);
        $corner    = self::getPostSeoValue($post->ID, '_tald_seo_cornerstone') === '1';

        $previewTitle = $title !== '' ? $title : self::resolveTitle($post->ID);
        $previewDesc  = $desc !== '' ? $desc : self::resolveDescription($post->ID);
        $previewUrl   = get_permalink($post->ID) ?: home_url('/');
        ?>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;padding:12px 14px;margin-bottom:14px;">
            <div style="font-size:12px;color:#475569;margin-bottom:3px;"><?php echo esc_html((string) $previewUrl); ?></div>
            <div style="font-size:18px;color:#1a0dab;line-height:1.3;margin-bottom:4px;"><?php echo esc_html($previewTitle); ?></div>
            <div style="font-size:13px;color:#4d5156;line-height:1.45;"><?php echo esc_html($previewDesc); ?></div>
        </div>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="tald_seo_title">SEO Title</label></th>
                <td>
                    <input type="text" id="tald_seo_title" name="_tald_seo_title" value="<?php echo esc_attr($title); ?>" class="large-text" placeholder="Leave blank to auto-generate">
                    <p class="description">Recommended: 50–60 characters (current: <?php echo esc_html((string) mb_strlen($title)); ?>).</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="tald_seo_description">Meta Description</label></th>
                <td>
                    <textarea id="tald_seo_description" name="_tald_seo_description" rows="3" class="large-text" placeholder="Leave blank to auto-generate from excerpt"><?php echo esc_textarea($desc); ?></textarea>
                    <p class="description">Recommended: 120–158 characters (current: <?php echo esc_html((string) mb_strlen($desc)); ?>).</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="tald_seo_focus_keyword">Focus Keyword</label></th>
                <td><input type="text" id="tald_seo_focus_keyword" name="_tald_seo_focus_keyword" value="<?php echo esc_attr($kw); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th scope="row"><label for="tald_seo_canonical">Canonical URL Override</label></th>
                <td><input type="url" id="tald_seo_canonical" name="_tald_seo_canonical" value="<?php echo esc_attr($canonical); ?>" class="large-text" placeholder="Leave blank for self-referencing canonical"></td>
            </tr>
            <tr>
                <th scope="row"><label for="tald_seo_og_title">Open Graph Title</label></th>
                <td><input type="text" id="tald_seo_og_title" name="_tald_seo_og_title" value="<?php echo esc_attr($ogTitle); ?>" class="large-text" placeholder="Defaults to SEO Title"></td>
            </tr>
            <tr>
                <th scope="row"><label for="tald_seo_og_description">Open Graph Description</label></th>
                <td><textarea id="tald_seo_og_description" name="_tald_seo_og_description" rows="2" class="large-text" placeholder="Defaults to Meta Description"><?php echo esc_textarea($ogDesc); ?></textarea></td>
            </tr>
            <tr>
                <th scope="row"><label for="tald_seo_og_image">Social Share Image URL</label></th>
                <td><input type="url" id="tald_seo_og_image" name="_tald_seo_og_image" value="<?php echo esc_attr($ogImage); ?>" class="large-text" placeholder="Defaults to Featured Image or TALD Hero Image"></td>
            </tr>
            <tr>
                <th scope="row">Indexing &amp; Priority</th>
                <td>
                    <label style="margin-right:16px;"><input type="checkbox" name="_tald_seo_noindex" value="1" <?php checked($noindex); ?>> <strong>Noindex</strong> (hide from Google &amp; XML sitemap)</label>
                    <label style="margin-right:16px;"><input type="checkbox" name="_tald_seo_nofollow" value="1" <?php checked($nofollow); ?>> Nofollow</label>
                    <label><input type="checkbox" name="_tald_seo_cornerstone" value="1" <?php checked($corner); ?>> Cornerstone Content</label>
                </td>
            </tr>
        </table>
        <?php
    }

    public function saveMetaBox(int $postId, \WP_Post $post): void
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (
            !isset($_POST['tald_seo_meta_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tald_seo_meta_nonce'])), 'tald_seo_meta_save')
        ) {
            return;
        }
        if (!current_user_can('edit_post', $postId)) {
            return;
        }

        $textKeys = [
            '_tald_seo_title',
            '_tald_seo_description',
            '_tald_seo_focus_keyword',
            '_tald_seo_og_title',
            '_tald_seo_og_description',
        ];
        foreach ($textKeys as $k) {
            if (isset($_POST[$k])) {
                update_post_meta($postId, $k, sanitize_text_field(wp_unslash((string) $_POST[$k])));
            }
        }

        foreach (['_tald_seo_canonical', '_tald_seo_og_image'] as $uk) {
            if (isset($_POST[$uk])) {
                $raw = trim(wp_unslash((string) $_POST[$uk]));
                update_post_meta($postId, $uk, $raw === '' ? '' : esc_url_raw($raw));
            }
        }

        foreach (['_tald_seo_noindex', '_tald_seo_nofollow', '_tald_seo_cornerstone'] as $bk) {
            update_post_meta($postId, $bk, !empty($_POST[$bk]) ? '1' : '0');
        }
    }

    public function addAdminColumn(array $cols): array
    {
        $cols['tald_seo'] = 'SEO';
        return $cols;
    }

    public function renderAdminColumn(string $col, int $postId): void
    {
        if ($col !== 'tald_seo') {
            return;
        }
        if (self::isPostNoindex($postId)) {
            echo '<span style="display:inline-block;padding:2px 6px;border-radius:3px;background:#fee2e2;color:#991b1b;font-size:11px;font-weight:600;">Noindex</span>';
            return;
        }
        $corner = self::getPostSeoValue($postId, '_tald_seo_cornerstone') === '1';
        $hasT   = self::getPostSeoValue($postId, '_tald_seo_title') !== '';
        $hasD   = self::getPostSeoValue($postId, '_tald_seo_description') !== '';
        $badge  = ($hasT && $hasD) ? 'background:#dcfce7;color:#166534;' : 'background:#fef3c7;color:#92400e;';
        $label  = ($hasT && $hasD) ? 'Indexed · Custom' : 'Indexed · Auto';
        echo '<span style="display:inline-block;padding:2px 6px;border-radius:3px;' . $badge . 'font-size:11px;font-weight:600;">' . esc_html($label) . '</span>';
        if ($corner) {
            echo ' <span style="display:inline-block;padding:2px 6px;border-radius:3px;background:#dbeafe;color:#1e40af;font-size:11px;font-weight:600;">Cornerstone</span>';
        }
    }

    /**
     * One-click migration copying all `_yoast_wpseo_*` postmeta into `_tald_seo_*`
     * so Yoast can be safely uninstalled later with zero metadata loss.
     */
    public function handleMigrateYoastMeta(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        check_admin_referer('tald_migrate_yoast_meta');

        $posts = get_posts([
            'post_type'      => ['post', 'page'],
            'post_status'    => 'any',
            'posts_per_page' => 1000,
            'fields'         => 'ids',
        ]);

        $migratedPosts = 0;
        foreach ($posts as $postId) {
            $touched = false;
            foreach (self::META_FIELDS as $taldKey => $cfg) {
                $existing = get_post_meta((int) $postId, $taldKey, true);
                if (is_string($existing) && trim($existing) !== '') {
                    continue;
                }
                $yoastVal = get_post_meta((int) $postId, $cfg['yoast'], true);
                if (is_string($yoastVal) && trim($yoastVal) !== '') {
                    update_post_meta((int) $postId, $taldKey, trim($yoastVal));
                    $touched = true;
                }
            }
            if ($touched) {
                $migratedPosts++;
            }
        }

        wp_safe_redirect(add_query_arg([
            'page'           => 'tald-directory-settings',
            'tald_migrated'  => $migratedPosts,
        ], admin_url('options-general.php')));
        exit;
    }
}
