<?php

declare(strict_types=1);

namespace Tald\Directory\PostTypes;

final class LeadPostType
{
    public const POST_TYPE = 'tald_lead';

    public function init(): void
    {
        add_action('init', [$this, 'register']);
        add_filter('manage_' . self::POST_TYPE . '_posts_columns', [$this, 'columns']);
        add_action('manage_' . self::POST_TYPE . '_posts_custom_column', [$this, 'renderColumn'], 10, 2);
    }

    public function register(): void
    {
        register_post_type(self::POST_TYPE, [
            'labels' => [
                'name'          => 'Case Review Leads',
                'singular_name' => 'Lead',
                'menu_name'     => 'TALD Leads',
                'all_items'     => 'All Leads',
            ],
            'public'              => false,
            'publicly_queryable'  => false,
            'exclude_from_search' => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'menu_icon'           => 'dashicons-email-alt',
            'menu_position'       => 27,
            'capability_type'     => 'post',
            'capabilities'        => [
                'create_posts' => 'do_not_allow',
            ],
            'map_meta_cap'        => true,
            'supports'            => ['title', 'editor'],
        ]);
    }

    public function columns(array $cols): array
    {
        return [
            'cb'                => $cols['cb'] ?? '<input type="checkbox">',
            'title'             => 'Reference & Name',
            'tald_lead_phone'   => 'Phone',
            'tald_lead_loc'     => 'Jurisdiction',
            'tald_lead_counsel' => 'Selected Counsel',
            'tald_lead_mail'    => 'Email Delivery',
            'date'              => 'Submitted',
        ];
    }

    public function renderColumn(string $col, int $postId): void
    {
        $map = [
            'tald_lead_phone'   => '_tald_lead_phone',
            'tald_lead_loc'     => '_tald_lead_location',
            'tald_lead_counsel' => '_tald_lead_attorney',
            'tald_lead_mail'    => '_tald_lead_mail_status',
        ];
        if (isset($map[$col])) {
            $val = (string) get_post_meta($postId, $map[$col], true);
            echo esc_html($val !== '' ? $val : '—');
        }
    }
}
