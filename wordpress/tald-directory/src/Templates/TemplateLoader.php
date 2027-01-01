<?php

declare(strict_types=1);

namespace Tald\Directory\Templates;

final class TemplateLoader
{
    public const TEMPLATE_SLUG = 'tald-directory-canvas.php';

    public function init(): void
    {
        add_filter('theme_page_templates', [$this, 'registerTemplate']);
        add_filter('template_include', [$this, 'loadTemplate'], 99);
        add_filter('body_class', [$this, 'bodyClass']);
    }

    public function registerTemplate(array $templates): array
    {
        $templates[self::TEMPLATE_SLUG] = 'TALD Full-Bleed Directory';
        return $templates;
    }

    public static function isTaldPage(): bool
    {
        if (is_singular('post')) {
            return true;
        }
        if (!is_singular('page')) {
            return false;
        }
        $postId = get_queried_object_id();
        if (!$postId) {
            return false;
        }
        $tpl = (string) get_page_template_slug($postId);
        if ($tpl === self::TEMPLATE_SLUG) {
            return true;
        }
        $post = get_post($postId);
        if ($post instanceof \WP_Post) {
            $content = $post->post_content;
            if (
                str_contains($content, '<!-- wp:tald/') ||
                str_contains($content, '[tald_homepage') ||
                str_contains($content, '[tald_city_directory') ||
                str_contains($content, '[tald_specialty_hub') ||
                str_contains($content, '[tald_state_hub') ||
                str_contains($content, '[tald_locations_index') ||
                str_contains($content, '[tald_guides_index') ||
                str_contains($content, '[tald_for_law_firms') ||
                str_contains($content, '[tald_review_form') ||
                str_contains($content, '[tald_usdot_lookup') ||
                str_contains($content, '[tald_deadline_calculator')
            ) {
                return true;
            }
        }
        return false;
    }

    public function loadTemplate(string $template): string
    {
        if (is_singular('post')) {
            $single = TALD_DIR_PATH . 'src/Templates/single-guide-template.php';
            if (is_readable($single)) {
                return $single;
            }
        }
        if (!is_singular('page')) {
            return $template;
        }
        $postId = get_queried_object_id();
        $tpl    = $postId ? (string) get_page_template_slug($postId) : '';
        if ($tpl === self::TEMPLATE_SLUG) {
            $canvas = TALD_DIR_PATH . 'src/Templates/canvas-template.php';
            if (is_readable($canvas)) {
                return $canvas;
            }
        }
        return $template;
    }

    public function bodyClass(array $classes): array
    {
        if (self::isTaldPage()) {
            $classes[] = 'tald-directory-page';
        }
        return $classes;
    }
}
