<?php

declare(strict_types=1);

namespace Tald\Directory\SEO;

use Tald\Directory\Core\Settings;
use Tald\Directory\Data\Locations;
use Tald\Directory\PostTypes\AttorneyPostType;
use Tald\Directory\Templates\TemplateLoader;

/**
 * Outputs structured JSON-LD schema for Truck Accident Lawyers Directory (TALD).
 *
 * - While Yoast SEO is active: outputs ONLY clean FAQPage JSON-LD on TALD directory pages
 *   so there is zero graph duplication.
 * - When Yoast SEO is deactivated: outputs a complete connected `@graph` containing
 *   Organization, WebSite (SearchAction), WebPage/CollectionPage, BreadcrumbList,
 *   ItemList of verified attorneys (city/hub pages), Article (editorial guides), and FAQPage.
 */
final class SchemaManager
{
    public function init(): void
    {
        add_action('wp_head', [$this, 'outputSchema'], 30);
    }

    public function outputSchema(): void
    {
        // Standby mode while Yoast SEO is active: preserve existing FAQPage-only output.
        if (SeoManager::isYoastActive()) {
            if (TemplateLoader::isTaldPage()) {
                $faq = $this->buildFaqEntity();
                $faq['@context'] = 'https://schema.org';
                echo "\n<script type=\"application/ld+json\">" . wp_json_encode($faq, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
            }
            return;
        }

        // Skip schema on 404 or search pages.
        if (is_404() || is_search()) {
            return;
        }

        $homeUrl  = home_url('/');
        $brand    = (string) Settings::get('brand_name', 'Truck Accident Lawyers Directory');
        $postId   = is_singular() ? get_queried_object_id() : 0;
        $pageUrl  = SeoManager::resolveCanonical($postId ?: null) ?: $homeUrl;
        $title    = SeoManager::resolveTitle($postId ?: null);
        $desc     = SeoManager::resolveDescription($postId ?: null);
        $ogImage  = SeoManager::resolveOgImage($postId ?: null);
        $isTald   = TemplateLoader::isTaldPage();

        $orgId     = $homeUrl . '#organization';
        $websiteId = $homeUrl . '#website';
        $webpageId = $pageUrl . '#webpage';
        $crumbId   = $pageUrl . '#breadcrumb';

        $graph = [];

        // 1. Organization
        $graph[] = [
            '@type'        => 'Organization',
            '@id'          => $orgId,
            'name'         => $brand,
            'url'          => $homeUrl,
            'logo'         => [
                '@type' => 'ImageObject',
                'url'   => TALD_DIR_URL . 'assets/images/hero-truck.webp',
            ],
            'contactPoint' => [
                '@type'       => 'ContactPoint',
                'contactType' => 'customer support',
                'email'       => 'intake@truckaccidentlawyersdir.com',
                'areaServed'  => ['US', 'CA'],
            ],
        ];

        // 2. WebSite + SearchAction
        $graph[] = [
            '@type'           => 'WebSite',
            '@id'             => $websiteId,
            'url'             => $homeUrl,
            'name'            => $brand,
            'publisher'       => ['@id' => $orgId],
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => $homeUrl . '?city={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];

        // Inspect TALD block context (city directory, state hub, or specialty hub) if applicable.
        $dirContext = $postId > 0 ? $this->extractDirectoryContext($postId) : null;
        $pageLang   = $postId > 0 ? SeoManager::getPostSeoValue($postId, '_tald_seo_lang') : '';
        $inLang     = $pageLang !== '' ? $pageLang : (($dirContext['lang'] ?? '') === 'es' ? 'es-US' : (get_bloginfo('language') ?: 'en-US'));

        // 3. WebPage / CollectionPage
        $webPage = [
            '@type'       => ($isTald || is_front_page()) ? 'CollectionPage' : 'WebPage',
            '@id'         => $webpageId,
            'url'         => $pageUrl,
            'name'        => $title,
            'description' => $desc,
            'isPartOf'    => ['@id' => $websiteId],
            'about'       => ['@id' => $orgId],
            'breadcrumb'  => ['@id' => $crumbId],
            'inLanguage'  => $inLang,
        ];
        if ($ogImage !== '') {
            $webPage['primaryImageOfPage'] = [
                '@type' => 'ImageObject',
                'url'   => $ogImage,
            ];
        }
        if ($postId > 0) {
            $pub = get_post_time('c', true, $postId);
            $mod = get_post_modified_time('c', true, $postId);
            if ($pub) {
                $webPage['datePublished'] = $pub;
            }
            if ($mod) {
                $webPage['dateModified'] = $mod;
            }
        }
        $graph[] = $webPage;

        // 4. BreadcrumbList
        $graph[] = $this->buildBreadcrumbs($crumbId, $homeUrl, $postId, $pageUrl, $dirContext);

        // 5. Article schema on editorial guides / blog posts
        if (is_singular('post') && $postId > 0) {
            $article = [
                '@type'            => 'Article',
                '@id'              => $pageUrl . '#article',
                'isPartOf'         => ['@id' => $webpageId],
                'mainEntityOfPage' => ['@id' => $webpageId],
                'headline'         => wp_strip_all_tags((string) get_the_title($postId)),
                'description'      => $desc,
                'author'           => ['@id' => $orgId],
                'publisher'        => ['@id' => $orgId],
                'inLanguage'       => get_bloginfo('language') ?: 'en-US',
            ];
            if ($ogImage !== '') {
                $article['image'] = $ogImage;
            }
            $pub = get_post_time('c', true, $postId);
            $mod = get_post_modified_time('c', true, $postId);
            if ($pub) {
                $article['datePublished'] = $pub;
            }
            if ($mod) {
                $article['dateModified'] = $mod;
            }
            $graph[] = $article;
        }

        // 6. ItemList of verified attorneys on City Directories, State Hubs & Specialty Hubs
        if ($dirContext !== null && !empty($dirContext['slug'])) {
            $attorneys = ($dirContext['type'] ?? '') === 'specialty'
                ? array_slice(AttorneyPostType::queryAttorneys(), 0, 20)
                : AttorneyPostType::queryAttorneys($dirContext['slug']);
            $nearby = ($dirContext['type'] ?? '') === 'city'
                ? Locations::nearbyCommunities($dirContext['slug'])
                : [];
            if (!empty($attorneys)) {
                $listItems = [];
                foreach (array_values($attorneys) as $idx => $a) {
                    $primaryArea = trim($a['city'] . ', ' . $a['region'], ', ');
                    $areas       = array_values(array_unique(array_filter(array_merge([$primaryArea], array_slice($nearby, 0, 8)))));
                    $knowsAbout  = array_values(array_unique(array_merge(
                        ['Commercial Truck Accidents', 'FMCSA Safety Regulations', 'ECM Black-Box & ELD Preservation'],
                        $a['specialties']
                    )));
                    $descParts = array_filter([
                        $a['credentials'] !== '' ? $a['credentials'] : '',
                        !empty($a['highlights']) ? $a['highlights'][0] : '',
                    ]);

                    $service = [
                        '@type'             => 'LegalService',
                        'name'              => trim($a['name'] . ($a['firm'] !== '' ? ' — ' . $a['firm'] : '')),
                        'areaServed'        => count($areas) > 1 ? $areas : $primaryArea,
                        'knowsAbout'        => $knowsAbout,
                        'availableLanguage' => !empty($a['languages']) ? $a['languages'] : ['English'],
                        'priceRange'        => 'Contingency fee (no upfront fee)',
                    ];
                    if (!empty($descParts)) {
                        $service['description'] = implode(' — ', $descParts);
                    }
                    if ($a['officeAddress'] !== '') {
                        $service['address'] = $a['officeAddress'];
                    }
                    // Strict anti-fabrication rule: ONLY emit AggregateRating when backed by verified Google review data.
                    if ($a['googleRating'] !== '' && $a['googleReviews'] > 0) {
                        $service['aggregateRating'] = [
                            '@type'       => 'AggregateRating',
                            'ratingValue' => (float) $a['googleRating'],
                            'reviewCount' => (int) $a['googleReviews'],
                        ];
                    }
                    $listItems[] = [
                        '@type'    => 'ListItem',
                        'position' => $idx + 1,
                        'item'     => $service,
                    ];
                }
                $graph[] = [
                    '@type'           => 'ItemList',
                    '@id'             => $pageUrl . '#directory-list',
                    'name'            => $title,
                    'numberOfItems'   => count($listItems),
                    'itemListElement' => $listItems,
                ];
            }
        }

        // 7. FAQPage on TALD directory pages
        if ($isTald) {
            $faq        = $this->buildFaqEntity($dirContext);
            $faq['@id'] = $pageUrl . '#faq';
            $graph[]    = $faq;
        }

        $payload = [
            '@context' => 'https://schema.org',
            '@graph'   => $graph,
        ];

        echo "\n<script type=\"application/ld+json\">" . wp_json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
    }

    /**
     * @param array<string, string>|null $dirContext
     * @return array<string, mixed>
     */
    private function buildFaqEntity(?array $dirContext = null): array
    {
        if (($dirContext['lang'] ?? '') === 'es') {
            $faqs = Locations::spanishFaqs();
        } elseif (($dirContext['type'] ?? '') === 'specialty') {
            $hubs = Locations::specialtyHubs();
            $hub  = $hubs[$dirContext['slug'] ?? ''] ?? null;
            $faqs = is_array($hub) && !empty($hub['faqs']) ? $hub['faqs'] : Locations::faqs();
        } else {
            $faqs = Locations::faqs();
        }
        $entities = [];
        foreach ($faqs as $faq) {
            $answer     = $faq['summary'] . ' ' . implode(' ', $faq['bullets']);
            $entities[] = [
                '@type'          => 'Question',
                'name'           => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $answer,
                ],
            ];
        }

        return [
            '@type'      => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    /**
     * @param array<string, string>|null $dirContext
     * @return array<string, mixed>
     */
    private function buildBreadcrumbs(string $crumbId, string $homeUrl, int $postId, string $pageUrl, ?array $dirContext): array
    {
        $items = [[
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => 'Directory Home',
            'item'     => $homeUrl,
        ]];

        $pos = 2;

        if ($postId > 0 && (int) get_option('page_on_front') !== $postId) {
            if ($dirContext !== null && ($dirContext['type'] ?? '') === 'city' && !empty($dirContext['parent_hub_url'])) {
                $items[] = [
                    '@type'    => 'ListItem',
                    'position' => $pos++,
                    'name'     => $dirContext['parent_hub_label'],
                    'item'     => $dirContext['parent_hub_url'],
                ];
            } elseif (is_singular('post')) {
                $items[] = [
                    '@type'    => 'ListItem',
                    'position' => $pos++,
                    'name'     => 'Truck Accident Guides',
                    'item'     => home_url('/truck-accident-guides/'),
                ];
            }

            $items[] = [
                '@type'    => 'ListItem',
                'position' => $pos,
                'name'     => wp_strip_all_tags((string) get_the_title($postId)),
                'item'     => $pageUrl,
            ];
        }

        return [
            '@type'           => 'BreadcrumbList',
            '@id'             => $crumbId,
            'itemListElement' => $items,
        ];
    }

    /**
     * Parses TALD city-directory or state-hub Gutenberg block attributes for rich schema generation.
     *
     * @return array<string, string>|null
     */
    private function extractDirectoryContext(int $postId): ?array
    {
        $post = get_post($postId);
        if (!$post instanceof \WP_Post) {
            return null;
        }
        $blocks = parse_blocks($post->post_content);
        foreach ($blocks as $b) {
            $name = (string) ($b['blockName'] ?? '');
            $attrs = is_array($b['attrs'] ?? null) ? $b['attrs'] : [];
            if ($name === 'tald/specialty-hub' && !empty($attrs['hub'])) {
                $hubKey = sanitize_title((string) $attrs['hub']);
                $hubs   = Locations::specialtyHubs();
                return [
                    'type'  => 'specialty',
                    'slug'  => $hubKey,
                    'label' => sanitize_text_field((string) ($attrs['title'] ?? ($hubs[$hubKey]['title'] ?? $hubKey))),
                    'lang'  => 'en',
                ];
            }
            if ($name === 'tald/state-hub' && !empty($attrs['state'])) {
                return [
                    'type'  => 'state',
                    'slug'  => sanitize_title((string) $attrs['state']),
                    'label' => sanitize_text_field((string) ($attrs['state_label'] ?? $attrs['state'])),
                    'lang'  => 'en',
                ];
            }
            if ($name === 'tald/city-directory' && !empty($attrs['city'])) {
                $citySlug  = sanitize_title((string) $attrs['city']);
                $lang      = strtolower(sanitize_text_field((string) ($attrs['lang'] ?? 'en')));
                $parentUrl = '';
                $parentLbl = '';

                // Resolve parent regional hub if published (e.g., TN -> /tennessee-truck-accident-lawyers/).
                $hubMap = [
                    'TN' => ['Tennessee', 'tennessee-truck-accident-lawyers'],
                    'TX' => ['Texas', 'texas-truck-accident-lawyers'],
                    'CA' => ['California', 'california-truck-accident-lawyers'],
                    'FL' => ['Florida', 'florida-truck-accident-lawyers'],
                    'GA' => ['Georgia', 'georgia-truck-accident-lawyers'],
                    'PA' => ['Pennsylvania', 'pennsylvania-truck-accident-lawyers'],
                    'OH' => ['Ohio', 'ohio-truck-accident-lawyers'],
                    'NY' => ['New York State', 'new-york-state-truck-accident-lawyers'],
                    'MO' => ['Missouri', 'missouri-truck-accident-lawyers'],
                ];
                foreach (Locations::all() as $loc) {
                    if ($loc['pageSlug'] === $post->post_name || sanitize_title((string) $loc['city']) === $citySlug) {
                        if ($loc['country'] === 'CA') {
                            $hubPage = get_page_by_path('canada-truck-accident-lawyers', OBJECT, 'page');
                            if ($hubPage instanceof \WP_Post && $hubPage->post_status === 'publish') {
                                $parentUrl = (string) get_permalink($hubPage);
                                $parentLbl = 'Canada & Cross-Border';
                            }
                        } elseif (isset($hubMap[$loc['region']])) {
                            [$lbl, $hSlug] = $hubMap[$loc['region']];
                            $hubPage       = get_page_by_path($hSlug, OBJECT, 'page');
                            if ($hubPage instanceof \WP_Post && $hubPage->post_status === 'publish') {
                                $parentUrl = (string) get_permalink($hubPage);
                                $parentLbl = $lbl;
                            }
                        }
                        break;
                    }
                }

                return [
                    'type'             => 'city',
                    'slug'             => $citySlug,
                    'label'            => sanitize_text_field((string) ($attrs['city_label'] ?? $attrs['city'])),
                    'lang'             => $lang === 'es' ? 'es' : 'en',
                    'parent_hub_url'   => $parentUrl,
                    'parent_hub_label' => $parentLbl,
                ];
            }
        }
        return null;
    }
}
