<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author_name',
        'first_publish_year',
        'external_id',
        'synced_at',
    ];

    protected $casts = [
        'first_publish_year' => 'integer',
        'synced_at' => 'datetime',
    ];
}
