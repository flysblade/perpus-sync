<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class OpenLibraryService
{
    public function search(string $query, int $limit = 10): array
    {
        $contact = config('services.openlibrary.contact');
        $userAgent = $contact
            ? (str_starts_with($contact, 'PustakaSync') ? $contact : "PustakaSync/1.0 ({$contact})")
            : 'PustakaSync/1.0';

        $response = Http::withUserAgent($userAgent)
            ->timeout(15)
            ->retry(
                4, // Total 4 percobaan (1 awal + 3 kali ulang)
                function (int $attempt, Throwable $exception): int {
                    if ($exception instanceof RequestException && $exception->response->hasHeader('Retry-After')) {
                        $retryAfter = (int) $exception->response->header('Retry-After');
                        if ($retryAfter > 0) {
                            return min($retryAfter, 30) * 1000; // Batasi maksimal tunggu 30 detik
                        }
                    }

                    return (2 ** ($attempt - 1)) * 1000; // 1000ms, 2000ms, 4000ms
                },
                function (Throwable $exception): bool {
                    return $exception instanceof ConnectionException
                        || ($exception instanceof RequestException
                            && ($exception->response->status() === 429 || $exception->response->serverError()));
                }
            )
            ->get(config('services.openlibrary.base_url') . '/search.json', [
                'q' => $query,
                'limit' => $limit,
            ])
            ->throw();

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
