<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'title',
        'image',
        'short_description',
        'url',
        'author',
        'published_date',
        'status'
    ];
}
