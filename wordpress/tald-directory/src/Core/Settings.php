<?php

declare(strict_types=1);

namespace Tald\Directory\Core;

use Tald\Directory\SEO\SeoManager;

final class Settings
{
    public const OPTION_NAME = 'tald_directory_settings';

    public static function defaults(): array
    {
        return [
            'brand_name'             => 'Truck Accident Lawyers Directory',
            'brand_short'            => 'TALD',
            'brand_tagline'          => 'Verified US & North American Trucking Counsel',
            'lead_recipient_email'   => 'maharaja030@gmail.com',
            'lead_cc_email'          => '',
            'google_sheets_webhook'  => '',
            'redirect_after_submit'  => '',
            'intake_phone'           => '',
            'intake_phone_enabled'   => false,
            'business_timezone'      => 'America/Chicago',
            'business_start_hour'    => 8,
            'business_end_hour'      => 18,
            'gtm_event_name'         => 'tald_case_review_submit',
            'privacy_url'            => '/privacy-policy-2/',
            'terms_url'              => '/terms-of-service/',
            'cookie_url'             => '/cookie-policy/',
            'reviews_url'            => '/truck-accident-lawyers-reviews/',
            'default_og_image'       => '',
        ];
    }

    public static function all(): array
    {
        $saved = get_option(self::OPTION_NAME, []);
        if (!is_array($saved)) {
            $saved = [];
        }
        return array_merge(self::defaults(), $saved);
    }

