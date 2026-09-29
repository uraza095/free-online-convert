<?php

namespace App\Services;

class CategorySubcategoriesService
{
    /**
     * Map category key and tools into structured subcategories.
     *
     * @param string $categoryKey
     * @param array $allTools List of ['slug' => ..., 'label' => ...]
     * @return array
     */
    public static function getSubcategoriesForCategory(string $categoryKey, array $allTools): array
    {
        $definitions = self::getSubcategoryDefinitions($categoryKey);
        if (empty($definitions)) {
            return [];
        }

        $toolsBySlug = [];
        foreach ($allTools as $t) {
            $slug = (string) ($t['slug'] ?? '');
            if ($slug !== '') {
                $toolsBySlug[$slug] = $t;
            }
        }

        $assignedSlugs = [];
        $subcategories = [];

        foreach ($definitions as $def) {
            $matchedTools = [];
            $patterns = $def['patterns'] ?? [];
            $explicitSlugs = $def['slugs'] ?? [];

            // Match explicit slugs first
            foreach ($explicitSlugs as $es) {
                if (isset($toolsBySlug[$es]) && !isset($assignedSlugs[$es])) {
                    $matchedTools[] = $toolsBySlug[$es];
                    $assignedSlugs[$es] = true;
                }
            }

            // Match wildcard patterns
            foreach ($toolsBySlug as $slug => $tool) {
                if (isset($assignedSlugs[$slug])) {
                    continue;
                }
                foreach ($patterns as $pattern) {
                    if (fnmatch($pattern, $slug) || str_contains($slug, $pattern)) {
                        $matchedTools[] = $tool;
                        $assignedSlugs[$slug] = true;
                        break;
                    }
                }
            }

            if (!empty($matchedTools)) {
                $subcategories[] = [
                    'name' => $def['name'],
                    'slug' => $def['slug'],
                    'tools' => $matchedTools,
                ];
            }
        }

        // Catch any remaining unassigned tools in an "Other / General" subcategory
        $remainingTools = [];
        foreach ($toolsBySlug as $slug => $tool) {
            if (!isset($assignedSlugs[$slug])) {
                $remainingTools[] = $tool;
            }
        }

        if (!empty($remainingTools)) {
            $subcategories[] = [
                'name' => 'More ' . ucwords(str_replace('-', ' ', $categoryKey)) . ' Tools',
                'slug' => 'other-' . $categoryKey . '-tools',
                'tools' => $remainingTools,
            ];
        }

        return $subcategories;
    }

