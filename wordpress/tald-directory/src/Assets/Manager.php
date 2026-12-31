<?php

declare(strict_types=1);

namespace Tald\Directory\Assets;

use Tald\Directory\Core\Settings;
use Tald\Directory\Data\Locations;
use Tald\Directory\PostTypes\AttorneyPostType;
use Tald\Directory\Rest\IntakeController;
use Tald\Directory\Templates\TemplateLoader;

final class Manager
{
    public function init(): void
    {
        add_action('wp_head', [$this, 'outputFontPreconnects'], 1);
        add_action('wp_enqueue_scripts', [$this, 'enqueue'], 25);
        add_action('wp_enqueue_scripts', [$this, 'dequeueConflictingAssets'], 100);
    }

    public function outputFontPreconnects(): void
    {
        if (!TemplateLoader::isTaldPage()) {
            return;
        }
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    }

    public function dequeueConflictingAssets(): void
    {
        if (!TemplateLoader::isTaldPage()) {
            return;
        }
        $isPost = is_singular('post');
        $postId = get_queried_object_id();
        if (!$isPost && (!$postId || (string) get_page_template_slug($postId) !== TemplateLoader::TEMPLATE_SLUG)) {
            return;
        }
        // Keep TALD directory pages & legal guides free of Astra (yellow #ffd019 links), Elementor, Easy Accordion, and Forminator CSS bloat
        foreach ([
            'astra-theme-css',
            'astra-google-fonts',
            'astra-addon-css',
            'elementor-frontend',
            'sp-ea-style',
            'sp_eab_fontello_style',
            'sp_eab_main_css',
            'sp-ea-animation',
            'jquery-lazyloadxt-spinner-css',
        ] as $handle) {
            wp_dequeue_style($handle);
            wp_deregister_style($handle);
        }
    }

    public function enqueue(): void
    {
        if (!TemplateLoader::isTaldPage()) {
            return;
        }

        // Load clean editorial font pairing (Newsreader + Inter) with swap for zero FOIT
        wp_enqueue_style(
            'tald-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,500;6..72,600&display=swap',
            [],
            null
        );

        wp_enqueue_style(
            'tald-directory',
            TALD_DIR_URL . 'assets/css/tald-directory.css',
            ['tald-fonts'],
            TALD_DIR_VERSION
        );

        wp_enqueue_script(
            'tald-directory',
            TALD_DIR_URL . 'assets/js/tald-directory.js',
            [],
            TALD_DIR_VERSION,
            ['in_footer' => true, 'strategy' => 'defer']
        );

        $attorneysById = [];
        foreach (AttorneyPostType::queryAttorneys() as $a) {
            $attorneysById[(string) $a['id']] = $a;
        }

        wp_localize_script('tald-directory', 'TALD_CONFIG', [
            'restUrl'      => esc_url_raw(rest_url(IntakeController::NAMESPACE . '/intake')),
            'isAfterHours' => IntakeController::isAfterHoursNow(),
            'gtmEvent'     => (string) Settings::get('gtm_event_name', 'tald_case_review_submit'),
            'locations'    => Locations::all(),
            'attorneys'    => $attorneysById,
            'reviewsUrl'   => esc_url_raw(home_url((string) Settings::get('reviews_url', '/truck-accident-lawyers-reviews/'))),
        ]);
    }
}
