<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class OpenLibraryService
{
    public function search(string $query, int $limit = 10): array
    {
        $response = Http::withUserAgent(config('services.openlibrary.contact'))
            ->timeout(15)
            ->get(config('services.openlibrary.base_url') . '/search.json', [
                'q' => $query,
                'limit' => $limit,
            ]);

        return $response->json('docs', []);
    }

    public function mapDoc(array $doc): array
    {
        $authors = $doc['author_name'] ?? [];
        $authorString = ! empty($authors)
            ? Str::limit(implode(', ', $authors), 255, '')
            : null;

        return [
            'external_id' => $doc['key'],
            'title' => Str::limit($doc['title'], 255, ''),
            'author_name' => $authorString,
            'first_publish_year' => $doc['first_publish_year'] ?? null,
        ];
    }
}
