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

                    $tool->fill([
                        'description'            => $content['description'],
                        'page_intro'             => $content['page_intro'],
                        'page_title'             => $content['page_title'],
                        'seo_title'              => $content['seo_title'],
                        'seo_description'        => $content['seo_description'],
                        'seo_keywords'           => $content['seo_keywords'],
                        'og_title'               => $content['og_title'],
                        'og_description'         => $content['og_description'],
                        'twitter_title'          => $content['twitter_title'],
                        'twitter_description'    => $content['twitter_description'],
                        'page_how_heading'      => $content['page_how_heading'],
                        'page_how_steps'        => $content['page_how_steps'],
                        'page_features_heading' => $content['page_features_heading'],
                        'page_features'         => $content['page_features'],
                        'page_faq_heading'      => $content['page_faq_heading'],
                        'page_faqs'             => $content['page_faqs'],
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
}
