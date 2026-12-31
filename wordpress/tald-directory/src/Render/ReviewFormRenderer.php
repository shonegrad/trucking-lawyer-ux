<?php

declare(strict_types=1);

namespace Tald\Directory\Render;

/**
 * Renders the native Truck Accident Lawyer Review submission page
 * (/truck-accident-lawyers-reviews/), replacing legacy Forminator form #1633.
 */
final class ReviewFormRenderer
{
    /**
     * @param array<string, mixed> $atts
     */
    public static function render(array $atts = []): string
    {
        ob_start();
        ?>
        <div class="tald-root" data-tald-context="reviews">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-reviews-heading">
                <div class="tald-container tald-article-wrap">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <span>Leave a Lawyer Review</span>
                    </nav>
                    <div class="tald-hero__eyebrow">Client Experience &amp; Transparency</div>
                    <h1 id="tald-reviews-heading" class="tald-hero__title">Leave a Review About a Truck Accident Lawyer</h1>
                    <p class="tald-hero__subtitle" style="max-width:66ch;margin-bottom:0;">
                        Have you been represented by or consulted with a commercial truck accident lawyer? Share your experience to help injured motorists and families choose trustworthy trial counsel. Reviews can be submitted <strong>100% anonymously</strong>.
                    </p>
                </div>
            </section>

            <section class="tald-section">
                <div class="tald-container tald-article-wrap">
                    <div class="tald-success-panel" data-tald-review-success hidden>
                        <div class="tald-success-banner">
                            <div>
                                <strong>Thank you — your attorney review has been received</strong>
                                <p data-tald-review-success-detail style="margin:4px 0 0;font-size:0.92rem;"></p>
                            </div>
                        </div>
                        <p style="margin:14px 0 0;color:var(--tald-ink-secondary);">
                            Our editorial team reviews every submission for authenticity and compliance before updating our directory notes.
                        </p>
                        <div style="margin-top:16px;display:flex;flex-wrap:wrap;gap:10px;">
                            <a href="<?php echo esc_url(home_url('/locations/')); ?>" class="tald-btn tald-btn--primary">
                                Browse Corridor Directories
                            </a>
                            <a href="<?php echo esc_url(home_url('/truck-accident-guides/')); ?>" class="tald-btn tald-btn--secondary">
                                Read Commercial Trucking Guides
                            </a>
                        </div>
                    </div>

                    <form
                        class="tald-form-stack tald-review-card"
                        data-tald-review-form
                        novalidate
                        aria-labelledby="tald-review-form-title"
                    >
                        <div style="margin-bottom:4px;">
                            <h2 id="tald-review-form-title" style="margin:0 0 6px;font-size:1.35rem;">Share Your Experience</h2>
                            <p style="margin:0;font-size:0.92rem;color:var(--tald-ink-secondary);">
                                Fields marked with <span aria-hidden="true">*</span> are required. Leave your own name and email blank to stay anonymous.
                            </p>
                        </div>

                        <div class="tald-visually-hidden" aria-hidden="true">
                            <label for="tald-rev-hp">Leave blank</label>
                            <input id="tald-rev-hp" name="company_website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="tald-review-grid">
                            <div class="tald-field">
                                <label for="tald-rev-attorney">Lawyer or Law Firm Name <span aria-hidden="true">*</span></label>
                                <input
                                    id="tald-rev-attorney"
                                    name="attorney"
                                    type="text"
                                    required
                                    minlength="2"
                                    placeholder="e.g., Jane Smith / Smith Trial Law"
                                    autocomplete="organization"
                                >
                            </div>

                            <div class="tald-field">
                                <label for="tald-rev-location">Lawyer’s City &amp; State / Province <span aria-hidden="true">*</span></label>
                                <input
                                    id="tald-rev-location"
                                    name="jurisdiction"
                                    type="text"
                                    required
                                    minlength="2"
                                    placeholder="e.g., Nashville, TN or Toronto, ON"
                                >
                            </div>
                        </div>

                        <div class="tald-field">
                            <label for="tald-rev-website">Lawyer’s Website <span class="tald-sol__optional">(optional)</span></label>
                            <input
                                id="tald-rev-website"
                                name="website"
                                type="url"
                                placeholder="https://examplelawfirm.com"
                            >
                        </div>

                        <fieldset class="tald-rating-fieldset">
                            <legend class="tald-rating-legend">Overall Rating (1 to 5 Stars) <span aria-hidden="true">*</span></legend>
                            <div class="tald-rating-group" data-tald-rating-group>
                                <?php for ($star = 1; $star <= 5; $star++) : ?>
                                    <label class="tald-rating-option">
                                        <input
                                            type="radio"
                                            name="rating"
                                            value="<?php echo (int) $star; ?>"
                                            required
                                        >
                                        <span class="tald-rating-pill">
                                            <?php echo (int) $star; ?> <?php echo $star === 1 ? 'Star' : 'Stars'; ?>
                                        </span>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>

                        <div class="tald-field">
                            <label for="tald-rev-body">Your Experience <span aria-hidden="true">*</span></label>
                            <textarea
                                id="tald-rev-body"
                                name="description"
                                rows="5"
                                required
                                minlength="15"
                                placeholder="Share how responsive the attorney was, how clearly fees and timelines were explained, and what future truck-crash clients should know."
                            ></textarea>
                        </div>

                        <div class="tald-review-grid">
                            <div class="tald-field">
                                <label for="tald-rev-name">Your Name <span class="tald-sol__optional">(optional — leave blank for anonymous)</span></label>
                                <input
                                    id="tald-rev-name"
                                    name="name"
                                    type="text"
                                    placeholder="Optional (kept private unless requested)"
                                    autocomplete="name"
                                >
                            </div>

                            <div class="tald-field">
                                <label for="tald-rev-email">Your Email <span class="tald-sol__optional">(optional — never published)</span></label>
                                <input
                                    id="tald-rev-email"
                                    name="email"
                                    type="email"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                >
                            </div>
                        </div>

                        <div class="tald-field-error" data-tald-review-error role="alert" hidden></div>

                        <div class="tald-form-actions">
                            <button type="submit" class="tald-btn tald-btn--primary" data-tald-review-submit>
                                Submit Review
                            </button>
                            <span style="font-size:0.84rem;color:var(--tald-ink-muted);">
                                Moderated for authenticity · Zero spam
                            </span>
                        </div>
                    </form>
                </div>
            </section>

            <?php echo DirectoryRenderer::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}
