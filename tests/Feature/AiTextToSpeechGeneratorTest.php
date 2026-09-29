<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiTextToSpeechGeneratorTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_text_to_speech_generator_renders_with_seo_metadata_long_tail_h2s_faqs_and_cross_links(): void
    {
        $this->seed();

        $response = $this->get('/ai-text-to-speech-generator');

        $response->assertStatus(200);

        // SEO Title & Description
        $response->assertSee('Free AI Text to Speech Generator (No Signup) - Realistic Voices', false);
        $response->assertSee('Convert text to realistic AI speech for free with no signup', false);

        // Main H1 & Badges
        $response->assertSee('Free AI Text to Speech Generator (No Signup Required)', false);
        $response->assertSee('Updated September 2026', false);
        $response->assertSee('100% Free &bull; No Signup', false);

        // Targeted Long-Tail H2s
        $response->assertSee('Free AI Text to Speech with No Signup or Account Required', false);
        $response->assertSee('Realistic AI Voice Generator for YouTube Videos, Shorts &amp; TikTok', false);
        $response->assertSee('Text to Speech for Students: Study Notes, Dyslexia &amp; Audiobooks', false);
        $response->assertSee('Natural Neural Voices &amp; Custom Audio Pacing Controls', false);

        // Sample Prompt Presets
        $response->assertSee('YouTube Intro', false);
        $response->assertSee('Student Summary', false);
        $response->assertSee('Podcast Host', false);
        $response->assertSee('TikTok Hook', false);

        // 6 FAQs
        $response->assertSee('Is this AI text-to-speech generator completely free with no signup?', false);
        $response->assertSee('Can I use the generated voiceovers for monetized YouTube videos and commercial podcasts?', false);
        $response->assertSee('How do students use text to speech to study and retain information?', false);
        $response->assertSee('What audio formats and voice options are supported?', false);
        $response->assertSee('What is the maximum character limit per voice generation?', false);
        $response->assertSee('Does this tool work on mobile phones, tablets, and Chromebooks?', false);

        // Schema.org Structured Data
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('FAQPage', false);
        $response->assertSee('https://free-online-convert.com/ai-text-to-speech-generator', false);

        // Internal Links
        $response->assertSee('href="/ai-video-script-generator-for-creators"', false);
        $response->assertSee('href="/ai-study-buddy-homework-helper"', false);
        $response->assertSee('href="/generator"', false);
    }

    public function test_generator_hub_cross_links_to_ai_text_to_speech_generator(): void
    {
        $this->seed();

        $response = $this->get('/generator');
        $response->assertStatus(200);
        $response->assertSee('href="/ai-text-to-speech-generator"', false);
        $response->assertSee('href="/ai-video-script-generator-for-creators"', false);
    }
}
