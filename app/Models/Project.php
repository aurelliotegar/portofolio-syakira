<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'meta',
        'category',
        'category_name',
        'image',
        'photo_count',
        'summary',
        'description',
        'tags',
        'photos',
        'groups',
        'sort_order',
    ];

    protected $casts = [
        'tags' => 'array',
        'photos' => 'array',
        'groups' => 'array',
        'photo_count' => 'integer',
        'sort_order' => 'integer',
    ];
}
