<?php

namespace App\Http\Controllers;

use App\Jobs\SyncBooksJob;
use App\Models\SyncLog;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function store (Request $request)
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:100'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        SyncBooksJob::dispatch($data['q'], $data['limit'] ?? 10);


        return response()->json([
            'message' => 'Sinkronisasi buku masuk antrian.',
        ], 202);
    }

    public function index()
    {
        return SyncLog::latest()->paginate(10);
    }
}