    /**
     * Subcategory taxonomies for every platform.
     */
    public static function getSubcategoryDefinitions(string $categoryKey): array
    {
        $all = [
            'health-and-fitness-calculators' => [
                [
                    'name' => 'Body Composition & Weight Calculators',
                    'slug' => 'body-composition-weight',
                    'patterns' => [
                        '*bmi*', '*body-fat*', '*ideal-weight*', '*healthy-weight*', '*target-weight*',
                        '*weight-loss*', '*weight-gain*', '*body-proportion*', '*lean-body-mass*',
                        '*muscle-mass*', '*body-surface-area*', '*wrist-size*', '*waist-to-*'
                    ],
                ],
                [
                    'name' => 'Calories, Diet & Nutrition Calculators',
                    'slug' => 'calories-diet-nutrition',
                    'patterns' => [
                        '*calorie*', '*bmr*', '*tdee*', '*protein*', '*macro*', '*fat-intake*', '*water-intake*'
                    ],
                ],
                [
                    'name' => 'Pregnancy, Fertility & Baby Calculators',
                    'slug' => 'pregnancy-fertility-baby',
                    'patterns' => [
                        '*pregnancy*', '*conception*', '*ovulation*', '*period*', '*baby-age*'
                    ],
                ],
                [
                    'name' => 'Workout, Fitness & Athletic Performance',
                    'slug' => 'workout-fitness-performance',
                    'patterns' => [
                        '*pace*', '*running*', '*walking*', '*cycling*', '*swimming*', '*workout*',
                        '*training-load*', '*cardio-fitness*', '*one-rep-max*', '*heart-rate*', '*fitness*'
                    ],
                ],
                [
                    'name' => 'Sleep, Bedtime & Rest Calculators',
                    'slug' => 'sleep-bedtime-recovery',
                    'patterns' => [
                        '*sleep*', '*bedtime*'
                    ],
                ],
            ],

            'calculator' => [
                [
                    'name' => 'Financial Calculators',
                    'slug' => 'financial-calculators',
                    'patterns' => [
                        '*mortgage*', '*refinance*', '*auto-loan*', '*lease*', '*personal-loan*', '*loan*', '*payment*', '*amortiz*', '*emi*', '*repay*', '*interest*', '*retirement*', '*401k*', '*pension*', '*annuity*', '*credit-card*', '*credit-cards*', '*debt*', '*student*', '*college*', '*cd-calculator*', '*bond*', '*fund*', '*roth*', '*ira*', '*rmd*', '*vat*', '*depreciation*', '*average-return*', '*social-security*', '*investment*', '*savings*', '*inflation*', '*finance-calculator*', '*salary-calculator*', '*afford*', '*currency*', '*marriage*', '*income-tax*', '*sales-tax*', '*estate*', '*inheritance*', '*split-bill*', '*rent*'
                    ],
                ],
                [
                    'name' => 'Investment, Retirement & Wealth Growth',
                    'slug' => 'investment-retirement',
                    'patterns' => [
                        '*investment*', '*stock*', '*dividend*', '*retirement*', '*compound-interest*',
                        '*simple-interest*', '*interest-rate*', '*savings*', '*average-return*', '*fire*'
                    ],
                ],
                [
                    'name' => 'Salary, Tax & Business Financials',
                    'slug' => 'salary-tax-business',
                    'patterns' => [
                        '*salary*', '*paycheck*', '*budget*', '*hourly*', '*overtime*', '*income-tax*', '*tax*', '*sales-tax*',
                        '*vat*', '*depreciation*', '*profit*', '*margin*', '*markup*', '*discount*', '*break-even*'
                    ],
                ],
                [
                    'name' => 'Scientific & Engineering Calculators',
                    'slug' => 'scientific-calculators',
                    'patterns' => [
                        '*scientific*', '*binary*', '*hex*', '*half-life*', '*exponent*', '*logarithm*', '*square-root*', '*cube-root*'
                    ],
                ],
                [
                    'name' => 'Math, Algebra & Statistics',
                    'slug' => 'math-algebra-statistics',
                    'patterns' => [
                        '*percentage*', '*percent*', '*fraction*', '*decimal*', '*ratio*', '*proportion*',
                        '*average*', '*mean-median*', '*standard-deviation*', '*statistics*', '*probability*',
                        '*algebra*', '*linear-equation*', '*quadratic*', '*equation-solver*',
                        '*basic-calculator*', '*sequence*', '*pythagorean*', '*prime-number*',
                        '*permutation*', '*combination*', '*factorial*', '*gcf*', '*lcm*', '*slope*', '*sample*'
                    ],
                ],
                [
                    'name' => 'Geometry, Area & Volume Calculators',
                    'slug' => 'geometry-volume',
                    'patterns' => [
                        '*triangle*', '*circle*', '*area-calculator*', '*perimeter*', '*volume-calculator*',
                        '*surface-area*', '*cbm*', '*cubic-feet*', '*cubic-yards*', '*distance-calculator*',
                        '*midpoint*', '*geometry*'
                    ],
                ],
                [
                    'name' => 'Time, Date & Calendar Calculators',
                    'slug' => 'time-date-calendar',
                    'patterns' => [
                        '*age-calculator*', '*birthday*', '*date*', '*time*', '*hours*', '*days*',
                        '*weeks*', '*months*', '*business-days*'
                    ],
                ],
            ],

            'construction' => [
                [
                    'name' => 'Concrete, Cement & Foundations',
                    'slug' => 'concrete-cement-foundations',
                    'patterns' => [
                        '*concrete*', '*cement*', '*sand*', '*aggregate*', '*soil*', '*gravel*', '*mulch*'
                    ],
                ],
                [
                    'name' => 'Masonry, Brick & Wall Framing',
                    'slug' => 'masonry-brick-walls',
                    'patterns' => [
                        '*brick*', '*block*', '*mortar*', '*plaster*', '*area-of-wall*'
                    ],
                ],
                [
                    'name' => 'Tiles, Flooring & Interior Surfaces',
                    'slug' => 'tiles-flooring-interior',
                    'patterns' => [
                        '*tile*', '*grout*', '*flooring*', '*drywall*', '*gypsum*', '*insulation*', '*paint*', '*wallpaper*'
                    ],
                ],
                [
                    'name' => 'Roofing, Stairs & Carpentry',
                    'slug' => 'roofing-stairs-carpentry',
                    'patterns' => [
                        '*roof*', '*gutter*', '*stair*', '*lumber*', '*board-foot*'
                    ],
                ],
                [
                    'name' => 'Electrical, Power & Voltage Engineering',
                    'slug' => 'electrical-power-engineering',
                    'patterns' => [
                        '*electrical*', '*voltage*', '*current*', '*resistance*', '*ohms*', '*wattage*'
                    ],
                ],
            ],

            'converter' => [
                [
                    'name' => 'Length & Distance Converters',
                    'slug' => 'length-distance',
                    'patterns' => [
                        '*mile*', '*yard*', '*meter*', '*centimeter*', '*inch*', '*foot*', '*feet*', '*length*', '*distance*', '*cm-*', '*mm-*'
                    ],
                ],
                [
                    'name' => 'Weight & Mass Converters',
                    'slug' => 'weight-mass',
                    'patterns' => [
                        '*kilogram*', '*pound*', '*gram*', '*ounce*', '*stone*', '*ton*', '*weight-converter*', '*mass-converter*', '*kg-*'
                    ],
                ],
                [
                    'name' => 'Volume & Liquid Converters',
                    'slug' => 'volume-converters',
                    'patterns' => [
                        '*liter*', '*gallon*', '*quart*', '*cup*', '*milliliter*', '*volume-converter*'
                    ],
                ],
                [
                    'name' => 'Digital, Data & Bandwidth Converters',
                    'slug' => 'digital-data-converters',
                    'patterns' => [
                        '*byte*', '*bit*', '*kb*', '*mb*', '*gb*', '*tb*', '*pb*', '*mbps*', '*data-*'
                    ],
                ],
                [
                    'name' => 'Time, Date & Timezone Converters',
                    'slug' => 'time-date',
                    'patterns' => [
                        '*hour*', '*minute*', '*second*', '*day*', '*week*', '*month*', '*year*', '*time-converter*', '*time-zone*', '*timestamp*', '*date-format*'
                    ],
                ],
                [
                    'name' => 'Engineering, Physics & Science Converters',
                    'slug' => 'engineering-science',
                    'patterns' => [
                        '*speed*', '*pressure*', '*energy*', '*power-converter*', '*force*', '*torque*', '*frequency*', '*angle*', '*acceleration*', '*density*', '*fuel-economy*'
                    ],
                ],
                [
                    'name' => 'Numbers, Math & Base Converters',
                    'slug' => 'numbers-math',
                    'patterns' => [
                        '*number*', '*base-converter*', '*binary*', '*decimal*', '*hexadecimal*', '*fraction*', '*percentage-to*', '*unit-converter*'
                    ],
                ],
                [
                    'name' => 'Currency & Financial Converters',
                    'slug' => 'currency-finance-converters',
                    'patterns' => [
                        '*currency*', '*money*', '*exchange*'
                    ],
                ],
                [
                    'name' => 'Temperature & Color Space Converters',
                    'slug' => 'temperature-color',
                    'patterns' => [
                        '*temperature*', '*celsius*', '*fahrenheit*', '*kelvin*', '*hex-to-rgb*', '*rgb-to-hex*', '*cmyk-to-rgb*', '*color-temperature*'
                    ],
                ],
            ],

            'colors' => [
                [
                    'name' => 'Color Extractors & Image Pickers',
                    'slug' => 'extractors-pickers',
                    'patterns' => [
                        '*extractor*', '*picker*', '*dominant*', '*from-image*', '*website-color*', '*code-finder*'
                    ],
                ],
                [
                    'name' => 'Palette & Scheme Generators',
                    'slug' => 'palette-generators',
                    'patterns' => [
                        '*palette*', '*scheme*', '*harmony*', '*randomizer*', '*pastel*', '*neon*', '*vintage*', '*monochromatic*', '*complementary*', '*triadic*', '*tetradic*', '*analogous*'
                    ],
                ],
                [
                    'name' => 'Gradients & CSS Code Tools',
                    'slug' => 'gradients-css-code',
                    'patterns' => [
                        '*gradient*', '*css*', '*variable*', '*tailwind*', '*bootstrap*', '*flutter*', '*swift*', '*android*', '*token*', '*design-system*'
                    ],
                ],
                [
                    'name' => 'Contrast, Accessibility & Color Blindness',
                    'slug' => 'accessibility-contrast',
                    'patterns' => [
                        '*contrast*', '*accessibility*', '*wcag*', '*blindness*', '*difference*', '*luminance*', '*brightness*'
                    ],
                ],
                [
                    'name' => 'Color Conversions & Adjustments',
                    'slug' => 'color-adjustments',
                    'patterns' => [
                        '*cmyk*', '*rgb*', '*hex*', '*hsl*', '*alpha*', '*opacity*', '*shades*', '*tints*', '*tones*', '*light-to-dark*', '*dark-to-light*'
                    ],
                ],
            ],

            'png' => [
                [
                    'name' => 'Format Conversions (To / From PNG)',
                    'slug' => 'format-conversions',
                    'patterns' => [
                        '*-to-*', '*converter*', '*base64*'
                    ],
                ],
                [
                    'name' => 'Rotate, Flip, Resize & Cropping',
                    'slug' => 'resizing-cropping-rotation',
                    'patterns' => [
                        '*rotat*', '*flip*', '*resiz*', '*crop*', '*dimension*', '*pixel*', '*inch*', '*scale*', '*splitter*', '*merger*', '*combiner*', '*tiler*', '*joiner*'
                    ],
                ],
                [
                    'name' => 'Compression, Quality & Optimization',
                    'slug' => 'compression-optimization',
                    'patterns' => [
                        '*quality*', '*optimiz*', '*compress*', '*reduce*', '*size*'
                    ],
                ],
                [
                    'name' => 'Transparency, Background & Alpha Tools',
                    'slug' => 'transparency-background',
                    'patterns' => [
                        '*transparent*', '*background*', '*alpha*', '*overlay*', '*watermark*', '*border*', '*round-corners*'
                    ],
                ],
                [
                    'name' => 'Effects, Filters, Color & Analysis',
                    'slug' => 'effects-filters-metadata',
                    'patterns' => [
                        '*blur*', '*filter*', '*grayscale*', '*black-and-white*', '*pixel-art*', '*palette*', '*color*', '*viewer*', '*metadata*', '*validator*', '*analyzer*', '*hash*', '*header*', '*integrity*'
                    ],
                ],
            ],

            'pdf' => [
                [
                    'name' => 'PDF Conversion Tools',
                    'slug' => 'pdf-conversions',
                    'patterns' => [
                        '*pdf-to-*'
                    ],
                ],
                [
                    'name' => 'PDF Organization & Editing',
                    'slug' => 'pdf-organization-editing',
                    'patterns' => [
                        '*merge*', '*split*', '*compress*', '*watermark*', '*protect*', '*sign*'
                    ],
                ],
            ],

            'tiktok' => [
                [
                    'name' => 'Analytics & Revenue Calculators',
                    'slug' => 'analytics-calculators',
                    'slugs' => [
                        'tiktok-coin-calculator',
                        'tiktok-gift-calculator',
                        'tiktok-ads-cost-calculator',
                        'tiktok-viral-score-calculator',
                        'tiktok-money-calculator',
                        'tiktok-live-earnings-calculator',
                        'tiktok-creator-earnings-calculator',
                        'tiktok-affiliate-earnings-calculator',
                        'tiktok-rpm-calculator',
                        'tiktok-cpm-calculator',
                        'tiktok-engagement-rate-calculator',
                        'tiktok-view-rate-calculator',
                        'tiktok-like-ratio-calculator',
                        'tiktok-followers-growth-calculator',
                        'tiktok-post-time-calculator',
                        'tiktok-video-length-calculator',
                    ],
                    'patterns' => [
                        '*calculator*', '*rate*', '*ratio*', '*growth*'
                    ],
                ],
                [
                    'name' => 'Scripts, Hooks & Content Generators',
                    'slug' => 'scripts-hooks-generators',
                    'slugs' => [
                        'tiktok-script-writer',
                        'tiktok-hook-generator',
                        'tiktok-video-ideas-generator',
                        'tiktok-affiliate-script-generator',
                        'tiktok-product-description-generator',
                        'tiktok-transcript-generator',
                        'tiktok-comment-generator',
                        'tiktok-random-comment-picker',
                    ],
                    'patterns' => [
                        '*script*', '*hook*', '*video-ideas*', '*caption*', '*comment*', '*transcript*'
                    ],
                ],
                [
                    'name' => 'Profile, Usernames & Styling Tools',
                    'slug' => 'profile-usernames-fonts',
                    'slugs' => [
                        'tiktok-username-generator',
                        'tiktok-username-checker',
                        'tiktok-stylish-name-generator',
                        'tiktok-shop-name-generator',
                        'tiktok-bio-generator',
                        'tiktok-font-generator',
                        'tiktok-fancy-text-generator',
                        'tiktok-emoji-generator',
                    ],
                    'patterns' => [
                        '*username*', '*name*', '*bio*', '*font*', '*text*', '*emoji*', '*shop*'
                    ],
                ],
                [
                    'name' => 'Hashtag & Keyword Research',
                    'slug' => 'hashtags-keywords',
                    'slugs' => [
                        'tiktok-hashtag-generator',
                        'tiktok-hashtag-analyzer',
                        'tiktok-hashtag-counter',
                    ],
                    'patterns' => [
                        '*hashtag*'
                    ],
                ],
            ],

            'instagram' => [
                [
                    'name' => 'Earnings & Growth Calculators',
                    'slug' => 'earnings-growth-calculators',
                    'patterns' => [
                        '*calculator*', '*rate*', '*ratio*', '*growth*'
                    ],
                ],
                [
                    'name' => 'Reels, Posts & Content Scripts',
                    'slug' => 'reels-content-scripts',
                    'patterns' => [
                        '*reel*', '*post-generator*', '*content-idea*', '*hook*', '*caption*'
                    ],
                ],
                [
                    'name' => 'Bio, Fonts & Profile Aesthetics',
                    'slug' => 'bio-fonts-profile',
                    'patterns' => [
                        '*bio*', '*font*', '*fancy-text*', '*stylish*', '*username*'
                    ],
                ],
                [
                    'name' => 'Hashtag & Keyword Finders',
                    'slug' => 'hashtags-keywords',
                    'patterns' => [
                        '*hashtag*', '*keyword*'
                    ],
                ],
            ],

            'youtube' => [
                [
                    'name' => 'Revenue & Channel Metrics Calculators',
                    'slug' => 'revenue-channel-metrics',
                    'patterns' => [
                        '*calculator*', '*view-rate*', '*ctr*', '*cpm*', '*earnings*'
                    ],
                ],
                [
                    'name' => 'SEO, Titles & Tag Generators',
                    'slug' => 'seo-titles-tags',
                    'patterns' => [
                        '*seo*', '*title*', '*tag*', '*hashtag*', '*description*', '*score*'
                    ],
                ],
                [
                    'name' => 'Scripts, Ideas & Content Creation',
                    'slug' => 'scripts-ideas-content',
                    'patterns' => [
                        '*script*', '*idea*', '*hook*', '*intro*', '*outro*', '*cta*', '*outline*', '*summary*', '*timestamp*'
                    ],
                ],
                [
                    'name' => 'Channel Branding & Comments',
                    'slug' => 'branding-comments',
                    'patterns' => [
                        '*channel-name*', '*bio*', '*comment*', '*picker*'
                    ],
                ],
            ],

            'twitter' => [
                [
                    'name' => 'Monetization & Ad Calculators',
                    'slug' => 'monetization-calculators',
                    'patterns' => [
                        '*calculator*', '*cpm*', '*earnings*', '*cost*'
                    ],
                ],
                [
                    'name' => 'Tweets, Threads & Content Creation',
                    'slug' => 'tweets-threads-content',
                    'patterns' => [
                        '*tweet*', '*thread*', '*caption*', '*idea*', '*calendar*', '*hook*', '*quote*'
                    ],
                ],
                [
                    'name' => 'Bio & Profile Growth Tools',
                    'slug' => 'bio-profile-growth',
                    'patterns' => [
                        '*bio*', '*username*', '*font*', '*text*', '*counter*'
                    ],
                ],
                [
                    'name' => 'Hashtag & Search Utilities',
                    'slug' => 'hashtags-utilities',
                    'patterns' => [
                        '*hashtag*', '*search*', '*user-id*'
                    ],
                ],
            ],

            'generator' => [
                [
                    'name' => 'AI Assistants & Creative Advisors',
                    'slug' => 'ai-assistants-advisors',
                    'patterns' => [
                        '*ai-*', '*advisor*', '*validator*', '*helper*'
                    ],
                ],
                [
                    'name' => 'Identity, Names & Text Generators',
                    'slug' => 'identity-names-text',
                    'patterns' => [
                        '*name*', '*address*', '*number*', '*phone*', '*emoji*', '*text-to-speech*', '*lorem*', '*password*', '*uuid*', '*qr*', '*word*'
                    ],
                ],
            ],

            'security-privacy' => [
                [
                    'name' => 'Encryption & Decryption Tools',
                    'slug' => 'encryption-decryption',
                    'patterns' => [
                        '*encrypt*', '*decrypt*', '*aes*', '*rsa*', '*pgp-encrypt*'
                    ],
                ],
                [
                    'name' => 'Keys, Signatures & Certificates',
                    'slug' => 'keys-signatures-certificates',
                    'patterns' => [
                        '*key*', '*sign*', '*certificate*', '*ssh*'
                    ],
                ],
                [
                    'name' => 'Encoding, Hashes & Tokens',
                    'slug' => 'encoding-hashes-tokens',
                    'patterns' => [
                        '*hash*', '*hmac*', '*jwt*', '*base64*'
                    ],
                ],
            ],
        ];

        return $all[$categoryKey] ?? [];
    }
}