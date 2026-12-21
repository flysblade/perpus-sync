<?php

namespace App\Services;

use App\Models\SyncLog;
use App\Models\Book;


class BookSyncService
{
    protected OpenLibraryService $openLibrary;

    public function __construct(OpenLibraryService $openLibrary)
    {
        $this->openLibrary = $openLibrary;
    }

    public function syncBooks(string $query, int $limit = 10): SyncLog
    {
        $waktuMulai = now();

        $log = SyncLog::create([
            'started_at' => $waktuMulai ,
        ]);
        $fetched = 0;
        $inserted = 0;
        $updated = 0;

        try {
            $docs = $this->openLibrary->search($query, $limit);
            $fetched = count($docs);

            foreach ($docs as $item) {
                if (empty($item['key']) || empty($item['title'])) {
                    continue;
                }
                $mapped = $this->openLibrary->mapDoc($item);
                $book = Book::where('external_id', $mapped['external_id'])->first();
                
                if (!$book) {
                    Book::create(array_merge($mapped, ['synced_at' => $waktuMulai]));
                    $inserted++;
                }
                
                else {
                    if ($book->synced_at === null || $waktuMulai->greaterThanOrEqualTo($book->synced_at)) {
                        $book->fill($mapped); // masukkan data baru ke memori dulu

                        if ($book->isDirty()) {  // cek: ada kolom yang berubah nggak?
                            $book->synced_at = $waktuMulai;
                            $book->save();  // simpan perubahan ke database
                            $updated++; // baru tambah hitungan updated!
                        }   
                    }
                }
            }
            $log->update([
                'total_fetched' => $fetched,
                'total_inserted' => $inserted,
                'total_updated' => $updated,
                'finished_at' => now(),
            ]);
        } 
        
        catch (\Throwable $e) {
            $log->update([
                'total_fetched' => $fetched,
                'total_inserted' => $inserted,
                'total_updated' => $updated,
                'error_message' => $e->getMessage(),
                'finished_at' => now(),
            ]);

            throw $e;
        }

        return $log->fresh();
    }
}