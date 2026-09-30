<?php

namespace App\Services;

use App\Models\Page;
use App\Models\Platform;
use App\Models\Tool;
use Illuminate\Support\Str;

class SchemaGeneratorService
{
    /**
     * Generate JSON-LD Schema markup for a Tool.
     */
    public function generateToolSchema(Tool $tool): string
    {
        $platform = $tool->platform;
        $platformKey = $platform?->key ?: 'converter';
        $platformName = $platform?->label ?: ucfirst($platformKey);
        $canonical = $tool->seo_canonical_url ?: url('/' . $tool->slug);

        $appCategory = match ($platformKey) {
            'pdf', 'png', 'images' => 'MultimediaApplication',
            'calculator', 'health-and-fitness-calculators', 'construction' => 'UtilitiesApplication',
            'colors', 'generator' => 'DesignApplication',
            'seo' => 'BusinessApplication',
            'tiktok', 'instagram', 'youtube', 'twitter' => 'SocialNetworkingApplication',
            'security-privacy' => 'SecurityApplication',
            default => 'UtilitiesApplication',
        };

        $description = $tool->seo_description 
            ?: ($tool->description 
            ?: ($tool->page_intro 
            ?: "Fast, private, and 100% free online {$tool->label} utility running directly in your web browser."));

        // Clean plain text from description (in case it contains HTML)
        $cleanDesc = trim(strip_tags($description));
        if (mb_strlen($cleanDesc) > 300) {
            $cleanDesc = mb_substr($cleanDesc, 0, 297) . '...';
        }

        $graph = [];

        // 1. WebApplication Schema
        $webApp = [
            '@type' => 'WebApplication',
            '@id' => $canonical . '#webapp',
            'url' => $canonical,
            'name' => $tool->label,
            'applicationCategory' => $appCategory,
            'operatingSystem' => 'All (Web Browser, Windows, Mac, Linux, iOS, Android)',
            'browserRequirements' => 'Requires JavaScript. Requires HTML5.',
            'description' => $cleanDesc,
            'inLanguage' => 'en-US',
            'isAccessibleForFree' => true,
            'datePublished' => $tool->created_at?->toIso8601String(),
            'dateModified' => $tool->updated_at?->toIso8601String(),
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
                'availability' => 'https://schema.org/InStock',
            ],
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Free Online Convert',
                'url' => url('/'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => url('/favicon.png'),
                    'width' => 512,
                    'height' => 512,
                ],
            ],
            'author' => [
                '@type' => 'Person',
                'name' => 'Urraish Raza',
                'url' => url('/about'),
            ],
        ];

        if (! empty($tool->feature_image_path)) {
            $webApp['image'] = asset($tool->feature_image_path);
        }

        $graph[] = $webApp;

        // 2. HowTo Schema (if steps exist)
        $howSteps = is_array($tool->page_how_steps) ? $tool->page_how_steps : [];
        if (! empty($howSteps)) {
            $stepsList = [];
            foreach ($howSteps as $index => $step) {
                $stepTitle = trim((string) ($step['title'] ?? ''));
                $stepDesc = trim((string) ($step['description'] ?? ''));
                if ($stepTitle !== '' || $stepDesc !== '') {
                    $stepsList[] = [
                        '@type' => 'HowToStep',
                        'position' => $index + 1,
                        'name' => $stepTitle ?: "Step " . ($index + 1),
                        'text' => $stepDesc ?: $stepTitle,
                        'url' => $canonical . '#step-' . ($index + 1),
                    ];
                }
            }

            if (! empty($stepsList)) {
                $graph[] = [
                    '@type' => 'HowTo',
                    '@id' => $canonical . '#howto',
                    'name' => $tool->page_how_heading ?: "How to use {$tool->label} online",
                    'description' => "Easy step-by-step guide to using {$tool->label} online for free without any downloads.",
                    'step' => $stepsList,
                ];
            }
        }

        // 3. FAQPage Schema (if FAQs exist)
        $faqs = is_array($tool->page_faqs) ? $tool->page_faqs : [];
        if (! empty($faqs)) {
            $faqEntities = [];
            foreach ($faqs as $faq) {
                $q = trim((string) ($faq['question'] ?? ''));
                $a = trim((string) ($faq['answer'] ?? ''));
                if ($q !== '' && $a !== '') {
                    $faqEntities[] = [
                        '@type' => 'Question',
                        'name' => $q,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $a,
                        ],
                    ];
                }
            }

            if (! empty($faqEntities)) {
                $graph[] = [
                    '@type' => 'FAQPage',
                    '@id' => $canonical . '#faq',
                    'mainEntity' => $faqEntities,
                ];
            }
        }

        // 4. BreadcrumbList Schema
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $platformName,
                    'item' => url('/' . $platformKey),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $tool->label,
                    'item' => $canonical,
                ],
            ],
        ];

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Generate JSON-LD Schema markup for a Category / Platform.
     */
    public function generateCategorySchema(Platform $category): string
    {
        $catKey = $category->key;
        $catLabel = $category->label ?: ucfirst($catKey);
        $canonical = $category->seo_canonical_url ?: url('/' . $catKey);

        $description = $category->seo_description 
            ?: ($category->description 
            ?: ($category->page_intro 
            ?: "Explore fast, accurate, and 100% free online {$catLabel} on Free Online Convert."));

        $cleanDesc = trim(strip_tags($description));
        if (mb_strlen($cleanDesc) > 300) {
            $cleanDesc = mb_substr($cleanDesc, 0, 297) . '...';
        }

        $tools = $category->tools()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get(['slug', 'label', 'description']);

        $graph = [];

        // 1. CollectionPage Schema
        $graph[] = [
            '@type' => 'CollectionPage',
            '@id' => $canonical . '#collection',
            'url' => $canonical,
            'name' => $category->page_title ?: "{$catLabel} - Free Online Tools Suite",
            'description' => $cleanDesc,
            'inLanguage' => 'en-US',
            'datePublished' => $category->created_at?->toIso8601String(),
            'dateModified' => $category->updated_at?->toIso8601String(),
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'Free Online Convert',
                'url' => url('/'),
            ],
            'about' => [
                '@type' => 'Thing',
                'name' => $catLabel,
            ],
        ];

        // 2. ItemList Schema for category tools
        if ($tools->isNotEmpty()) {
            $items = [];
            $displayTools = $tools->take(50);
            foreach ($displayTools as $index => $t) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $t->label,
                    'url' => url('/' . $t->slug),
                ];
            }

            $graph[] = [
                '@type' => 'ItemList',
                '@id' => $canonical . '#itemlist',
                'name' => "{$catLabel} Tools Directory",
                'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
                'numberOfItems' => $tools->count(),
                'itemListElement' => $items,
            ];
        }

        // 3. FAQPage Schema if FAQ content exists
        $faqHtml = (string) ($category->faq_content ?? '');
        if ($faqHtml !== '') {
            $faqs = $this->extractFaqsFromHtml($faqHtml);
            if (! empty($faqs)) {
                $faqEntities = [];
                foreach ($faqs as $faq) {
                    $faqEntities[] = [
                        '@type' => 'Question',
                        'name' => $faq['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $faq['answer'],
                        ],
                    ];
                }
                $graph[] = [
                    '@type' => 'FAQPage',
                    '@id' => $canonical . '#faq',
                    'mainEntity' => $faqEntities,
                ];
            }
        }

        // 4. BreadcrumbList Schema
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => url('/'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $catLabel,
                    'item' => $canonical,
                ],
            ],
        ];

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];

        return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Bulk generate and save Schema markup for all tools.
     */
    public function generateAllToolsSchema(bool $overwrite = true): int
    {
        $query = Tool::query()->with('platform');
        if (! $overwrite) {
            $query->where(function ($q) {
                $q->whereNull('schema_markup')->orWhere('schema_markup', '');
            });
        }

        $count = 0;
        $query->chunk(50, function ($tools) use (&$count) {
            foreach ($tools as $tool) {
                $schema = $this->generateToolSchema($tool);
                $tool->update(['schema_markup' => $schema]);
                $count++;
            }
        });

        return $count;
    }

    /**
     * Bulk generate and save Schema markup for all categories.
     */
    public function generateAllCategoriesSchema(bool $overwrite = true): int
    {
        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
            'images',
        ];

        $query = Platform::query()->whereNotIn('key', $removedPlatformKeys);
        if (! $overwrite) {
            $query->where(function ($q) {
                $q->whereNull('schema_markup')->orWhere('schema_markup', '');
            });
        }

        $count = 0;
        $categories = $query->get();
        foreach ($categories as $cat) {
            $schema = $this->generateCategorySchema($cat);
            $cat->update(['schema_markup' => $schema]);
            $count++;
        }

        \Illuminate\Support\Facades\Cache::forget('global_platforms_data');
        \Illuminate\Support\Facades\Cache::forget('nav_platforms_data');

        return $count;
    }

    /**
     * Generate JSON-LD Schema markup for a Page.
     */
     public function generatePageSchema(Page $page): string
     {
         $slug = $page->slug;
         $name = $page->name ?: ucfirst($slug);
         $canonical = $page->seo_canonical_url ?: $page->url;

         $description = $page->seo_description 
             ?: ($page->description 
             ?: "Official {$name} page for Free Online Convert.");

         $cleanDesc = trim(strip_tags($description));
         if (mb_strlen($cleanDesc) > 300) {
             $cleanDesc = mb_substr($cleanDesc, 0, 297) . '...';
         }

         $graph = [];

         $orgSameAs = array_values(array_filter([
             'https://www.wikidata.org/wiki/Q1106',
             \App\Services\SettingService::get('social_youtube'),
             \App\Services\SettingService::get('social_instagram'),
             \App\Services\SettingService::get('social_facebook'),
             \App\Services\SettingService::get('social_tiktok'),
             \App\Services\SettingService::get('social_twitter'),
         ]));

         if ($slug === 'home') {
             // Home Page Schema
             $graph[] = [
                 '@type' => 'WebSite',
                 '@id' => url('/') . '#website',
                 'url' => url('/'),
                 'name' => 'Free Online Convert',
                 'description' => $cleanDesc,
                 'potentialAction' => [
                     '@type' => 'SearchAction',
                     'target' => url('/search?q={search_term_string}'),
                     'query-input' => 'required name=search_term_string',
                 ],
             ];

             $graph[] = [
                 '@type' => 'Organization',
                 '@id' => url('/') . '#organization',
                 'name' => 'Free Online Convert',
                 'url' => url('/'),
                 'logo' => [
                     '@type' => 'ImageObject',
                     'url' => url('/favicon.png'),
                 ],
                 'description' => 'Fast, private, and 100% free browser-based online tools, calculators, and converters.',
                 'sameAs' => $orgSameAs,
             ];

             $graph[] = [
                 '@type' => 'WebPage',
                 '@id' => $canonical . '#webpage',
                 'url' => $canonical,
                 'name' => $page->seo_title ?: 'Free Online Convert - Fast, Secure & Free Online File Converters, Tools & Calculators',
                 'description' => $cleanDesc,
                 'isPartOf' => [
                     '@type' => 'WebSite',
                     'name' => 'Free Online Convert',
                     'url' => url('/'),
                 ],
                 'inLanguage' => 'en-US',
             ];
         } elseif ($slug === 'about') {
             // About Us Page Schema
             $graph[] = [
                 '@type' => 'AboutPage',
                 '@id' => $canonical . '#aboutpage',
                 'url' => $canonical,
                 'name' => $page->seo_title ?: 'About Us - Free Online Convert',
                 'description' => $cleanDesc,
                 'inLanguage' => 'en-US',
                 'mainEntity' => [
                     '@type' => 'Organization',
                     'name' => 'Free Online Convert',
                     'url' => url('/'),
                     'logo' => url('/favicon.png'),
                     'description' => $cleanDesc,
                     'sameAs' => $orgSameAs,
                 ],
             ];

             $graph[] = [
                 '@type' => 'BreadcrumbList',
                 '@id' => $canonical . '#breadcrumb',
                 'itemListElement' => [
                     [
                         '@type' => 'ListItem',
                         'position' => 1,
                         'name' => 'Home',
                         'item' => url('/'),
                     ],
                     [
                         '@type' => 'ListItem',
                         'position' => 2,
                         'name' => 'About Us',
                         'item' => $canonical,
                     ],
                 ],
             ];
         } elseif ($slug === 'contact') {
             // Contact Us Page Schema
             $graph[] = [
                 '@type' => 'ContactPage',
                 '@id' => $canonical . '#contactpage',
                 'url' => $canonical,
                 'name' => $page->seo_title ?: 'Contact Us - Free Online Convert',
                 'description' => $cleanDesc,
                 'inLanguage' => 'en-US',
                 'mainEntity' => [
                     '@type' => 'Organization',
                     'name' => 'Free Online Convert',
                     'url' => url('/'),
                     'contactPoint' => [
                         '@type' => 'ContactPoint',
                         'contactType' => 'customer support',
                         'email' => 'uraza095@gmail.com',
                         'availableLanguage' => 'English',
                     ],
                 ],
             ];

             $graph[] = [
                 '@type' => 'BreadcrumbList',
                 '@id' => $canonical . '#breadcrumb',
                 'itemListElement' => [
                     [
                         '@type' => 'ListItem',
                         'position' => 1,
                         'name' => 'Home',
                         'item' => url('/'),
                     ],
                     [
                         '@type' => 'ListItem',
                         'position' => 2,
                         'name' => 'Contact Us',
                         'item' => $canonical,
                     ],
                 ],
             ];
         } elseif ($slug === 'blogs') {
             // Blogs Index Schema
             $graph[] = [
                 '@type' => 'Blog',
                 '@id' => $canonical . '#blog',
                 'url' => $canonical,
                 'name' => $page->seo_title ?: 'Free Online Convert Blog - Guides, Tutorials & News',
                 'description' => $cleanDesc,
                 'inLanguage' => 'en-US',
                 'publisher' => [
                     '@type' => 'Organization',
                     'name' => 'Free Online Convert',
                     'url' => url('/'),
                     'logo' => url('/favicon.png'),
                 ],
             ];

             $graph[] = [
                 '@type' => 'BreadcrumbList',
                 '@id' => $canonical . '#breadcrumb',
                 'itemListElement' => [
                     [
                         '@type' => 'ListItem',
                         'position' => 1,
                         'name' => 'Home',
                         'item' => url('/'),
                     ],
                     [
                         '@type' => 'ListItem',
                         'position' => 2,
                         'name' => 'Blog',
                         'item' => $canonical,
                     ],
                 ],
             ];
         } else {
             // Generic Page / Policy / Terms / Editorial Schema
             $graph[] = [
                 '@type' => 'WebPage',
                 '@id' => $canonical . '#webpage',
                 'url' => $canonical,
                 'name' => $page->seo_title ?: "{$name} - Free Online Convert",
                 'description' => $cleanDesc,
                 'inLanguage' => 'en-US',
                 'isPartOf' => [
                     '@type' => 'WebSite',
                     'name' => 'Free Online Convert',
                     'url' => url('/'),
                 ],
                 'publisher' => [
                     '@type' => 'Organization',
                     'name' => 'Free Online Convert',
                     'url' => url('/'),
                     'logo' => url('/favicon.png'),
                 ],
             ];

             $graph[] = [
                 '@type' => 'BreadcrumbList',
                 '@id' => $canonical . '#breadcrumb',
                 'itemListElement' => [
                     [
                         '@type' => 'ListItem',
                         'position' => 1,
                         'name' => 'Home',
                         'item' => url('/'),
                     ],
                     [
                         '@type' => 'ListItem',
                         'position' => 2,
                         'name' => $name,
                         'item' => $canonical,
                     ],
                 ],
             ];
         }

         $schema = [
             '@context' => 'https://schema.org',
             '@graph' => $graph,
         ];

         return json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
     }

    /**
     * Bulk generate and save Schema markup for all pages.
     */
    public function generateAllPagesSchema(bool $overwrite = true): int
    {
        $query = Page::query()->where('is_active', true);
        if (! $overwrite) {
            $query->where(function ($q) {
                $q->whereNull('schema_markup')->orWhere('schema_markup', '');
            });
        }

        $count = 0;
        $pages = $query->get();
        foreach ($pages as $page) {
            $schema = $this->generatePageSchema($page);
            $page->update(['schema_markup' => $schema]);
            $count++;
        }

        return $count;
    }

    /**
     * Helper to parse FAQs from HTML content
     */
    private function extractFaqsFromHtml(string $html): array
    {
        $faqs = [];
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $xpath = new \DOMXPath($dom);

        // Try headings + sibling p
        $headings = $xpath->query('//h2|//h3|//h4|//strong');
        if ($headings && $headings->length > 0) {
            foreach ($headings as $h) {
                $q = trim($h->textContent);
                if (str_ends_with($q, '?') || str_starts_with(strtolower($q), 'how') || str_starts_with(strtolower($q), 'what') || str_starts_with(strtolower($q), 'is ') || str_starts_with(strtolower($q), 'can ')) {
                    $next = $h->nextSibling;
                    while ($next && ($next->nodeType !== XML_ELEMENT_NODE || trim($next->textContent) === '')) {
                        $next = $next->nextSibling;
                    }
                    if ($next) {
                        $a = trim($next->textContent);
                        if ($a !== '') {
                            $faqs[] = [
                                'question' => $q,
                                'answer' => $a,
                            ];
                        }
                    }
                }
            }
        }

        return $faqs;
    }
}
