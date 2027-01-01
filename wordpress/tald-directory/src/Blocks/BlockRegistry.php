<?php

declare(strict_types=1);

namespace Tald\Directory\Blocks;

use Tald\Directory\Render\CarrierLookupRenderer;
use Tald\Directory\Render\DeadlineCalculatorRenderer;
use Tald\Directory\Render\DirectoryRenderer;
use Tald\Directory\Render\ReviewFormRenderer;

final class BlockRegistry
{
    public function init(): void
    {
        add_action('init', [$this, 'registerBlocksAndShortcodes']);
    }

    public function registerBlocksAndShortcodes(): void
    {
        register_block_type('tald/homepage', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderHomepage($atts),
            'attributes'      => [],
        ]);

        register_block_type('tald/city-directory', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderCityDirectory($atts),
            'attributes'      => [
                'city'          => ['type' => 'string', 'default' => 'nashville'],
                'city_label'    => ['type' => 'string', 'default' => 'Nashville, TN'],
                'corridor'      => ['type' => 'string', 'default' => 'I-40, I-65 & I-24 Freight Triangle'],
                'deadline_note' => ['type' => 'string', 'default' => 'Tennessee enforces a strict 1-year statute of limitations for personal injury claims—preserving ELD logs and black-box data early is critical.'],
                'title'         => ['type' => 'string', 'default' => 'Best Truck Accident Lawyers in Nashville, TN'],
                'lang'          => ['type' => 'string', 'default' => 'en'],
                'alt_url'       => ['type' => 'string', 'default' => ''],
            ],
        ]);

        register_block_type('tald/specialty-hub', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderSpecialtyHub($atts),
            'attributes'      => [
                'hub'   => ['type' => 'string', 'default' => 'delivery-trucks'],
                'title' => ['type' => 'string', 'default' => ''],
            ],
        ]);

        register_block_type('tald/state-hub', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderStateHub($atts),
            'attributes'      => [
                'state'         => ['type' => 'string', 'default' => 'tennessee'],
                'state_code'    => ['type' => 'string', 'default' => 'TN'],
                'state_label'   => ['type' => 'string', 'default' => 'Tennessee'],
                'corridor'      => ['type' => 'string', 'default' => 'I-40, I-65, I-24, I-75, I-55 & I-81 Freight Corridors'],
                'deadline_note' => ['type' => 'string', 'default' => 'Tennessee enforces a strict 1-year statute of limitations for personal injury claims (Tenn. Code Ann. § 28-3-104)—one of the shortest filing windows in the United States.'],
                'title'         => ['type' => 'string', 'default' => 'Tennessee Truck Accident Lawyers Directory'],
            ],
        ]);

        register_block_type('tald/locations-index', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderLocationsIndex($atts),
            'attributes'      => [],
        ]);

        register_block_type('tald/guides-index', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderGuidesIndex($atts),
            'attributes'      => [],
        ]);

        register_block_type('tald/for-law-firms', [
            'render_callback' => static fn(array $atts): string => DirectoryRenderer::renderForLawFirms($atts),
            'attributes'      => [],
        ]);

        register_block_type('tald/deadline-calculator', [
            'render_callback' => static fn(array $atts): string => DeadlineCalculatorRenderer::render($atts),
            'attributes'      => [
                'default_code' => ['type' => 'string', 'default' => 'TN'],
            ],
        ]);

        register_block_type('tald/review-form', [
            'render_callback' => static fn(array $atts): string => ReviewFormRenderer::render($atts),
            'attributes'      => [],
        ]);

        register_block_type('tald/usdot-lookup', [
            'render_callback' => static fn(array $atts): string => CarrierLookupRenderer::render($atts),
            'attributes'      => [],
        ]);

        add_shortcode('tald_homepage', static fn($atts): string => DirectoryRenderer::renderHomepage(is_array($atts) ? $atts : []));
        add_shortcode('tald_city_directory', static fn($atts): string => DirectoryRenderer::renderCityDirectory(is_array($atts) ? $atts : []));
        add_shortcode('tald_specialty_hub', static fn($atts): string => DirectoryRenderer::renderSpecialtyHub(is_array($atts) ? $atts : []));
        add_shortcode('tald_state_hub', static fn($atts): string => DirectoryRenderer::renderStateHub(is_array($atts) ? $atts : []));
        add_shortcode('tald_locations_index', static fn($atts): string => DirectoryRenderer::renderLocationsIndex(is_array($atts) ? $atts : []));
        add_shortcode('tald_guides_index', static fn($atts): string => DirectoryRenderer::renderGuidesIndex(is_array($atts) ? $atts : []));
        add_shortcode('tald_for_law_firms', static fn($atts): string => DirectoryRenderer::renderForLawFirms(is_array($atts) ? $atts : []));
        add_shortcode('tald_deadline_calculator', static fn($atts): string => DeadlineCalculatorRenderer::render(is_array($atts) ? $atts : []));
        add_shortcode('tald_review_form', static fn($atts): string => ReviewFormRenderer::render(is_array($atts) ? $atts : []));
        add_shortcode('tald_usdot_lookup', static fn($atts): string => CarrierLookupRenderer::render(is_array($atts) ? $atts : []));
    }
}
