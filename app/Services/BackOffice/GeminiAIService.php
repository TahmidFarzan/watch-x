<?php
namespace App\Services\BackOffice;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAIService
{
    public function generate(array $data): array
    {
        try {

            $title    = $data['name'] ?? '';
            $released = $data['released_date'] ?? 'Unknown';

            $prompt = "You are generating structured metadata for a media download website.

Title: {$title}
Release Date: {$released}

First determine the media type:
Movie, Anime, Animation, Cartoon, Series, Drama, or Other.

GENERAL RULES
1. Return ONLY valid JSON.
2. Do NOT wrap JSON in markdown.
3. Do NOT include explanations or comments.
4. If a field value is unknown, return an empty string.
5. seo_keywords must always be an array of strings.
6. brief must contain ONLY the plot summary in plain text.
7. description must be valid HTML.
8. Plot should target around 755 characters when information is available.
9. If IMDb rating exists include it. If not known DO NOT mention IMDb.
10. When writing Release dates always use this format:
   **DD-MMM-YYYY**
   Example: 10-Dec-2025

MOVIE DESCRIPTION STRUCTURE (HTML)
Include when information exists:
Genre
Directed by
Screenplay by
Based on
Produced by
Cinematography
Production company
Distributed by
Release dates (Format: DD-MMM-YYYY like 10-Dec-2025)
Running time
Country
Language
Plot
IMDb rating (ONLY if known)

ANIME DESCRIPTION STRUCTURE (HTML)
Include when information exists:
Genre
Written by
Published by
Magazine
Release dates (Format: DD-MMM-YYYY like 10-Dec-2025)
Total episodes
Per episode running time
Country
Plot
IMDb rating (ONLY if known)

OTHER MEDIA TYPES
(Animation, Cartoon, Series, Drama etc.)
Use the most appropriate fields similar to Movie or Anime.

Return ONLY this JSON:

{
  \"media_type\": \"\",
  \"brief\": \"\",
  \"description\": \"\",
  \"seo_title\": \"\",
  \"seo_brief\": \"\",
  \"seo_keywords\": []
}";

            $response = Http::post(
                config("util.gemini.api_url") . "?key=" . config("util.gemini.api_key"),
                [
                    "contents" => [
                        [
                            "parts" => [
                                ["text" => $prompt],
                            ],
                        ],
                    ],
                ]
            );

            if (! $response->successful()) {
                Log::error('Gemini API error', $response->json());

                return [
                    'status'  => 'error',
                    'message' => $response->json('error.message') ?? 'Gemini request failed',
                ];
            }

            $text = $response->json('candidates.0.content.parts.0.text', '');

            Log::info('AI Raw Response', ['text' => $text]);

            if (! $text) {
                return [
                    'status'  => 'error',
                    'message' => 'Gemini returned empty response',
                ];
            }

            $text = preg_replace('/```json|```/', '', $text);

            $json = json_decode(trim($text), true);

            if (! is_array($json)) {
                return [
                    'status'  => 'error',
                    'message' => 'Invalid AI response format',
                ];
            }

            return [
                'status' => 'success',
                'data'   => [
                    'media_type'   => $json['media_type'] ?? '',
                    'brief'        => $json['brief'] ?? '',
                    'description'  => $json['description'] ?? '',
                    'seo_title'    => $json['seo_title'] ?? '',
                    'seo_brief'    => $json['seo_brief'] ?? '',
                    'seo_keywords' => is_array($json['seo_keywords'] ?? null) ? $json['seo_keywords'] : [],
                ],
            ];

        } catch (Exception $es) {

            Log::error('Gemini AI exception', [
                'message' => $es->getMessage(),
            ]);

            return [
                'status'  => 'error',
                'message' => 'AI generation failed',
            ];
        }
    }
}
