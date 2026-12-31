<?php

declare(strict_types=1);

namespace Tald\Directory\Render;

use Tald\Directory\Core\Settings;
use Tald\Directory\Data\Locations;
use Tald\Directory\Rest\IntakeController;

final class ChromeRenderer
{
    public static function renderHeader(): string
    {
        $brandName   = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $isAfter     = IntakeController::isAfterHoursNow();
        $statusClass = $isAfter ? 'tald-status-pill tald-status-pill--after' : 'tald-status-pill';
        $statusText  = $isAfter
            ? '24/7 intake · Morning follow-up'
            : 'Confidential · Direct routing';

        $homeUrl      = home_url('/');
        $locUrl       = home_url('/locations/');
        $guidesUrl    = home_url('/truck-accident-guides/');
        $firmsUrl     = home_url('/for-law-firms/');
        $reviewsUrl   = home_url((string) Settings::get('reviews_url', '/truck-accident-lawyers-reviews/'));
        $privacyUrl   = home_url((string) Settings::get('privacy_url', '/privacy-policy-2/'));
        $termsUrl     = home_url((string) Settings::get('terms_url', '/terms-of-service/'));
        $cookieRaw    = (string) Settings::get('cookie_url', '/cookie-policy/');
        if ($cookieRaw === '/elementor-597/') {
            $cookieRaw = '/cookie-policy/';
        }
        $cookieUrl    = home_url($cookieRaw);

        $hubs         = Locations::stateHubs();
        $allLiveCities = Locations::liveCityDirectories();
        $standalone   = Locations::standaloneCities();
        $cityCount    = count($allLiveCities);
        $hubCount     = count($hubs);

        $recentGuides = get_posts([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 6,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        $postCounts   = wp_count_posts('post');
        $guideTotal   = isset($postCounts->publish) ? (int) $postCounts->publish : count($recentGuides);

        $chevronSvg   = '<svg class="tald-nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

        ob_start();
        ?>
        <header class="tald-header">
            <div class="tald-container tald-header__inner">
                <a href="<?php echo esc_url($homeUrl); ?>" class="tald-brand" aria-label="<?php echo esc_attr($brandName); ?> Home">
                    <span class="tald-brand__mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg>
                    </span>
                    <span class="tald-brand__text">
                        <span class="tald-brand__name">Truck Accident Lawyers</span>
                        <span class="tald-brand__sub">Verified Directory · US &amp; Canada</span>
                    </span>
                </a>

                <nav class="tald-nav" aria-label="Primary navigation">
                    <!-- Dynamic Locations Mega-Menu (scales automatically with all future hubs & corridors) -->
                    <div class="tald-nav-group">
                        <button
                            type="button"
                            class="tald-nav-trigger"
                            data-tald-menu-trigger="tald-menu-locations"
                            aria-expanded="false"
                            aria-controls="tald-menu-locations"
                        >
                            Locations <?php echo $chevronSvg; ?>
                        </button>
                        <div id="tald-menu-locations" class="tald-nav-dropdown tald-nav-dropdown--wide" hidden>
                            <div class="tald-nav-dropdown__cols">
                                <div>
                                    <p class="tald-nav-dropdown__heading">Regional &amp; State Hubs (<?php echo (int) $hubCount; ?>)</p>
                                    <ul class="tald-nav-dropdown__list tald-nav-dropdown__list--two">
                                        <?php foreach ($hubs as $hub) : ?>
                                            <li>
                                                <a href="<?php echo esc_url((string) $hub['url']); ?>">
                                                    <strong><?php echo esc_html((string) $hub['label']); ?></strong>
                                                    <?php if (!empty($hub['corridor'])) : ?>
                                                        <span><?php echo esc_html((string) $hub['corridor']); ?></span>
                                                    <?php endif; ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <?php if (!empty($standalone)) : ?>
                                    <div class="tald-nav-dropdown__aside">
                                        <p class="tald-nav-dropdown__heading">Major Metro Corridors</p>
                                        <ul class="tald-nav-dropdown__list">
                                            <?php foreach ($standalone as $city) : ?>
                                                <li>
                                                    <a href="<?php echo esc_url((string) $city['url']); ?>">
                                                        <strong><?php echo esc_html((string) $city['label']); ?></strong>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="tald-nav-dropdown__footer">
                                <a href="<?php echo esc_url($locUrl); ?>" class="tald-nav-dropdown__all">
                                    Browse all <?php echo (int) $cityCount; ?> city directories &amp; <?php echo (int) $hubCount; ?> hubs →
                                </a>
                                <a href="<?php echo esc_url($homeUrl . '#directory'); ?>" class="tald-nav-dropdown__sub">
                                    Search by ZIP / GPS
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Legal Guides Dropdown (auto-updates as new guides are published) -->
                    <div class="tald-nav-group">
                        <button
                            type="button"
                            class="tald-nav-trigger"
                            data-tald-menu-trigger="tald-menu-guides"
                            aria-expanded="false"
                            aria-controls="tald-menu-guides"
                        >
                            Legal Guides <?php echo $chevronSvg; ?>
                        </button>
                        <div id="tald-menu-guides" class="tald-nav-dropdown tald-nav-dropdown--guides" hidden>
                            <p class="tald-nav-dropdown__heading">Featured Trucking Legal Guides</p>
                            <ul class="tald-nav-dropdown__list">
                                <?php foreach ($recentGuides as $g) : ?>
                                    <li>
                                        <a href="<?php echo esc_url(get_permalink($g)); ?>">
                                            <strong><?php echo esc_html(get_the_title($g)); ?></strong>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="tald-nav-dropdown__footer">
                                <a href="<?php echo esc_url($guidesUrl); ?>" class="tald-nav-dropdown__all">
                                    View all <?php echo (int) $guideTotal; ?> legal guides →
                                </a>
                                <a href="<?php echo esc_url($homeUrl . '#evidence'); ?>" class="tald-nav-dropdown__sub">
                                    72-Hour Evidence Checklist
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo esc_url($reviewsUrl); ?>">Reviews</a>
                    <a href="<?php echo esc_url($firmsUrl); ?>">For Law Firms</a>
                </nav>

                <div class="tald-header__actions">
                    <span class="<?php echo esc_attr($statusClass); ?>" data-tald-status-pill>
                        <span class="tald-status-dot" aria-hidden="true"></span>
                        <span data-tald-status-text><?php echo esc_html($statusText); ?></span>
                    </span>
                    <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-open-intake>
                        Free Case Review
                    </button>
                    <button
                        type="button"
                        class="tald-menu-toggle"
                        data-tald-open-mobile-nav
                        aria-label="Open navigation menu"
                        aria-controls="tald-mobile-nav-dialog"
                    >
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                        <span>Menu</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Accessible Native <dialog> Mobile Navigation Drawer (100% parity with desktop mega-menu) -->
        <dialog id="tald-mobile-nav-dialog" class="tald-nav-drawer" closedby="any" aria-labelledby="tald-mobile-nav-title">
            <div class="tald-nav-drawer__head">
                <strong id="tald-mobile-nav-title">Directory Navigation</strong>
                <button type="button" class="tald-dialog__close" data-tald-close-dialog aria-label="Close navigation menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="tald-nav-drawer__body">
                <div class="tald-nav-drawer__quick">
                    <a href="<?php echo esc_url($homeUrl); ?>">Directory Home</a>
                    <a href="<?php echo esc_url($locUrl); ?>">All Locations (<?php echo (int) $cityCount; ?> Cities)</a>
                    <a href="<?php echo esc_url($guidesUrl); ?>">All Legal Guides (<?php echo (int) $guideTotal; ?>)</a>
                    <a href="<?php echo esc_url($reviewsUrl); ?>">Leave a Lawyer Review</a>
                    <a href="<?php echo esc_url($firmsUrl); ?>">For Law Firms (Verify / Sponsor)</a>
                </div>

                <details class="tald-nav-drawer__section" open>
                    <summary>Regional &amp; State Hubs (<?php echo (int) $hubCount; ?>)</summary>
                    <ul>
                        <?php foreach ($hubs as $hub) : ?>
                            <li><a href="<?php echo esc_url((string) $hub['url']); ?>"><?php echo esc_html((string) $hub['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </details>

                <?php if (!empty($standalone)) : ?>
                    <details class="tald-nav-drawer__section">
                        <summary>Major Metro Corridors (<?php echo count($standalone); ?>)</summary>
                        <ul>
                            <?php foreach ($standalone as $city) : ?>
                                <li><a href="<?php echo esc_url((string) $city['url']); ?>"><?php echo esc_html((string) $city['label']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php endif; ?>

                <details class="tald-nav-drawer__section">
                    <summary>Recent Legal Guides</summary>
                    <ul>
                        <?php foreach ($recentGuides as $g) : ?>
                            <li><a href="<?php echo esc_url(get_permalink($g)); ?>"><?php echo esc_html(get_the_title($g)); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </details>

                <div class="tald-nav-drawer__legal">
                    <a href="<?php echo esc_url($privacyUrl); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url($termsUrl); ?>">Terms</a>
                    <a href="<?php echo esc_url($cookieUrl); ?>">Cookie Policy</a>
                </div>

                <button type="button" class="tald-btn tald-btn--primary" style="width:100%;" data-tald-open-intake data-tald-close-mobile-nav>
                    Request Free Case Review
                </button>
            </div>
        </dialog>
        <?php
        return (string) ob_get_clean();
    }

    public static function renderFooter(): string
    {
        $brandName  = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $privacyUrl = home_url((string) Settings::get('privacy_url', '/privacy-policy-2/'));
        $termsUrl   = home_url((string) Settings::get('terms_url', '/terms-of-service/'));
        $cookieRaw  = (string) Settings::get('cookie_url', '/cookie-policy/');
        if ($cookieRaw === '/elementor-597/') {
            $cookieRaw = '/cookie-policy/';
        }
        $cookieUrl  = home_url($cookieRaw);
        $reviewsUrl = home_url((string) Settings::get('reviews_url', '/truck-accident-lawyers-reviews/'));
        $locUrl     = home_url('/locations/');
        $guidesUrl  = home_url('/truck-accident-guides/');
        $firmsUrl   = home_url('/for-law-firms/');
        $hubs       = Locations::stateHubs();
        $year       = gmdate('Y');

        ob_start();
        ?>
        <footer class="tald-footer">
            <div class="tald-container tald-footer__inner">
                <span>© <?php echo esc_html($year); ?> <?php echo esc_html($brandName); ?>. All rights reserved.</span>
                <nav class="tald-footer__links" aria-label="Footer links">
                    <a href="<?php echo esc_url($locUrl); ?>">All Locations</a>
                    <a href="<?php echo esc_url($guidesUrl); ?>">Legal Guides</a>
                    <a href="<?php echo esc_url($firmsUrl); ?>">For Law Firms</a>
                    <?php foreach ($hubs as $hub) : ?>
                        <a href="<?php echo esc_url((string) $hub['url']); ?>"><?php echo esc_html((string) $hub['label']); ?></a>
                    <?php endforeach; ?>
                    <a href="<?php echo esc_url($reviewsUrl); ?>">Leave a Review</a>
                    <a href="<?php echo esc_url($privacyUrl); ?>">Privacy Policy</a>
                    <a href="<?php echo esc_url($termsUrl); ?>">Terms of Service</a>
                    <a href="<?php echo esc_url($cookieUrl); ?>">Cookie Policy</a>
                </nav>
            </div>
        </footer>
        <?php
        return (string) ob_get_clean();
    }

    public static function renderMobileStickyBar(): string
    {
        $phoneEnabled = (bool) Settings::get('intake_phone_enabled', false);
        $phoneNumber  = trim((string) Settings::get('intake_phone', ''));

        ob_start();
        ?>
        <div class="tald-mobile-bar" role="region" aria-label="Quick case review actions">
            <div class="tald-mobile-bar__grid">
                <?php if ($phoneEnabled && $phoneNumber !== '') : ?>
                    <a href="tel:<?php echo esc_attr(preg_replace('/[^+\d]/', '', $phoneNumber) ?: ''); ?>" class="tald-btn tald-btn--secondary tald-btn--sm">
                        Call Intake
                    </a>
                <?php else : ?>
                    <a href="#directory" class="tald-btn tald-btn--secondary tald-btn--sm">
                        Find Counsel
                    </a>
                <?php endif; ?>
                <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-open-intake>
                    Free Case Review
                </button>
            </div>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}
