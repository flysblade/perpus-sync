<?php

namespace App\Jobs;

use App\Services\BookSyncService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncBooksJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 1; // kalau gagal, Job nggak diulang otomatis. Kita sengaja, karena retry HTTP sudah ditangani di OpenLibraryService
    public int $timeout = 120;
    
    public function __construct(
        public string $query,
        public int $limit = 10
    ) {}

    /**
     * Execute the job.
     */

    public function handle(BookSyncService $service): void
    {
        $service->syncBooks($this->query, $this->limit);
    }
}
