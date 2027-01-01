<?php

declare(strict_types=1);

namespace Tald\Directory\Render;

use Tald\Directory\Core\Settings;
use Tald\Directory\Data\Locations;
use Tald\Directory\PostTypes\AttorneyPostType;
use Tald\Directory\Rest\IntakeController;

final class DirectoryRenderer
{
    public static function renderHomepage(array $atts = []): string
    {
        $attorneys    = AttorneyPostType::queryAttorneys();
        $locations    = Locations::all();
        $quickChips   = array_values(array_filter($locations, static fn(array $l): bool => !empty($l['quickChip'])));
        $isAfterHours = IntakeController::isAfterHoursNow();
        $heroImg      = TALD_DIR_URL . 'assets/images/hero-truck.webp';

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="home">
            <!-- Section 1: Calm First View -->
            <section class="tald-hero" aria-labelledby="tald-hero-heading">
                <div class="tald-container tald-hero__grid">
                    <div>
                        <div class="tald-hero__eyebrow">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                            Verified Commercial Trucking Trial Counsel · US &amp; Canada Freight Corridors
                        </div>
                        <h1 id="tald-hero-heading" class="tald-hero__title">
                            Find a verified truck accident lawyer for your case.
                        </h1>
                        <p class="tald-hero__subtitle">
                            Direct, confidential routing to experienced 18-wheeler and commercial trucking attorneys who know federal FMCSA safety rules, state filing deadlines, and rapid black-box evidence preservation.
                        </p>

                        <?php echo self::renderSearchBox($quickChips); ?>

                        <ul class="tald-proof-chips" aria-label="Service guarantees">
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                Verified trial attorneys &amp; Google reviews
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <?php echo esc_html($isAfterHours ? '24/7 intake · Priority morning follow-up' : 'Confidential review · Direct local routing'); ?>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                                No fee unless compensation is recovered
                            </li>
                        </ul>

                        <div class="tald-hero__cta-row">
                            <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake>
                                Request a free case review
                            </button>
                            <a href="#directory" class="tald-btn tald-btn--secondary">
                                Browse verified lawyers
                            </a>
                        </div>
                    </div>

                    <div class="tald-hero__media">
                        <figure class="tald-hero__figure">
                            <div class="tald-hero__image-wrap">
                                <img
                                    src="<?php echo esc_url($heroImg); ?>"
                                    alt="Commercial semi-truck traveling along an interstate highway at sunrise"
                                    class="skip-lazy no-lazy"
                                    data-no-lazy="1"
                                    width="1024"
                                    height="1365"
                                    fetchpriority="high"
                                    decoding="async"
                                >
                            </div>
                            <figcaption class="tald-hero__caption">
                                <span><strong>Active coverage:</strong> <?php echo count($attorneys); ?> verified plaintiff firms across <?php echo count(Locations::liveCityDirectories()); ?> US &amp; Canadian freight corridors</span>
                                <span class="tald-tag tald-tag--teal">US &amp; CA</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </section>

            <!-- Section 2: Verified Attorney Directory -->
            <section id="directory" class="tald-section" aria-labelledby="tald-directory-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-directory-heading" class="tald-section-title" data-tald-directory-heading>
                                Verified truck accident lawyers across active corridors
                            </h2>
                            <p class="tald-section-lead">
                                Every listing surfaces bar admissions, trial credentials, focus areas, and direct case review routing upfront—no call-center walls or buried bios.
                            </p>
                        </div>
                        <span class="tald-count-label" data-tald-count>
                            Showing <?php echo count($attorneys); ?> verified firms
                        </span>
                    </div>

                    <div class="tald-active-banner" data-tald-location-banner hidden role="status">
                        <div data-tald-location-banner-text></div>
                        <div class="tald-active-banner__actions">
                            <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-open-intake>
                                Request Review for This Corridor
                            </button>
                            <button type="button" class="tald-btn tald-btn--secondary tald-btn--sm" data-tald-clear-location>
                                Show all listings
                            </button>
                        </div>
                    </div>

                    <?php echo self::renderFilterBar($attorneys, true); ?>
                    <?php echo self::renderAttorneyGrid($attorneys); ?>
                </div>
            </section>

            <?php echo self::renderEvidenceSection(); ?>
            <?php echo self::renderFaqSection(); ?>
            <?php echo self::renderGuidesStrip(); ?>
            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    public static function renderCityDirectory(array $atts = []): string
    {
        $citySlug   = sanitize_title((string) ($atts['city'] ?? 'nashville'));
        $cityLabel  = sanitize_text_field((string) ($atts['city_label'] ?? 'Nashville, TN'));
        $corridor   = sanitize_text_field((string) ($atts['corridor'] ?? 'I-40, I-65 & I-24 Freight Triangle'));
        $deadline   = sanitize_text_field((string) ($atts['deadline_note'] ?? 'Tennessee enforces a strict 1-year statute of limitations for personal injury claims—preserving ELD logs and black-box data early is critical.'));
        $title      = sanitize_text_field((string) ($atts['title'] ?? "Best Truck Accident Lawyers in {$cityLabel}"));
        $lang       = strtolower(sanitize_text_field((string) ($atts['lang'] ?? 'en'))) === 'es' ? 'es' : 'en';
        $altUrl     = esc_url_raw((string) ($atts['alt_url'] ?? ''));

        $attorneys = AttorneyPostType::queryAttorneys($citySlug);
        if (empty($attorneys)) {
            $attorneys = AttorneyPostType::queryAttorneys();
        }

        // On Spanish pages, surface Spanish-speaking counsel first while keeping all verified local trial firms accessible.
        if ($lang === 'es' && !empty($attorneys)) {
            usort($attorneys, static function (array $a, array $b): int {
                $aEs = in_array('spanish', array_map('strtolower', $a['languages']), true) ? 0 : 1;
                $bEs = in_array('spanish', array_map('strtolower', $b['languages']), true) ? 0 : 1;
                return $aEs <=> $bEs;
            });
        }

        // Auto-detect Spanish pilot cross-link on Miami English page when published.
        if ($lang === 'en' && $altUrl === '' && $citySlug === 'miami') {
            $esPage = get_page_by_path('abogados-accidentes-camiones-miami', OBJECT, 'page');
            if ($esPage instanceof \WP_Post && $esPage->post_status === 'publish') {
                $altUrl = (string) get_permalink($esPage);
            }
        }

        $isCanada     = !empty($attorneys[0]['country']) && strtoupper((string) $attorneys[0]['country']) === 'CA';
        $isAfterHours = IntakeController::isAfterHoursNow();
        $truckNoun    = $isCanada ? 'commercial transport truck and semi-truck' : '18-wheeler and commercial truck';

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="city" data-tald-lang="<?php echo esc_attr($lang); ?>" data-tald-default-location="<?php echo esc_attr($cityLabel); ?>">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-city-heading">
                <div class="tald-container">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo $lang === 'es' ? 'Inicio del Directorio' : 'Directory Home'; ?></a>
                        <span aria-hidden="true">/</span>
                        <span><?php echo esc_html($cityLabel); ?></span>
                    </nav>

                    <div class="tald-city-hero__inner">
                        <div>
                            <div class="tald-hero__eyebrow">
                                <?php echo esc_html($corridor); ?>
                            </div>
                            <h1 id="tald-city-heading" class="tald-hero__title">
                                <?php echo esc_html($title); ?>
                            </h1>
                            <p class="tald-hero__subtitle">
                                <?php if ($lang === 'es') : ?>
                                    Compare <?php echo count($attorneys); ?> abogados litigantes verificados exclusivamente para víctimas de accidentes con camiones comerciales en <?php echo esc_html($cityLabel); ?>. Seleccione un bufete o solicite una revisión gratuita y confidencial en 3 pasos.
                                <?php else : ?>
                                    Compare <?php echo count($attorneys); ?> vetted, plaintiff-only <?php echo esc_html($truckNoun); ?> trial lawyers serving <?php echo esc_html($cityLabel); ?>. Select a specific attorney or request a confidential 3-field case review below.
                                <?php endif; ?>
                            </p>
                            <div class="tald-deadline-callout">
                                <strong><?php echo $lang === 'es' ? 'Aviso de plazo legal:' : 'Filing deadline notice:'; ?></strong> <?php echo esc_html($deadline); ?>
                            </div>
                            <div class="tald-hero__cta-row">
                                <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake data-tald-jurisdiction="<?php echo esc_attr($cityLabel); ?>">
                                    <?php echo $lang === 'es'
                                        ? 'Solicitar Revisión Gratuita en ' . esc_html($cityLabel)
                                        : 'Request Free ' . esc_html($cityLabel) . ' Case Review'; ?>
                                </button>
                                <?php if ($altUrl !== '') : ?>
                                    <a href="<?php echo esc_url($altUrl); ?>" class="tald-btn tald-btn--secondary" hreflang="<?php echo $lang === 'es' ? 'en-US' : 'es-US'; ?>">
                                        <?php echo $lang === 'es' ? 'View in English →' : 'Ver en Español (Miami) →'; ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php echo esc_url(home_url((string) Settings::get('reviews_url', '/truck-accident-lawyers-reviews/'))); ?>" class="tald-btn tald-btn--secondary">
                                        Leave a Lawyer Review
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="directory" class="tald-section" aria-labelledby="tald-city-list-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-city-list-heading" class="tald-section-title">
                                <?php echo $lang === 'es'
                                    ? 'Abogados verificados de accidentes de camiones en ' . esc_html($cityLabel)
                                    : 'Verified ' . esc_html($cityLabel) . ($isCanada ? ' transport truck counsel' : ' trucking counsel'); ?>
                            </h2>
                            <p class="tald-section-lead">
                                <?php if ($lang === 'es') : ?>
                                    Todos los bufetes listados representan únicamente a personas lesionadas y familias (cero firmas de defensa de aseguradoras) bajo honorarios de contingencia.
                                <?php else : ?>
                                    <?php echo esc_html($isAfterHours ? '24/7 online case reviews are open—requests submitted overnight receive priority morning follow-up.' : 'Click Request Case Review on any card to carry your chosen firm straight into the 3-field intake modal.'); ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <span class="tald-count-label" data-tald-count>
                            <?php echo $lang === 'es'
                                ? 'Mostrando ' . count($attorneys) . ' bufetes verificados'
                                : 'Showing ' . count($attorneys) . ' verified firms'; ?>
                        </span>
                    </div>

                    <?php echo self::renderFilterBar($attorneys); ?>
                    <?php echo self::renderAttorneyGrid($attorneys); ?>
                </div>
            </section>

            <?php echo self::renderComparisonTable($attorneys, $cityLabel, $lang); ?>
            <?php echo self::renderNearbyCommunities($citySlug, $cityLabel, $corridor, $lang); ?>
            <?php echo self::renderEvidenceSection(); ?>
            <?php echo self::renderFaqSection($lang === 'es' ? Locations::spanishFaqs() : null, $lang); ?>
            <?php echo self::renderGuidesStrip($isCanada ? 'canada' : 'us'); ?>
            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * Scannable GEO / AI-Search comparison table + TALD vetting methodology box.
     */
    private static function renderComparisonTable(array $attorneys, string $scopeLabel, string $lang = 'en'): string
    {
        if (empty($attorneys)) {
            return '';
        }
        $rows = array_slice($attorneys, 0, 15);
        ob_start();
        ?>
        <section class="tald-section tald-section--surface" aria-labelledby="tald-compare-heading">
            <div class="tald-container">
                <div class="tald-section-head">
                    <div>
                        <h2 id="tald-compare-heading" class="tald-section-title">
                            <?php echo $lang === 'es'
                                ? 'Comparativa rápida de abogados en ' . esc_html($scopeLabel)
                                : 'At-a-glance comparison: ' . esc_html($scopeLabel) . ' truck accident lawyers'; ?>
                        </h2>
                        <p class="tald-section-lead">
                            <?php echo $lang === 'es'
                                ? 'Compare credenciales verificadas, enfoque en litigio de camiones, idiomas y honorarios de contingencia lado a lado.'
                                : 'Compare verified trial credentials, commercial truck focus areas, languages, and contingency fee structure side by side.'; ?>
                        </p>
                    </div>
                </div>

                <div class="tald-compare-wrap" role="region" aria-label="Verified counsel comparison table" tabindex="0">
                    <table class="tald-compare-table">
                        <thead>
                            <tr>
                                <th scope="col"><?php echo $lang === 'es' ? 'Abogado y Bufete' : 'Lead Counsel &amp; Firm'; ?></th>
                                <th scope="col"><?php echo $lang === 'es' ? 'Credenciales / Certificación' : 'Credentials &amp; Honors'; ?></th>
                                <th scope="col"><?php echo $lang === 'es' ? 'Enfoque en Camiones' : 'Truck Litigation Focus'; ?></th>
                                <th scope="col"><?php echo $lang === 'es' ? 'Experiencia e Idiomas' : 'Experience &amp; Languages'; ?></th>
                                <th scope="col"><?php echo $lang === 'es' ? 'Honorarios' : 'Fee Model'; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $a) :
                                $credText = $a['credentials'] !== '' ? $a['credentials'] : (!empty($a['memberships']) ? $a['memberships'][0] : 'Licensed Plaintiff Trial Counsel');
                                $specText = !empty($a['specialties']) ? implode(', ', array_slice($a['specialties'], 0, 3)) : 'Commercial Truck & Highway Crashes';
                                $expParts = [];
                                if ($a['yearsExperience'] > 0) {
                                    $expParts[] = $a['yearsExperience'] . '+ ' . ($lang === 'es' ? 'años' : 'yrs');
                                }
                                if (!empty($a['languages'])) {
                                    $expParts[] = implode(', ', $a['languages']);
                                }
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo esc_html($a['name']); ?></strong><br>
                                        <span class="tald-compare-sub"><?php echo esc_html($a['firm']); ?></span>
                                    </td>
                                    <td><?php echo esc_html($credText); ?></td>
                                    <td><?php echo esc_html($specText); ?></td>
                                    <td><?php echo esc_html(implode(' · ', $expParts) ?: 'English'); ?></td>
                                    <td><?php echo $lang === 'es' ? 'Contingencia (sin pago inicial)' : 'Contingency (no upfront fee)'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="tald-vetting-box">
                    <h3><?php echo $lang === 'es' ? 'Cómo TALD verifica a cada bufete (Metodología)' : 'How TALD vets plaintiff trucking counsel'; ?></h3>
                    <ul>
                        <?php if ($lang === 'es') : ?>
                            <li><strong>100% representación de víctimas:</strong> Excluimos firmas que defienden a empresas de transporte o aseguradoras comerciales.</li>
                            <li><strong>Licencia activa verificada:</strong> Cada abogado es verificado en el colegio de abogados estatal y por su trayectoria real en litigios de camiones.</li>
                            <li><strong>Sin calificaciones inventadas ni ventas ocultas:</strong> No fabricamos estrellas ni vendemos reseñas; las ubicaciones patrocinadas se etiquetan claramente.</li>
                        <?php else : ?>
                            <li><strong>100% plaintiff-only trial focus:</strong> Trucking defense and insurance defense firms are strictly excluded from every corridor directory.</li>
                            <li><strong>Active bar &amp; credential verification:</strong> Every attorney is verified against state or provincial bar directories, NBTA/state board certifications, and active litigation records.</li>
                            <li><strong>Zero fabricated ratings or pay-to-rank deception:</strong> We never invent star scores; any flat-rate sponsored corridor placement is explicitly labeled as Featured.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * Nearby suburbs, satellite towns, and linked sibling directories for long-tail corridor SEO.
     */
    private static function renderNearbyCommunities(string $citySlug, string $cityLabel, string $corridor, string $lang = 'en'): string
    {
        $communities = Locations::nearbyCommunities($citySlug);
        if (empty($communities)) {
            return '';
        }

        // Cross-link any community that has its own live city page (e.g. Murfreesboro from Nashville).
        $liveByCity = [];
        foreach (Locations::liveCityDirectories() as $loc) {
            $liveByCity[strtolower((string) $loc['city'])] = (string) $loc['url'];
        }

        ob_start();
        ?>
        <section class="tald-section tald-section--tight-top" aria-labelledby="tald-communities-heading">
            <div class="tald-container">
                <div class="tald-communities-box">
                    <h2 id="tald-communities-heading" class="tald-communities-box__title">
                        <?php echo $lang === 'es'
                            ? 'Corredores y comunidades cercanas atendidas desde ' . esc_html($cityLabel)
                            : 'Surrounding corridors &amp; communities served near ' . esc_html($cityLabel); ?>
                    </h2>
                    <p class="tald-communities-box__lead">
                        <?php echo $lang === 'es'
                            ? 'Los abogados litigantes verificados en esta lista atienden choques de camiones comerciales en ' . esc_html($corridor) . ' y en las siguientes áreas cercanas:'
                            : 'Verified plaintiff trucking counsel listed on this page handle semi-truck, delivery van, and commercial transport crashes across ' . esc_html($corridor) . ' and surrounding communities:'; ?>
                    </p>
                    <ul class="tald-community-list">
                        <?php foreach ($communities as $comm) :
                            $cKey = strtolower($comm);
                            $cUrl = $liveByCity[$cKey] ?? '';
                            ?>
                            <li>
                                <?php if ($cUrl !== '' && sanitize_title($comm) !== $citySlug) : ?>
                                    <a class="tald-community-pill tald-community-pill--link" href="<?php echo esc_url($cUrl); ?>">
                                        <?php echo esc_html($comm); ?> Directory →
                                    </a>
                                <?php else : ?>
                                    <span class="tald-community-pill"><?php echo esc_html($comm); ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * National commercial vehicle / crash-type specialty hub (Delivery/Amazon, Truck Defects, Tanker/Concrete, Rollover/Jackknife).
     */
    public static function renderSpecialtyHub(array $atts = []): string
    {
        $hubKey = sanitize_title((string) ($atts['hub'] ?? 'delivery-trucks'));
        $hubs   = Locations::specialtyHubs();
        $hub    = $hubs[$hubKey] ?? reset($hubs);
        $title  = sanitize_text_field((string) (($atts['title'] ?? '') !== '' ? $atts['title'] : $hub['title']));

        $allAttorneys = AttorneyPostType::queryAttorneys();
        $keywords     = (array) ($hub['keywords'] ?? []);

        // Score & prioritize attorneys whose specialties/highlights align with this crash type.
        usort($allAttorneys, static function (array $a, array $b) use ($keywords): int {
            $score = static function (array $att) use ($keywords): int {
                $hay = strtolower(implode(' ', array_merge($att['specialties'], $att['highlights'], [$att['credentials']])));
                $s   = 0;
                foreach ($keywords as $idx => $kw) {
                    if (str_contains($hay, strtolower($kw))) {
                        $s += max(1, 10 - $idx);
                    }
                }
                return $s;
            };
            return $score($b) <=> $score($a);
        });

        $displayAttorneys = array_slice($allAttorneys, 0, 24);

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="specialty" data-tald-default-location="United States &amp; Canada">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-specialty-heading">
                <div class="tald-container">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="<?php echo esc_url(home_url('/locations/')); ?>">Specialties &amp; Corridors</a>
                        <span aria-hidden="true">/</span>
                        <span><?php echo esc_html($title); ?></span>
                    </nav>

                    <div class="tald-hero__eyebrow"><?php echo esc_html((string) $hub['eyebrow']); ?></div>
                    <h1 id="tald-specialty-heading" class="tald-hero__title"><?php echo esc_html($title); ?></h1>
                    <p class="tald-hero__subtitle"><?php echo esc_html((string) $hub['subtitle']); ?></p>
                    <div class="tald-deadline-callout">
                        <strong>Evidence preservation alert:</strong> <?php echo esc_html((string) $hub['deadline_note']); ?>
                    </div>
                    <div class="tald-hero__cta-row">
                        <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake>
                            Request Free Case Review
                        </button>
                        <a href="#directory" class="tald-btn tald-btn--secondary">
                            Compare Verified Counsel
                        </a>
                    </div>
                </div>
            </section>

            <section class="tald-section tald-section--surface" aria-labelledby="tald-spec-liability-heading">
                <div class="tald-container">
                    <div class="tald-specialty-grid">
                        <div class="tald-guide-card">
                            <h2 id="tald-spec-liability-heading" style="margin-top:0;font-size:1.25rem;">Who can be held liable</h2>
                            <ul class="tald-evidence-bullets">
                                <?php foreach ((array) $hub['liable_parties'] as $li) : ?>
                                    <li><?php echo wp_kses($li, ['strong' => []]); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="tald-guide-card">
                            <h2 style="margin-top:0;font-size:1.25rem;">Critical evidence counsel preserves first</h2>
                            <ul class="tald-evidence-bullets">
                                <?php foreach ((array) $hub['evidence_bullets'] as $eb) : ?>
                                    <li><?php echo wp_kses($eb, ['strong' => []]); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <section id="directory" class="tald-section" aria-labelledby="tald-spec-list-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-spec-list-heading" class="tald-section-title" data-tald-directory-heading>
                                Vetted plaintiff trucking trial lawyers by corridor
                            </h2>
                            <p class="tald-section-lead">
                                Filter by city or crash specialty below, or browse all <?php echo count(Locations::liveCityDirectories()); ?> local freight corridors on our <a href="<?php echo esc_url(home_url('/locations/')); ?>">All Locations index</a>.
                            </p>
                        </div>
                        <span class="tald-count-label" data-tald-count>
                            Showing <?php echo count($displayAttorneys); ?> featured trial firms
                        </span>
                    </div>

                    <?php echo self::renderFilterBar($displayAttorneys, true); ?>
                    <?php echo self::renderAttorneyGrid($displayAttorneys); ?>
                </div>
            </section>

            <?php echo self::renderComparisonTable(array_slice($displayAttorneys, 0, 10), $title); ?>
            <?php echo self::renderFaqSection((array) $hub['faqs']); ?>
            <?php echo self::renderGuidesStrip(); ?>
            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    private static function renderSearchBox(array $quickChips): string
    {
        ob_start();
        ?>
        <div class="tald-search-shell" data-tald-search>
            <label for="tald-location-input" class="tald-search-label">
                Where did the truck accident happen?
            </label>

            <div class="tald-search-row">
                <div class="tald-search-input-wrap">
                    <svg class="tald-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        id="tald-location-input"
                        type="text"
                        class="tald-search-input"
                        placeholder="City, ZIP/postal code, or highway (e.g., Nashville, 37201, I-40)"
                        aria-expanded="false"
                        aria-controls="tald-location-listbox"
                        aria-autocomplete="list"
                        role="combobox"
                        autocomplete="off"
                    >
                    <button type="button" class="tald-search-clear" data-tald-search-clear aria-label="Clear location search" hidden>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                    <ul id="tald-location-listbox" role="listbox" class="tald-search-listbox" hidden></ul>
                </div>
            </div>

            <div class="tald-search-chips" role="group" aria-label="Quick freight corridor shortcuts">
                <button type="button" class="tald-chip-btn tald-chip-btn--geo" data-tald-geo-btn>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                    Use current location
                </button>
                <?php foreach ($quickChips as $chip) : ?>
                    <button
                        type="button"
                        class="tald-chip-btn"
                        aria-pressed="false"
                        data-tald-quick-loc="<?php echo esc_attr((string) $chip['id']); ?>"
                    >
                        <?php echo esc_html((string) $chip['label']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <p class="tald-geo-status" data-tald-geo-status role="status" hidden></p>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    public static function renderStateHub(array $atts = []): string
    {
        $stateSlug  = sanitize_title((string) ($atts['state'] ?? 'tennessee'));
        $stateCode  = strtoupper(sanitize_text_field((string) ($atts['state_code'] ?? 'TN')));
        $stateLabel = sanitize_text_field((string) ($atts['state_label'] ?? 'Tennessee'));
        $corridor   = sanitize_text_field((string) ($atts['corridor'] ?? 'I-40, I-65, I-24, I-75, I-55 & I-81 Freight Corridors'));
        $deadline   = sanitize_text_field((string) ($atts['deadline_note'] ?? 'Tennessee enforces a strict 1-year statute of limitations for personal injury claims (Tenn. Code Ann. § 28-3-104)—one of the shortest filing windows in the United States.'));
        $title      = sanitize_text_field((string) ($atts['title'] ?? "{$stateLabel} Truck Accident Lawyers Directory"));

        $attorneys = AttorneyPostType::queryAttorneys($stateSlug);
        $cityMap   = [];
        foreach ($attorneys as $a) {
            $cName = $a['city'];
            if (!$cName) {
                continue;
            }
            if (!isset($cityMap[$cName])) {
                $cityMap[$cName] = [
                    'city'     => $cName,
                    'region'   => $a['region'],
                    'corridor' => $a['corridor'],
                    'count'    => 0,
                    'url'      => '',
                ];
            }
            $cityMap[$cName]['count'] += 1;
        }

        foreach (Locations::all() as $loc) {
            $regionMatch = ($stateSlug === 'canada')
                ? ($loc['country'] === 'CA')
                : ($loc['region'] === $stateCode && $loc['country'] === 'US');
            if ($regionMatch && isset($cityMap[$loc['city']])) {
                $cityMap[$loc['city']]['corridor'] = $loc['corridor'];
                if (!empty($loc['hasLivePage']) && !empty($loc['url'])) {
                    $cityMap[$loc['city']]['url'] = $loc['url'];
                }
            }
        }
        $scopeWord = ($stateSlug === 'canada') ? 'cross-border' : 'statewide';

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="state" data-tald-default-location="<?php echo esc_attr($stateLabel); ?>">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-state-heading">
                <div class="tald-container">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <span><?php echo esc_html($stateLabel); ?></span>
                    </nav>

                    <div class="tald-hero__eyebrow"><?php echo esc_html($corridor); ?></div>
                    <h1 id="tald-state-heading" class="tald-hero__title"><?php echo esc_html($title); ?></h1>
                    <p class="tald-hero__subtitle">
                        Browse <?php echo count($attorneys); ?> verified commercial truck accident trial lawyers across <?php echo count($cityMap); ?> major <?php echo esc_html($stateLabel); ?> freight corridors—or request a confidential <?php echo esc_html($scopeWord); ?> case review.
                    </p>
                    <div class="tald-deadline-callout">
                        <strong>Filing deadline notice:</strong> <?php echo esc_html($deadline); ?>
                    </div>
                    <div class="tald-hero__cta-row">
                        <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake data-tald-jurisdiction="<?php echo esc_attr($stateLabel); ?>">
                            Request Free <?php echo esc_html($stateLabel); ?> Case Review
                        </button>
                        <a href="#directory" class="tald-btn tald-btn--secondary">
                            Browse All <?php echo count($attorneys); ?> Listings
                        </a>
                    </div>
                </div>
            </section>

            <?php if (!empty($cityMap)) : ?>
                <section class="tald-section tald-section--surface" aria-labelledby="tald-corridors-heading">
                    <div class="tald-container">
                        <div class="tald-section-head">
                            <div>
                                <h2 id="tald-corridors-heading" class="tald-section-title">
                                    <?php echo esc_html($stateLabel); ?> freight hubs &amp; city directories
                                </h2>
                                <p class="tald-section-lead">
                                    Jump straight to verified counsel along your crash corridor.
                                </p>
                            </div>
                        </div>
                        <div class="tald-guides-grid">
                            <?php foreach ($cityMap as $cm) : ?>
                                <div class="tald-guide-card">
                                    <h3><?php echo esc_html($cm['city'] . ', ' . $cm['region']); ?></h3>
                                    <p><?php echo esc_html($cm['corridor']); ?> · <strong><?php echo (int) $cm['count']; ?> verified firms</strong></p>
                                    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:auto;">
                                        <?php if ($cm['url'] !== '') : ?>
                                            <a href="<?php echo esc_url($cm['url']); ?>" class="tald-btn tald-btn--primary tald-btn--sm">
                                                Open <?php echo esc_html($cm['city']); ?> Directory
                                            </a>
                                        <?php else : ?>
                                            <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-filter-city-btn="<?php echo esc_attr(strtolower($cm['city'])); ?>">
                                                Filter <?php echo esc_html($cm['city']); ?> Counsel
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" class="tald-btn tald-btn--secondary tald-btn--sm" data-tald-open-intake data-tald-jurisdiction="<?php echo esc_attr($cm['city'] . ', ' . $cm['region']); ?>">
                                            Case Review
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <section id="directory" class="tald-section" aria-labelledby="tald-state-list-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-state-list-heading" class="tald-section-title" data-tald-directory-heading>
                                All verified <?php echo esc_html($stateLabel); ?> trucking counsel
                            </h2>
                            <p class="tald-section-lead">
                                Filter by city corridor or crash specialty, or click Request Case Review on any card.
                            </p>
                        </div>
                        <span class="tald-count-label" data-tald-count>
                            Showing <?php echo count($attorneys); ?> verified firms
                        </span>
                    </div>

                    <?php echo self::renderFilterBar($attorneys, true); ?>
                    <?php echo self::renderAttorneyGrid($attorneys); ?>
                </div>
            </section>

            <?php echo self::renderEvidenceSection(); ?>
            <?php echo self::renderFaqSection(); ?>
            <?php echo self::renderGuidesStrip($stateSlug === 'canada' ? 'canada' : 'us'); ?>
            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    private static function renderFilterBar(array $attorneys, bool $showCityFilter = false): string
    {
        $specialties = [];
        $cities      = [];
        $countries   = [];
        foreach ($attorneys as $a) {
            foreach ($a['specialties'] as $sp) {
                $specialties[$sp] = true;
            }
            if (!empty($a['city'])) {
                $key = strtolower($a['city']);
                $cities[$key] = trim($a['city'] . ($a['region'] ? ', ' . $a['region'] : ''));
            }
            if (!empty($a['country'])) {
                $countries[$a['country']] = true;
            }
        }
        $specialtyNames = array_keys($specialties);
        sort($specialtyNames);
        $hasMultiCountry = count($countries) > 1;

        ob_start();
        ?>
        <div class="tald-filter-bar" role="region" aria-label="Filter and sort attorneys">
            <?php if ($hasMultiCountry) : ?>
                <div class="tald-filter-group" role="group" aria-label="Filter by country">
                    <button type="button" class="tald-chip-btn" aria-pressed="true" data-tald-country-btn="ALL">All North America</button>
                    <button type="button" class="tald-chip-btn" aria-pressed="false" data-tald-country-btn="US">United States</button>
                    <button type="button" class="tald-chip-btn" aria-pressed="false" data-tald-country-btn="CA">Canada</button>
                </div>
            <?php endif; ?>

            <div class="tald-filter-group">
                <?php if ($showCityFilter && count($cities) > 1) : ?>
                    <label for="tald-city-select" class="tald-visually-hidden">Filter by city</label>
                    <select id="tald-city-select" class="tald-filter-select" data-tald-filter-city>
                        <option value="ALL">All cities (<?php echo count($attorneys); ?>)</option>
                        <?php foreach ($cities as $slug => $label) : ?>
                            <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>

                <label for="tald-specialty-select" class="tald-visually-hidden">Filter by crash specialty</label>
                <select id="tald-specialty-select" class="tald-filter-select" data-tald-filter-specialty>
                    <option value="ALL">All crash specialties</option>
                    <?php foreach ($specialtyNames as $sp) : ?>
                        <option value="<?php echo esc_attr($sp); ?>"><?php echo esc_html($sp); ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="tald-sort-select" class="tald-visually-hidden">Sort attorneys</label>
                <select id="tald-sort-select" class="tald-filter-select" data-tald-sort>
                    <option value="default">Sort: Directory order</option>
                    <option value="rating">Sort: Highest Google rating</option>
                    <option value="reviews">Sort: Most client reviews</option>
                    <option value="experience">Sort: Most experience</option>
                    <option value="cross-border">Sort: Cross-border licensed</option>
                </select>
            </div>
            <?php if (!$hasMultiCountry) : ?>
                <div class="tald-filter-group">
                    <button type="button" class="tald-btn tald-btn--ghost tald-btn--sm" data-tald-open-intake>
                        Need help choosing? Get matched →
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    private static function renderAttorneyGrid(array $attorneys): string
    {
        ob_start();
        if (empty($attorneys)) {
            echo '<div class="tald-empty-state"><p>Verified attorney listings are being updated for this corridor. Request a confidential case review and we will route your inquiry directly to licensed local counsel.</p><button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake>Request a Free Case Review</button></div>';
            return (string) ob_get_clean();
        }
        ?>
        <div class="tald-attorney-grid" data-tald-attorney-grid>
            <?php foreach ($attorneys as $a) :
                $fullLabel = trim($a['name'] . ($a['firm'] ? ' — ' . $a['firm'] : ''));
                $locLabel  = trim($a['city'] . ($a['region'] ? ', ' . $a['region'] : ''));
                $rating    = (string) $a['googleRating'];
                $reviews   = (int) $a['googleReviews'];
                $mapsUrl   = (string) $a['googleMapsUrl'];
                $specsAttr = esc_attr(implode('|', $a['specialties']));
                ?>
                <article
                    class="tald-attorney-card"
                    data-tald-card
                    data-attorney-id="<?php echo (int) $a['id']; ?>"
                    data-city="<?php echo esc_attr(strtolower($a['city'])); ?>"
                    data-region="<?php echo esc_attr(strtolower($a['region'])); ?>"
                    data-country="<?php echo esc_attr($a['country']); ?>"
                    data-cross-border="<?php echo !empty($a['crossBorder']) ? '1' : '0'; ?>"
                    data-specialties="<?php echo $specsAttr; ?>"
                    data-rating="<?php echo esc_attr($rating ?: '0'); ?>"
                    data-reviews="<?php echo (int) $reviews; ?>"
                    data-experience="<?php echo (int) $a['yearsExperience']; ?>"
                    aria-label="<?php echo esc_attr($fullLabel); ?>"
                >
                    <div class="tald-attorney-card__top">
                        <div class="tald-attorney-avatar" style="background-color: <?php echo esc_attr($a['accentHue']); ?>;" aria-hidden="true">
                            <?php echo esc_html($a['initials']); ?>
                        </div>
                        <div class="tald-attorney-meta">
                            <div class="tald-attorney-name-row">
                                <h3 class="tald-attorney-name"><?php echo esc_html($a['name']); ?></h3>
                                <?php if ($a['credentials'] !== '') : ?>
                                    <span class="tald-attorney-cred"><?php echo esc_html($a['credentials']); ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="tald-attorney-firm"><?php echo esc_html($a['firm']); ?></p>
                            <div class="tald-attorney-loc-row">
                                <span class="tald-attorney-loc-pin">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <?php echo esc_html($locLabel . ($a['country'] ? " ({$a['country']})" : '')); ?>
                                </span>
                                <?php if (!empty($a['crossBorder'])) : ?>
                                    <span class="tald-tag tald-tag--teal">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                                        Cross-border
                                    </span>
                                <?php endif; ?>
                                <?php if ($rating !== '') : ?>
                                    <?php if ($mapsUrl !== '') : ?>
                                        <a
                                            href="<?php echo esc_url($mapsUrl); ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="tald-tag tald-tag--green tald-rating-link"
                                            aria-label="<?php echo esc_attr("Google rating {$rating} from {$reviews} reviews for {$fullLabel}"); ?>"
                                        >
                                            ★ <?php echo esc_html($rating); ?><?php echo $reviews > 0 ? esc_html(" ({$reviews} reviews)") : ''; ?>
                                        </a>
                                    <?php else : ?>
                                        <span class="tald-tag tald-tag--green">★ <?php echo esc_html($rating); ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (!empty($a['featured'])) : ?>
                                    <span class="tald-tag tald-tag--teal">Featured</span>
                                <?php endif; ?>
                                <?php if (!empty($a['firmVerified'])) : ?>
                                    <span class="tald-tag tald-tag--green">✓ Firm-Verified</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <dl class="tald-trust-list" aria-label="Verified counsel highlights">
                        <?php if (!empty($a['barAdmissions'])) : ?>
                            <div class="tald-trust-list__row">
                                <dt>Jurisdiction</dt>
                                <dd><?php echo esc_html(implode(' · ', $a['barAdmissions'])); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($a['highlights'])) : ?>
                            <div class="tald-trust-list__row">
                                <dt>Focus &amp; track</dt>
                                <dd><?php echo esc_html($a['highlights'][0]); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($a['memberships'])) : ?>
                            <div class="tald-trust-list__row">
                                <dt>Recognition</dt>
                                <dd><?php echo esc_html(implode(' · ', array_slice($a['memberships'], 0, 2))); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if ($a['yearsExperience'] > 0) : ?>
                            <div class="tald-trust-list__row">
                                <dt>Experience</dt>
                                <dd><?php echo esc_html($a['yearsExperience'] . '+ years'); ?><?php echo !empty($a['languages']) ? esc_html(' · ' . implode(', ', $a['languages'])) : ''; ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>

                    <div class="tald-attorney-card__actions">
                        <button
                            type="button"
                            class="tald-btn tald-btn--primary tald-btn--sm"
                            data-tald-open-intake
                            data-tald-attorney="<?php echo esc_attr($fullLabel); ?>"
                            data-tald-attorney-id="<?php echo (int) $a['id']; ?>"
                            data-tald-jurisdiction="<?php echo esc_attr($locLabel); ?>"
                        >
                            Request Case Review
                        </button>
                        <button
                            type="button"
                            class="tald-btn tald-btn--secondary tald-btn--sm"
                            data-tald-open-credentials="<?php echo (int) $a['id']; ?>"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                            View Credentials
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="tald-empty-state" data-tald-empty-filter hidden role="status">
            <p style="margin:0 0 14px;font-weight:600;color:var(--tald-ink-primary);">No listed attorneys match that exact filter combination.</p>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <button type="button" class="tald-btn tald-btn--secondary tald-btn--sm" data-tald-reset-filters>Reset all filters</button>
                <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-open-intake>Request Direct Corridor Match</button>
            </div>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    private static function renderEvidenceSection(): string
    {
        $wheelImg = TALD_DIR_URL . 'assets/images/detail-wheel.webp';
        ob_start();
        ?>
        <section id="evidence" class="tald-section tald-section--surface" aria-labelledby="tald-evidence-heading">
            <div class="tald-container tald-evidence-grid">
                <div>
                    <h2 id="tald-evidence-heading" class="tald-section-title">
                        Built for calm action when trucking evidence can vanish in days
                    </h2>
                    <p class="tald-section-lead">
                        Commercial carriers dispatch rapid-response defense teams within hours of a highway collision. Our 3-field intake cuts form friction so qualified counsel can issue preservation letters fast.
                    </p>

                    <ol class="tald-step-list">
                        <li class="tald-step-item">
                            <span class="tald-step-num" aria-hidden="true">1</span>
                            <div>
                                <h3>Select your corridor &amp; share 3 quick facts</h3>
                                <p>Your chosen city and preferred attorney carry straight into the review modal—no re-typing locations or filling out 8-field forms on a phone.</p>
                            </div>
                        </li>
                        <li class="tald-step-item">
                            <span class="tald-step-num" aria-hidden="true">2</span>
                            <div>
                                <h3>Direct jurisdiction routing</h3>
                                <p>Inquiries go to counsel handling commercial trucking claims in your crash state, with 24/7 online submission and priority morning follow-up overnight.</p>
                            </div>
                        </li>
                        <li class="tald-step-item">
                            <span class="tald-step-num" aria-hidden="true">3</span>
                            <div>
                                <h3>Lock down ELD, dashcam &amp; carrier logs</h3>
                                <p>Trial counsel evaluates liability across the driver, motor carrier, freight broker, and maintenance contractor before electronic records overwrite.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <aside class="tald-evidence-card" aria-label="Commercial truck evidence preservation">
                    <div class="tald-evidence-card__media">
                        <img
                            src="<?php echo esc_url($wheelImg); ?>"
                            alt="Close-up of a commercial semi-truck wheel assembly and trailer chassis"
                            width="1024"
                            height="768"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <div class="tald-evidence-card__body">
                        <h3>What trucking counsel preserves first</h3>
                        <p>Commercial rigs carry regulated electronic and safety records subject to short retention limits:</p>
                        <ul class="tald-evidence-bullets">
                            <li><strong>ECM / Black-Box Data:</strong> Speed, hard-braking, and throttle telemetry in the seconds before impact.</li>
                            <li><strong>ELD Hours-of-Service Logs:</strong> Federal FMCSA driver fatigue compliance logs (6-month retention minimum).</li>
                            <li><strong>Driver Qualification &amp; SAFER History:</strong> Prior inspection failures, brake defects, and negligent hiring trails.</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }

    private static function renderFaqSection(?array $customFaqs = null, string $lang = 'en'): string
    {
        $faqs = ($customFaqs !== null && !empty($customFaqs)) ? $customFaqs : Locations::faqs();
        ob_start();
        ?>
        <section id="faq" class="tald-section" aria-labelledby="tald-faq-heading">
            <div class="tald-container">
                <div class="tald-faq-header">
                    <div>
                        <h2 id="tald-faq-heading" class="tald-section-title">
                            <?php echo $lang === 'es' ? 'Preguntas frecuentes tras un accidente de camión' : 'Common questions after a commercial truck crash'; ?>
                        </h2>
                        <p class="tald-section-lead">
                            <?php echo $lang === 'es'
                                ? 'Respuestas claras sobre reglas federales FMCSA, plazos legales, honorarios de contingencia y preservación de evidencia.'
                                : 'Plain-language answers covering FMCSA rules, filing deadlines, contingency fees, and evidence preservation.'; ?>
                        </p>
                    </div>
                    <button type="button" class="tald-btn tald-btn--secondary tald-btn--sm" data-tald-faq-toggle aria-expanded="false">
                        <?php echo $lang === 'es' ? 'Expandir todo' : 'Expand all'; ?>
                    </button>
                </div>

                <div class="tald-faq-list" data-tald-faq-list>
                    <?php foreach ($faqs as $idx => $faq) : ?>
                        <details class="tald-faq-item" <?php echo $idx === 0 ? 'open' : ''; ?>>
                            <summary><?php echo esc_html($faq['question']); ?></summary>
                            <div class="tald-faq-body">
                                <p><?php echo esc_html($faq['summary']); ?></p>
                                <ul>
                                    <?php foreach ($faq['bullets'] as $bullet) : ?>
                                        <li><?php echo esc_html($bullet); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php if (!empty($faq['note'])) : ?>
                                    <p class="tald-faq-note"><?php echo esc_html($faq['note']); ?></p>
                                <?php endif; ?>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }

    private static function renderGuidesStrip(string $regionHint = 'us'): string
    {
        $prioritySlugs = $regionHint === 'canada'
            ? [
                'us-canada-cross-border-truck-accident-guide',
                'truck-accident-statute-of-limitations-by-state',
                'fmcsa-usdot-carrier-safety-lookup-guide',
            ]
            : [
                'fmcsa-usdot-carrier-safety-lookup-guide',
                'truck-accident-statute-of-limitations-by-state',
                'truck-accident-black-box-eld-evidence-preservation',
            ];

        $posts = [];
        foreach ($prioritySlugs as $slug) {
            $found = get_page_by_path($slug, OBJECT, 'post');
            if ($found instanceof \WP_Post && $found->post_status === 'publish') {
                $posts[] = $found;
            }
        }
        if (count($posts) < 3) {
            $fallback = get_posts([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'exclude'        => array_map(static fn(\WP_Post $p): int => $p->ID, $posts),
            ]);
            $posts = array_slice(array_merge($posts, $fallback), 0, 3);
        }
        if (empty($posts)) {
            return '';
        }
        ob_start();
        ?>
        <section class="tald-section tald-section--surface" aria-labelledby="tald-guides-heading">
            <div class="tald-container">
                <div class="tald-section-head">
                    <div>
                        <h2 id="tald-guides-heading" class="tald-section-title">Truck accident legal guides</h2>
                        <p class="tald-section-lead">Step-by-step resources on settlements, timelines, and protecting your claim after a commercial crash.</p>
                    </div>
                    <a href="<?php echo esc_url(home_url('/truck-accident-guides/')); ?>" class="tald-btn tald-btn--secondary tald-btn--sm">
                        Browse all guides →
                    </a>
                </div>
                <div class="tald-guides-grid tald-guides-grid--three">
                    <?php foreach ($posts as $p) :
                        $thumb = (string) get_the_post_thumbnail_url($p->ID, 'large');
                        $tAlt  = get_the_title($p);
                        ?>
                        <a href="<?php echo esc_url(get_permalink($p)); ?>" class="tald-guide-card<?php echo $thumb !== '' ? ' tald-guide-card--has-media' : ''; ?>">
                            <?php if ($thumb !== '') : ?>
                                <div class="tald-guide-card__media">
                                    <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($tAlt); ?>" loading="lazy" decoding="async">
                                </div>
                            <?php endif; ?>
                            <div class="tald-guide-card__body">
                                <h3><?php echo esc_html(get_the_title($p)); ?></h3>
                                <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($p->post_excerpt ?: $p->post_content), 22)); ?></p>
                                <span class="tald-guide-card__more">Read guide →</span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }

    public static function renderDisclosureSection(): string
    {
        $brandName = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        ob_start();
        ?>
        <section class="tald-section tald-section--tight-top" aria-label="Legal advertising disclosure">
            <div class="tald-container">
                <div class="tald-disclosure-box">
                    <h3>Important Directory &amp; Legal Advertising Disclosure</h3>
                    <p>
                        <?php echo esc_html($brandName); ?> (TALD) is an independent legal directory connecting injured individuals with licensed commercial truck accident attorneys. TALD is not a law firm and does not provide legal advice.
                    </p>
                    <p>
                        <strong>No Attorney-Client Relationship:</strong> Submitting a case review request does not create an attorney-client relationship. Representation begins only after signing a written agreement with a licensed firm. <strong>Past Results:</strong> Any verdicts, settlements, or ratings referenced reflect past matters or third-party reviews and do not guarantee future outcomes.
                    </p>
                </div>
            </div>
        </section>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * All-Locations Corridor Directory Index (/locations/) — eliminates orphan city pages.
     */
    public static function renderLocationsIndex(array $atts = []): string
    {
        $hubs       = Locations::stateHubs();
        $liveCities = Locations::liveCityDirectories();
        $usCities   = array_values(array_filter($liveCities, static fn(array $l): bool => ($l['country'] ?? 'US') === 'US'));
        $caCities   = array_values(array_filter($liveCities, static fn(array $l): bool => ($l['country'] ?? 'US') === 'CA'));

        $attorneys  = AttorneyPostType::queryAttorneys();
        $cityCounts = [];
        foreach ($attorneys as $a) {
            $k = strtolower(trim($a['city'] . '|' . $a['region']));
            $cityCounts[$k] = ($cityCounts[$k] ?? 0) + 1;
        }

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="locations">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-locations-heading">
                <div class="tald-container">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <span>All Locations</span>
                    </nav>
                    <div class="tald-hero__eyebrow">North America Freight Coverage · US &amp; Canada</div>
                    <h1 id="tald-locations-heading" class="tald-hero__title">Truck Accident Lawyer Directories by State, Province &amp; Freight Corridor</h1>
                    <p class="tald-hero__subtitle">
                        Browse <?php echo count($attorneys); ?> vetted plaintiff-side commercial trucking trial attorneys across <?php echo count($liveCities); ?> major North American corridors and <?php echo count($hubs); ?> regional hubs.
                    </p>
                    <div class="tald-hero__cta-row">
                        <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake>
                            Request Free Case Review
                        </button>
                        <a href="<?php echo esc_url(home_url('/for-law-firms/')); ?>" class="tald-btn tald-btn--secondary">
                            For Law Firms: Verify Your Listing
                        </a>
                    </div>
                </div>
            </section>

            <?php if (!empty($hubs)) : ?>
                <section class="tald-section tald-section--surface" aria-labelledby="tald-hubs-heading">
                    <div class="tald-container">
                        <div class="tald-section-head">
                            <div>
                                <h2 id="tald-hubs-heading" class="tald-section-title">Regional &amp; state hubs</h2>
                                <p class="tald-section-lead">Statewide and cross-border directories covering filing deadlines, freight corridors, and multi-city counsel.</p>
                            </div>
                        </div>
                        <div class="tald-guides-grid">
                            <?php foreach ($hubs as $hub) : ?>
                                <a href="<?php echo esc_url((string) $hub['url']); ?>" class="tald-guide-card">
                                    <h3><?php echo esc_html((string) $hub['label']); ?> Truck Accident Lawyers</h3>
                                    <p><?php echo esc_html((string) $hub['corridor']); ?></p>
                                    <span class="tald-guide-card__more">Open regional hub →</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <section class="tald-section" aria-labelledby="tald-us-cities-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-us-cities-heading" class="tald-section-title">United States freight corridor directories (<?php echo count($usCities); ?>)</h2>
                            <p class="tald-section-lead">Direct city pages covering interstate freight hubs, major ports, and oilfield trucking routes.</p>
                        </div>
                    </div>
                    <div class="tald-guides-grid">
                        <?php foreach ($usCities as $loc) :
                            $ck    = strtolower(trim($loc['city'] . '|' . $loc['region']));
                            $count = $cityCounts[$ck] ?? 0;
                            ?>
                            <a href="<?php echo esc_url((string) $loc['url']); ?>" class="tald-guide-card">
                                <h3><?php echo esc_html((string) $loc['label']); ?></h3>
                                <p><?php echo esc_html((string) $loc['corridor']); ?><?php echo $count > 0 ? ' · ' . (int) $count . ' verified firms' : ''; ?></p>
                                <span class="tald-guide-card__more">View <?php echo esc_html((string) $loc['city']); ?> counsel →</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <?php if (!empty($caCities)) : ?>
                <section class="tald-section tald-section--surface" aria-labelledby="tald-ca-cities-heading">
                    <div class="tald-container">
                        <div class="tald-section-head">
                            <div>
                                <h2 id="tald-ca-cities-heading" class="tald-section-title">Canada &amp; cross-border directories (<?php echo count($caCities); ?>)</h2>
                                <p class="tald-section-lead">Provincial injury counsel experienced with Hwy 401, Hwy 1, Autoroute 40, and US–Canada border freight claims.</p>
                            </div>
                        </div>
                        <div class="tald-guides-grid">
                            <?php foreach ($caCities as $loc) :
                                $ck    = strtolower(trim($loc['city'] . '|' . $loc['region']));
                                $count = $cityCounts[$ck] ?? 0;
                                ?>
                                <a href="<?php echo esc_url((string) $loc['url']); ?>" class="tald-guide-card">
                                    <h3><?php echo esc_html((string) $loc['label']); ?></h3>
                                    <p><?php echo esc_html((string) $loc['corridor']); ?><?php echo $count > 0 ? ' · ' . (int) $count . ' verified firms' : ''; ?></p>
                                    <span class="tald-guide-card__more">View <?php echo esc_html((string) $loc['city']); ?> counsel →</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <?php
            $liveSpecialtyPages = [];
            foreach (Locations::specialtyHubs() as $sKey => $sDef) {
                $spPage = get_page_by_path((string) $sDef['slug'], OBJECT, 'page');
                if ($spPage instanceof \WP_Post && $spPage->post_status === 'publish') {
                    $liveSpecialtyPages[] = [
                        'title'   => (string) $sDef['title'],
                        'eyebrow' => (string) $sDef['eyebrow'],
                        'url'     => get_permalink($spPage),
                    ];
                }
            }
            if (!empty($liveSpecialtyPages)) :
                ?>
                <section class="tald-section" aria-labelledby="tald-specialty-hubs-heading">
                    <div class="tald-container">
                        <div class="tald-section-head">
                            <div>
                                <h2 id="tald-specialty-hubs-heading" class="tald-section-title">Commercial vehicle &amp; crash-type directories</h2>
                                <p class="tald-section-lead">Browse plaintiff trial counsel by commercial fleet type, mechanical failure, or crash pattern.</p>
                            </div>
                        </div>
                        <div class="tald-guides-grid">
                            <?php foreach ($liveSpecialtyPages as $sp) : ?>
                                <a href="<?php echo esc_url($sp['url']); ?>" class="tald-guide-card">
                                    <h3><?php echo esc_html($sp['title']); ?></h3>
                                    <p><?php echo esc_html($sp['eyebrow']); ?></p>
                                    <span class="tald-guide-card__more">Open specialty directory →</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * Editorial Legal Guides Hub (/truck-accident-guides/) — surfaces all published guides.
     */
    public static function renderGuidesIndex(array $atts = []): string
    {
        $posts = get_posts([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 50,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="guides">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-guides-index-heading">
                <div class="tald-container">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <span>Legal Guides</span>
                    </nav>
                    <div class="tald-hero__eyebrow">FMCSA Evidence, Deadlines &amp; Cross-Border Claims</div>
                    <h1 id="tald-guides-index-heading" class="tald-hero__title">Commercial Truck Accident Legal Guides</h1>
                    <p class="tald-hero__subtitle">
                        Plain-English playbooks on preserving ECM black-box data, federal FMCSA hours-of-service violations, state and provincial filing deadlines, and multi-party freight liability.
                    </p>
                    <div class="tald-hero__cta-row">
                        <button type="button" class="tald-btn tald-btn--primary" data-tald-open-intake>
                            Request Free Case Review
                        </button>
                        <a href="<?php echo esc_url(home_url('/locations/')); ?>" class="tald-btn tald-btn--secondary">
                            Browse All Corridor Directories
                        </a>
                    </div>
                </div>
            </section>

            <section class="tald-section" aria-labelledby="tald-all-guides-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-all-guides-heading" class="tald-section-title">All published guides (<?php echo count($posts); ?>)</h2>
                            <p class="tald-section-lead">Written for injured motorists and families navigating 18-wheeler and commercial transport crashes across the US and Canada.</p>
                        </div>
                    </div>
                    <div class="tald-guides-grid tald-guides-grid--three">
                        <?php foreach ($posts as $p) :
                            $thumb = (string) get_the_post_thumbnail_url($p->ID, 'large');
                            $tAlt  = get_the_title($p);
                            ?>
                            <a href="<?php echo esc_url(get_permalink($p)); ?>" class="tald-guide-card<?php echo $thumb !== '' ? ' tald-guide-card--has-media' : ''; ?>">
                                <?php if ($thumb !== '') : ?>
                                    <div class="tald-guide-card__media">
                                        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($tAlt); ?>" loading="lazy" decoding="async">
                                    </div>
                                <?php endif; ?>
                                <div class="tald-guide-card__body">
                                    <h3><?php echo esc_html(get_the_title($p)); ?></h3>
                                    <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($p->post_excerpt ?: $p->post_content), 24)); ?></p>
                                    <span class="tald-guide-card__more">Read full guide →</span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <?php echo self::renderEvidenceSection(); ?>
            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    /**
     * B2B Law Firm Verification & Sponsorship Landing Page (/for-law-firms/).
     */
    public static function renderForLawFirms(array $atts = []): string
    {
        $attorneys  = AttorneyPostType::queryAttorneys();
        $liveCities = array_values(array_filter(Locations::all(), static fn(array $l): bool => !empty($l['hasLivePage'])));

        ob_start();
        ?>
        <div class="tald-root" data-tald-context="for-law-firms">
            <section class="tald-hero tald-hero--compact" aria-labelledby="tald-firms-heading">
                <div class="tald-container">
                    <nav class="tald-breadcrumb" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Directory Home</a>
                        <span aria-hidden="true">/</span>
                        <span>For Law Firms</span>
                    </nav>
                    <div class="tald-hero__eyebrow">Plaintiff-Only Commercial Trucking Counsel · US &amp; Canada</div>
                    <h1 id="tald-firms-heading" class="tald-hero__title">Verify Your Listing or Partner on Your Freight Corridor</h1>
                    <p class="tald-hero__subtitle">
                        Truck Accident Lawyers Directory curates <?php echo count($attorneys); ?> vetted plaintiff-side commercial trucking trial attorneys across <?php echo count($liveCities); ?> North American corridors. Claim your free Firm-Verified badge, configure direct intake routing, or inquire about bar-compliant Featured Corridor sponsorships.
                    </p>
                    <div class="tald-hero__cta-row">
                        <a href="#claim-form" class="tald-btn tald-btn--primary">Verify or Claim Your Profile</a>
                        <a href="<?php echo esc_url(home_url('/locations/')); ?>" class="tald-btn tald-btn--secondary">Check Your City Directory</a>
                    </div>
                </div>
            </section>

            <section class="tald-section tald-section--surface" aria-labelledby="tald-vetting-heading">
                <div class="tald-container">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-vetting-heading" class="tald-section-title">Vetting standards &amp; bar-advertising compliance</h2>
                            <p class="tald-section-lead">Built strictly around ABA Model Rules 5.4 &amp; 7.2(b) and Canadian Law Society advertising standards.</p>
                        </div>
                    </div>
                    <div class="tald-guides-grid">
                        <div class="tald-guide-card">
                            <h3>100% Plaintiff-Side Trial Counsel</h3>
                            <p>We exclude trucking defense firms, insurance defense practices, and unverified lead aggregators. Every listed attorney holds active bar standing and a documented record in catastrophic truck litigation.</p>
                        </div>
                        <div class="tald-guide-card">
                            <h3>Zero Fee-Splitting — Flat-Rate Only</h3>
                            <p>We never charge a percentage of legal fees, settlements, or signed retainers. Paid placements are strictly flat-rate directory advertising clearly labeled with a Featured badge alongside organic listings.</p>
                        </div>
                        <div class="tald-guide-card">
                            <h3>Free “Firm-Verified” Badge &amp; Direct Routing</h3>
                            <p>Confirm your bar admissions, official Google Business Profile link, and preferred intake email at zero cost. Visitors who click your card can have their inquiry routed straight to your intake desk.</p>
                        </div>
                        <div class="tald-guide-card">
                            <h3>Capped Corridor Sponsorships (Max 2–3 / City)</h3>
                            <p>Founding Featured Partner and Exclusive Corridor Sponsor placements are capped per freight corridor so high-intent commercial crash inquiries aren’t diluted across dozens of competing advertisers.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="claim-form" class="tald-section" aria-labelledby="tald-claim-heading">
                <div class="tald-container" style="max-width:740px;">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-claim-heading" class="tald-section-title">Verify your listing or request corridor sponsorship info</h2>
                            <p class="tald-section-lead">Takes 30 seconds. Profile updates and Firm-Verified badges are published within 1 business day.</p>
                        </div>
                    </div>

                    <div class="tald-success-panel" data-tald-firm-success hidden>
                        <div class="tald-success-banner">
                            <div>
                                <strong>Listing inquiry received</strong>
                                <p data-tald-firm-success-detail style="margin:4px 0 0;font-size:0.9rem;"></p>
                            </div>
                        </div>
                    </div>

                    <form class="tald-form-stack" data-tald-firm-claim-form novalidate style="background:var(--tald-bg-surface);border:1px solid var(--tald-border);border-radius:var(--tald-radius-lg);padding:24px;">
                        <div class="tald-visually-hidden" aria-hidden="true">
                            <label for="tald-firm-hp">Leave blank</label>
                            <input id="tald-firm-hp" name="company_website" type="text" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="tald-field">
                            <label for="tald-firm-name">Your name (Attorney or Marketing / Intake Director)</label>
                            <input id="tald-firm-name" name="name" type="text" required minlength="2" placeholder="e.g., Jane Smith, Managing Partner">
                        </div>
                        <div class="tald-field">
                            <label for="tald-firm-org">Law firm name</label>
                            <input id="tald-firm-org" name="firm_name" type="text" required placeholder="e.g., Smith &amp; Associates Trial Lawyers">
                        </div>
                        <div class="tald-field">
                            <label for="tald-firm-email">Official firm email (used for verification &amp; optional direct routing)</label>
                            <input id="tald-firm-email" name="email" type="email" required placeholder="intake@yourfirm.com">
                        </div>
                        <div class="tald-field">
                            <label for="tald-firm-city">Primary city &amp; state / province</label>
                            <input id="tald-firm-city" name="jurisdiction" type="text" required placeholder="e.g., Dallas, TX or Toronto, ON">
                        </div>
                        <div class="tald-field">
                            <label for="tald-firm-notes">What would you like to do? (Profile edits, Google Reviews URL, or Founding Partner availability)</label>
                            <textarea id="tald-firm-notes" name="description" rows="4" placeholder="Confirm credentials, paste your Google Business Profile URL, specify your preferred intake email, or ask about Founding Featured Partner slots for your corridor."></textarea>
                        </div>
                        <div class="tald-field-error" data-tald-firm-error hidden></div>
                        <div class="tald-form-actions">
                            <button type="submit" class="tald-btn tald-btn--primary" data-tald-firm-submit>
                                Submit Verification / Partner Inquiry
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <section id="verified-badge" class="tald-section tald-section--surface" aria-labelledby="tald-badge-heading">
                <div class="tald-container" style="max-width:860px;">
                    <div class="tald-section-head">
                        <div>
                            <h2 id="tald-badge-heading" class="tald-section-title">Embed your free “Verified Plaintiff Trucking Counsel” badge</h2>
                            <p class="tald-section-lead">Listed plaintiff firms may display this lightweight, zero-script HTML badge on their Truck Accidents practice page or footer—100% free and optional.</p>
                        </div>
                    </div>
                    <?php
                    $badgeCities = Locations::liveCityDirectories();
                    usort($badgeCities, static fn(array $a, array $b): int => strcmp((string) $a['label'], (string) $b['label']));
                    $firstCity = $badgeCities[0] ?? ['label' => 'Nashville, TN', 'url' => home_url('/nashville-truck-accident-lawyers/')];
                    ?>
                    <div class="tald-badge-builder" data-tald-badge-builder>
                        <div class="tald-field">
                            <label for="tald-badge-corridor">Select your verified corridor directory</label>
                            <select id="tald-badge-corridor" class="tald-filter-select" data-tald-badge-select style="width:100%;max-width:420px;">
                                <?php foreach ($badgeCities as $bc) : ?>
                                    <option value="<?php echo esc_url((string) $bc['url']); ?>" data-label="<?php echo esc_attr((string) $bc['label']); ?>">
                                        <?php echo esc_html((string) $bc['label']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="tald-badge-preview">
                            <span class="tald-badge-preview__kicker">Live Preview</span>
                            <div data-tald-badge-preview>
                                <a href="<?php echo esc_url((string) $firstCity['url']); ?>" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:10px;padding:10px 16px;border-radius:10px;background:#0F2937;color:#FFFFFF;text-decoration:none;font-family:system-ui,-apple-system,sans-serif;border:1px solid #1E4E5F;">
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:999px;background:#0E7490;font-weight:700;font-size:14px;">✓</span>
                                    <span style="display:flex;flex-direction:column;line-height:1.25;">
                                        <strong style="font-size:13px;letter-spacing:0.01em;">Verified Plaintiff Trucking Counsel</strong>
                                        <span style="font-size:11px;color:#CBD5E1;">Truck Accident Lawyers Directory · <?php echo esc_html((string) $firstCity['label']); ?> (2027)</span>
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="tald-field">
                            <label for="tald-badge-code">Copy-paste HTML snippet (zero external scripts)</label>
                            <textarea id="tald-badge-code" class="tald-badge-code" rows="6" readonly data-tald-badge-code></textarea>
                        </div>
                        <div>
                            <button type="button" class="tald-btn tald-btn--primary tald-btn--sm" data-tald-badge-copy>Copy Badge HTML</button>
                        </div>
                    </div>
                </div>
            </section>

            <?php echo self::renderDisclosureSection(); ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    public static function renderModals(): string
    {
        $isAfterHours = IntakeController::isAfterHoursNow();
        ob_start();
        ?>
        <!-- Native <dialog> 3-Field Contextual Intake Modal -->
        <dialog id="tald-intake-dialog" class="tald-dialog" closedby="any" aria-labelledby="tald-intake-title">
            <div class="tald-dialog__header">
                <div>
                    <h2 id="tald-intake-title" class="tald-dialog__title" data-tald-intake-title>
                        Request a free case review
                    </h2>
                    <p class="tald-dialog__subtitle" data-tald-intake-subtitle>
                        Confidential · 3 quick fields
                    </p>
                </div>
                <button type="button" class="tald-dialog__close" data-tald-close-dialog aria-label="Close case review dialog">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>

            <div class="tald-dialog__context" data-tald-context-bar hidden aria-label="Selected context"></div>

            <div class="tald-dialog__body">
                <div aria-live="polite" class="tald-visually-hidden" data-tald-live-region></div>

                <div class="tald-success-panel" data-tald-intake-success hidden>
                    <div class="tald-success-banner<?php echo $isAfterHours ? ' tald-success-banner--after' : ''; ?>">
                        <div>
                            <strong data-tald-success-heading>Case review request received</strong>
                            <p data-tald-success-detail style="margin:4px 0 0;font-size:0.9rem;"></p>
                        </div>
                    </div>
                    <div class="tald-next-steps">
                        <strong>While you wait — 3 steps that protect your claim</strong>
                        <ul>
                            <li>Do not give a recorded statement to the trucking carrier’s insurance adjuster yet.</li>
                            <li>Keep photos of the cab door (USDOT number), license plates, and crash report slip.</li>
                            <li>Document any delayed neck, back, or head symptoms with your doctor.</li>
                        </ul>
                    </div>
                    <div class="tald-form-actions">
                        <button type="button" class="tald-btn tald-btn--primary" data-tald-close-dialog>
                            Return to directory
                        </button>
                    </div>
                </div>

                <form id="tald-intake-form" class="tald-form-stack" novalidate>
                    <?php if ($isAfterHours) : ?>
                        <div class="tald-success-banner tald-success-banner--after" style="padding:10px 14px;font-size:0.84rem;">
                            <span><strong>After-hours intake open 24/7:</strong> Submitting now queues your inquiry for priority morning follow-up and evidence preservation review.</span>
                        </div>
                    <?php endif; ?>

                    <!-- Honeypot -->
                    <div class="tald-visually-hidden" aria-hidden="true">
                        <label for="tald-hp">Leave this field blank</label>
                        <input id="tald-hp" name="company_website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Field 1: Full Name -->
                    <div class="tald-field">
                        <div class="tald-field__head">
                            <label for="tald-name">Full name</label>
                            <span class="tald-tip">
                                <button type="button" class="tald-tip__btn" data-tald-tip-btn aria-expanded="false" aria-describedby="tald-name-hint" aria-label="About full name">?</button>
                                <span id="tald-name-hint" role="tooltip" class="tald-tip__bubble">So counsel knows who to ask for when reaching out.</span>
                            </span>
                        </div>
                        <input
                            id="tald-name"
                            name="name"
                            type="text"
                            required
                            minlength="2"
                            autocomplete="name"
                            placeholder="Your full name"
                            aria-describedby="tald-name-hint"
                        >
                        <div id="tald-name-error" class="tald-field-error" hidden></div>
                    </div>

                    <!-- Field 2: Phone Number -->
                    <div class="tald-field">
                        <div class="tald-field__head">
                            <label for="tald-phone">Phone number</label>
                            <span class="tald-tip">
                                <button type="button" class="tald-tip__btn" data-tald-tip-btn aria-expanded="false" aria-describedby="tald-phone-hint" aria-label="About phone number">?</button>
                                <span id="tald-phone-hint" role="tooltip" class="tald-tip__bubble">10-digit US or Canadian number for a confidential callback.</span>
                            </span>
                        </div>
                        <input
                            id="tald-phone"
                            name="phone"
                            type="tel"
                            inputmode="tel"
                            required
                            autocomplete="tel"
                            placeholder="(615) 555-0192"
                            aria-describedby="tald-phone-hint"
                        >
                        <div id="tald-phone-error" class="tald-field-error" hidden></div>
                    </div>

                    <!-- Field 3: Brief Note (Optional with 1-tap chips) -->
                    <div class="tald-field">
                        <div class="tald-field__head">
                            <label for="tald-desc">Brief note <span class="tald-field__opt">(optional)</span></label>
                            <span class="tald-tip">
                                <button type="button" class="tald-tip__btn" data-tald-tip-btn aria-expanded="false" aria-describedby="tald-desc-hint" aria-label="About brief note">?</button>
                                <span id="tald-desc-hint" role="tooltip" class="tald-tip__bubble">A short sentence or quick tag is plenty — you can share full details later.</span>
                            </span>
                        </div>
                        <textarea
                            id="tald-desc"
                            name="description"
                            rows="3"
                            placeholder="e.g., Rear-ended by an 18-wheeler on I-40 near Nashville"
                            aria-describedby="tald-desc-hint"
                        ></textarea>
                        <div class="tald-quick-tags" aria-label="Quick incident phrases">
                            <button type="button" class="tald-quick-tag-btn" data-tald-prompt="Highway collision with semi-truck">+ Semi-truck collision</button>
                            <button type="button" class="tald-quick-tag-btn" data-tald-prompt="Rear-ended by commercial tractor-trailer">+ Rear-ended by rig</button>
                            <button type="button" class="tald-quick-tag-btn" data-tald-prompt="Injuries / ER visit">+ Injuries / ER</button>
                            <button type="button" class="tald-quick-tag-btn" data-tald-prompt="Interstate or out-of-state carrier">+ Out-of-state carrier</button>
                        </div>
                    </div>

                    <details class="tald-optional-details">
                        <summary>Optional: Add email or exact crash highway</summary>
                        <div class="tald-form-stack" style="margin-top:12px;">
                            <div class="tald-field">
                                <label for="tald-email">Email address (optional)</label>
                                <input id="tald-email" name="email" type="email" autocomplete="email" placeholder="you@example.com">
                            </div>
                            <div class="tald-field">
                                <label for="tald-crash-loc">Highway or city of crash (optional)</label>
                                <input id="tald-crash-loc" name="crash_location" type="text" placeholder="e.g., I-40 East near Nashville, TN">
                            </div>
                        </div>
                    </details>

                    <div id="tald-form-server-error" class="tald-field-error" hidden></div>

                    <p class="tald-form-privacy">
                        Confidential routing. Submitting does not create an attorney-client relationship.
                    </p>

                    <div class="tald-form-actions">
                        <button type="button" class="tald-btn tald-btn--secondary" data-tald-close-dialog>Cancel</button>
                        <button type="submit" class="tald-btn tald-btn--primary" data-tald-submit-btn>
                            <?php echo esc_html($isAfterHours ? 'Queue priority follow-up' : 'Send review request'); ?>
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

        <!-- Native <dialog> Verified Attorney Credentials Modal -->
        <dialog id="tald-credentials-dialog" class="tald-dialog" closedby="any" aria-labelledby="tald-cred-title">
            <div class="tald-dialog__header">
                <div>
                    <h2 id="tald-cred-title" class="tald-dialog__title" data-tald-cred-title>Attorney Credentials</h2>
                    <p class="tald-dialog__subtitle" data-tald-cred-subtitle></p>
                </div>
                <button type="button" class="tald-dialog__close" data-tald-close-dialog aria-label="Close credentials dialog">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="tald-dialog__body" data-tald-cred-body></div>
        </dialog>
        <?php
        return (string) ob_get_clean();
    }
}
