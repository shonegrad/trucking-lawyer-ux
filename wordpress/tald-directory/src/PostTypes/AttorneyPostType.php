<?php

declare(strict_types=1);

namespace Tald\Directory\PostTypes;

final class AttorneyPostType
{
    public const POST_TYPE    = 'tald_attorney';
    public const TAX_LOCATION = 'tald_location';
    public const TAX_SPECIALTY = 'tald_specialty';

    public const META_FIELDS = [
        '_tald_firm'                => ['type' => 'string',  'label' => 'Law Firm'],
        '_tald_credentials'         => ['type' => 'string',  'label' => 'Credentials (e.g., J.D., Board Certified)'],
        '_tald_city'                => ['type' => 'string',  'label' => 'City (e.g., Nashville)'],
        '_tald_region'              => ['type' => 'string',  'label' => 'State / Province (e.g., TN)'],
        '_tald_country'             => ['type' => 'string',  'label' => 'Country Code (US or CA)'],
        '_tald_corridor'            => ['type' => 'string',  'label' => 'Freight Corridor (e.g., I-40 / I-65 / I-24)'],
        '_tald_bar_admissions'      => ['type' => 'string',  'label' => 'Bar Admissions (separate with |)'],
        '_tald_notable_highlights'  => ['type' => 'string',  'label' => 'Notable Outcomes / Credentials (separate with |)'],
        '_tald_memberships'         => ['type' => 'string',  'label' => 'Associations / Recognitions (separate with |)'],
        '_tald_years_experience'    => ['type' => 'integer', 'label' => 'Years of Experience'],
        '_tald_languages'           => ['type' => 'string',  'label' => 'Languages (comma-separated)'],
        '_tald_google_rating'       => ['type' => 'string',  'label' => 'Google Rating (e.g., 4.9)'],
        '_tald_google_review_count' => ['type' => 'integer', 'label' => 'Google Review Count'],
        '_tald_google_maps_url'     => ['type' => 'string',  'label' => 'Google Maps / Reviews URL'],
        '_tald_office_address'      => ['type' => 'string',  'label' => 'Office Address (optional)'],
        '_tald_cross_border'        => ['type' => 'boolean', 'label' => 'Cross-Border US/Canada Licensed'],
        '_tald_featured'            => ['type' => 'boolean', 'label' => 'Featured / Sponsored Listing'],
        '_tald_firm_verified'       => ['type' => 'boolean', 'label' => 'Firm-Verified Profile (Confirmed by Counsel)'],
        '_tald_intake_email'        => ['type' => 'string',  'label' => 'Direct Firm Intake Email (private — receives selected-counsel leads)'],
        '_tald_accent_hue'          => ['type' => 'string',  'label' => 'Avatar Accent Color (hex)'],
    ];

    public function init(): void
    {
        add_action('init', [$this, 'register']);
        add_action('add_meta_boxes', [$this, 'addMetaBox']);
        add_action('save_post_' . self::POST_TYPE, [$this, 'saveMeta'], 10, 2);
        add_filter('manage_' . self::POST_TYPE . '_posts_columns', [$this, 'columns']);
        add_action('manage_' . self::POST_TYPE . '_posts_custom_column', [$this, 'renderColumn'], 10, 2);
    }

    public function register(): void
    {
        register_post_type(self::POST_TYPE, [
            'labels' => [
                'name'               => 'Attorneys',
                'singular_name'      => 'Attorney',
                'add_new_item'       => 'Add New Attorney',
                'edit_item'          => 'Edit Attorney',
                'menu_name'          => 'TALD Attorneys',
                'all_items'          => 'All Attorneys',
                'search_items'       => 'Search Attorneys',
            ],
            'public'              => false,
            'publicly_queryable'  => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'rest_base'           => 'tald-attorneys',
            'menu_icon'           => 'dashicons-businessman',
            'menu_position'       => 26,
            'supports'            => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields'],
            'has_archive'         => false,
            'rewrite'             => false,
        ]);

        register_taxonomy(self::TAX_LOCATION, [self::POST_TYPE], [
            'labels' => [
                'name'          => 'Locations',
                'singular_name' => 'Location',
                'menu_name'     => 'Locations (US / CA)',
            ],
            'hierarchical'      => true,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rest_base'         => 'tald-locations',
            'rewrite'           => false,
        ]);

        register_taxonomy(self::TAX_SPECIALTY, [self::POST_TYPE], [
            'labels' => [
                'name'          => 'Specialties',
                'singular_name' => 'Specialty',
                'menu_name'     => 'Crash Specialties',
            ],
            'hierarchical'      => false,
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rest_base'         => 'tald-specialties',
            'rewrite'           => false,
        ]);

        foreach (self::META_FIELDS as $key => $cfg) {
            register_post_meta(self::POST_TYPE, $key, [
                'type'              => $cfg['type'],
                'single'            => true,
                'show_in_rest'      => true,
                'auth_callback'     => static fn(): bool => current_user_can('edit_posts'),
                'sanitize_callback' => static function ($val) use ($cfg, $key) {
                    if ($cfg['type'] === 'integer') {
                        return absint($val);
                    }
                    if ($cfg['type'] === 'boolean') {
                        return (bool) $val;
                    }
                    if ($key === '_tald_google_maps_url') {
                        return esc_url_raw((string) $val);
                    }
                    if ($key === '_tald_intake_email') {
                        return sanitize_email((string) $val);
                    }
                    return sanitize_text_field((string) $val);
                },
            ]);
        }
    }

