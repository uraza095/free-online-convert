<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tool_name',
    'tool_url',
])]
class ImageStyleCategory extends Model
{
    public function tools(): HasMany
    {
        return $this->hasMany(Tool::class);
    }
}
