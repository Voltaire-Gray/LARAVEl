<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SpaceApiService
{
    public const SECTIONS = [
        'launch-orbit' => ['label' => 'Launch & Orbit', 'query' => 'rocket launch earth orbit'],
        'planetary-neighbors' => ['label' => 'Planetary Neighbors', 'query' => 'mars jupiter saturn moon'],
        'deep-space' => ['label' => 'Deep Space', 'query' => 'nebula galaxy james webb'],
    ];

    public function getSectionItems(string $section, int $page = 1): array
    {
        $config = self::SECTIONS[$section] ?? self::SECTIONS['launch-orbit'];
        $cacheKey = "nasa_space_{$section}_page_{$page}";

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($section, $config, $page) {
            try {
                $response = Http::timeout(8)->withoutVerifying()->get('https://images-api.nasa.gov/search', [
                    'q' => $config['query'],
                    'media_type' => 'image',
                    'page' => $page,
                    'page_size' => 12,
                ]);

                if ($response->failed()) {
                    return $this->fallbackItems($section);
                }

                $items = collect($response->json('collection.items', []))
                    ->map(function ($item) use ($section) {
                        $data = $item['data'][0] ?? [];
                        if (empty($data['nasa_id'])) {
                            return null;
                        }

                        return [
                            'nasa_id' => $data['nasa_id'],
                            'section' => $section,
                            'title' => $data['title'] ?? 'Untitled Space Capture',
                            'description' => $data['description'] ?? '',
                            'image_url' => $item['links'][0]['href'] ?? null,
                            'date_created' => $data['date_created'] ?? null,
                        ];
                    })
                    ->filter()
                    ->values()
                    ->all();

                return !empty($items) ? $items : $this->fallbackItems($section);
            } catch (\Throwable) {
                return $this->fallbackItems($section);
            }
        });
    }

    private function fallbackItems(string $section): array
    {
        return [[
            'nasa_id' => 'fallback-' . $section . '-1',
            'section' => $section,
            'title' => (self::SECTIONS[$section]['label'] ?? 'Space') . ' Archive Fallback',
            'description' => 'Offline fallback record when NASA API fails.',
            'image_url' => null,
            'date_created' => '2026-01-01',
        ]];
    }
}
