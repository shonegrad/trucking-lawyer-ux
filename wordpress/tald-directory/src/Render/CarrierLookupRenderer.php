<?php

declare(strict_types=1);

namespace Tald\Directory\Render;

/**
 * Renders the interactive FMCSA / USDOT Carrier Safety & Evidence Lookup Tool
 * plus an SEO-crawlable SSR reference table of all 7 FMCSA SMS BASICs categories
 * and federal commercial insurance minimums (49 CFR Part 387).
 */
final class CarrierLookupRenderer
{
    /**
     * @return array<int, array<string, string>>
     */
    public static function basicsCategories(): array
    {
        return [
            [
                'name'       => 'Unsafe Driving',
                'cfr'        => '49 CFR Parts 392 & 397',
                'threshold'  => '65% (60% Hazmat)',
                'indicators' => 'Speeding 15+ mph over limit, reckless lane changes, handheld cellphone use, following too closely, failure to obey traffic control devices.',
                'trialUse'   => 'Proves a pattern of driver/fleet operational recklessness and negligent supervision.',
            ],
            [
                'name'       => 'Crash Indicator',
                'cfr'        => 'FMCSA State-Reported Crashes',
                'threshold'  => '65% (60% Hazmat)',
                'indicators' => '24-month history of DOT-recordable crashes involving fatalities, injuries, or tow-aways (not public on SMS, obtainable via FOIA & discovery).',
                'trialUse'   => 'Exposes repeat crash patterns and carrier failure to implement corrective safety controls.',
            ],
            [
                'name'       => 'Hours-of-Service (HOS) Compliance',
                'cfr'        => '49 CFR Part 395',
                'threshold'  => '65% (60% Hazmat)',
                'indicators' => 'Driving past 11-hour/14-hour limits, missing 30-minute breaks, falsified ELD logs, or misuse of Personal Conveyance.',
                'trialUse'   => 'Directly proves fatigued driving and dispatcher schedule pressure; carriers only retain ELD logs for 6 months.',
            ],
            [
                'name'       => 'Vehicle Maintenance',
                'cfr'        => '49 CFR Parts 393 & 396',
                'threshold'  => '80% (75% Hazmat)',
                'indicators' => 'Out-of-adjustment brakes, bald steer tires, broken lighting, defective underride guards, and unsecured cargo.',
                'trialUse'   => 'Establishes direct corporate negligence and potential third-party maintenance shop liability.',
            ],
            [
                'name'       => 'Controlled Substances & Alcohol',
                'cfr'        => '49 CFR Parts 382 & 392',
                'threshold'  => 'Any violation triggers review',
                'indicators' => 'Positive drug/alcohol screens, refusal to test, Driving Under the Influence, or missed post-crash 8-hour alcohol / 32-hour drug test windows.',
                'trialUse'   => 'Supports punitive damage claims and negligent retention counts against the motor carrier.',
            ],
            [
                'name'       => 'Hazardous Materials (HM) Compliance',
                'cfr'        => '49 CFR Parts 171–180 & 397',
                'threshold'  => '80%',
                'indicators' => 'Improper placarding, leaking containers, missing shipping papers, or unqualified hazmat endorsement.',
                'trialUse'   => 'Triggers $5,000,000 federal minimum financial responsibility requirements under 49 CFR § 387.9.',
            ],
            [
                'name'       => 'Driver Fitness',
                'cfr'        => '49 CFR Parts 383 & 391',
                'threshold'  => '80% (75% Hazmat)',
                'indicators' => 'Invalid or suspended CDL, expired DOT medical examiner certificate, or incomplete Driver Qualification (DQ) file.',
                'trialUse'   => 'Proves negligent hiring or negligent entrustment by the motor carrier or freight broker.',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $atts
     */
    public static function render(array $atts = []): string
    {
        $basics = self::basicsCategories();

        ob_start();
        ?>
        <section class="tald-sol tald-usdot" data-tald-usdot aria-labelledby="tald-usdot-heading">
            <div class="tald-sol__card">
                <div class="tald-sol__header">
                    <div>
                        <span class="tald-tag tald-tag--teal">Interactive Tool · FMCSA SAFER, SMS &amp; L&amp;I</span>
                        <h2 id="tald-usdot-heading" class="tald-sol__title">FMCSA / USDOT Carrier Safety &amp; Evidence Lookup</h2>
                        <p class="tald-sol__lead">
                            Enter the <strong>USDOT number</strong> from the truck cab door or police crash report (or the motor carrier’s name) to generate direct official FMCSA database links, verify federal minimum insurance floors, and build a prioritized 72-hour evidence checklist.
                        </p>
                    </div>
                </div>

                <div class="tald-usdot__grid">
                    <div class="tald-sol__field">
                        <label for="tald-usdot-number" class="tald-sol__label">
                            USDOT Number <span class="tald-sol__optional">(1–8 digits on cab door)</span>
                        </label>
                        <input
                            id="tald-usdot-number"
                            type="text"
                            inputmode="numeric"
                            maxlength="10"
                            class="tald-sol__input"
                            data-tald-usdot-num
                            placeholder="e.g., 1234567"
                        >
                    </div>

                    <div class="tald-sol__field">
                        <label for="tald-usdot-mc" class="tald-sol__label">
                            MC / MX Docket # <span class="tald-sol__optional">(optional)</span>
                        </label>
                        <input
                            id="tald-usdot-mc"
                            type="text"
                            maxlength="12"
                            class="tald-sol__input"
                            data-tald-usdot-mc
                            placeholder="e.g., MC-654321"
                        >
                    </div>

                    <div class="tald-sol__field">
                        <label for="tald-usdot-carrier" class="tald-sol__label">
                            Motor Carrier Name <span class="tald-sol__optional">(optional)</span>
                        </label>
                        <input
                            id="tald-usdot-carrier"
                            type="text"
                            maxlength="120"
                            class="tald-sol__input"
                            data-tald-usdot-name
                            placeholder="e.g., Freight Lines LLC"
                        >
                    </div>

                    <div class="tald-sol__field">
                        <label for="tald-usdot-freight" class="tald-sol__label">Cargo / Freight Type</label>
                        <select id="tald-usdot-freight" class="tald-sol__select" data-tald-usdot-freight>
                            <option value="general">General Non-Hazardous Freight (&gt;10,001 lbs GVWR)</option>
                            <option value="oil_bulk">Oil / Commercial Bulk Transport</option>
                            <option value="hazmat">Hazardous Materials (Hazmat Placard)</option>
                            <option value="passenger">Commercial Passenger Bus / Motorcoach (16+)</option>
                            <option value="cross_border">U.S.–Canada Cross-Border Commercial Freight</option>
                        </select>
                    </div>
                </div>

                <fieldset class="tald-usdot__factors">
                    <legend class="tald-sol__label">Observed Crash Factors <span class="tald-sol__optional">(select any that apply to prioritize evidence)</span></legend>
                    <div class="tald-usdot__checks">
                        <label class="tald-usdot__check">
                            <input type="checkbox" value="fatigue" data-tald-usdot-factor>
                            <span>Overnight / Fatigued Driving</span>
                        </label>
                        <label class="tald-usdot__check">
                            <input type="checkbox" value="mechanical" data-tald-usdot-factor>
                            <span>Brake, Tire, or Mechanical Failure</span>
                        </label>
                        <label class="tald-usdot__check">
                            <input type="checkbox" value="cargo" data-tald-usdot-factor>
                            <span>Shifting / Spilled / Overweight Cargo</span>
                        </label>
                        <label class="tald-usdot__check">
                            <input type="checkbox" value="broker" data-tald-usdot-factor>
                            <span>Third-Party Freight Broker / Shipper</span>
                        </label>
                        <label class="tald-usdot__check">
                            <input type="checkbox" value="impairment" data-tald-usdot-factor>
                            <span>Suspected Impairment / Citation</span>
                        </label>
                        <label class="tald-usdot__check">
                            <input type="checkbox" value="chameleon" data-tald-usdot-factor>
                            <span>Suspicious Authority / "Chameleon" Carrier</span>
                        </label>
                    </div>
                </fieldset>

                <div class="tald-sol__result" data-tald-usdot-result aria-live="polite">
                    <div class="tald-sol__result-head">
                        <div>
                            <h3 class="tald-sol__result-name" data-tald-usdot-summary-title>
                                Official FMCSA Verification Launchpad
                            </h3>
                            <p class="tald-sol__statute" data-tald-usdot-summary-sub>
                                Enter a USDOT number above to generate a direct carrier profile link, or open the official federal search portals below.
                            </p>
                        </div>
                        <span class="tald-sol__badge tald-sol__badge--standard" data-tald-usdot-badge>
                            49 CFR Part 387 · $750K Minimum
                        </span>
                    </div>

                    <div class="tald-usdot__portals">
                        <a
                            href="https://ai.fmcsa.dot.gov/SMS/Search/Index.aspx"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="tald-usdot__portal-card"
                            data-tald-usdot-sms-link
                        >
                            <span class="tald-usdot__portal-kicker">1. Safety Scores &amp; Violations</span>
                            <strong data-tald-usdot-sms-label>Open FMCSA SMS Safety Profile →</strong>
                            <span>Inspect BASICs percentiles, roadside inspection violations, and out-of-service rates.</span>
                        </a>

                        <a
                            href="https://safer.fmcsa.dot.gov/CompanySnapshot.aspx"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="tald-usdot__portal-card"
                            data-tald-usdot-safer-link
                        >
                            <span class="tald-usdot__portal-kicker">2. Carrier Identity &amp; Crash Totals</span>
                            <strong>Open FMCSA SAFER Snapshot →</strong>
                            <span>Verify legal name, DBA, fleet size, operating status, and 24-month crash counts.</span>
                        </a>

                        <a
                            href="https://li-public.fmcsa.dot.gov/LIVIEW/pkg_carrquery.prc_carrlist"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="tald-usdot__portal-card"
                            data-tald-usdot-li-link
                        >
                            <span class="tald-usdot__portal-kicker">3. Insurance &amp; Authority</span>
                            <strong>Open FMCSA Licensing &amp; Insurance →</strong>
                            <span>Confirm active MC authority, primary insurer name, policy limits, and MCS-90 status.</span>
                        </a>
                    </div>

                    <div class="tald-sol__metrics" style="margin-top:14px;">
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Federal Insurance Floor</span>
                            <strong class="tald-sol__metric-val" data-tald-usdot-floor>$750,000</strong>
                        </div>
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Governing Rule</span>
                            <strong class="tald-sol__metric-val" data-tald-usdot-rule>49 CFR § 387.9</strong>
                        </div>
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">ELD Log Retention</span>
                            <strong class="tald-sol__metric-val">6 Months Max</strong>
                        </div>
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Post-Crash Testing</span>
                            <strong class="tald-sol__metric-val">8h Alc · 32h Drug</strong>
                        </div>
                    </div>

                    <div class="tald-usdot__checklist-box">
                        <strong class="tald-usdot__checklist-title">Prioritized Preservation &amp; Investigation Checklist</strong>
                        <ul class="tald-usdot__checklist" data-tald-usdot-checklist>
                            <li>Send a formal <strong>72-hour spoliation letter</strong> to preserve the tractor-trailer, ECM black-box data, and Samsara/Lytx/Motive dashcam video.</li>
                            <li>Verify the carrier’s active USDOT status, out-of-service rate, and 24-month inspection history on FMCSA SAFER &amp; SMS.</li>
                            <li>Request primary, umbrella, and excess insurance policies plus federal <strong>MCS-90</strong> endorsement disclosures.</li>
                            <li>Demand 6 months of raw ELD telemetry CSV files, dispatch messages, fuel cards, and toll receipts before automatic purge.</li>
                        </ul>
                    </div>

                    <div class="tald-sol__actions">
                        <button
                            type="button"
                            class="tald-btn tald-btn--primary"
                            data-tald-open-intake
                            data-tald-usdot-intake-btn
                        >
                            Have Counsel Audit This Carrier — Free Case Review
                        </button>
                        <button
                            type="button"
                            class="tald-btn tald-btn--secondary"
                            data-tald-usdot-copy
                        >
                            Copy Carrier &amp; Checklist Notes
                        </button>
                    </div>
                </div>
            </div>

            <div class="tald-sol__table-section">
                <div class="tald-sol__table-head">
                    <div>
                        <h3 class="tald-sol__table-title">All 7 FMCSA SMS BASICs Safety Categories Explained</h3>
                        <p class="tald-sol__table-sub">
                            Federal safety scores flag high-risk motor carriers before and after crashes. Here is how each BASIC category translates into civil trucking liability.
                        </p>
                    </div>
                </div>

                <div class="tald-sol__table-wrap">
                    <table class="tald-sol__table">
                        <thead>
                            <tr>
                                <th scope="col">FMCSA BASIC Category</th>
                                <th scope="col">Intervention Threshold</th>
                                <th scope="col">Common Red-Flag Violations</th>
                                <th scope="col">How Trial Counsel Use It</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($basics as $b) : ?>
                                <tr>
                                    <td>
                                        <strong><?php echo esc_html($b['name']); ?></strong>
                                        <div class="tald-sol__row-statute"><?php echo esc_html($b['cfr']); ?></div>
                                    </td>
                                    <td>
                                        <span class="tald-sol__pill"><?php echo esc_html($b['threshold']); ?></span>
                                    </td>
                                    <td class="tald-sol__cell-note"><?php echo esc_html($b['indicators']); ?></td>
                                    <td class="tald-sol__cell-note"><?php echo esc_html($b['trialUse']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
