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
        $tnUrl        = home_url('/tennessee-truck-accident-lawyers/');
        $txUrl        = home_url('/texas-truck-accident-lawyers/');
        $caUrl        = home_url('/canada-truck-accident-lawyers/');
        $guidesUrl    = home_url('/truck-accident-guides/');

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
                        <span class="tald-brand__sub">Verified Directory · US &amp; North America</span>
                    </span>
                </a>

                <nav class="tald-nav" aria-label="Primary navigation">
                    <a href="<?php echo esc_url($locUrl); ?>">Locations</a>
                    <a href="<?php echo esc_url($tnUrl); ?>">Tennessee</a>
                    <a href="<?php echo esc_url($txUrl); ?>">Texas</a>
                    <a href="<?php echo esc_url($caUrl); ?>">Canada</a>
                    <a href="<?php echo esc_url($guidesUrl); ?>">Guides</a>
                </nav>

                <div class="tald-header__actions">
                    <span class="<?php echo esc_attr($statusClass); ?>" data-tald-status-pill>
                        <span class="tald-status-dot" aria-hidden="true"></span>
                        <span data-tald-status-text><?php echo esc_html($statusText); ?></span>
                    </span>
                    <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-open-intake>
                        Free Case Review
                    </button>
                </div>
            </div>
        </header>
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