    public function addMetaBox(): void
    {
        add_meta_box(
            'tald_attorney_details',
            'Verified Attorney Credentials & Directory Details',
            [$this, 'renderMetaBox'],
            self::POST_TYPE,
            'normal',
            'high'
        );
    }

    public function renderMetaBox(\WP_Post $post): void
    {
        wp_nonce_field('tald_attorney_meta_save', 'tald_attorney_meta_nonce');
        echo '<table class="form-table" role="presentation">';
        foreach (self::META_FIELDS as $key => $cfg) {
            $val = get_post_meta($post->ID, $key, true);
            $id  = esc_attr('tald_field_' . ltrim($key, '_'));
            echo '<tr><th scope="row"><label for="' . $id . '">' . esc_html($cfg['label']) . '</label></th><td>';
            if ($cfg['type'] === 'boolean') {
                echo '<input type="checkbox" id="' . $id . '" name="' . esc_attr($key) . '" value="1" ' . checked((bool) $val, true, false) . '>';
            } elseif ($cfg['type'] === 'integer') {
                echo '<input type="number" id="' . $id . '" name="' . esc_attr($key) . '" value="' . esc_attr((string) $val) . '" class="small-text" min="0">';
            } else {
                echo '<input type="text" id="' . $id . '" name="' . esc_attr($key) . '" value="' . esc_attr((string) $val) . '" class="large-text">';
            }
            echo '</td></tr>';
        }
        echo '</table>';
    }

    public function saveMeta(int $postId, \WP_Post $post): void
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (
            !isset($_POST['tald_attorney_meta_nonce']) ||
            !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tald_attorney_meta_nonce'])), 'tald_attorney_meta_save')
        ) {
            return;
        }
        if (!current_user_can('edit_post', $postId)) {
            return;
        }

