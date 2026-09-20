<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class OpenGraphGeneratorController extends Controller
{
    /**
     * Fetch and extract existing Open Graph / Twitter tags from a live URL.
     */
    public function fetch(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2048',
        ]);

        $url = $request->input('url');

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36 FreeOnlineConvertSEO/1.0',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                ])
                ->get($url);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not fetch the URL. HTTP Status: ' . $response->status(),
                ], 400);
            }

            $html = $response->body();

            libxml_use_internal_errors(true);
            $dom = new DOMDocument();
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'), LIBXML_NOERROR | LIBXML_NOWARNING);
            libxml_clear_errors();

            $xpath = new DOMXPath($dom);

            // Extract Standard Meta & OG tags
            $titleNode = $xpath->query('//meta[@property="og:title"]/@content | //meta[@name="twitter:title"]/@content | //title')->item(0);
            $descNode = $xpath->query('//meta[@property="og:description"]/@content | //meta[@name="twitter:description"]/@content | //meta[@name="description"]/@content')->item(0);
            $urlNode = $xpath->query('//meta[@property="og:url"]/@content | //link[@rel="canonical"]/@href')->item(0);
            $siteNode = $xpath->query('//meta[@property="og:site_name"]/@content')->item(0);
            $imageNode = $xpath->query('//meta[@property="og:image"]/@content | //meta[@name="twitter:image"]/@content')->item(0);
            $typeNode = $xpath->query('//meta[@property="og:type"]/@content')->item(0);
            $cardNode = $xpath->query('//meta[@name="twitter:card"]/@content')->item(0);
            $creatorNode = $xpath->query('//meta[@name="twitter:creator"]/@content')->item(0);
            $siteHandleNode = $xpath->query('//meta[@name="twitter:site"]/@content')->item(0);

            return response()->json([
                'success' => true,
                'data' => [
                    'title' => $titleNode ? trim($titleNode->nodeValue) : '',
                    'description' => $descNode ? trim($descNode->nodeValue) : '',
                    'url' => $urlNode ? trim($urlNode->nodeValue) : $url,
                    'site_name' => $siteNode ? trim($siteNode->nodeValue) : parse_url($url, PHP_URL_HOST),
                    'image' => $imageNode ? trim($imageNode->nodeValue) : '',
                    'type' => $typeNode ? trim($typeNode->nodeValue) : 'website',
                    'twitter_card' => $cardNode ? trim($cardNode->nodeValue) : 'summary_large_image',
                    'twitter_creator' => $creatorNode ? trim($creatorNode->nodeValue) : '',
                    'twitter_site' => $siteHandleNode ? trim($siteHandleNode->nodeValue) : '',
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to connect to the URL: ' . $e->getMessage(),
            ], 400);
        }
    }
}
