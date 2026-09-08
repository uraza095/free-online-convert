<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleIndexedUrl extends Model
{
    protected $table = 'google_indexed_urls';

    protected $fillable = [
        'url',
        'type',
        'status',
        'response_message',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];
}