        foreach (self::META_FIELDS as $key => $cfg) {
            if ($cfg['type'] === 'boolean') {
                update_post_meta($postId, $key, !empty($_POST[$key]));
                continue;
            }
            if (!isset($_POST[$key])) {
                continue;
            }
            $raw = wp_unslash($_POST[$key]);
            if ($cfg['type'] === 'integer') {
                update_post_meta($postId, $key, absint($raw));
            } elseif ($key === '_tald_google_maps_url') {
                update_post_meta($postId, $key, esc_url_raw((string) $raw));
            } elseif ($key === '_tald_intake_email') {
                update_post_meta($postId, $key, sanitize_email((string) $raw));
            } else {
                update_post_meta($postId, $key, sanitize_text_field((string) $raw));
            }
        }
    }

    public function columns(array $cols): array
    {
        return [
            'cb'                     => $cols['cb'] ?? '<input type="checkbox">',
            'title'                  => 'Attorney',
            'tald_firm'              => 'Law Firm',
            'tald_city_region'       => 'City / State',
            'tald_rating'            => 'Google Rating',
            'taxonomy-' . self::TAX_LOCATION => 'Location Taxonomy',
            'date'                   => 'Date',
        ];
    }

    public function renderColumn(string $col, int $postId): void
    {
        if ($col === 'tald_firm') {
            echo esc_html((string) get_post_meta($postId, '_tald_firm', true));
        } elseif ($col === 'tald_city_region') {
            $city   = (string) get_post_meta($postId, '_tald_city', true);
            $region = (string) get_post_meta($postId, '_tald_region', true);
            $country = (string) get_post_meta($postId, '_tald_country', true);
            echo esc_html(trim("{$city}, {$region}" . ($country ? " ({$country})" : ''), ', '));
        } elseif ($col === 'tald_rating') {
            $rating = (string) get_post_meta($postId, '_tald_google_rating', true);
            $count  = (int) get_post_meta($postId, '_tald_google_review_count', true);
            if ($rating !== '') {
                echo esc_html("★ {$rating} ({$count})");
            } else {
                echo '—';
            }
        }
    }

    /**
     * Returns normalized attorney arrays for rendering and JSON localization.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function queryAttorneys(?string $citySlug = null, ?string $country = null): array
    {
        $args = [
            'post_type'      => self::POST_TYPE,
            'post_status'    => 'publish',
            'posts_per_page' => 500,
            'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
        ];

        if ($citySlug !== null && $citySlug !== '') {
            $args['tax_query'] = [[
                'taxonomy' => self::TAX_LOCATION,
                'field'    => 'slug',
                'terms'    => sanitize_title($citySlug),
            ]];
        }

        if ($country !== null && $country !== '') {
            $args['meta_query'] = [[
                'key'   => '_tald_country',
                'value' => strtoupper($country),
            ]];
        }

        $query = new \WP_Query($args);
        $items = [];

        foreach ($query->posts as $post) {
            if (!$post instanceof \WP_Post) {
                continue;
            }
            $id    = $post->ID;
            $name  = get_the_title($post);
            $parts = preg_split('/\s+/', trim(preg_replace('/&.*/', '', $name) ?: $name));
            $initials = '';
            if (is_array($parts)) {
                $first = $parts[0] ?? 'T';
                $last  = $parts[count($parts) - 1] ?? 'L';
                $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
            }

            $splitPipe = static function (string $raw): array {
                if (trim($raw) === '') {
                    return [];
                }
                return array_values(array_filter(array_map('trim', explode('|', $raw))));
            };

            $specialties = wp_get_post_terms($id, self::TAX_SPECIALTY, ['fields' => 'names']);
            if (is_wp_error($specialties)) {
                $specialties = [];
            }

            $city   = (string) get_post_meta($id, '_tald_city', true);
            $region = (string) get_post_meta($id, '_tald_region', true);
            $countryCode = strtoupper((string) get_post_meta($id, '_tald_country', true) ?: 'US');

            $items[] = [
                'id'               => $id,
                'slug'             => $post->post_name,
                'name'             => $name,
                'initials'         => $initials ?: 'TL',
                'accentHue'        => (string) get_post_meta($id, '_tald_accent_hue', true) ?: '#0F4C5C',
                'firm'             => (string) get_post_meta($id, '_tald_firm', true),
                'credentials'      => (string) get_post_meta($id, '_tald_credentials', true),
                'city'             => $city,
                'region'           => $region,
                'country'          => $countryCode,
                'corridor'         => (string) get_post_meta($id, '_tald_corridor', true),
                'barAdmissions'    => $splitPipe((string) get_post_meta($id, '_tald_bar_admissions', true)),
                'highlights'       => $splitPipe((string) get_post_meta($id, '_tald_notable_highlights', true)),
                'memberships'      => $splitPipe((string) get_post_meta($id, '_tald_memberships', true)),
                'yearsExperience'  => (int) get_post_meta($id, '_tald_years_experience', true),
                'languages'        => array_values(array_filter(array_map('trim', explode(',', (string) get_post_meta($id, '_tald_languages', true) ?: 'English')))),
                'googleRating'     => (string) get_post_meta($id, '_tald_google_rating', true),
                'googleReviews'    => (int) get_post_meta($id, '_tald_google_review_count', true),
                'googleMapsUrl'    => (string) get_post_meta($id, '_tald_google_maps_url', true),
                'officeAddress'    => (string) get_post_meta($id, '_tald_office_address', true),
                'crossBorder'      => (bool) get_post_meta($id, '_tald_cross_border', true),
                'featured'         => (bool) get_post_meta($id, '_tald_featured', true),
                'firmVerified'     => (bool) get_post_meta($id, '_tald_firm_verified', true),
                'specialties'      => $specialties,
                'summary'          => $post->post_excerpt ?: wp_trim_words(wp_strip_all_tags($post->post_content), 42),
                'bio'              => wp_strip_all_tags($post->post_content),
            ];
        }

        return $items;
    }
}
