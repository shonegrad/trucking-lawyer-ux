<?php

declare(strict_types=1);

namespace Tald\Directory\Render;

use Tald\Directory\Data\Statutes;

/**
 * Renders the interactive 50-State + D.C. + 10-Canadian-Province Statute of Limitations
 * selector, optional crash-date deadline & FMCSA 6-month ELD preservation calculator,
 * and full SEO-crawlable SSR reference table.
 */
final class DeadlineCalculatorRenderer
{
    /**
     * @param array<string, mixed> $atts
     */
    public static function render(array $atts = []): string
    {
        $items = Statutes::all();
        $usItems = array_values(array_filter($items, static fn(array $r): bool => $r['country'] === 'US'));
        $caItems = array_values(array_filter($items, static fn(array $r): bool => $r['country'] === 'CA'));

        $defaultCode = strtoupper(trim((string) ($atts['default_code'] ?? 'TN')));
        $initial = $items[0];
        foreach ($items as $it) {
            if ($it['code'] === $defaultCode) {
                $initial = $it;
                break;
            }
        }

        $jsonPayload = wp_json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        ob_start();
        ?>
        <section class="tald-sol" data-tald-sol aria-labelledby="tald-sol-heading">
            <div class="tald-sol__card">
                <div class="tald-sol__header">
                    <div>
                        <span class="tald-tag tald-tag--teal">Interactive 2026–2027 Tool · 61 Jurisdictions</span>
                        <h2 id="tald-sol-heading" class="tald-sol__title">Truck Accident Filing Deadline &amp; Evidence Calculator</h2>
                        <p class="tald-sol__lead">
                            Select any U.S. state or Canadian province—and optionally enter your crash date—to check standard personal injury, wrongful death, government notice, and federal FMCSA 6-month ELD preservation windows.
                        </p>
                    </div>
                </div>

                <div class="tald-sol__controls">
                    <div class="tald-sol__field">
                        <label for="tald-sol-select" class="tald-sol__label">Crash Jurisdiction (State or Province)</label>
                        <select id="tald-sol-select" class="tald-sol__select" data-tald-sol-select>
                            <optgroup label="United States (50 States + D.C.)">
                                <?php foreach ($usItems as $row) : ?>
                                    <option
                                        value="<?php echo esc_attr($row['id']); ?>"
                                        <?php selected($row['id'], $initial['id']); ?>
                                    >
                                        <?php echo esc_html($row['name'] . ' (' . $row['code'] . ') — ' . $row['piLabel']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Canada (10 Provinces)">
                                <?php foreach ($caItems as $row) : ?>
                                    <option
                                        value="<?php echo esc_attr($row['id']); ?>"
                                        <?php selected($row['id'], $initial['id']); ?>
                                    >
                                        <?php echo esc_html($row['name'] . ' (' . $row['code'] . ') — ' . $row['piLabel']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>

                    <div class="tald-sol__field">
                        <label for="tald-sol-date" class="tald-sol__label">
                            Crash Date <span class="tald-sol__optional">(optional — calculates exact cutoffs)</span>
                        </label>
                        <div class="tald-sol__date-row">
                            <input
                                type="date"
                                id="tald-sol-date"
                                class="tald-sol__input"
                                data-tald-sol-date
                                max="<?php echo esc_attr(gmdate('Y-m-d')); ?>"
                            >
                            <button type="button" class="tald-btn tald-btn--ghost tald-btn--sm" data-tald-sol-date-clear hidden>
                                Clear
                            </button>
                        </div>
                    </div>
                </div>

                <div class="tald-sol__result" data-tald-sol-result aria-live="polite">
                    <div class="tald-sol__result-head">
                        <div>
                            <h3 class="tald-sol__result-name" data-tald-sol-name>
                                <?php echo esc_html($initial['name']); ?>
                                <span class="tald-sol__code" data-tald-sol-code><?php echo esc_html($initial['code'] . ' · ' . $initial['country']); ?></span>
                            </h3>
                            <p class="tald-sol__statute" data-tald-sol-statute><?php echo esc_html($initial['statute']); ?></p>
                        </div>
                        <span class="tald-sol__badge tald-sol__badge--<?php echo esc_attr($initial['urgency']); ?>" data-tald-sol-badge>
                            <?php echo $initial['urgency'] === 'critical' ? '1-Year Urgent Window' : ($initial['urgency'] === 'strict' ? 'Strict Notice / Fault Rule' : 'Standard Filing Window'); ?>
                        </span>
                    </div>

                    <div class="tald-sol__metrics">
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Personal Injury</span>
                            <strong class="tald-sol__metric-val" data-tald-sol-pi><?php echo esc_html($initial['piLabel']); ?></strong>
                        </div>
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Wrongful Death</span>
                            <strong class="tald-sol__metric-val" data-tald-sol-wd><?php echo esc_html($initial['wdLabel']); ?></strong>
                        </div>
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Fault Rule</span>
                            <strong class="tald-sol__metric-val" data-tald-sol-fault><?php echo esc_html($initial['faultRule']); ?></strong>
                        </div>
                        <div class="tald-sol__metric">
                            <span class="tald-sol__metric-label">Gov. / Municipal Notice</span>
                            <strong class="tald-sol__metric-val" data-tald-sol-gov><?php echo esc_html($initial['govNotice']); ?></strong>
                        </div>
                    </div>

                    <div class="tald-sol__calc" data-tald-sol-calc hidden>
                        <div class="tald-sol__calc-grid">
                            <div class="tald-sol__calc-item tald-sol__calc-item--eld">
                                <span class="tald-sol__calc-label">FMCSA 6-Month ELD Log Retention Cutoff</span>
                                <strong class="tald-sol__calc-date" data-tald-sol-eld-date>—</strong>
                                <span class="tald-sol__calc-sub" data-tald-sol-eld-sub>Carriers may legally purge ELD logs after 6 months without a spoliation hold.</span>
                            </div>
                            <div class="tald-sol__calc-item">
                                <span class="tald-sol__calc-label">Estimated Personal Injury Deadline</span>
                                <strong class="tald-sol__calc-date" data-tald-sol-pi-date>—</strong>
                                <span class="tald-sol__calc-sub" data-tald-sol-pi-sub></span>
                            </div>
                            <div class="tald-sol__calc-item">
                                <span class="tald-sol__calc-label">Estimated Wrongful Death Deadline</span>
                                <strong class="tald-sol__calc-date" data-tald-sol-wd-date>—</strong>
                                <span class="tald-sol__calc-sub" data-tald-sol-wd-sub></span>
                            </div>
                        </div>
                    </div>

                    <p class="tald-sol__note" data-tald-sol-note><?php echo esc_html($initial['note']); ?></p>

                    <div class="tald-sol__actions">
                        <button
                            type="button"
                            class="tald-btn tald-btn--primary"
                            data-tald-open-intake
                            data-tald-jurisdiction="<?php echo esc_attr($initial['name']); ?>"
                            data-tald-sol-intake-btn
                        >
                            Confirm <?php echo esc_html($initial['name']); ?> Deadline — Free Case Review
                        </button>
                        <div class="tald-sol__dir-links" data-tald-sol-links>
                            <?php if (!empty($initial['hub'])) : ?>
                                <a href="<?php echo esc_url($initial['hub']['url']); ?>" class="tald-btn tald-btn--secondary tald-btn--sm">
                                    <?php echo esc_html($initial['hub']['label']); ?> →
                                </a>
                            <?php endif; ?>
                            <?php foreach ($initial['cities'] as $c) : ?>
                                <a href="<?php echo esc_url($c['url']); ?>" class="tald-sol__city-chip">
                                    <?php echo esc_html($c['label']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tald-sol__table-section">
                <div class="tald-sol__table-toolbar">
                    <div class="tald-sol__tabs" role="group" aria-label="Filter jurisdictions">
                        <button type="button" class="tald-sol__tab is-active" data-tald-sol-filter="ALL">All (<?php echo count($items); ?>)</button>
                        <button type="button" class="tald-sol__tab" data-tald-sol-filter="US">United States (<?php echo count($usItems); ?>)</button>
                        <button type="button" class="tald-sol__tab" data-tald-sol-filter="CA">Canada (<?php echo count($caItems); ?>)</button>
                        <button type="button" class="tald-sol__tab" data-tald-sol-filter="STRICT">1-Year &amp; Strict Rules</button>
                        <button type="button" class="tald-sol__tab" data-tald-sol-filter="LIVE">Live TALD Counsel</button>
                    </div>
                    <div class="tald-sol__search-wrap">
                        <label for="tald-sol-search" class="tald-visually-hidden">Filter table by state, province, or statute</label>
                        <input
                            type="search"
                            id="tald-sol-search"
                            class="tald-sol__search"
                            placeholder="Filter state, province, code, or statute…"
                            data-tald-sol-search
                        >
                    </div>
                </div>

                <p class="tald-sol__count" data-tald-sol-count>
                    Showing <?php echo count($items); ?> of <?php echo count($items); ?> jurisdictions — click any row to load it in the calculator above.
                </p>

                <div class="tald-sol__table-wrap">
                    <table class="tald-sol__table">
                        <thead>
                            <tr>
                                <th scope="col">Jurisdiction</th>
                                <th scope="col">Personal Injury</th>
                                <th scope="col">Wrongful Death</th>
                                <th scope="col">Gov. Notice / Fault Nuance</th>
                                <th scope="col">Verified TALD Counsel</th>
                            </tr>
                        </thead>
                        <tbody data-tald-sol-tbody>
                            <?php foreach ($items as $row) : ?>
                                <tr
                                    class="tald-sol__row<?php echo $row['id'] === $initial['id'] ? ' is-selected' : ''; ?>"
                                    data-tald-sol-row="<?php echo esc_attr($row['id']); ?>"
                                    data-country="<?php echo esc_attr($row['country']); ?>"
                                    data-urgency="<?php echo esc_attr($row['urgency']); ?>"
                                    data-live="<?php echo $row['hasDirectory'] ? '1' : '0'; ?>"
                                    data-search="<?php echo esc_attr(strtolower($row['name'] . ' ' . $row['code'] . ' ' . $row['statute'] . ' ' . $row['faultRule'] . ' ' . $row['govNotice'])); ?>"
                                >
                                    <td>
                                        <button type="button" class="tald-sol__row-btn" data-tald-sol-pick="<?php echo esc_attr($row['id']); ?>">
                                            <strong><?php echo esc_html($row['name']); ?></strong>
                                            <span class="tald-sol__row-code"><?php echo esc_html($row['code']); ?></span>
                                        </button>
                                        <div class="tald-sol__row-statute"><?php echo esc_html($row['statute']); ?></div>
                                    </td>
                                    <td>
                                        <span class="tald-sol__pill<?php echo $row['urgency'] === 'critical' ? ' tald-sol__pill--critical' : ''; ?>">
                                            <?php echo esc_html($row['piLabel']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo esc_html($row['wdLabel']); ?></td>
                                    <td>
                                        <div class="tald-sol__cell-note"><?php echo esc_html($row['govNotice']); ?></div>
                                        <div class="tald-sol__cell-fault"><?php echo esc_html($row['faultRule']); ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['hub']) || !empty($row['cities'])) : ?>
                                            <div class="tald-sol__cell-links">
                                                <?php if (!empty($row['hub'])) : ?>
                                                    <a href="<?php echo esc_url($row['hub']['url']); ?>"><strong><?php echo esc_html($row['hub']['label']); ?></strong></a>
                                                <?php endif; ?>
                                                <?php foreach ($row['cities'] as $c) : ?>
                                                    <a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['label']); ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else : ?>
                                            <button
                                                type="button"
                                                class="tald-sol__inline-cta"
                                                data-tald-open-intake
                                                data-tald-jurisdiction="<?php echo esc_attr($row['name']); ?>"
                                            >
                                                Request <?php echo esc_html($row['code']); ?> review →
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <script type="application/json" id="tald-sol-data"><?php echo $jsonPayload ?: '[]'; ?></script>
        </section>
        <?php
        return (string) ob_get_clean();
    }
}