    public static function get(string $key, mixed $fallback = null): mixed
    {
        $all = self::all();
        return array_key_exists($key, $all) ? $all[$key] : $fallback;
    }

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenu']);
        add_action('admin_init', [$this, 'registerSettings']);
    }

    public function addMenu(): void
    {
        add_options_page(
            'TALD Directory Settings',
            'TALD Directory',
            'manage_options',
            'tald-directory-settings',
            [$this, 'renderPage']
        );
    }

    public function registerSettings(): void
    {
        register_setting(
            'tald_directory_group',
            self::OPTION_NAME,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
                'default'           => self::defaults(),
            ]
        );
    }

    public function sanitize(mixed $input): array
    {
        $defaults = self::defaults();
        if (!is_array($input)) {
            return $defaults;
        }

        return [
            'brand_name'             => sanitize_text_field((string) ($input['brand_name'] ?? $defaults['brand_name'])),
            'brand_short'            => sanitize_text_field((string) ($input['brand_short'] ?? $defaults['brand_short'])),
            'brand_tagline'          => sanitize_text_field((string) ($input['brand_tagline'] ?? $defaults['brand_tagline'])),
            'lead_recipient_email'   => sanitize_email((string) ($input['lead_recipient_email'] ?? $defaults['lead_recipient_email'])) ?: $defaults['lead_recipient_email'],
            'lead_cc_email'          => sanitize_email((string) ($input['lead_cc_email'] ?? '')),
            'google_sheets_webhook'  => esc_url_raw((string) ($input['google_sheets_webhook'] ?? '')),
            'redirect_after_submit'  => sanitize_text_field((string) ($input['redirect_after_submit'] ?? '')),
            'intake_phone'           => sanitize_text_field((string) ($input['intake_phone'] ?? '')),
            'intake_phone_enabled'   => !empty($input['intake_phone_enabled']),
            'business_timezone'      => sanitize_text_field((string) ($input['business_timezone'] ?? $defaults['business_timezone'])),
            'business_start_hour'    => max(0, min(23, (int) ($input['business_start_hour'] ?? $defaults['business_start_hour']))),
            'business_end_hour'      => max(1, min(24, (int) ($input['business_end_hour'] ?? $defaults['business_end_hour']))),
            'gtm_event_name'         => sanitize_key((string) ($input['gtm_event_name'] ?? $defaults['gtm_event_name'])) ?: $defaults['gtm_event_name'],
            'privacy_url'            => sanitize_text_field((string) ($input['privacy_url'] ?? $defaults['privacy_url'])),
            'terms_url'              => sanitize_text_field((string) ($input['terms_url'] ?? $defaults['terms_url'])),
            'cookie_url'             => sanitize_text_field((string) ($input['cookie_url'] ?? $defaults['cookie_url'])),
            'reviews_url'            => sanitize_text_field((string) ($input['reviews_url'] ?? $defaults['reviews_url'])),
            'default_og_image'       => esc_url_raw((string) ($input['default_og_image'] ?? '')),
        ];
    }

    public function renderPage(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        $opts = self::all();
        ?>
        <div class="wrap">
            <h1>TALD Legal Directory Settings</h1>
            <p>Configure lead routing, tracking events, and optional future intake phone line for Truck Accident Lawyers Directory.</p>
            <form method="post" action="options.php">
                <?php settings_fields('tald_directory_group'); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row"><label for="tald_lead_recipient">Lead Recipient Email</label></th>
                        <td>
                            <input type="email" id="tald_lead_recipient" name="<?php echo esc_attr(self::OPTION_NAME); ?>[lead_recipient_email]" value="<?php echo esc_attr($opts['lead_recipient_email']); ?>" class="regular-text" required>
                            <p class="description">Every 3-field case review submission is logged in WordPress under <strong>TALD Leads</strong> and emailed here.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="tald_lead_cc">Optional CC Email</label></th>
                        <td>
                            <input type="email" id="tald_lead_cc" name="<?php echo esc_attr(self::OPTION_NAME); ?>[lead_cc_email]" value="<?php echo esc_attr($opts['lead_cc_email']); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="tald_sheets_webhook">Google Sheets / Zapier Webhook URL</label></th>
                        <td>
                            <input type="url" id="tald_sheets_webhook" name="<?php echo esc_attr(self::OPTION_NAME); ?>[google_sheets_webhook]" value="<?php echo esc_attr($opts['google_sheets_webhook']); ?>" class="large-text" placeholder="https://script.google.com/macros/s/.../exec">
                            <p class="description">Optional JSON POST webhook to mirror leads into Google Sheets automatically.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="tald_gtm_event">GTM / dataLayer Event Name</label></th>
                        <td>
                            <input type="text" id="tald_gtm_event" name="<?php echo esc_attr(self::OPTION_NAME); ?>[gtm_event_name]" value="<?php echo esc_attr($opts['gtm_event_name']); ?>" class="regular-text">
                            <p class="description">Pushed to <code>window.dataLayer</code> on successful intake submission for GA4 / Google Ads tracking.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="tald_redirect_after">Optional Post-Submit Redirect Path</label></th>
                        <td>
                            <input type="text" id="tald_redirect_after" name="<?php echo esc_attr(self::OPTION_NAME); ?>[redirect_after_submit]" value="<?php echo esc_attr($opts['redirect_after_submit']); ?>" class="regular-text" placeholder="/thank-you-for-question/">
                            <p class="description">Leave blank to show the calm inline confirmation panel inside the dialog (recommended). Set to <code>/thank-you-for-question/</code> if Google Ads requires a destination-URL conversion hit.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Intake Phone Line (Optional)</th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo esc_attr(self::OPTION_NAME); ?>[intake_phone_enabled]" value="1" <?php checked(!empty($opts['intake_phone_enabled'])); ?>>
                                Enable Call CTA buttons (keep unchecked for intake-form-first mode)
                            </label><br><br>
                            <input type="text" name="<?php echo esc_attr(self::OPTION_NAME); ?>[intake_phone]" value="<?php echo esc_attr($opts['intake_phone']); ?>" class="regular-text" placeholder="+1 (800) 000-0000">
                            <p class="description">Only enable once you have a dedicated US toll-free or tracking number.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="tald_tz">Office Hours Timezone</label></th>
                        <td>
                            <input type="text" id="tald_tz" name="<?php echo esc_attr(self::OPTION_NAME); ?>[business_timezone]" value="<?php echo esc_attr($opts['business_timezone']); ?>" class="regular-text">
                            <p class="description">Default: <code>America/Chicago</code> (Central Time / Nashville). Used for automatic daytime vs. after-hours messaging.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="tald_default_og">Default Social Share (OG) Image URL</label></th>
                        <td>
                            <input type="url" id="tald_default_og" name="<?php echo esc_attr(self::OPTION_NAME); ?>[default_og_image]" value="<?php echo esc_attr($opts['default_og_image']); ?>" class="large-text" placeholder="Leave blank to use TALD hero image">
                            <p class="description">Fallback <code>og:image</code> / Twitter image used by the native TALD SEO Engine when a page has no custom or featured image.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>

            <hr style="margin:28px 0;">
            <h2>Native TALD SEO Engine (Yoast Replacement)</h2>
            <?php
            $yoastOn = SeoManager::isYoastActive();
            if (isset($_GET['tald_migrated'])) {
                echo '<div class="notice notice-success inline"><p>Copied legacy Yoast SEO metadata into native <code>_tald_seo_*</code> fields on <strong>' . esc_html((string) absint($_GET['tald_migrated'])) . '</strong> posts/pages.</p></div>';
            }
            ?>
            <p>
                <strong>Status:</strong>
                <?php if ($yoastOn) : ?>
                    <span style="color:#92400e;font-weight:600;">Standby (Yoast SEO is currently active)</span> — Deactivate Yoast SEO to activate native TALD SEO (titles, meta descriptions, OG/Twitter tags, connected JSON-LD schema, and Yoast-compatible <code>/sitemap_index.xml</code>).
                <?php else : ?>
                    <span style="color:#166534;font-weight:600;">Active</span> — Native TALD SEO Engine is serving all meta tags, structured JSON-LD <code>@graph</code>, <code>robots.txt</code>, and <code>/sitemap_index.xml</code>.
                <?php endif; ?>
            </p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="tald_migrate_yoast_meta">
                <?php wp_nonce_field('tald_migrate_yoast_meta'); ?>
                <?php submit_button('Copy Legacy Yoast Meta → Native TALD SEO Fields', 'secondary', 'submit', false); ?>
                <span class="description" style="margin-left:10px;">Safe, idempotent one-click copy (never overwrites existing TALD SEO values). Run once before uninstalling Yoast SEO.</span>
            </form>
        </div>
        <?php
    }
}
