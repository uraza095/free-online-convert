<?php

namespace App\Console\Commands;

use App\Models\Tool;
use App\Services\UgcContentGenerator;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('tools:generate-ugc-content {--category= : Only process tools in this platform key} {--force : Overwrite existing content} {--limit= : Limit number of tools to process}')]
#[Description('Generate UGC-style content (articles, SEO fields, FAQs, features) for all tools')]
class GenerateUgcContentCommand extends Command
{
    protected int $updated = 0;
    protected int $skipped = 0;
    protected int $errors = 0;

    /**
     * Character replacements for MySQL charset compatibility.
     * Converts non-ASCII UTF-8 characters to ASCII equivalents so they
     * work with MySQL columns that use latin1 or utf8 (3-byte) charset.
     */
    private const CHAR_REPLACEMENTS = [
        "\xE2\x80\x94" => '-',    // em dash —
        "\xE2\x80\x93" => '-',    // en dash –
        "\xE2\x80\x99" => "'",    // right single quote '
        "\xE2\x80\x98" => "'",    // left single quote '
        "\xE2\x80\x9D" => '"',    // right double quote "
        "\xE2\x80\x9C" => '"',    // left double quote "
        "\xE2\x80\xA6" => '...',  // horizontal ellipsis …
        "\xC2\xA0"     => ' ',    // non-breaking space
        "\xE2\x80\xA2" => '*',    // bullet •
        "\xE2\x86\x92" => '->',   // right arrow →
        "\xC3\x97"     => 'x',    // multiplication sign ×
        "\xC2\xB0"     => ' degrees', // degree sign °
        "\xC2\xB1"     => '+/-',  // plus-minus sign ±
        "\xC2\xB2"     => '2',    // superscript two ²
        "\xC2\xB3"     => '3',    // superscript three ³
        "\xC2\xBC"     => '1/4',  // vulgar fraction one quarter ¼
        "\xC2\xBD"     => '1/2',  // vulgar fraction one half ½
        "\xC2\xBE"     => '3/4',  // vulgar fraction three quarters ¾
        "\xE2\x89\xA4" => '<=',   // less-than or equal to ≤
        "\xE2\x89\xA5" => '>=',   // greater-than or equal to ≥
        "\xE2\x88\x9A" => 'sqrt', // square root √
        "\xCF\x80"     => 'pi',   // greek pi π
        "\xC2\xB5"     => 'u',    // micro sign µ
    ];

    public function handle(): int
    {
        $category = $this->option('category');
        $force = (bool) $this->option('force');
        $limit = $this->option('limit') ? (int) $this->option('limit') : null;

        $query = Tool::query()->with('platform');

        if ($category) {
            $query->whereHas('platform', function ($q) use ($category) {
                $q->where('key', $category);
            });
        }

        $total = $query->count();
        if ($total === 0) {
            $this->warn('No tools found matching the criteria.');
            return self::SUCCESS;
        }

        if ($limit && $limit < $total) {
            $total = $limit;
        }

        $this->info("Processing {$total} tools..." . ($force ? ' [FORCE MODE - overwriting existing content]' : ' [skipping tools with existing content]'));
        $this->newLine();

        $generator = new UgcContentGenerator();
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $query->chunkById(50, function ($tools) use ($generator, $force, $limit, $bar) {
            foreach ($tools as $tool) {
                if ($limit && $this->updated + $this->skipped >= $limit) {
                    return false;
                }

                $bar->advance();

                try {
                    // Skip tools that already have content unless --force is set
                    if (!$force && !empty($tool->description) && strlen(trim(strip_tags($tool->description))) >= 80) {
                        $this->skipped++;
                        continue;
                    }

                    $content = $generator->generateForTool($tool);

                    // Sanitize all string values to be MySQL-charset-safe
                    $tool->fill([
                        'description'            => $this->sanitize($content['description']),
                        'page_intro'             => $this->sanitize($content['page_intro']),
                        'page_title'             => $this->sanitize($content['page_title']),
                        'seo_title'              => $this->sanitize($content['seo_title']),
                        'seo_description'        => $this->sanitize($content['seo_description']),
                        'seo_keywords'           => $this->sanitize($content['seo_keywords']),
                        'og_title'               => $this->sanitize($content['og_title']),
                        'og_description'         => $this->sanitize($content['og_description']),
                        'twitter_title'          => $this->sanitize($content['twitter_title']),
                        'twitter_description'    => $this->sanitize($content['twitter_description']),
                        'page_how_heading'      => $this->sanitize($content['page_how_heading']),
                        'page_how_steps'        => $this->sanitizeArray($content['page_how_steps']),
                        'page_features_heading' => $this->sanitize($content['page_features_heading']),
                        'page_features'         => $this->sanitizeArray($content['page_features']),
                        'page_faq_heading'      => $this->sanitize($content['page_faq_heading']),
                        'page_faqs'             => $this->sanitizeArray($content['page_faqs']),
                    ]);
                    $tool->save();

                    $this->updated++;
                } catch (\Throwable $e) {
                    $this->errors++;
                    $this->newLine();
                    $this->error("Error processing tool ID {$tool->id} ({$tool->slug}): {$e->getMessage()}");
                }
            }
        });

        $bar->finish();
        $this->newLine(2);

        $this->info("Done! Updated: {$this->updated} | Skipped: {$this->skipped} | Errors: {$this->errors}");

        return $this->errors > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Sanitize a string by replacing non-ASCII UTF-8 characters with ASCII equivalents.
     */
    private function sanitize(string $value): string
    {
        // First do targeted replacements for known multibyte chars
        $value = strtr($value, self::CHAR_REPLACEMENTS);

        // Then strip any remaining non-ASCII characters
        $value = preg_replace('/[\x80-\xFF]/', '', $value);

        return $value;
    }

    /**
     * Recursively sanitize all string values in an array (for JSON fields like page_faqs).
     */
    private function sanitizeArray(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $result[$key] = $this->sanitize($value);
            } elseif (is_array($value)) {
                $result[$key] = $this->sanitizeArray($value);
            } else {
                $result[$key] = $value;
            }
        }
        return $result;
    }
}
